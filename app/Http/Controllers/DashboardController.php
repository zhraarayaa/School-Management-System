<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Announcement;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Support\AcademicScope;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $classIds = $user->role === UserRole::Teacher->value
            ? null
            : AcademicScope::classIdsFor($user);
        $subjectIds = $user->role === UserRole::Teacher->value
            ? null
            : AcademicScope::subjectIdsFor($user);
        $studentProfile = AcademicScope::studentFor($user);
        $teacherProfile = Teacher::with('subject')->where('user_id', $user->id)->first();

        $studentCountQuery = Student::query();
        if ($user->role === UserRole::Student->value) {
            $studentCountQuery->where('user_id', $user->id);
        } elseif ($classIds !== null) {
            $studentCountQuery->whereIn('class_id', $classIds);
        }
        $totalStudents = $studentCountQuery->count();

        if ($user->role === UserRole::Admin->value) {
            $totalTeachers = Teacher::count();
        } elseif ($user->role === UserRole::Teacher->value) {
            $totalTeachers = $teacherProfile ? 1 : 0;
        } else {
            $classId = $studentProfile?->class_id;
            $teacherIds = $classId
                ? Schedule::where('class_id', $classId)->distinct()->pluck('teacher_id')
                : collect();
            $totalTeachers = Teacher::whereIn('id', $teacherIds)->count();
        }

        $totalClasses = $classIds === null ? SchoolClass::count() : $classIds->count();
        $totalSubjects = $subjectIds === null ? Subject::count() : $subjectIds->count();

        // Data untuk grafik Jumlah Siswa per Kelas
        $classesWithCount = SchoolClass::withCount('students')
            ->when($classIds !== null, fn ($query) => $query->whereIn('id', $classIds))
            ->get();

        $chartLabels = $classesWithCount->pluck('name');
        $chartData = $classesWithCount->pluck('students_count');

        // 5 Siswa terbaru
        $recentStudentsQuery = Student::with('schoolClass')->latest();
        if ($user->role === UserRole::Student->value) {
            $recentStudentsQuery->where('user_id', $user->id);
        } elseif ($classIds !== null) {
            $recentStudentsQuery->whereIn('class_id', $classIds);
        }
        $recentStudents = $recentStudentsQuery->take(5)->get();

        // 3 Pengumuman terbaru sesuai role user
        $announcementQuery = Announcement::with('author')
            ->orderByDesc('is_pinned')
            ->latest();

        if ($user->role !== UserRole::Admin->value) {
            $announcementQuery->whereIn('target_role', ['all', $user->role]);
        }

        $latestAnnouncements = $announcementQuery->take(3)->get();

        // Data khusus jika yang login adalah STUDENT
        $classmates = collect();
        if ($user->role === UserRole::Student->value) {
            if ($studentProfile) {
                $classmates = collect([$studentProfile]);
            }
        }

        // Data khusus jika yang login adalah TEACHER
        return view('dashboard.index', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalSubjects',
            'chartLabels',
            'chartData',
            'recentStudents',
            'latestAnnouncements',
            'studentProfile',
            'classmates',
            'teacherProfile'
        ));
    }
}
