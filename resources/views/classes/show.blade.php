@extends('layouts.app')

@section('title', 'Detail Kelas - ' . $schoolClass->name)
@section('breadcrumb', 'Data Master / Data Kelas / Detail')

@php
    use App\Enums\StudentStatus;
@endphp

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Rombongan Belajar</h4>
        <p class="text-muted small mb-0">Informasi kelas dan daftar siswa yang terdaftar</p>
    </div>
    <a href="{{ route('classes.index') }}" class="btn btn-light border rounded-3 fw-semibold" style="font-size: 14px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row g-4">
    {{-- Kartu Informasi Kelas --}}
    <div class="col-lg-4">
        <div class="card-clean p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-4 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-building fs-4"></i>
                </div>
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 mb-1">{{ $schoolClass->code }}</span>
                    <h5 class="fw-bold mb-0">{{ $schoolClass->name }}</h5>
                </div>
            </div>

            <p class="text-muted small mb-3">
                {{ $schoolClass->description ?: 'Tidak ada keterangan tambahan untuk kelas ini.' }}
            </p>

            <hr class="my-3 text-muted opacity-25">

            <div class="d-flex justify-content-between align-items-center py-2">
                <span class="text-muted small fw-semibold">Total Siswa Terdaftar</span>
                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2">
                    {{ $schoolClass->students_count }} Siswa
                </span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-2">
                <span class="text-muted small fw-semibold">Dibuat Pada</span>
                <span class="small fw-semibold">{{ $schoolClass->created_at?->translatedFormat('d M Y') ?? '-' }}</span>
            </div>
        </div>
    </div>

    {{-- Tabel Daftar Siswa di Kelas Ini --}}
    <div class="col-lg-8">
        <div class="card-clean p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-uppercase text-muted small mb-0" style="letter-spacing: 0.05em;">
                    {{ auth()->user()->role === \App\Enums\UserRole::Student->value ? 'Profil Siswa Anda' : 'Daftar Siswa Kelas '.$schoolClass->name }}
                </h6>
            </div>

            @if($schoolClass->students->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-people fs-1 d-block mb-2 opacity-50"></i>
                    <p class="mb-0 small">Belum ada siswa yang terdaftar di kelas ini.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>L/P</th>
                                <th>Status</th>
                                <th class="text-center">Profil</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schoolClass->students as $student)
                            @php
                                $statusValue = $student->status instanceof StudentStatus ? $student->status->value : $student->status;
                                $badgeClass = match($statusValue) {
                                    StudentStatus::Aktif->value => 'bg-success bg-opacity-10 text-success',
                                    StudentStatus::Lulus->value => 'bg-info bg-opacity-10 text-info',
                                    default => 'bg-danger bg-opacity-10 text-danger',
                                };
                            @endphp
                            <tr>
                                <td class="fw-semibold text-muted">{{ $student->nis }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $student->img_url ? asset($student->img_url) : 'https://ui-avatars.com/api/?name='.urlencode($student->name).'&background=fce7f3&color=db2777' }}"
                                             class="rounded-circle object-fit-cover" width="34" height="34" alt="Foto">
                                        <span class="fw-semibold">{{ $student->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $student->gender }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $badgeClass }} px-3">{{ $statusValue }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-outline-info btn-icon" title="Lihat Detail Siswa">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection