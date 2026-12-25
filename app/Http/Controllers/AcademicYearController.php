<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AcademicYearController extends Controller
{
    public function index()
    {
        $academicYears = AcademicYear::where('archived', false)
            ->orderByDesc('name')
            ->orderBy('semester')
            ->paginate(15)
            ->withQueryString();

        return view('academic-years.index', compact('academicYears'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateAcademicYear($request);
        $isFirstYear = ! AcademicYear::where('archived', false)
            ->where('is_active', true)
            ->exists();

        $academicYear = DB::transaction(function () use ($validated, $isFirstYear) {
            $isActive = $isFirstYear;
            if ($isActive) {
                AcademicYear::where('archived', false)->update(['is_active' => false]);
            }

            return AcademicYear::create([
                'name' => $validated['name'],
                'semester' => $validated['semester'],
                'is_active' => $isActive,
                'archived' => false,
            ]);
        });

        ActivityLog::record('create', "Menambahkan tahun ajaran: {$academicYear->name} ({$academicYear->semester})", AcademicYear::class, $academicYear->id);

        return redirect()->route('academic-years.index')->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $validated = $this->validateAcademicYear($request, $academicYear);
        $academicYear->update($validated);

        ActivityLog::record('update', "Memperbarui tahun ajaran: {$academicYear->name} ({$academicYear->semester})", AcademicYear::class, $academicYear->id);

        return redirect()->route('academic-years.index')->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function activate(AcademicYear $academicYear)
    {
        abort_if($academicYear->archived, 404);

        DB::transaction(function () use ($academicYear) {
            AcademicYear::where('archived', false)->update(['is_active' => false]);
            $academicYear->update(['is_active' => true]);
        });

        ActivityLog::record('update', "Mengaktifkan tahun ajaran: {$academicYear->name} ({$academicYear->semester})", AcademicYear::class, $academicYear->id);

        return redirect()->route('academic-years.index')->with('success', 'Tahun ajaran aktif berhasil diperbarui.');
    }

    private function validateAcademicYear(Request $request, ?AcademicYear $academicYear = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('academic_years', 'name')
                ->where('semester', $request->input('semester'))
                ->ignore($academicYear?->id)],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap'])],
        ]);
    }
}
