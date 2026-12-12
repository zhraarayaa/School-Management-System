<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ProfileController;

// Redirect halaman utama ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi (Login & Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman yang wajib login
Route::middleware(['auth'])->group(function () {

    // Dashboard (Bisa diakses Admin, Teacher, Student)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil Saya (Semua role bisa lihat & update profil sendiri)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Read-Only Routes & Export PDF (Semua role bisa melihat daftar data & cetak PDF)
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/export-pdf', [StudentController::class, 'exportPdf'])->name('students.export.pdf');
    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');

    // Full Akses Khusus Admin (Create, Store, Edit, Update, Archive/Delete)
    Route::middleware(['role:admin'])->group(function () {
        // Users Management
        Route::resource('users', UserController::class)->except(['show']);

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
    });
});