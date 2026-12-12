<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Subject;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalUsers    = User::where('archived', 0)->count();
        $totalStudents = Student::where('archived', 0)->count();
        $totalTeachers = Teacher::where('archived', 0)->count();
        $totalClasses  = SchoolClass::where('archived', 0)->count();
        $totalSubjects = Subject::where('archived', 0)->count();

        // Data untuk grafik Jumlah Siswa per Kelas
        $classesWithCount = SchoolClass::where('archived', 0)
            ->withCount(['students' => function ($q) {
                $q->where('archived', 0);
            }])->get();

        $chartLabels = $classesWithCount->pluck('name');
        $chartData   = $classesWithCount->pluck('students_count');

        // 5 Siswa terbaru
        $recentStudents = Student::with('schoolClass')
            ->where('archived', 0)
            ->latest()
            ->take(5)
            ->get();

        // Data khusus jika yang login adalah STUDENT
        $studentProfile = null;
        $classmates = collect();
        if ($user->role === 'student') {
            $studentProfile = DB::table('tbl_students')
                ->leftJoin('tbl_classes', 'tbl_students.class_id', '=', 'tbl_classes.id')
                ->select('tbl_students.*', 'tbl_classes.name as class_name', 'tbl_classes.code as class_code')
                ->where('tbl_students.user_id', $user->id)
                ->where('tbl_students.archived', 0)
                ->first();

            if ($studentProfile) {
                $classmates = Student::where('class_id', $studentProfile->class_id)
                    ->where('archived', 0)
                    ->get();
            }
        }

        // Data khusus jika yang login adalah TEACHER
        $teacherProfile = null;
        if ($user->role === 'teacher') {
            $teacherProfile = DB::table('tbl_teachers')
                ->leftJoin('tbl_subjects', 'tbl_teachers.subject_id', '=', 'tbl_subjects.id')
                ->select('tbl_teachers.*', 'tbl_subjects.name as subject_name', 'tbl_subjects.code as subject_code')
                ->where('tbl_teachers.user_id', $user->id)
                ->where('tbl_teachers.archived', 0)
                ->first();
        }

        return view('dashboard.index', compact(
            'totalUsers',
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalSubjects',
            'chartLabels',
            'chartData',
            'recentStudents',
            'studentProfile',
            'classmates',
            'teacherProfile'
        ));
    }
}