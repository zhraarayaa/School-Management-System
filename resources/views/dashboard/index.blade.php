@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
@php
    $roleLabels = [
        'admin'   => 'Administrator',
        'teacher' => 'Guru',
        'student' => 'Siswa',
    ];
    $roleTitle = $roleLabels[auth()->user()->role] ?? ucfirst(auth()->user()->role);
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard {{ $roleTitle }}</h4>
        <p class="text-muted small mb-0">Ringkasan informasi akademik sekolah per {{ \Carbon\Carbon::now()->translatedFormat('j M Y') }}</p>
    </div>
</div>

{{-- ========================================================== --}}
{{-- KONTEN KHUSUS ROLE: ADMIN (PUSAT KENDALI ADMINISTRATOR)    --}}
{{-- ========================================================== --}}
@if(auth()->user()->role === 'admin')
<div class="card border-0 rounded-4 shadow-sm mb-4 text-white overflow-hidden"
     style="background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 52%, #ec4899 100%);">
    <div class="card-body p-4">
        <div class="row align-items-center g-3">
            <div class="col-auto">
                <img src="{{ auth()->user()->img_url ? asset(auth()->user()->img_url) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=ffffff&color=4f46e5&size=128' }}"
                     class="rounded-4 border border-3 border-white border-opacity-50 object-fit-cover shadow" width="84" height="84" alt="Foto Admin">
            </div>
            <div class="col">
                <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-1 mb-2">PANEL KENDALI ADMINISTRATOR</span>
                <h4 class="fw-bold mb-1">{{ auth()->user()->name }}</h4>
                <div class="d-flex flex-wrap gap-3 small text-white text-opacity-90">
                    <span><i class="bi bi-shield-check me-1"></i> Hak Akses: <strong>Full System Access</strong></span>
                    <span><i class="bi bi-at me-1"></i> Username: <strong>{{ auth()->user()->username }}</strong></span>
                    <span><i class="bi bi-envelope me-1"></i> Email: <strong>{{ auth()->user()->email }}</strong></span>
                </div>
            </div>
            <div class="col-md-auto text-md-end d-flex flex-wrap gap-2 justify-content-md-end">
                <a href="{{ route('users.index') }}" class="btn btn-light text-primary fw-bold rounded-pill px-4 shadow-sm">
                    <i class="bi bi-person-gear me-1"></i> Kelola Pengguna
                </a>
                <a href="{{ route('students.export.pdf') }}" class="btn btn-outline-light fw-semibold rounded-pill px-3">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF Siswa
                </a>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ========================================================== --}}
{{-- KONTEN KHUSUS ROLE: STUDENT (KARTU PELAJAR DIGITAL)        --}}
{{-- ========================================================== --}}
@if(auth()->user()->role === 'student')
<div class="card border-0 rounded-4 shadow-sm mb-4 text-white overflow-hidden"
     style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #f472b6 100%);">
    <div class="card-body p-4">
        <div class="row align-items-center g-3">
            <div class="col-auto">
                <img src="{{ auth()->user()->img_url ? asset(auth()->user()->img_url) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=ffffff&color=6366f1&size=128' }}"
                     class="rounded-4 border border-3 border-white border-opacity-50 object-fit-cover shadow" width="84" height="84" alt="Foto Siswa">
            </div>
            <div class="col">
                <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-1 mb-2">KARTU PELAJAR DIGITAL</span>
                <h4 class="fw-bold mb-1">{{ $studentProfile->name ?? auth()->user()->name }}</h4>
                <div class="d-flex flex-wrap gap-3 small text-white text-opacity-90">
                    <span><i class="bi bi-upc-scan me-1"></i> NIS: <strong>{{ $studentProfile->nis ?? 'Belum terhubung' }}</strong></span>
                    <span><i class="bi bi-building me-1"></i> Kelas: <strong>{{ $studentProfile->class_name ?? '-' }}</strong></span>
                    <span><i class="bi bi-calendar-event me-1"></i> Tgl Lahir: <strong>{{ isset($studentProfile->birth_date) ? \Carbon\Carbon::parse($studentProfile->birth_date)->translatedFormat('j M Y') : '-' }}</strong></span>
                </div>
            </div>
            <div class="col-md-auto text-md-end">
                <div class="d-inline-block bg-dark bg-opacity-15 rounded-4 px-3 py-2 text-center">
                    <div class="small text-white fw-medium mb-1">Status Akademik</div>
                    <span class="badge bg-white text-primary fw-bold px-3 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-patch-check-fill me-1"></i> {{ $studentProfile->status ?? 'Aktif' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ========================================================== --}}
{{-- KONTEN KHUSUS ROLE: TEACHER (KARTU IDENTITAS PENGAJAR)     --}}
{{-- ========================================================== --}}
@if(auth()->user()->role === 'teacher')
<div class="card border-0 rounded-4 shadow-sm mb-4 text-white overflow-hidden"
     style="background: linear-gradient(135deg, #0284c7 0%, #38bdf8 55%, #34d399 100%);">
    <div class="card-body p-4">
        <div class="row align-items-center g-3">
            <div class="col-auto">
                <img src="{{ auth()->user()->img_url ? asset(auth()->user()->img_url) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=ffffff&color=0284c7&size=128' }}"
                     class="rounded-4 border border-3 border-white border-opacity-50 object-fit-cover shadow" width="84" height="84" alt="Foto Guru">
            </div>
            <div class="col">
                <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-1 mb-2">PORTAL TENAGA PENDIDIK</span>
                <h4 class="fw-bold mb-1">{{ $teacherProfile->name ?? auth()->user()->name }}</h4>
                <div class="d-flex flex-wrap gap-3 small text-white text-opacity-90">
                    <span><i class="bi bi-person-vcard me-1"></i> NIP: <strong>{{ $teacherProfile->nip ?? 'Belum terhubung' }}</strong></span>
                    <span><i class="bi bi-journal-bookmark-fill me-1"></i> Pengampu Mapel: <strong>{{ $teacherProfile->subject_name ?? '-' }}</strong></span>
                    <span><i class="bi bi-telephone me-1"></i> Kontak: <strong>{{ $teacherProfile->phone ?? '-' }}</strong></span>
                </div>
            </div>
            <div class="col-md-auto text-md-end">
                <a href="{{ route('students.index') }}" class="btn btn-light text-primary fw-bold rounded-pill px-4 shadow-sm">
                    <i class="bi bi-people-fill me-1"></i> Lihat Daftar Siswa
                </a>
            </div>
        </div>
    </div>
