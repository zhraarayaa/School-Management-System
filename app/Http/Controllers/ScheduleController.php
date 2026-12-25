<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Support\AcademicScope;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    public const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public function index(Request $request)
    {
        $user = auth()->user();
        $classIds = AcademicScope::classIdsFor($user);
        $subjectIds = AcademicScope::subjectIdsFor($user);

        $query = Schedule::with(['schoolClass', 'subject', 'teacher'])
            ->orderByRaw("CASE day_of_week WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('start_time');

        $selectedClassId = $request->input('class_id');
        $selectedDay = $request->input('day');

        if ($user->role === UserRole::Student->value) {
            $student = AcademicScope::studentFor($user);
            if (! $student) {
                $query->whereRaw('1 = 0');
                $selectedClassId = null;
            } else {
                if ($selectedClassId && (int) $selectedClassId !== (int) $student->class_id) {
                    abort(403);
                }
                $selectedClassId = $student->class_id;
                $query->where('class_id', $student->class_id);
            }
        } elseif ($user->role === UserRole::Teacher->value) {
            $teacherId = AcademicScope::teacherIdFor($user);
            if (! $teacherId) {
                $query->whereRaw('1 = 0');
            } else {
                $query->where('teacher_id', $teacherId);
            }

            if ($selectedClassId) {
                if (! $classIds?->contains((int) $selectedClassId)) {
                    abort(403);
                }
            }
        }

        if ($selectedClassId) {
            $query->where('class_id', $selectedClassId);
        }

        if ($selectedDay && in_array($selectedDay, self::DAYS, true)) {
            $query->where('day_of_week', $selectedDay);
        }

        $schedules = $query->paginate(15)->withQueryString();
        $classes = SchoolClass::query()
            ->when($classIds !== null, fn ($query) => $query->whereIn('id', $classIds))
            ->orderBy('name')
            ->get();
        $subjects = Subject::query()
            ->when($subjectIds !== null, fn ($query) => $query->whereIn('id', $subjectIds))
            ->orderBy('name')
            ->get();
        $teachersQuery = Teacher::with('subject');
        if ($user->role === UserRole::Teacher->value) {
            $teachersQuery->where('user_id', $user->id);
        } elseif ($user->role === UserRole::Student->value) {
            $student = AcademicScope::studentFor($user);
            $teacherIds = $student
                ? Schedule::where('class_id', $student->class_id)->distinct()->pluck('teacher_id')
                : collect();
            $teachersQuery->whereIn('id', $teacherIds);
        }
        $teachers = $teachersQuery->orderBy('name')->get();
        $days = self::DAYS;

        return view('schedules.index', compact(
            'schedules',
            'classes',
            'subjects',
            'teachers',
            'days',
            'selectedClassId',
            'selectedDay'
        ));
    }

    public function store(Request $request)
    {
        $validated = $this->validateSchedule($request);
        if (auth()->user()->role !== UserRole::Admin->value) {
            abort(403);
        }

        if ($conflictMessage = $this->checkConflict($validated)) {
            return back()->withErrors(['conflict' => $conflictMessage])->withInput();
        }

        $schedule = Schedule::create($validated);
        ActivityLog::record('create', 'Menambahkan jadwal pelajaran.', Schedule::class, $schedule->id);

        return redirect()->route('schedules.index')->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, Schedule $schedule)
    {
        abort_unless(auth()->user()->role === UserRole::Admin->value, 403);

        $validated = $this->validateSchedule($request);

        if ($conflictMessage = $this->checkConflict($validated, $schedule->id)) {
            return back()->withErrors(['conflict' => $conflictMessage])->withInput();
        }

        $schedule->update($validated);
        ActivityLog::record('update', 'Memperbarui jadwal pelajaran.', Schedule::class, $schedule->id);

        return redirect()->route('schedules.index')->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        abort_unless(auth()->user()->role === UserRole::Admin->value, 403);

        $schedule->update(['archived' => 1]);
        ActivityLog::record('archive', 'Mengarsipkan jadwal pelajaran.', Schedule::class, $schedule->id);

        return redirect()->route('schedules.index')->with('success', 'Jadwal pelajaran berhasil diarsipkan.');
    }

    protected function validateSchedule(Request $request): array
    {
        return $request->validate([
            'class_id' => ['required', 'exists:tbl_classes,id'],
            'subject_id' => ['required', 'exists:tbl_subjects,id'],
            'teacher_id' => ['required', 'exists:tbl_teachers,id'],
            'day_of_week' => ['required', Rule::in(self::DAYS)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['nullable', 'string', 'max:50'],
        ], [
            'end_time.after' => 'Jam selesai harus lebih akhir daripada jam mulai.',
        ]);
    }

    protected function checkConflict(array $data, ?int $ignoreId = null): ?string
    {
        $start = strlen($data['start_time']) === 5 ? $data['start_time'].':00' : $data['start_time'];
        $end = strlen($data['end_time']) === 5 ? $data['end_time'].':00' : $data['end_time'];

        // 1. Cek bentrok jadwal Kelas pada hari dan jam yang beririsan
        $classConflict = Schedule::with(['subject', 'teacher'])
            ->where('day_of_week', $data['day_of_week'])
            ->where('class_id', $data['class_id'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->first();

        if ($classConflict) {
            $jam = substr($classConflict->start_time, 0, 5).' - '.substr($classConflict->end_time, 0, 5);

            return "Bentrok jadwal kelas! Pada hari {$data['day_of_week']} pukul {$jam}, kelas ini sudah memiliki mata pelajaran {$classConflict->subject->name} ({$classConflict->teacher->name}).";
        }

        // 2. Cek bentrok jadwal Guru pada hari dan jam yang beririsan
        $teacherConflict = Schedule::with(['schoolClass', 'subject'])
            ->where('day_of_week', $data['day_of_week'])
            ->where('teacher_id', $data['teacher_id'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->first();

        if ($teacherConflict) {
            $jam = substr($teacherConflict->start_time, 0, 5).' - '.substr($teacherConflict->end_time, 0, 5);

            return "Bentrok jadwal guru! Pada hari {$data['day_of_week']} pukul {$jam}, guru tersebut sedang mengajar {$teacherConflict->subject->name} di kelas {$teacherConflict->schoolClass->name}.";
        }

        return null;
    }
}
