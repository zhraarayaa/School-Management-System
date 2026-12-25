<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\SchoolClass;
use App\Support\AcademicScope;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $query = SchoolClass::withCount('students')->latest();
        $classIds = AcademicScope::classIdsFor(auth()->user());

        if ($classIds !== null) {
            $query->whereIn('id', $classIds);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $classes = $query->paginate(15)->withQueryString();

        return view('classes.index', compact('classes'));
    }

    public function show(SchoolClass $schoolClass)
    {
        abort_unless(AcademicScope::canViewClass(auth()->user(), (int) $schoolClass->id), 403);

        $schoolClass->loadCount('students');
        $schoolClass->load([
            'students' => fn ($query) => $query
                ->when(auth()->user()->role === UserRole::Student->value, fn ($query) => $query->where('user_id', auth()->id()))
                ->orderBy('nis'),
        ]);

        return view('classes.show', compact('schoolClass'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:tbl_classes,code'],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        $schoolClass = SchoolClass::create($validated);
        ActivityLog::record('create', "Menambahkan kelas: {$schoolClass->name}", SchoolClass::class, $schoolClass->id);

        return redirect()->route('classes.index')->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:tbl_classes,code,'.$schoolClass->id],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        $schoolClass->update($validated);
        ActivityLog::record('update', "Memperbarui kelas: {$schoolClass->name}", SchoolClass::class, $schoolClass->id);

        return redirect()->route('classes.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        $schoolClass->update(['archived' => 1]);
        ActivityLog::record('archive', "Mengarsipkan kelas: {$schoolClass->name}", SchoolClass::class, $schoolClass->id);

        return redirect()->route('classes.index')->with('success', 'Data kelas berhasil dihapus.');
    }
}
