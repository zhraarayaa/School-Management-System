<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Support\AcademicScope;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $activeYearId = AcademicYear::activeId();

        // Siswa hanya melihat nilainya sendiri
        if ($user->role === UserRole::Student->value) {
            $student = Student::where('user_id', $user->id)->first();
            $grades = $student
                ? Grade::with(['subject', 'teacher', 'academicYear'])
                    ->where('student_id', $student->id)
                    ->when($activeYearId, fn ($q) => $q->where('academic_year_id', $activeYearId))
                    ->get()
                : collect();

            return view('grades.index', compact('grades', 'student'));
        }

        // Admin & Guru
        $classIds = $user->role === UserRole::Teacher->value
            ? null
            : AcademicScope::classIdsFor($user);
        $subjectIds = $user->role === UserRole::Teacher->value
            ? null
            : AcademicScope::subjectIdsFor($user);
        $activeYear = AcademicYear::where('is_active', true)
            ->where('archived', false)
            ->first();
        $activeYearId = $activeYear?->id;
        $classes = SchoolClass::query()
            ->where('archived', false)
            ->when($classIds !== null, fn ($query) => $query->whereIn('id', $classIds))
            ->get();
        $subjects = Subject::query()
            ->where('archived', false)
            ->when($subjectIds !== null, fn ($query) => $query->whereIn('id', $subjectIds))
            ->get();

        $selectedClassId = $request->query('class_id');
        $selectedSubjectId = $request->query('subject_id');

        $students = collect();
        $existingGrades = collect();

        if ($selectedClassId && $selectedSubjectId) {
            $students = Student::where('class_id', $selectedClassId)
                ->where('archived', false)
                ->orderBy('name')
                ->get();

            $existingGrades = Grade::where('academic_year_id', $activeYearId)
                ->where('subject_id', $selectedSubjectId)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->keyBy('student_id');
        }

        $recordedGradesQuery = Grade::with(['student.schoolClass', 'subject', 'teacher'])
            ->where('academic_year_id', $activeYearId)
            ->when($selectedClassId, fn ($query) => $query->whereHas(
                'student',
                fn ($studentQuery) => $studentQuery->where('class_id', $selectedClassId)
            ))
            ->when($selectedSubjectId, fn ($query) => $query->where('subject_id', $selectedSubjectId))
            ->latest();

        $recordedGrades = $recordedGradesQuery->paginate(15)->withQueryString();

        return view('grades.index', compact(
            'classes',
            'subjects',
            'students',
            'existingGrades',
            'recordedGrades',
            'activeYear',
            'selectedClassId',
            'selectedSubjectId'
        ));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if (! in_array($user->role, [UserRole::Admin->value, UserRole::Teacher->value], true)) {
            abort(403, 'Anda tidak memiliki akses untuk menginput nilai.');
        }

        $validated = $request->validate([
            'school_class_id' => 'required|exists:tbl_classes,id',
            'subject_id' => 'required|exists:tbl_subjects,id',
            'grades' => 'required|array',
            'grades.*.assignment_score' => 'nullable|numeric|min:0|max:100',
            'grades.*.midterm_score' => 'nullable|numeric|min:0|max:100',
            'grades.*.final_score' => 'nullable|numeric|min:0|max:100',
            'grades.*.notes' => 'nullable|string|max:255',
        ]);

        $activeYearId = AcademicYear::activeId();
        if (! $activeYearId) {
            return back()->withErrors(['error' => 'Belum ada Tahun Ajaran aktif.']);
        }

        $studentIds = array_keys($validated['grades']);
        $validStudentCount = Student::where('class_id', $validated['school_class_id'])
            ->whereIn('id', $studentIds)
            ->count();

        if ($validStudentCount !== count($studentIds)) {
            return back()->withErrors(['grades' => 'Siswa yang dipilih tidak sesuai dengan kelas.'])->withInput();
        }

        $teacherId = AcademicScope::teacherIdFor($user);

        foreach ($validated['grades'] as $studentId => $row) {
            $tugas = (float) ($row['assignment_score'] ?? 0);
            $uts = (float) ($row['midterm_score'] ?? 0);
            $uas = (float) ($row['final_score'] ?? 0);
            $avg = round(($tugas + $uts + $uas) / 3, 2);

            Grade::updateOrCreate(
                [
                    'academic_year_id' => $activeYearId,
                    'student_id' => $studentId,
                    'subject_id' => $validated['subject_id'],
                ],
                [
                    'teacher_id' => $teacherId,
                    'assignment_score' => $tugas,
                    'midterm_score' => $uts,
                    'final_score' => $uas,
                    'average_score' => $avg,
                    'notes' => $row['notes'] ?? null,
                ]
            );
        }

        ActivityLog::record(
            'update',
            "Menginput/memperbarui nilai kelas ID {$validated['school_class_id']} mapel ID {$validated['subject_id']}",
            Grade::class,
            null
        );

        return redirect()->route('grades.index', [
            'class_id' => $validated['school_class_id'],
            'subject_id' => $validated['subject_id'],
        ])->with('success', 'Nilai siswa berhasil disimpan.');
    }

    public function reportPdf(Student $student)
    {
        $user = auth()->user();
        abort_unless(AcademicScope::canViewStudent($user, $student), 403, 'Anda tidak memiliki akses ke rapor siswa ini.');

        $activeYear = AcademicYear::where('is_active', true)->where('archived', false)->first();

        $gradesQuery = Grade::with(['subject', 'teacher', 'academicYear'])
            ->where('student_id', $student->id)
            ->when($activeYear, fn ($q) => $q->where('academic_year_id', $activeYear->id));

        if ($user->role === UserRole::Teacher->value) {
            $assignedSubjectIds = AcademicScope::assignmentsFor($user)
                ->where('class_id', $student->class_id)
                ->pluck('subject_id')
                ->unique();
            $gradesQuery->whereIn('subject_id', $assignedSubjectIds);
        }

        $grades = $gradesQuery->get();

        $attendances = Attendance::where('student_id', $student->id)
            ->when($activeYear, fn ($q) => $q->where('academic_year_id', $activeYear->id))
            ->selectRaw("
                COALESCE(SUM(CASE WHEN status = 'Hadir' THEN 1 ELSE 0 END), 0) as hadir,
                COALESCE(SUM(CASE WHEN status = 'Sakit' THEN 1 ELSE 0 END), 0) as sakit,
                COALESCE(SUM(CASE WHEN status = 'Izin' THEN 1 ELSE 0 END), 0) as izin,
                COALESCE(SUM(CASE WHEN status = 'Alpa' THEN 1 ELSE 0 END), 0) as alpa
            ")
            ->first();

        $averageAll = $grades->isNotEmpty() ? round($grades->avg('average_score'), 2) : 0;

        $pdf = Pdf::loadView('grades.report-pdf', compact(
            'student',
            'activeYear',
            'grades',
            'attendances',
            'averageAll'
        ));

        return $pdf->download('rapor-'.($student->nis ?? $student->id).'.pdf');
    }
}
