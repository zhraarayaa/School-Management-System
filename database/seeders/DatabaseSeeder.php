<?php

namespace Database\Seeders;

use App\Enums\StudentStatus;
use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        AcademicYear::firstOrCreate(
            ['name' => '2026/2027', 'semester' => 'Ganjil'],
            ['is_active' => true, 'archived' => false]
        );

        // 1. Akun Demo Utama per Role (password: password123)
        $adminUser = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Sekolah',
                'email' => 'admin@gamelab.sch.id',
                'password' => 'password123',
                'role' => UserRole::Admin->value,
                'archived' => 0,
            ]
        );

        $teacherUser = User::firstOrCreate(
            ['username' => 'guru.ratna'],
            [
                'name' => 'Dra. Ratna Kusuma, M.Pd.',
                'email' => 'ratna.kusuma@gamelab.sch.id',
                'password' => 'password123',
                'role' => UserRole::Teacher->value,
                'archived' => 0,
            ]
        );

        $studentUser = User::firstOrCreate(
            ['username' => 'siswa.aisyah'],
            [
                'name' => 'Aisyah Dzakirah',
                'email' => 'aisyah.dzakirah@gamelab.sch.id',
                'password' => 'password123',
                'role' => UserRole::Student->value,
                'archived' => 0,
            ]
        );

        // 2. Data Kelas
        $class10Ipa1 = SchoolClass::firstOrCreate(
            ['code' => 'X-IPA-1'],
            ['name' => '10 IPA 1', 'archived' => 0]
        );

        $class10Ipa2 = SchoolClass::firstOrCreate(
            ['code' => 'X-IPA-2'],
            ['name' => '10 IPA 2', 'archived' => 0]
        );

        $class11Ips1 = SchoolClass::firstOrCreate(
            ['code' => 'XI-IPS-1'],
            ['name' => '11 IPS 1', 'archived' => 0]
        );

        // 3. Data Mata Pelajaran
        $subjectBin = Subject::firstOrCreate(
            ['code' => 'BIN-10'],
            [
                'name' => 'Bahasa Indonesia',
                'description' => 'Pembelajaran literasi, teks akademik, dan keterampilan berbahasa.',
                'archived' => 0,
            ]
        );

        $subjectMtk = Subject::firstOrCreate(
            ['code' => 'MTK-10'],
            [
                'name' => 'Matematika Wajib',
                'description' => 'Aljabar, fungsi, statistika, dan pemecahan masalah matematis.',
                'archived' => 0,
            ]
        );

        $subjectInf = Subject::firstOrCreate(
            ['code' => 'INF-10'],
            [
                'name' => 'Informatika',
                'description' => 'Berpikir komputasional, algoritma, dan dasar pengembangan perangkat lunak.',
                'archived' => 0,
            ]
        );

        // 4. Data Guru
        $teacherRatna = Teacher::firstOrCreate(
            ['nip' => 'TCH-1001'],
            [
                'user_id' => $teacherUser->id,
                'subject_id' => $subjectBin->id,
                'name' => 'Dra. Ratna Kusuma, M.Pd.',
                'phone' => '081234567801',
                'archived' => 0,
            ]
        );

        $teacherBudi = Teacher::firstOrCreate(
            ['nip' => 'TCH-1002'],
            [
                'subject_id' => $subjectMtk->id,
                'name' => 'Budi Santoso, S.Pd.',
                'phone' => '081234567802',
                'archived' => 0,
            ]
        );

        // 5. Data Siswa
        Student::firstOrCreate(
            ['nis' => 'STD-202601'],
            [
                'user_id' => $studentUser->id,
                'class_id' => $class10Ipa1->id,
                'name' => 'Aisyah Dzakirah',
                'gender' => 'P',
                'birth_date' => '2009-04-18',
                'status' => StudentStatus::Aktif->value,
                'address' => 'Jl. Pendidikan No. 12, Gontor',
                'archived' => 0,
            ]
        );

        Student::firstOrCreate(
            ['nis' => 'STD-202602'],
            [
                'class_id' => $class10Ipa1->id,
                'name' => 'Nadia Putri Maharani',
                'gender' => 'P',
                'birth_date' => '2009-07-22',
                'status' => StudentStatus::Aktif->value,
                'address' => 'Jl. Melati No. 8',
                'archived' => 0,
            ]
        );

        Student::firstOrCreate(
            ['nis' => 'STD-202603'],
            [
                'class_id' => $class10Ipa2->id,
                'name' => 'Farhan Rizky Pratama',
                'gender' => 'L',
                'birth_date' => '2009-02-11',
                'status' => StudentStatus::Aktif->value,
                'address' => 'Jl. Merdeka No. 25',
                'archived' => 0,
            ]
        );

        Student::firstOrCreate(
            ['nis' => 'STD-202604'],
            [
                'class_id' => $class11Ips1->id,
                'name' => 'Siti Rahmawati',
                'gender' => 'P',
                'birth_date' => '2008-11-03',
                'status' => StudentStatus::Aktif->value,
                'address' => 'Jl. Diponegoro No. 19',
                'archived' => 0,
            ]
        );

        // 6. Data Pengumuman Dummy
        Announcement::firstOrCreate(
            ['title' => 'Selamat Datang di Portal Akademik Semester Genap'],
            [
                'user_id' => $adminUser->id,
                'content' => 'Seluruh siswa, guru, dan staf diharapkan mengecek jadwal pelajaran terbaru serta melengkapi data profil masing-masing.',
                'target_role' => 'all',
                'is_pinned' => true,
                'archived' => 0,
            ]
        );

        Announcement::firstOrCreate(
            ['title' => 'Rapat Koordinasi Kurikulum & Penilaian'],
            [
                'user_id' => $adminUser->id,
                'content' => 'Diinformasikan kepada seluruh guru pengampu mata pelajaran untuk mengikuti rapat koordinasi penyusunan rubrik penilaian.',
                'target_role' => 'teacher',
                'is_pinned' => false,
                'archived' => 0,
            ]
        );

        Announcement::firstOrCreate(
            ['title' => 'Pengumpulan Berkas Administrasi & Kartu Pelajar'],
            [
                'user_id' => $adminUser->id,
                'content' => 'Siswa dapat memantau status keaktifan akademik pada kartu pelajar digital di halaman Dashboard masing-masing.',
                'target_role' => 'student',
                'is_pinned' => false,
                'archived' => 0,
            ]
        );

        // 7. Data Jadwal Pelajaran Dummy
        Schedule::firstOrCreate(
            [
                'class_id' => $class10Ipa1->id,
                'day_of_week' => 'Senin',
                'start_time' => '07:30:00',
            ],
            [
                'subject_id' => $subjectBin->id,
                'teacher_id' => $teacherRatna->id,
                'end_time' => '09:00:00',
                'room' => 'R.101',
                'archived' => 0,
            ]
        );

        Schedule::firstOrCreate(
            [
                'class_id' => $class10Ipa2->id,
                'day_of_week' => 'Selasa',
                'start_time' => '09:15:00',
            ],
            [
                'subject_id' => $subjectMtk->id,
                'teacher_id' => $teacherBudi->id,
                'end_time' => '10:45:00',
                'room' => 'R.102',
                'archived' => 0,
            ]
        );
    }
}
