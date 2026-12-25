<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploadHelper;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;

class ArchiveController extends Controller
{
    public function index()
    {
        $users = User::onlyArchived()->latest()->paginate(10, ['*'], 'users_page')->withQueryString();
        $students = Student::onlyArchived()->with('schoolClass')->latest()->paginate(10, ['*'], 'students_page')->withQueryString();
        $teachers = Teacher::onlyArchived()->with('subject')->latest()->paginate(10, ['*'], 'teachers_page')->withQueryString();
        $classes = SchoolClass::onlyArchived()->latest()->paginate(10, ['*'], 'classes_page')->withQueryString();
        $subjects = Subject::onlyArchived()->latest()->paginate(10, ['*'], 'subjects_page')->withQueryString();
        $announcements = Announcement::onlyArchived()->with('author')->latest()->paginate(10, ['*'], 'announcements_page')->withQueryString();
        $schedules = Schedule::onlyArchived()->with(['schoolClass', 'subject', 'teacher'])->latest()->paginate(10, ['*'], 'schedules_page')->withQueryString();

        return view('archives.index', compact(
            'users',
            'students',
            'teachers',
            'classes',
            'subjects',
            'announcements',
            'schedules'
        ));
    }

    public function restore(string $entity, int $id)
    {
        $model = $this->findArchivedModel($entity, $id);
        $model->update(['archived' => 0]);

        ActivityLog::record('restore', "Memulihkan data arsip: {$entity} #{$id}", $model::class, $id);

        return back()->with('success', 'Data berhasil dipulihkan dari arsip.');
    }

    public function forceDestroy(string $entity, int $id)
    {
        $model = $this->findArchivedModel($entity, $id);

        if (in_array($entity, ['users', 'students', 'teachers']) && ! empty($model->img_url)) {
            ImageUploadHelper::delete($model->img_url);
        }

        $model->delete();

        ActivityLog::record('force_delete', "Menghapus permanen data arsip: {$entity} #{$id}", $model::class, $id);

        return back()->with('success', 'Data berhasil dihapus secara permanen.');
    }

    protected function findArchivedModel(string $entity, int $id)
    {
        $map = [
            'users' => User::class,
            'students' => Student::class,
            'teachers' => Teacher::class,
            'classes' => SchoolClass::class,
            'subjects' => Subject::class,
            'announcements' => Announcement::class,
            'schedules' => Schedule::class,
        ];

        abort_unless(isset($map[$entity]), 404);

        return $map[$entity]::onlyArchived()->findOrFail($id);
    }
}
