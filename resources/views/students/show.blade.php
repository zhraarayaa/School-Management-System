@extends('layouts.app')

@section('title', 'Detail Siswa - ' . $student->name)
@section('breadcrumb', 'Data Master / Data Siswa / Detail')

@php
    use App\Enums\StudentStatus;
@endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Profil Siswa</h4>
            <p class="text-muted small mb-0">Informasi biodata lengkap, rombongan belajar, dan akun terhubung</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('students.card.pdf', $student->id) }}" class="btn btn-outline-secondary rounded-3 fw-semibold"
                style="font-size: 14px; padding: 0.55rem 1rem;">
                <i class="bi bi-person-vcard me-1"></i> Kartu Pelajar PDF
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-light border rounded-3 fw-semibold"
                style="font-size: 14px; padding: 0.55rem 1rem;">
                ← Kembali ke Daftar
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card-clean p-4 text-center h-100">
                <img src="{{ $student->img_url ? asset($student->img_url) : 'https://ui-avatars.com/api/?name=' . urlencode($student->name) . '&background=fce7f3&color=db2777&size=160' }}"
                    alt="{{ $student->name }}" class="rounded-circle object-fit-cover mx-auto mb-3" width="110"
                    height="110">

                <h5 class="fw-bold mb-1">{{ $student->name }}</h5>
                <div class="text-muted small mb-3">NIS: {{ $student->nis }}</div>

                <div class="d-flex justify-content-center gap-2 mb-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                        {{ $student->schoolClass->name ?? ($student->class_name ?? '-') }}
                    </span>

                    @php
                        $statusValue = $student->status instanceof StudentStatus ? $student->status->value : $student->status;
                    @endphp
                    @if($statusValue === StudentStatus::Aktif->value)
                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2">
                            {{ StudentStatus::Aktif->value }}
                        </span>
                    @elseif($statusValue === StudentStatus::Lulus->value)
                        <span class="badge rounded-pill bg-info bg-opacity-10 text-info px-3 py-2">
                            {{ StudentStatus::Lulus->value }}
                        </span>
                    @else
                        <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3 py-2">
                            {{ $statusValue ?? StudentStatus::Pindah->value }}
                        </span>
                    @endif
                </div>

                <div class="border-top pt-3 text-start">
                    <div class="small fw-semibold text-muted mb-1">Akun Login Terhubung</div>
                    @if($student->user)
                        <div class="small text-dark fw-semibold">{{ $student->user->name }}</div>
                        <div class="small text-muted">{{ '@' . $student->user->username }} • {{ $student->user->email }}</div>
                    @else
                        <div class="small text-muted fst-italic">Belum dihubungkan ke akun pengguna.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card-clean p-4 h-100">
                <h6 class="fw-bold text-uppercase text-muted small mb-3" style="letter-spacing: 0.06em;">
                    Biodata Lengkap Siswa
                </h6>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <tbody>
                            <tr>
                                <th class="text-muted fw-semibold" style="width: 35%;">Nomor Induk Siswa (NIS)</th>
                                <td class="fw-semibold">{{ $student->nis }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-semibold">Nama Lengkap</th>
                                <td class="fw-semibold">{{ $student->name }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-semibold">Kelas / Rombel</th>
                                <td>{{ $student->schoolClass->name ?? ($student->class_name ?? '-') }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-semibold">Jenis Kelamin</th>
                                <td>
                                    @if($student->gender === 'L')
                                        Laki-laki
                                    @elseif($student->gender === 'P')
                                        Perempuan
                                    @else
                                        {{ $student->gender ?? '-' }}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-semibold">Tanggal Lahir</th>
                                <td>{{ $student->birth_date ? $student->birth_date->format('d F Y') : ($student->formatted_birth_date ?? '-') }}
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-semibold">Status Akademik</th>
                                <td>{{ $statusValue ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-semibold">Alamat Domisili</th>
                                <td>{{ $student->address ?: '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection