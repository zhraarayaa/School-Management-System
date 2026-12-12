<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::where('archived', 0)->latest()->get();
        return view('classes.index', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:tbl_classes,code',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        SchoolClass::create($validated);

        return redirect()->route('classes.index')->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:tbl_classes,code,' . $schoolClass->id,
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $schoolClass->update($validated);

        return redirect()->route('classes.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        $schoolClass->update(['archived' => 1]);
        return redirect()->route('classes.index')->with('success', 'Data kelas berhasil dihapus.');
    }
}