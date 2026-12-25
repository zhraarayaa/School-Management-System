@extends('layouts.app')

@section('title', 'Detail Mata Pelajaran - ' . $subject->name)
@section('breadcrumb', 'Data Master / Mata Pelajaran / Detail')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Mata Pelajaran</h4>
        <p class="text-muted small mb-0">Informasi kurikulum mata pelajaran, daftar guru pengampu, dan jadwal aktif</p>
    </div>
    <a href="{{ route('subjects.index') }}" class="btn btn-light border rounded-3 fw-semibold" style="font-size: 14px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row g-4">
    {{-- Kartu Informasi Mata Pelajaran --}}
    <div class="col-lg-4">
        <div class="card-clean p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-4 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-journal-bookmark-fill fs-4"></i>
                </div>
                <div>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 mb-1">{{ $subject->code }}</span>
                    <h5 class="fw-bold mb-0">{{ $subject->name }}</h5>
                </div>
            </div>

            <p class="text-muted small mb-3">
                {{ $subject->description ?: 'Tidak ada deskripsi tambahan untuk mata pelajaran ini.' }}
            </p>

            <hr class="my-3 text-muted opacity-25">

            <div class="d-flex justify-content-between align-items-center py-2">
                <span class="text-muted small fw-semibold">Jumlah Guru Pengampu</span>
                <span class="badge rounded-pill bg-info bg-opacity-10 text-info px-3 py-2">
                    {{ $teachers->count() }} Guru
                </span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-2">
                <span class="text-muted small fw-semibold">Total Sesi Jadwal</span>
                <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2">
                    {{ $schedules->count() }} Sesi / Minggu
                </span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-2">
                <span class="text-muted small fw-semibold">Dibuat Pada</span>
                <span class="small fw-semibold">{{ $subject->created_at?->translatedFormat('d M Y') ?? '-' }}</span>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Daftar Guru Pengampu & Jadwal Pelajaran --}}
    <div class="col-lg-8 d-flex flex-column gap-4">
        {{-- Kartu Guru Pengampu --}}
        <div class="card-clean p-4">
            <h6 class="fw-bold text-uppercase text-muted small mb-3" style="letter-spacing: 0.05em;">
                Daftar Guru Pengampu ({{ $teachers->count() }})
            </h6>

            @if($teachers->isEmpty())
                <div class="text-center py-4 text-muted small">
                    <i class="bi bi-person-workspace fs-2 d-block mb-1 opacity-50"></i>
                    Belum ada guru yang ditugaskan untuk mata pelajaran ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>NIP</th>
                                <th>Nama Guru</th>
                                <th>No. Telepon</th>
                                <th class="text-center">Profil</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teachers as $teacher)
                            <tr>
                                <td class="fw-semibold text-muted">{{ $teacher->nip }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $teacher->img_url ? asset($teacher->img_url) : 'https://ui-avatars.com/api/?name='.urlencode($teacher->name).'&background=e0f2fe&color=0284c7' }}"
                                             class="rounded-circle object-fit-cover" width="34" height="34" alt="Foto">
                                        <span class="fw-semibold">{{ $teacher->name }}</span>
                                    </div>
                                </td>
                                <td class="text-muted small">{{ $teacher->phone ?: '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('teachers.show', $teacher->id) }}" class="btn btn-sm btn-outline-info btn-icon" title="Detail Guru">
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

        {{-- Kartu Jadwal Terkait --}}
        <div class="card-clean p-4">
            <h6 class="fw-bold text-uppercase text-muted small mb-3" style="letter-spacing: 0.05em;">
                Jadwal Pelajaran Terkait ({{ $schedules->count() }})
            </h6>

            @if($schedules->isEmpty())
                <div class="text-center py-4 text-muted small">
                    <i class="bi bi-calendar3 fs-2 d-block mb-1 opacity-50"></i>
                    Belum ada jadwal tatap muka untuk mata pelajaran ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Hari & Jam</th>
                                <th>Kelas</th>
                                <th>Guru Pengampu</th>
                                <th>Ruang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schedules as $sched)
                            <tr>
                                <td class="fw-semibold">{{ $sched->day_of_week }}, {{ substr($sched->start_time, 0, 5) }} - {{ substr($sched->end_time, 0, 5) }}</td>
                                <td><span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1">{{ $sched->schoolClass->name ?? '-' }}</span></td>
                                <td>{{ $sched->teacher->name ?? '-' }}</td>
                                <td class="text-muted small">{{ $sched->room ?: '-' }}</td>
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