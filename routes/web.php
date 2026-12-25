<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect halaman utama ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi (Login, Lupa Password & Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman yang wajib login
Route::middleware(['auth'])->group(function () {

    // Dashboard (Bisa diakses Admin, Teacher, Student)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil Saya (Semua role bisa lihat & update profil sendiri)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Pengumuman (Semua role bisa membaca sesuai target_role)
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');

    // Penilaian & Absensi (Admin & Teacher input, Student lihat nilai sendiri)
    Route::get('/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::post('/grades', [GradeController::class, 'store'])->name('grades.store');
    Route::get('/grades/rapor/{student}/pdf', [GradeController::class, 'reportPdf'])->name('grades.report.pdf');

    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');

    // Read-only student data and card routes
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');

    // Bulk student exports contain school-wide personal data and are admin-only.
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/students/export-pdf', [StudentController::class, 'exportPdf'])->name('students.export.pdf');
        Route::get('/students/export-pdf/preview', [StudentController::class, 'previewExportPdf'])->name('students.export.pdf.preview');
        Route::get('/students/export-pdf/preview/stream', [StudentController::class, 'streamExportPdf'])->name('students.export.pdf.stream');
    });

    Route::get('/students/{student}/card-pdf', [StudentController::class, 'cardPdf'])->name('students.card.pdf');
    Route::get('/students/{student}/card', [StudentController::class, 'cardPreview'])->name('students.card.preview');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');
    Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
    Route::get('/classes/{schoolClass}', [ClassController::class, 'show'])->name('classes.show');
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('/subjects/{subject}', [SubjectController::class, 'show'])->name('subjects.show');

    // Full Akses Khusus Admin (Create, Store, Edit, Update, Archive/Delete)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/academic-years', [AcademicYearController::class, 'index'])->name('academic-years.index');
        Route::post('/academic-years', [AcademicYearController::class, 'store'])->name('academic-years.store');
        Route::put('/academic-years/{academicYear}', [AcademicYearController::class, 'update'])->name('academic-years.update');
        Route::patch('/academic-years/{academicYear}/activate', [AcademicYearController::class, 'activate'])->name('academic-years.activate');

        // Users Management
        Route::resource('users', UserController::class)->except(['show', 'create', 'edit']);

        // Announcements CRUD
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

        // Schedules CRUD
        Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::put('/schedules/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

        // Students CRUD
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

        // Teachers CRUD
        Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
        Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
        Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

        // Classes CRUD
        Route::post('/classes', [ClassController::class, 'store'])->name('classes.store');
        Route::put('/classes/{schoolClass}', [ClassController::class, 'update'])->name('classes.update');
        Route::delete('/classes/{schoolClass}', [ClassController::class, 'destroy'])->name('classes.destroy');

        // Subjects CRUD
        Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
        Route::put('/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
        Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

        // Arsip / Trash Management
        Route::get('/archives', [ArchiveController::class, 'index'])->name('archives.index');
        Route::patch('/archives/{entity}/{id}/restore', [ArchiveController::class, 'restore'])->name('archives.restore');
        Route::delete('/archives/{entity}/{id}/force', [ArchiveController::class, 'forceDestroy'])->name('archives.force-destroy');

        // Activity Logs
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });
});
