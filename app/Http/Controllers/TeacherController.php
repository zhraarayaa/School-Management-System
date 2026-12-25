<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Helpers\ImageUploadHelper;
use App\Models\ActivityLog;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Support\AcademicScope;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Teacher::with(['subject', 'user'])->latest();
        $classIds = AcademicScope::classIdsFor($user);

        if ($user->role === UserRole::Teacher->value) {
            $query->where('user_id', $user->id);
        } elseif ($user->role === UserRole::Student->value) {
            $student = AcademicScope::studentFor($user);
            $teacherIds = $student
                ? Schedule::where('class_id', $student->class_id)->distinct()->pluck('teacher_id')
                : collect();
            $query->whereIn('id', $teacherIds);
        } elseif ($classIds !== null) {
            $query->whereRaw('1 = 0');
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        $teachers = $query->paginate(15)->withQueryString();

        $subjectIds = AcademicScope::subjectIdsFor($user);
        $subjects = Subject::query()
            ->when($subjectIds !== null, fn ($query) => $query->whereIn('id', $subjectIds))
            ->orderBy('name')
            ->get();

        $teacherUsers = $user->role === UserRole::Admin->value
            ? User::where('role', UserRole::Teacher->value)->orderBy('name')->get()
            : collect();

        return view('teachers.index', compact('teachers', 'subjects', 'teacherUsers'));
    }

    public function show(Teacher $teacher)
    {
        abort_unless(AcademicScope::canViewTeacher(auth()->user(), $teacher), 403);

        $teacher->load(['subject', 'user']);

        return view('teachers.show', compact('teacher'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => ['required', 'string', 'max:30', 'unique:tbl_teachers,nip'],
            'name' => ['required', 'string', 'max:150'],
            'subject_id' => ['required', 'exists:tbl_subjects,id'],
            'user_id' => ['nullable', 'exists:tbl_users,id'],
            'phone' => ['nullable', 'string', 'max:25'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $imgUrl = ImageUploadHelper::save($request->file('photo'), 'teachers');

        $teacher = Teacher::create([
            'nip' => $validated['nip'],
            'name' => $validated['name'],
            'subject_id' => $validated['subject_id'],
            'user_id' => $validated['user_id'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'img_url' => $imgUrl,
        ]);

        ActivityLog::record('create', "Menambahkan guru: {$teacher->name}", Teacher::class, $teacher->id);

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'nip' => ['required', 'string', 'max:30', 'unique:tbl_teachers,nip,'.$teacher->id],
            'name' => ['required', 'string', 'max:150'],
            'subject_id' => ['required', 'exists:tbl_subjects,id'],
            'user_id' => ['nullable', 'exists:tbl_users,id'],
            'phone' => ['nullable', 'string', 'max:25'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $teacher->update([
            'nip' => $validated['nip'],
            'name' => $validated['name'],
            'subject_id' => $validated['subject_id'],
            'user_id' => $validated['user_id'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'img_url' => ImageUploadHelper::save($request->file('photo'), 'teachers', $teacher->img_url),
        ]);

        ActivityLog::record('update', "Memperbarui guru: {$teacher->name}", Teacher::class, $teacher->id);

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->update(['archived' => 1]);
        ActivityLog::record('archive', "Mengarsipkan guru: {$teacher->name}", Teacher::class, $teacher->id);

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil dihapus.');
    }
}
