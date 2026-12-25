<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Support\AcademicScope;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $activeYear = AcademicYear::where('is_active', true)
            ->where('archived', false)
            ->first();
        $activeYearId = $activeYear?->id;

        if ($user->role === UserRole::Student->value) {
            $student = Student::where('user_id', $user->id)->first();
            $myAttendances = Attendance::with(['schoolClass', 'teacher', 'academicYear'])
                ->where('student_id', $student?->id)
                ->when($activeYearId, fn ($query) => $query->where('academic_year_id', $activeYearId))
                ->latest('date')
                ->paginate(15);

            return view('attendances.index', compact('student', 'myAttendances'));
        }

        $classIds = $user->role === UserRole::Teacher->value
            ? null
            : AcademicScope::classIdsFor($user);
        $classes = SchoolClass::query()
            ->where('archived', false)
            ->when($classIds !== null, fn ($query) => $query->whereIn('id', $classIds))
            ->get();
        $selectedClassId = $request->query('class_id');
        $selectedDate = $request->query('date', now()->toDateString());

        $students = collect();
        $existingAttendances = collect();
        $attendanceSummary = [
            'Hadir' => 0,
            'Sakit' => 0,
            'Izin' => 0,
            'Alpa' => 0,
        ];

        if ($selectedClassId) {
            $students = Student::where('class_id', $selectedClassId)
                ->where('archived', false)
                ->orderBy('name')
                ->get();

            $attendanceQuery = Attendance::where('academic_year_id', $activeYearId)
                ->where('school_class_id', $selectedClassId)
                ->whereDate('date', $selectedDate);

            $existingAttendances = (clone $attendanceQuery)
                ->get()
                ->keyBy('student_id');

            $attendanceSummary = (clone $attendanceQuery)
                ->selectRaw("
                    COALESCE(SUM(CASE WHEN status = 'Hadir' THEN 1 ELSE 0 END), 0) as hadir,
                    COALESCE(SUM(CASE WHEN status = 'Sakit' THEN 1 ELSE 0 END), 0) as sakit,
                    COALESCE(SUM(CASE WHEN status = 'Izin' THEN 1 ELSE 0 END), 0) as izin,
                    COALESCE(SUM(CASE WHEN status = 'Alpa' THEN 1 ELSE 0 END), 0) as alpa
                ")
                ->first()
                ->toArray();

            $attendanceSummary = [
                'Hadir' => (int) $attendanceSummary['hadir'],
                'Sakit' => (int) $attendanceSummary['sakit'],
                'Izin' => (int) $attendanceSummary['izin'],
                'Alpa' => (int) $attendanceSummary['alpa'],
            ];
        }

        $attendanceHistoryQuery = Attendance::with(['student', 'schoolClass', 'teacher'])
            ->where('academic_year_id', $activeYearId)
            ->when($classIds !== null, fn ($query) => $query->whereIn('school_class_id', $classIds))
            ->when($selectedClassId, fn ($query) => $query->where('school_class_id', $selectedClassId))
            ->when($selectedClassId && $request->filled('date'), fn ($query) => $query->whereDate('date', $selectedDate))
            ->latest('date')
            ->latest();
        $attendanceHistory = $attendanceHistoryQuery->paginate(15)->withQueryString();

        return view('attendances.index', compact(
            'classes',
            'students',
            'existingAttendances',
            'attendanceSummary',
            'attendanceHistory',
            'activeYear',
            'selectedClassId',
            'selectedDate'
        ));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if (! in_array($user->role, [UserRole::Admin->value, UserRole::Teacher->value], true)) {
            abort(403, 'Anda tidak memiliki akses untuk mencatat absensi.');
        }

        $validated = $request->validate([
            'school_class_id' => 'required|exists:tbl_classes,id',
            'date' => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.status' => 'required|in:Hadir,Sakit,Izin,Alpa',
            'attendances.*.notes' => 'nullable|string|max:255',
        ]);

        $activeYearId = AcademicYear::activeId();
        if (! $activeYearId) {
            return back()->withErrors(['error' => 'Belum ada Tahun Ajaran aktif.']);
        }

        $studentIds = array_keys($validated['attendances']);
        $validStudentCount = Student::where('class_id', $validated['school_class_id'])
            ->whereIn('id', $studentIds)
            ->count();

        if ($validStudentCount !== count($studentIds)) {
            return back()->withErrors(['attendances' => 'Siswa yang dipilih tidak sesuai dengan kelas.'])->withInput();
        }

        $teacherId = AcademicScope::teacherIdFor($user);

        foreach ($validated['attendances'] as $studentId => $row) {
            Attendance::updateOrCreate(
                [
                    'academic_year_id' => $activeYearId,
                    'student_id' => $studentId,
                    'date' => $validated['date'],
                ],
                [
                    'school_class_id' => $validated['school_class_id'],
                    'teacher_id' => $teacherId,
                    'status' => $row['status'],
                    'notes' => $row['notes'] ?? null,
                ]
            );
        }

        ActivityLog::record(
            'update',
            "Menyimpan absensi kelas ID {$validated['school_class_id']} tanggal {$validated['date']}.",
            Attendance::class
        );

        return redirect()->route('attendances.index', [
            'class_id' => $validated['school_class_id'],
            'date' => $validated['date'],
        ])->with('success', 'Absensi berhasil disimpan.');
    }
}
