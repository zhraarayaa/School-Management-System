<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    public function index()
    {
        // Menggunakan LEFT JOIN sesuai standar Gamelab
        $teachers = DB::table('tbl_teachers')
            ->leftJoin('tbl_subjects', 'tbl_teachers.subject_id', '=', 'tbl_subjects.id')
            ->leftJoin('tbl_users', 'tbl_teachers.user_id', '=', 'tbl_users.id')
            ->select(
                'tbl_teachers.*',
                'tbl_subjects.name as subject_name',
                'tbl_subjects.code as subject_code',
                'tbl_users.username as account_username'
            )
            ->where('tbl_teachers.archived', 0)
            ->orderByDesc('tbl_teachers.created_at')
            ->get();

        $subjects = Subject::where('archived', 0)->orderBy('name')->get();
        $teacherUsers = User::where('archived', 0)->where('role', 'teacher')->orderBy('name')->get();

        return view('teachers.index', compact('teachers', 'subjects', 'teacherUsers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip'        => 'required|string|max:30|unique:tbl_teachers,nip',
            'name'       => 'required|string|max:150',
            'subject_id' => 'required|exists:tbl_subjects,id',
            'user_id'    => 'nullable|exists:tbl_users,id',
            'phone'      => 'nullable|string|max:25',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imgUrl = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = date('YmdHis') . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/teachers'), $filename);
            $imgUrl = 'uploads/teachers/' . $filename;
        }

        Teacher::create([
            'nip'        => $validated['nip'],
            'name'       => $validated['name'],
            'subject_id' => $validated['subject_id'],
            'user_id'    => $validated['user_id'] ?? null,
            'phone'      => $validated['phone'] ?? null,
            'img_url'    => $imgUrl,
        ]);

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'nip'        => 'required|string|max:30|unique:tbl_teachers,nip,' . $teacher->id,
            'name'       => 'required|string|max:150',
            'subject_id' => 'required|exists:tbl_subjects,id',
            'user_id'    => 'nullable|exists:tbl_users,id',
            'phone'      => 'nullable|string|max:25',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'nip'        => $validated['nip'],
            'name'       => $validated['name'],
            'subject_id' => $validated['subject_id'],
            'user_id'    => $validated['user_id'] ?? null,
            'phone'      => $validated['phone'] ?? null,
        ];

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = date('YmdHis') . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/teachers'), $filename);
            $data['img_url'] = 'uploads/teachers/' . $filename;
        }

        $teacher->update($data);

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->update(['archived' => 1]);
        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil dihapus.');
    }
}