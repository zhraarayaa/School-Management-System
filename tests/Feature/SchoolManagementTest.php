<?php

namespace Tests\Feature;

use App\Enums\StudentStatus;
use App\Enums\UserRole;
use App\Helpers\ImageUploadHelper;
use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SchoolManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_login_with_valid_credentials_per_role(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin_test',
            'password' => 'password123',
            'role' => UserRole::Admin->value,
        ]);

        $teacher = User::factory()->create([
            'username' => 'teacher_test',
            'password' => 'password123',
            'role' => UserRole::Teacher->value,
        ]);

        $student = User::factory()->create([
            'username' => 'student_test',
            'password' => 'password123',
            'role' => UserRole::Student->value,
        ]);

        foreach ([$admin, $teacher, $student] as $account) {
            $response = $this->post('/login', [
                'username' => $account->username,
                'password' => 'password123',
            ]);

            $response->assertRedirect(route('dashboard'));
            $this->assertAuthenticatedAs($account);

            $this->post('/logout');
            $this->assertGuest();
        }
    }

    public function test_authenticated_dashboard_has_persistent_theme_toggle(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('id="themeToggle"', false)
            ->assertSee("localStorage.setItem('gamelab-theme'", false);
    }

    public function test_login_fails_with_invalid_password(): void
    {
        User::factory()->create([
            'username' => 'admin_test',
            'password' => 'password123',
            'role' => UserRole::Admin->value,
        ]);

        $response = $this->from('/login')->post('/login', [
            'username' => 'admin_test',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_admin_can_perform_crud_on_students_and_view_detail_pages(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $class = SchoolClass::create(['code' => 'X-IPA-1', 'name' => '10 IPA 1']);
        $subject = Subject::create(['code' => 'MTK-10', 'name' => 'Matematika']);
        $teacher = Teacher::create([
            'nip' => 'TCH-901',
            'name' => 'Budi Santoso, S.Pd.',
            'subject_id' => $subject->id,
        ]);

        // 1. Create Student
        $this->actingAs($admin)
            ->post(route('students.store'), [
                'nis' => 'STD-901',
                'name' => 'Siswa Uji Coba',
                'class_id' => $class->id,
                'gender' => 'P',
                'birth_date' => '2008-05-10',
                'status' => StudentStatus::Aktif->value,
                'address' => 'Jl. Mawar No. 1',
            ])
            ->assertRedirect(route('students.index'));

        $student = Student::where('nis', 'STD-901')->firstOrFail();

        // 2. Read & Show Detail Pages (Student, Teacher, Class)
        $this->actingAs($admin)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Siswa Uji Coba')
            ->assertSee('Export PDF')
            ->assertSee('data-action="'.route('students.update', $student->id).'"', false)
            ->assertSee('show.bs.modal', false)
            ->assertSee('form.action = button.dataset.action', false);
        $this->actingAs($admin)->get(route('students.show', $student->id))->assertOk()->assertSee('Siswa Uji Coba');
        $this->actingAs($admin)->get(route('teachers.show', $teacher->id))->assertOk()->assertSee('Budi Santoso, S.Pd.');
        $this->actingAs($admin)->get(route('classes.show', $class->id))->assertOk()->assertSee('10 IPA 1');

        // 3. Update
        $this->actingAs($admin)
            ->put(route('students.update', $student->id), [
                'nis' => 'STD-901',
                'name' => 'Siswa Uji Coba Revisi',
                'class_id' => $class->id,
                'gender' => 'P',
                'birth_date' => '2008-05-10',
                'status' => StudentStatus::Lulus->value,
                'address' => 'Jl. Melati No. 2',
            ])
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('tbl_students', [
            'id' => $student->id,
            'name' => 'Siswa Uji Coba Revisi',
            'status' => StudentStatus::Lulus->value,
        ]);

        // 4. Soft Delete (Archive)
        $this->actingAs($admin)
            ->delete(route('students.destroy', $student->id))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('tbl_students', [
            'id' => $student->id,
            'archived' => 1,
        ]);
    }

    public function test_non_admin_roles_are_forbidden_from_admin_actions(): void
    {
        $teacher = User::factory()->create(['role' => UserRole::Teacher->value]);
        $studentUser = User::factory()->create(['role' => UserRole::Student->value]);
        $class = SchoolClass::create(['code' => 'XI-IPS-1', 'name' => '11 IPS 1']);

        foreach ([$teacher, $studentUser] as $nonAdmin) {
            $this->actingAs($nonAdmin)
                ->get(route('students.index'))
                ->assertOk()
                ->assertDontSee('Export PDF');

            $this->actingAs($nonAdmin)
                ->post(route('students.store'), [
                    'nis' => 'STD-999',
                    'name' => 'Illegal Insert',
                    'class_id' => $class->id,
                    'gender' => 'L',
                    'status' => StudentStatus::Aktif->value,
                ])
                ->assertForbidden();

            $this->actingAs($nonAdmin)->get(route('users.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('archives.index'))->assertForbidden();

            foreach ([
                'students.export.pdf.preview',
                'students.export.pdf.stream',
                'students.export.pdf',
            ] as $routeName) {
                $this->actingAs($nonAdmin)->get(route($routeName))->assertForbidden();
            }
        }
    }

    public function test_student_and_teacher_data_is_limited_to_their_academic_scope(): void
    {
        $studentUser = User::factory()->create(['role' => UserRole::Student->value]);
        $classmateUser = User::factory()->create(['role' => UserRole::Student->value]);
        $teacherUser = User::factory()->create(['role' => UserRole::Teacher->value]);
        $otherTeacherUser = User::factory()->create(['role' => UserRole::Teacher->value]);
        $class = SchoolClass::create(['code' => 'SCOPE-1', 'name' => 'Kelas Scope 1']);
        $otherClass = SchoolClass::create(['code' => 'SCOPE-2', 'name' => 'Kelas Scope 2']);
        $subject = Subject::create(['code' => 'SCOPE-MTK', 'name' => 'Matematika Scope']);
        $otherSubject = Subject::create(['code' => 'SCOPE-BIO', 'name' => 'Biologi Scope']);
        $teacher = Teacher::create([
            'user_id' => $teacherUser->id,
            'subject_id' => $subject->id,
            'nip' => 'SCOPE-T1',
            'name' => 'Guru Scope Satu',
        ]);
        $otherTeacher = Teacher::create([
            'user_id' => $otherTeacherUser->id,
            'subject_id' => $otherSubject->id,
            'nip' => 'SCOPE-T2',
            'name' => 'Guru Scope Dua',
        ]);
        $student = Student::create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'nis' => 'SCOPE-S1',
            'name' => 'Siswa Scope Sendiri',
            'gender' => 'P',
            'status' => StudentStatus::Aktif->value,
        ]);
        $classmate = Student::create([
            'user_id' => $classmateUser->id,
            'class_id' => $class->id,
            'nis' => 'SCOPE-S2',
            'name' => 'Siswa Scope Sekelas',
            'gender' => 'L',
            'status' => StudentStatus::Aktif->value,
        ]);
        $otherStudent = Student::create([
            'class_id' => $otherClass->id,
            'nis' => 'SCOPE-S3',
            'name' => 'Siswa Scope Lain',
            'gender' => 'L',
            'status' => StudentStatus::Aktif->value,
        ]);

        Schedule::create([
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'day_of_week' => 'Senin',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);
        Schedule::create([
            'class_id' => $otherClass->id,
            'subject_id' => $otherSubject->id,
            'teacher_id' => $otherTeacher->id,
            'day_of_week' => 'Senin',
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);
        AcademicYear::create([
            'name' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $this->actingAs($studentUser)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Siswa Scope Sendiri')
            ->assertDontSee('Siswa Scope Sekelas')
            ->assertDontSee('Siswa Scope Lain');
        $this->actingAs($studentUser)->get(route('students.show', $student))->assertOk();
        $this->actingAs($studentUser)->get(route('students.show', $classmate))->assertForbidden();
        $this->actingAs($studentUser)
            ->get(route('classes.show', $class))
            ->assertOk()
            ->assertSee('Siswa Scope Sendiri')
            ->assertDontSee('Siswa Scope Sekelas');
        $this->actingAs($studentUser)
            ->get(route('subjects.index'))
            ->assertOk()
            ->assertSee('Matematika Scope')
            ->assertDontSee('Biologi Scope');
        $this->actingAs($studentUser)->get(route('subjects.show', $otherSubject))->assertForbidden();
        $this->actingAs($studentUser)
            ->get(route('schedules.index', ['all' => 1]))
            ->assertOk()
            ->assertSee('Matematika Scope')
            ->assertDontSee('Biologi Scope');
        $this->actingAs($studentUser)
            ->get(route('schedules.index', ['class_id' => $otherClass->id]))
            ->assertForbidden();

        $this->actingAs($teacherUser)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Siswa Scope Sendiri')
            ->assertSee('Siswa Scope Sekelas')
            ->assertDontSee('Siswa Scope Lain');
        $this->actingAs($teacherUser)->get(route('students.show', $student))->assertOk();
        $this->actingAs($teacherUser)->get(route('students.show', $otherStudent))->assertForbidden();
        $this->actingAs($teacherUser)
            ->get(route('subjects.index'))
            ->assertOk()
            ->assertSee('Matematika Scope')
            ->assertDontSee('Biologi Scope');
        $this->actingAs($teacherUser)
            ->get(route('schedules.index', ['all' => 1]))
            ->assertOk()
            ->assertSee('Matematika Scope')
            ->assertDontSee('Biologi Scope');
        $this->actingAs($teacherUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Siswa Scope Lain');
        $this->actingAs($teacherUser)
            ->get(route('grades.index', ['class_id' => $otherClass->id, 'subject_id' => $otherSubject->id]))
            ->assertOk()
            ->assertSee('Siswa Scope Lain');
        $this->actingAs($teacherUser)
            ->get(route('attendances.index', ['class_id' => $otherClass->id]))
            ->assertOk()
            ->assertSee('Siswa Scope Lain');
        $this->actingAs($teacherUser)
            ->post(route('grades.store'), [
                'school_class_id' => $class->id,
                'subject_id' => $otherSubject->id,
                'grades' => [$student->id => ['assignment_score' => 90]],
            ])
            ->assertRedirect();
        $this->actingAs($teacherUser)
            ->post(route('attendances.store'), [
                'school_class_id' => $otherClass->id,
                'date' => '2026-09-01',
                'attendances' => [$otherStudent->id => ['status' => 'Hadir']],
            ])
            ->assertRedirect();
    }

    public function test_teacher_report_contains_only_grades_for_assigned_subjects(): void
    {
        $teacherUser = User::factory()->create(['role' => UserRole::Teacher->value]);
        $class = SchoolClass::create(['code' => 'REPORT-SCOPE', 'name' => 'Kelas Rapor Scope']);
        $assignedSubject = Subject::create(['code' => 'REPORT-MTK', 'name' => 'Matematika Rapor']);
        $unassignedSubject = Subject::create(['code' => 'REPORT-BIO', 'name' => 'Biologi Rapor']);
        $teacher = Teacher::create([
            'user_id' => $teacherUser->id,
            'subject_id' => $assignedSubject->id,
            'nip' => 'REPORT-T1',
            'name' => 'Guru Rapor Scope',
        ]);
        $student = Student::create([
            'class_id' => $class->id,
            'nis' => 'REPORT-S1',
            'name' => 'Siswa Rapor Scope',
            'gender' => 'P',
            'status' => StudentStatus::Aktif->value,
        ]);
        $academicYear = AcademicYear::create([
            'name' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);
        Schedule::create([
            'class_id' => $class->id,
            'subject_id' => $assignedSubject->id,
            'teacher_id' => $teacher->id,
            'day_of_week' => 'Senin',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);

        foreach ([$assignedSubject, $unassignedSubject] as $subject) {
            Grade::create([
                'academic_year_id' => $academicYear->id,
                'student_id' => $student->id,
                'subject_id' => $subject->id,
                'assignment_score' => 80,
                'midterm_score' => 85,
                'final_score' => 90,
                'average_score' => 85,
            ]);
        }

        $pdf = \Mockery::mock(\Barryvdh\DomPDF\PDF::class);
        $pdf->shouldReceive('download')->once()->andReturn(response('generated'));
        Pdf::shouldReceive('loadView')
            ->once()
            ->withArgs(function (string $view, array $data) use ($assignedSubject): bool {
                return $view === 'grades.report-pdf'
                    && $data['grades']->pluck('subject_id')->all() === [$assignedSubject->id];
            })
            ->andReturn($pdf);

        $this->actingAs($teacherUser)
            ->get(route('grades.report.pdf', $student))
            ->assertOk()
            ->assertSeeText('generated');
    }

    public function test_teacher_can_input_grades_and_attendance_without_class_assignments(): void
    {
        $teacherUser = User::factory()->create(['role' => UserRole::Teacher->value]);
        $class = SchoolClass::create(['code' => 'INPUT-1', 'name' => 'Kelas Input Guru']);
        $subject = Subject::create(['code' => 'INPUT-MTK', 'name' => 'Matematika Input Guru']);
        $teacher = Teacher::create([
            'user_id' => $teacherUser->id,
            'subject_id' => $subject->id,
            'nip' => 'INPUT-T1',
            'name' => 'Guru Input',
        ]);
        $student = Student::create([
            'class_id' => $class->id,
            'nis' => 'INPUT-S1',
            'name' => 'Siswa Input Guru',
            'gender' => 'P',
            'status' => StudentStatus::Aktif->value,
        ]);
        AcademicYear::create([
            'name' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $this->actingAs($teacherUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Siswa Input Guru')
            ->assertSee('Input Nilai')
            ->assertSee('Catat Absensi');
        $this->actingAs($teacherUser)
            ->get(route('grades.index', ['class_id' => $class->id, 'subject_id' => $subject->id]))
            ->assertOk()
            ->assertSee('Siswa Input Guru');
        $this->actingAs($teacherUser)
            ->post(route('grades.store'), [
                'school_class_id' => $class->id,
                'subject_id' => $subject->id,
                'grades' => [$student->id => ['assignment_score' => 80]],
            ])
            ->assertRedirect();
        $this->actingAs($teacherUser)
            ->post(route('attendances.store'), [
                'school_class_id' => $class->id,
                'date' => '2026-09-01',
                'attendances' => [$student->id => ['status' => 'Hadir']],
            ])
            ->assertRedirect();
        $this->assertDatabaseHas('grades', ['student_id' => $student->id, 'subject_id' => $subject->id]);
        $this->assertDatabaseHas('attendances', ['student_id' => $student->id, 'status' => 'Hadir']);
    }

    public function test_unlinked_student_dashboard_explains_why_academic_data_is_missing(): void
    {
        $studentUser = User::factory()->create(['role' => UserRole::Student->value]);

        $this->actingAs($studentUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Profil siswa belum terhubung ke akun ini')
            ->assertSee('Minta admin mengaitkan akun login', false)
            ->assertSee('Belum terhubung');

        $class = SchoolClass::create(['code' => 'LINK-STUDENT', 'name' => 'Kelas Siswa Terhubung']);
        Student::create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'nis' => 'LINK-STUDENT-1',
            'name' => 'Profil Siswa Terhubung',
            'gender' => 'P',
            'status' => StudentStatus::Aktif->value,
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Profil Siswa Terhubung')
            ->assertSee('Kelas Siswa Terhubung')
            ->assertDontSee('Profil siswa belum terhubung ke akun ini');
    }

    public function test_announcements_respect_target_role_visibility(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $teacher = User::factory()->create(['role' => UserRole::Teacher->value]);
        $student = User::factory()->create(['role' => UserRole::Student->value]);

        Announcement::create([
            'user_id' => $admin->id,
            'title' => 'Info Rapat Dewan Guru',
            'content' => 'Khusus bapak ibu guru.',
            'target_role' => 'teacher',
            'is_pinned' => true,
        ]);

        Announcement::create([
            'user_id' => $admin->id,
            'title' => 'Info Libur Sekolah',
            'content' => 'Berlaku untuk seluruh warga sekolah.',
            'target_role' => 'all',
            'is_pinned' => false,
        ]);

        $this->actingAs($teacher)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Info Rapat Dewan Guru')
            ->assertSee('Info Libur Sekolah');

        $this->actingAs($student)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertDontSee('Info Rapat Dewan Guru')
            ->assertSee('Info Libur Sekolah');
    }

    public function test_schedule_prevents_class_and_teacher_time_conflicts(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $class1 = SchoolClass::create(['code' => 'X-IPA-1', 'name' => '10 IPA 1']);
        $class2 = SchoolClass::create(['code' => 'X-IPA-2', 'name' => '10 IPA 2']);
        $subject1 = Subject::create(['code' => 'BIN-10', 'name' => 'Bahasa Indonesia']);
        $subject2 = Subject::create(['code' => 'MTK-10', 'name' => 'Matematika']);
        $teacher1 = Teacher::create(['nip' => 'TCH-01', 'name' => 'Guru Satu', 'subject_id' => $subject1->id]);
        $teacher2 = Teacher::create(['nip' => 'TCH-02', 'name' => 'Guru Dua', 'subject_id' => $subject2->id]);

        // Jadwal pertama valid
        $this->actingAs($admin)
            ->post(route('schedules.store'), [
                'class_id' => $class1->id,
                'subject_id' => $subject1->id,
                'teacher_id' => $teacher1->id,
                'day_of_week' => 'Senin',
                'start_time' => '07:30',
                'end_time' => '09:00',
                'room' => 'R.101',
            ])
            ->assertRedirect(route('schedules.index'));

        // Bentrok kelas yang sama di jam beririsan
        $this->actingAs($admin)
            ->post(route('schedules.store'), [
                'class_id' => $class1->id,
                'subject_id' => $subject2->id,
                'teacher_id' => $teacher2->id,
                'day_of_week' => 'Senin',
                'start_time' => '08:00',
                'end_time' => '09:30',
            ])
            ->assertSessionHasErrors('conflict');

        // Bentrok guru yang sama mengajar di kelas berbeda di jam beririsan
        $this->actingAs($admin)
            ->post(route('schedules.store'), [
                'class_id' => $class2->id,
                'subject_id' => $subject1->id,
                'teacher_id' => $teacher1->id,
                'day_of_week' => 'Senin',
                'start_time' => '08:15',
                'end_time' => '09:15',
            ])
            ->assertSessionHasErrors('conflict');

        $this->assertEquals(1, Schedule::count());
    }

    public function test_grade_and_attendance_class_filters_use_the_students_class_column(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $class = SchoolClass::create(['code' => 'X-IPA-3', 'name' => '10 IPA 3']);
        $subject = Subject::create(['code' => 'FIS-10', 'name' => 'Fisika']);
        $student = Student::create([
            'nis' => 'STD-903',
            'name' => 'Siswa Kelas Tiga',
            'class_id' => $class->id,
            'gender' => 'L',
            'status' => StudentStatus::Aktif->value,
        ]);
        AcademicYear::create([
            'name' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('grades.index', ['class_id' => $class->id, 'subject_id' => $subject->id]))
            ->assertOk()
            ->assertSee('Siswa Kelas Tiga');

        $this->actingAs($admin)
            ->get(route('attendances.index', ['class_id' => $class->id, 'date' => '2026-09-01']))
            ->assertOk()
            ->assertSee('Siswa Kelas Tiga');
    }

    public function test_saved_grades_remain_visible_on_filtered_and_default_admin_pages(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $class = SchoolClass::create(['code' => 'X-IPA-7', 'name' => '10 IPA 7']);
        $subject = Subject::create(['code' => 'KIM-10', 'name' => 'Kimia']);
        $student = Student::create([
            'nis' => 'STD-909',
            'name' => 'Siswa Nilai Tersimpan',
            'class_id' => $class->id,
            'gender' => 'P',
            'status' => StudentStatus::Aktif->value,
        ]);
        AcademicYear::create([
            'name' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('grades.store'), [
                'school_class_id' => $class->id,
                'subject_id' => $subject->id,
                'grades' => [
                    $student->id => [
                        'assignment_score' => 80,
                        'midterm_score' => 85,
                        'final_score' => 90,
                        'notes' => 'Bagus',
                    ],
                ],
            ])
            ->assertRedirect(route('grades.index', ['class_id' => $class->id, 'subject_id' => $subject->id]));

        $this->actingAs($admin)
            ->get(route('grades.index', ['class_id' => $class->id, 'subject_id' => $subject->id]))
            ->assertOk()
            ->assertSee('Siswa Nilai Tersimpan')
            ->assertSee('85.00');

        $this->actingAs($admin)
            ->get(route('grades.index'))
            ->assertOk()
            ->assertSee('Siswa Nilai Tersimpan')
            ->assertSee('Kimia');
    }

    public function test_saved_attendance_remains_visible_after_submission_and_without_filters(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $class = SchoolClass::create(['code' => 'X-IPA-8', 'name' => '10 IPA 8']);
        $student = Student::create([
            'nis' => 'STD-910',
            'name' => 'Siswa Absensi Tersimpan',
            'class_id' => $class->id,
            'gender' => 'L',
            'status' => StudentStatus::Aktif->value,
        ]);
        AcademicYear::create([
            'name' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('attendances.store'), [
                'school_class_id' => $class->id,
                'date' => '2026-12-10',
                'attendances' => [
                    $student->id => ['status' => 'Sakit', 'notes' => 'Demam'],
                ],
            ])
            ->assertRedirect(route('attendances.index', ['class_id' => $class->id, 'date' => '2026-12-10']));

        $this->actingAs($admin)
            ->get(route('attendances.index', ['class_id' => $class->id, 'date' => '2026-12-10']))
            ->assertOk()
            ->assertSee('Siswa Absensi Tersimpan')
            ->assertSee('Riwayat Absensi Tersimpan')
            ->assertSee('Demam');

        $this->actingAs($admin)
            ->get(route('attendances.index'))
            ->assertOk()
            ->assertSee('Siswa Absensi Tersimpan')
            ->assertSee('Sakit');
    }

    public function test_admin_can_switch_the_single_active_academic_year(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $firstYear = AcademicYear::create([
            'name' => '2025/2026',
            'semester' => 'Genap',
            'is_active' => true,
        ]);
        $secondYear = AcademicYear::create([
            'name' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->patch(route('academic-years.activate', $secondYear))
            ->assertRedirect(route('academic-years.index'));

        $this->assertDatabaseHas('academic_years', ['id' => $firstYear->id, 'is_active' => false]);
        $this->assertDatabaseHas('academic_years', ['id' => $secondYear->id, 'is_active' => true]);
        $this->assertSame($secondYear->id, AcademicYear::activeId());
    }

    public function test_attendance_admin_page_summarizes_saved_statuses_for_selected_class_and_date(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $class = SchoolClass::create(['code' => 'X-IPA-6', 'name' => '10 IPA 6']);
        $year = AcademicYear::create([
            'name' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);
        $students = collect(['STD-906', 'STD-907', 'STD-908'])->map(function (string $nis) use ($class) {
            return Student::create([
                'nis' => $nis,
                'name' => 'Siswa '.$nis,
                'class_id' => $class->id,
                'gender' => 'L',
                'status' => StudentStatus::Aktif->value,
            ]);
        });

        Attendance::create([
            'academic_year_id' => $year->id,
            'school_class_id' => $class->id,
            'student_id' => $students[0]->id,
            'date' => '2026-12-09',
            'status' => 'Hadir',
        ]);
        Attendance::create([
            'academic_year_id' => $year->id,
            'school_class_id' => $class->id,
            'student_id' => $students[1]->id,
            'date' => '2026-12-09',
            'status' => 'Sakit',
        ]);

        $this->actingAs($admin)
            ->get(route('attendances.index', ['class_id' => $class->id, 'date' => '2026-12-09']))
            ->assertOk()
            ->assertViewHas('attendanceSummary', [
                'Hadir' => 1,
                'Sakit' => 1,
                'Izin' => 0,
                'Alpa' => 0,
            ])
            ->assertSee('Belum Diisi');
    }

    public function test_replacing_a_profile_image_removes_the_previous_public_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('users/old-photo.png', 'old');

        $newPath = ImageUploadHelper::save(
            UploadedFile::fake()->create('new-photo.png', 10, 'image/png'),
            'users',
            'storage/users/old-photo.png'
        );

        $this->assertFalse(Storage::disk('public')->exists('users/old-photo.png'));
        $this->assertNotNull($newPath);
        $this->assertTrue(Storage::disk('public')->exists(substr($newPath, strlen('storage/'))));
    }

    public function test_password_reset_broker_updates_the_password_once(): void
    {
        $user = User::factory()->create(['email' => 'reset@example.test']);
        Notification::fake();
        config()->set('mail.default', 'log');

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Email masih memakai mode log');

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status', __('passwords.sent'));

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token): bool {
            $token = $notification->token;

            return true;
        });

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }

    public function test_student_card_pdf_renders_a_cast_status_enum(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $class = SchoolClass::create(['code' => 'X-IPA-5', 'name' => '10 IPA 5']);
        $student = Student::create([
            'nis' => 'STD-905',
            'name' => 'Siswa Kartu',
            'class_id' => $class->id,
            'gender' => 'L',
            'status' => StudentStatus::Aktif->value,
        ]);

        $this->actingAs($admin)
            ->get(route('students.card.pdf', $student))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($admin)
            ->get(route('grades.report.pdf', $student))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $pdfPreview = $this->actingAs($admin)->get(route('students.export.pdf.preview'));
        $pdfPreview->assertOk()
            ->assertSee('Pratinjau Laporan Data Siswa')
            ->assertSee('Unduh PDF')
            ->assertDontSee('CSV')
            ->assertSee(route('students.export.pdf.stream'), false);

        $pdfStream = $this->actingAs($admin)->get(route('students.export.pdf.stream'));
        $pdfStream->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('inline', $pdfStream->headers->get('content-disposition'));
    }

    public function test_student_card_opens_as_an_image_preview_with_optional_jpg_download(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $class = SchoolClass::create(['code' => 'X-IPA-9', 'name' => '10 IPA 9']);
        $student = Student::create([
            'nis' => 'STD-911',
            'name' => 'Siswa Kartu Preview',
            'class_id' => $class->id,
            'gender' => 'P',
            'status' => StudentStatus::Aktif->value,
        ]);

        $this->actingAs($admin)
            ->get(route('students.card.preview', $student))
            ->assertOk()
            ->assertSee('KARTU PELAJAR')
            ->assertSee('GAMELAB SCHOOL')
            ->assertSee('data:image/png;base64,', false)
            ->assertSee('Siswa Kartu Preview')
            ->assertSee('Unduh JPG')
            ->assertSee('canvas.toBlob', false);
    }

    public function test_student_can_preview_only_their_own_card(): void
    {
        $studentUser = User::factory()->create(['role' => UserRole::Student->value]);
        $otherStudentUser = User::factory()->create(['role' => UserRole::Student->value]);
        $class = SchoolClass::create(['code' => 'X-IPA-10', 'name' => '10 IPA 10']);
        $ownStudent = Student::create([
            'user_id' => $studentUser->id,
            'nis' => 'STD-912',
            'name' => 'Pemilik Kartu',
            'class_id' => $class->id,
            'gender' => 'L',
            'status' => StudentStatus::Aktif->value,
        ]);
        $otherStudent = Student::create([
            'user_id' => $otherStudentUser->id,
            'nis' => 'STD-913',
            'name' => 'Siswa Lain',
            'class_id' => $class->id,
            'gender' => 'P',
            'status' => StudentStatus::Aktif->value,
        ]);

        $this->actingAs($studentUser)
            ->get(route('students.card.preview', $ownStudent))
            ->assertOk()
            ->assertSee('Pemilik Kartu');

        $this->actingAs($studentUser)
            ->get(route('students.card.preview', $otherStudent))
            ->assertForbidden();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('login'))
                ->post(route('login.post'), [
                    'username' => 'limited_user',
                    'password' => 'wrong-password',
                ])
                ->assertRedirect(route('login'));
        }

        $this->assertTrue(RateLimiter::tooManyAttempts('limited_user|127.0.0.1', 5));

        $this->from(route('login'))
            ->followingRedirects()
            ->post(route('login.post'), [
                'username' => 'limited_user',
                'password' => 'wrong-password',
            ])
            ->assertSee('Terlalu banyak percobaan login');
    }

    public function test_admin_list_pages_render_with_server_side_paginators(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);

        foreach ([
            'users.index',
            'classes.index',
            'teachers.index',
            'subjects.index',
            'announcements.index',
            'schedules.index',
            'academic-years.index',
            'archives.index',
            'activity-logs.index',
        ] as $routeName) {
            $this->actingAs($admin)->get(route($routeName))->assertOk();
        }
    }
}
