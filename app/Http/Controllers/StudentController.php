<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends Controller
{
    public function index()
    {
        
        $students = DB::table('tbl_students')
            ->leftJoin('tbl_classes', 'tbl_students.class_id', '=', 'tbl_classes.id')
            ->leftJoin('tbl_users', 'tbl_students.user_id', '=', 'tbl_users.id')
            ->select(
                'tbl_students.*',
                'tbl_classes.name as class_name',
                'tbl_classes.code as class_code',
                'tbl_users.username as account_username'
            )
            ->where('tbl_students.archived', 0)
            ->orderByDesc('tbl_students.created_at')
            ->get();

        $classes = SchoolClass::where('archived', 0)->orderBy('name')->get();$studentUsers = User::where('archived', 0)->where('role', 'student')->orderBy('name')->get();

        return view('students.index', compact('students', 'classes', 'studentUsers'));
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'nis'        => 'required|string|max:30|unique:tbl_students,nis',
            'name'       => 'required|string|max:150',
            'class_id'   => 'required|exists:tbl_classes,id',
            'user_id'    => 'nullable|exists:tbl_users,id',
            'gender'     => 'required|in:L,P',
            'birth_date' => 'nullable|date',
            'address'    => 'nullable|string',
            'status'     => 'required|in:Aktif,Pindah,Lulus',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imgUrl = null;
        if ($request->hasFile('photo')) {$file = $request->file('photo');$filename = date('YmdHis') . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' .$file->getClientOriginalExtension();
            $file->move(public_path('uploads/students'),$filename);
            $imgUrl = 'uploads/students/' .$filename;
        }

        Student::create([
            'nis'        => $validated['nis'],
            'name'       => $validated['name'],
            'class_id'   => $validated['class_id'],
            'user_id'    => $validated['user_id'] ?? null,
            'gender'     => $validated['gender'],
            'birth_date' => $validated['birth_date'] ?? null,
            'address'    => $validated['address'] ?? null,
            'status'     => $validated['status'],
            'img_url'    => $imgUrl,
        ]);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Student$student)
    {
        $validated =$request->validate([
            'nis'        => 'required|string|max:30|unique:tbl_students,nis,' . $student->id,
            'name'       => 'required|string|max:150',
            'class_id'   => 'required|exists:tbl_classes,id',
            'user_id'    => 'nullable|exists:tbl_users,id',
            'gender'     => 'required|in:L,P',
            'birth_date' => 'nullable|date',
            'address'    => 'nullable|string',
            'status'     => 'required|in:Aktif,Pindah,Lulus',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'nis'        => $validated['nis'],
            'name'       => $validated['name'],
            'class_id'   => $validated['class_id'],
            'user_id'    => $validated['user_id'] ?? null,
            'gender'     => $validated['gender'],
            'birth_date' => $validated['birth_date'] ?? null,
            'address'    => $validated['address'] ?? null,
            'status'     => $validated['status'],
        ];

        if ($request->hasFile('photo')) {$file = $request->file('photo');$filename = date('YmdHis') . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' .$file->getClientOriginalExtension();
            $file->move(public_path('uploads/students'),$filename);
            $data['img_url'] = 'uploads/students/' .$filename;
        }

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->update(['archived' => 1]);
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    public function exportPdf()
    {
        $students = DB::table('tbl_students')
            ->leftJoin('tbl_classes', 'tbl_students.class_id', '=', 'tbl_classes.id')
            ->select(
                'tbl_students.*',
                'tbl_classes.name as class_name'
            )
            ->where('tbl_students.archived', 0)
            ->orderBy('tbl_students.nis')
            ->get();

        $pdf = Pdf::loadView('students.pdf', compact('students'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Data-Siswa-' . date('Y-m-d') . '.pdf');
    }
}