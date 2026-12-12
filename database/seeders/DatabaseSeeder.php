<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Student;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Login (Admin, Teacher, Student)
        $admin = User::create([
            'name' => 'Administrator Sekolah',
            'username' => 'admin',
            'email' => 'admin@school.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $userTeacher = User::create([
            'name' => 'Budi Santoso, S.Pd.',
            'username' => 'guru1',
            'email' => 'guru@school.test',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
        ]);

        $userStudent = User::create([
            'name' => 'Aisyah Dzakirah',
            'username' => 'siswa1',
            'email' => 'siswa@school.test',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        // 2. Data Kelas
        $class1 = SchoolClass::create(['code' => 'X-IPA-1', 'name' => '10 IPA 1', 'description' => 'Kelas 10 Jurusan IPA']);
        $class2 = SchoolClass::create(['code' => 'XI-IPS-2', 'name' => '11 IPS 2', 'description' => 'Kelas 11 Jurusan IPS']);
        $class3 = SchoolClass::create(['code' => 'XII-IPA-1', 'name' => '12 IPA 1', 'description' => 'Kelas 12 Jurusan IPA']);

        // 3. Data Mata Pelajaran
        $sub1 = Subject::create(['code' => 'MTK-01', 'name' => 'Matematika Wajib', 'description' => 'Aljabar, Geometri, dan Kalkulus Dasar']);
        $sub2 = Subject::create(['code' => 'INF-02', 'name' => 'Informatika', 'description' => 'Algoritma dan Pemrograman Web']);
        $sub3 = Subject::create(['code' => 'ING-03', 'name' => 'Bahasa Inggris', 'description' => 'Reading Comprehension & Grammar']);

        // 4. Data Guru
        Teacher::create([
            'user_id' => $userTeacher->id,
            'subject_id' => $sub1->id,
            'nip' => '198504122010011001',
            'name' => 'Budi Santoso, S.Pd.',
            'phone' => '081234567890',
        ]);

        Teacher::create([
            'user_id' => null,
            'subject_id' => $sub2->id,
            'nip' => '199008172015032004',
            'name' => 'Rina Amelia, M.Kom.',
            'phone' => '085678901234',
        ]);

        // 5. Data Siswa
        Student::create([
            'user_id' => $userStudent->id,
            'class_id' => $class1->id,
            'nis' => 'STD-001',
            'name' => 'Aisyah Dzakirah',
            'gender' => 'P',
            'birth_date' => '2008-05-14',
            'address' => 'Jl. Raya Mantingan No. 12',
            'status' => 'Aktif',
        ]);

        Student::create([
            'user_id' => null,
            'class_id' => $class2->id,
            'nis' => 'STD-002',
            'name' => 'Zahra Araya',
            'gender' => 'P',
            'birth_date' => '2007-08-21',
            'address' => 'Jl. Pendidikan No. 05',
            'status' => 'Aktif',
        ]);

        Student::create([
            'user_id' => null,
            'class_id' => $class3->id,
            'nis' => 'STD-003',
            'name' => 'Andi Saputra',
            'gender' => 'L',
            'birth_date' => '2006-11-02',
            'address' => 'Jl. Merdeka No. 88',
            'status' => 'Pindah',
        ]);
    }
}