</div>
@endif

<!-- 4 Kartu Statistik Utama (Format angka titik: 10.000) -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-clean p-4 d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width:54px;height:54px;background:rgba(99,102,241,0.12);color:#6366f1;">
                <i class="bi bi-people-fill fs-4"></i>
            </div>
            <div>
                <div class="text-muted small fw-medium">Total Siswa</div>
                <h3 class="fw-bold mb-0">{{ number_format($totalStudents, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-clean p-4 d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width:54px;height:54px;background:rgba(244,114,182,0.14);color:#ec4899;">
                <i class="bi bi-person-workspace fs-4"></i>
            </div>
            <div>
                <div class="text-muted small fw-medium">Total Guru</div>
                <h3 class="fw-bold mb-0">{{ number_format($totalTeachers, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-clean p-4 d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width:54px;height:54px;background:rgba(56,189,248,0.15);color:#0284c7;">
                <i class="bi bi-building fs-4"></i>
            </div>
            <div>
                <div class="text-muted small fw-medium">Total Kelas</div>
                <h3 class="fw-bold mb-0">{{ number_format($totalClasses, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-clean p-4 d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width:54px;height:54px;background:rgba(52,211,153,0.15);color:#059669;">
                <i class="bi bi-journal-bookmark-fill fs-4"></i>
            </div>
            <div>
                <div class="text-muted small fw-medium">Mata Pelajaran</div>
                <h3 class="fw-bold mb-0">{{ number_format($totalSubjects, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Baris Tengah: Grafik Jumlah Siswa per Kelas & Tabel Dinamis Sesuai Role -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-clean p-4 h-100">
            <h6 class="fw-bold mb-3">Jumlah Siswa per Kelas</h6>
            <div style="height: 260px;">
                <canvas id="studentsChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-clean p-4 h-100">
            @if(auth()->user()->role === 'student' && $studentProfile)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Teman Sekelas ({{ $studentProfile->class_name }})</h6>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">{{ $classmates->count() }} Siswa</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-nowrap">NIS</th>
                                <th>Nama Siswa</th>
                                <th class="text-nowrap">L/P</th>
                                <th class="text-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($classmates as $mate)
                            <tr>
                                <td class="fw-semibold text-muted text-nowrap">{{ $mate->nis }}</td>
                                <td class="fw-semibold">
                                    {{ $mate->name }}
                                    @if($mate->user_id === auth()->id())
                                        <span class="badge bg-info bg-opacity-10 text-info ms-1">Saya</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{ $mate->gender }}</td>
                                <td class="text-nowrap">
                                    <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">{{ $mate->status }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Data Siswa Terbaru</h6>
                    <a href="{{ route('students.index') }}" class="text-decoration-none small fw-semibold" style="color:#6366f1;">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-nowrap">NIS</th>
                                <th>Nama Siswa</th>
                                <th class="text-nowrap">Kelas</th>
                                <th class="text-nowrap">Terdaftar</th>
                                <th class="text-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentStudents as $student)
                            <tr>
                                <td class="fw-semibold text-muted text-nowrap">{{ $student->nis }}</td>
                                <td class="fw-semibold">{{ $student->name }}</td>
                                <td class="text-nowrap">{{ $student->schoolClass->name ?? '-' }}</td>
                                <td class="text-muted small text-nowrap">{{ $student->created_at->translatedFormat('j M Y') }}</td>
                                <td class="text-nowrap">
                                    @if($student->status === 'Aktif')
                                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">Aktif</span>
                                    @else
                                        <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3">{{ $student->status }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data siswa.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('studentsChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Jumlah Siswa',
                data: {!! json_encode($chartData) !!},
                backgroundColor: [
                    'rgba(99, 102, 241, 0.75)',
                    'rgba(244, 114, 182, 0.75)',
                    'rgba(56, 189, 248, 0.75)',
                    'rgba(52, 211, 153, 0.75)'
                ],
                borderRadius: 10,
                barThickness: 42
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 },
                    grid: { color: '#f1f5f9' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endpush