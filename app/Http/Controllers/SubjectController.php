<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Teacher;
use App\Support\AcademicScope;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::withCount('teachers')->latest();
        $subjectIds = AcademicScope::subjectIdsFor(auth()->user());

        if ($subjectIds !== null) {
            $query->whereIn('id', $subjectIds);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $subjects = $query->paginate(15)->withQueryString();

        return view('subjects.index', compact('subjects'));
    }

    public function show(Subject $subject)
    {
        $user = auth()->user();
        abort_unless(AcademicScope::canViewSubject($user, $subject), 403);

        $classIds = AcademicScope::classIdsFor($user);
        $teacherIds = AcademicScope::teacherIdFor($user);
        $teachersQuery = Teacher::with('user')->where('subject_id', $subject->id);

        if ($user->role === UserRole::Teacher->value) {
            $teachersQuery->where('id', $teacherIds);
        } elseif ($user->role === UserRole::Student->value) {
            $student = AcademicScope::studentFor($user);
            $assignedTeacherIds = $student
                ? Schedule::where('class_id', $student->class_id)
                    ->where('subject_id', $subject->id)
                    ->distinct()
                    ->pluck('teacher_id')
                : collect();
            $teachersQuery->whereIn('id', $assignedTeacherIds);
        } elseif ($classIds !== null) {
            $teachersQuery->whereRaw('1 = 0');
        }

        $teachers = $teachersQuery
            ->orderBy('name')
            ->get();

        $schedulesQuery = Schedule::with(['schoolClass', 'teacher'])
            ->where('subject_id', $subject->id);

        if ($user->role === UserRole::Teacher->value) {
            $schedulesQuery->where('teacher_id', $teacherIds);
        } elseif ($user->role === UserRole::Student->value) {
            $student = AcademicScope::studentFor($user);
            $schedulesQuery->where('class_id', $student?->class_id);
        }

        $schedules = $schedulesQuery
            ->orderByRaw("CASE day_of_week WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('start_time')
            ->get();

        return view('subjects.show', compact('subject', 'teachers', 'schedules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:tbl_subjects,code'],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        $subject = Subject::create($validated);
        ActivityLog::record('create', "Menambahkan mata pelajaran: {$subject->name}", Subject::class, $subject->id);

        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:tbl_subjects,code,'.$subject->id],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        $subject->update($validated);
        ActivityLog::record('update', "Memperbarui mata pelajaran: {$subject->name}", Subject::class, $subject->id);

        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Subject $subject)
    {
        $subject->update(['archived' => 1]);
        ActivityLog::record('archive', "Mengarsipkan mata pelajaran: {$subject->name}", Subject::class, $subject->id);

        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
