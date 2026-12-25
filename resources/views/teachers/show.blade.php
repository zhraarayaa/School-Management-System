@extends('layouts.app')

@section('title', 'Detail Guru - ' . $teacher->name)
@section('breadcrumb', 'Data Master / Data Guru / Detail')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Profil Guru</h4>
        <p class="text-muted small mb-0">Informasi biodata pendidik, mata pelajaran diampu, dan akun terhubung</p>
    </div>
    <a href="{{ route('teachers.index') }}" class="btn btn-light border rounded-3 fw-semibold" style="font-size: 14px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row g-4">
    {{-- Kartu Foto & Identitas Utama --}}
    <div class="col-lg-4">
        <div class="card-clean p-4 text-center h-100">
            <img src="{{ $teacher->img_url ? asset($teacher->img_url) : 'https://ui-avatars.com/api/?name='.urlencode($teacher->name).'&size=160&background=e0f2fe&color=0284c7' }}"
                 alt="Foto {{ $teacher->name }}"
                 class="rounded-circle object-fit-cover shadow-sm mb-3 mx-auto"
                 width="130" height="130">

            <h5 class="fw-bold mb-1">{{ $teacher->name }}</h5>
            <div class="text-muted small fw-semibold mb-3">NIP: {{ $teacher->nip }}</div>

            <div class="d-flex justify-content-center mb-3">
                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                    {{ $teacher->subject->name ?? 'Belum ada mata pelajaran' }}
                </span>
            </div>

            <hr class="my-3 text-muted opacity-25">

            <div class="text-start small">
                <div class="text-muted mb-1">Akun Login Terhubung</div>
                @if($teacher->user)
                    <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-light">
                        <i class="bi bi-person-check-fill text-primary fs-5"></i>
                        <div>
                            <div class="fw-semibold text-dark">{{ $teacher->user->name }}</div>
                            <div class="text-muted" style="font-size: 12px;">{{ '@' . $teacher->user->username }} • {{ $teacher->user->email }}</div>
                        </div>
                    </div>
                @else
                    <div class="p-2 rounded-3 bg-light text-muted fst-italic">
                        Belum dihubungkan ke akun pengguna.
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Kartu Rincian Biodata --}}
    <div class="col-lg-8">
        <div class="card-clean p-4 h-100">
            <h6 class="fw-bold text-uppercase text-muted small mb-3" style="letter-spacing: 0.05em;">
                Biodata Lengkap Tenaga Pendidik
            </h6>

            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                        <tr class="border-bottom">
                            <th class="text-muted fw-semibold py-3" width="32%">Nomor Induk Pegawai (NIP)</th>
                            <td class="fw-bold py-3">{{ $teacher->nip }}</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted fw-semibold py-3">Nama & Gelar</th>
                            <td class="fw-semibold py-3">{{ $teacher->name }}</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted fw-semibold py-3">Mata Pelajaran Diampu</th>
                            <td class="py-3">
                                @if($teacher->subject)
                                    <span class="fw-semibold">{{ $teacher->subject->name }}</span>
                                    <span class="text-muted small">({{ $teacher->subject->code }})</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted fw-semibold py-3">Nomor Telepon</th>
                            <td class="py-3">{{ $teacher->phone ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-semibold py-3">Tanggal Terdaftar</th>
                            <td class="py-3">{{ $teacher->created_at?->translatedFormat('d M Y') ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection