<?php

namespace App\Http\Controllers;

use App\Enums\StudentStatus;
use App\Enums\UserRole;
use App\Helpers\ImageUploadHelper;
use App\Models\AcademicYear;
use App\Models\ActivityLog;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Support\AcademicScope;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Student::with(['schoolClass', 'user'])->latest();
        $classIds = AcademicScope::classIdsFor($user);

        if ($user->role === UserRole::Student->value) {
            $query->where('user_id', $user->id);
        } elseif ($classIds !== null) {
            $query->whereIn('class_id', $classIds);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $students = $query->paginate(15)->withQueryString();

        $classes = SchoolClass::query()
            ->when($classIds !== null, fn ($query) => $query->whereIn('id', $classIds))
            ->orderBy('name')
            ->get();

        $studentUsers = $user->role === UserRole::Admin->value
            ? User::where('role', UserRole::Student->value)->orderBy('name')->get()
            : collect();

        return view('students.index', compact('students', 'classes', 'studentUsers'));
    }

    public function show(Student $student)
    {
        abort_unless(AcademicScope::canViewStudent(auth()->user(), $student), 403);

        $student->load(['schoolClass', 'user']);

        return view('students.show', compact('student'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:30', 'unique:tbl_students,nis'],
            'name' => ['required', 'string', 'max:150'],
            'class_id' => ['required', 'exists:tbl_classes,id'],
            'user_id' => ['nullable', 'exists:tbl_users,id'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
            'status' => ['required', Rule::in(StudentStatus::values())],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $imgUrl = ImageUploadHelper::save($request->file('photo'), 'students');

        $student = Student::create([
            'nis' => $validated['nis'],
            'name' => $validated['name'],
            'class_id' => $validated['class_id'],
            'user_id' => $validated['user_id'] ?? null,
            'gender' => $validated['gender'],
            'birth_date' => $validated['birth_date'] ?? null,
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'],
            'img_url' => $imgUrl,
        ]);

        ActivityLog::record(
            'create',
            "Menambahkan data siswa: {$student->name} ({$student->nis})",
            Student::class,
            $student->id
        );

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:30', 'unique:tbl_students,nis,'.$student->id],
            'name' => ['required', 'string', 'max:150'],
            'class_id' => ['required', 'exists:tbl_classes,id'],
            'user_id' => ['nullable', 'exists:tbl_users,id'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
            'status' => ['required', Rule::in(StudentStatus::values())],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $student->update([
            'nis' => $validated['nis'],
            'name' => $validated['name'],
            'class_id' => $validated['class_id'],
            'user_id' => $validated['user_id'] ?? null,
            'gender' => $validated['gender'],
            'birth_date' => $validated['birth_date'] ?? null,
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'],
            'img_url' => ImageUploadHelper::save($request->file('photo'), 'students', $student->img_url),
        ]);

        ActivityLog::record(
            'update',
            "Memperbarui data siswa: {$student->name} ({$student->nis})",
            Student::class,
            $student->id
        );

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->update(['archived' => 1]);

        ActivityLog::record(
            'archive',
            "Mengarsipkan data siswa: {$student->name} ({$student->nis})",
            Student::class,
            $student->id
        );

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    public function previewExportPdf(Request $request)
    {
        $studentCount = $this->studentExportQuery($request)->count();

        return view('students.export-preview', [
            'studentCount' => $studentCount,
            'filters' => $this->studentExportFilters($request),
        ]);
    }

    public function streamExportPdf(Request $request)
    {
        return $this->makeStudentPdf($request)->stream($this->studentPdfFilename());
    }

    public function exportPdf(Request $request)
    {
        return $this->makeStudentPdf($request)->download($this->studentPdfFilename());
    }

    private function makeStudentPdf(Request $request)
    {
        $students = $this->studentExportQuery($request)->get();

        return Pdf::loadView('students.pdf', [
            'students' => $students,
            'filters' => $this->studentExportFilters($request),
            'generatedAt' => now(),
            'printedBy' => auth()->user(),
        ])->setPaper('a4', 'landscape');
    }

    private function studentPdfFilename(): string
    {
        return 'Laporan-Data-Siswa-'.now()->format('Y-m-d').'.pdf';
    }

    private function studentExportQuery(Request $request): Builder
    {
        $query = Student::with('schoolClass')->orderBy('nis');

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->input('class_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->input('gender'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function (Builder $query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    private function studentExportFilters(Request $request): array
    {
        $filters = [];

        if ($request->filled('class_id')) {
            $class = SchoolClass::find($request->input('class_id'));
            if ($class) {
                $filters[] = 'Kelas: '.$class->name;
            }
        }

        if ($request->filled('gender')) {
            $filters[] = 'Jenis kelamin: '.match ($request->input('gender')) {
                'L' => 'Laki-laki',
                'P' => 'Perempuan',
                default => $request->input('gender'),
            };
        }

        if ($request->filled('status')) {
            $filters[] = 'Status: '.$request->input('status');
        }

        if ($request->filled('search')) {
            $filters[] = 'Pencarian: '.$request->input('search');
        }

        return $filters ?: ['Semua siswa'];
    }

    public function cardPdf(Student $student)
    {
        $user = auth()->user();
        abort_unless(AcademicScope::canViewStudent($user, $student), 403, 'Anda tidak memiliki akses ke kartu pelajar ini.');

        $student->loadMissing('schoolClass');

        $pdf = Pdf::loadView('students.card-pdf', compact('student'))
            ->setPaper([0, 0, 242.65, 153.07]);

        $safeNis = preg_replace('/[^A-Za-z0-9_-]/', '-', (string) ($student->nis ?: $student->id));

        return $pdf->download('kartu-pelajar-'.$safeNis.'.pdf');
    }

    public function cardPreview(Student $student)
    {
        $user = auth()->user();
        abort_unless(AcademicScope::canViewStudent($user, $student), 403, 'Anda tidak memiliki akses ke kartu pelajar ini.');

        $student->loadMissing('schoolClass');
        $activeYear = AcademicYear::where('is_active', true)
            ->where('archived', false)
            ->first();

        $imagePath = $student->img_url;
        $photoDataUri = null;
        if ($imagePath && str_starts_with($imagePath, 'storage/')) {
            $diskPath = substr($imagePath, strlen('storage/'));
            if (Storage::disk('public')->exists($diskPath)) {
                $mimeType = Storage::disk('public')->mimeType($diskPath);
                if (in_array($mimeType, ['image/jpeg', 'image/png'], true)) {
                    $photoDataUri = 'data:'.$mimeType.';base64,'.base64_encode(Storage::disk('public')->get($diskPath));
                }
            }
        } elseif ($imagePath) {
            $publicPath = public_path($imagePath);
            if (File::exists($publicPath)) {
                $mimeType = File::mimeType($publicPath);
                if (in_array($mimeType, ['image/jpeg', 'image/png'], true)) {
                    $photoDataUri = 'data:'.$mimeType.';base64,'.base64_encode(File::get($publicPath));
                }
            }
        }

        $logoDataUri = 'data:image/png;base64,'.base64_encode(File::get(public_path('img/logo-gamelab.png')));
        $status = $student->status instanceof StudentStatus
            ? $student->status->value
            : ($student->status ?? 'Aktif');
        $initials = collect(preg_split('/\s+/', trim($student->name)))
            ->filter()
            ->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
        $safeNis = preg_replace('/[^A-Za-z0-9_-]/', '-', (string) ($student->nis ?: $student->id));
        $downloadName = 'kartu-pelajar-'.$safeNis.'.jpg';

        return view('students.card-preview', compact(
            'student',
            'activeYear',
            'photoDataUri',
            'logoDataUri',
            'status',
            'initials',
            'downloadName'
        ));
    }
}
