@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
    @php
        use App\Enums\StudentStatus;
        use App\Enums\UserRole;

        $roleLabels = [
            UserRole::Admin->value => 'Administrator',
            UserRole::Teacher->value => 'Guru',
            UserRole::Student->value => 'Siswa',
        ];
        $roleTitle = $roleLabels[auth()->user()->role] ?? ucfirst(auth()->user()->role);
        $dashboardRole = auth()->user()->role;
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Dashboard {{ $roleTitle }}</h4>
            <p class="text-muted small text-nowrap mb-0">Ringkasan akademik per {{ \Carbon\Carbon::now()->translatedFormat('j M Y') }}</p>
        </div>
    </div>

    {{-- ========================================================== --}}
    {{-- KONTEN KHUSUS ROLE: ADMIN (PUSAT KENDALI ADMINISTRATOR) --}}
    {{-- ========================================================== --}}
    @if(auth()->user()->role === UserRole::Admin->value)
        <div class="card border-0 rounded-4 shadow-sm mb-4 text-white overflow-hidden"
            style="background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 52%, #ec4899 100%);">
            <div class="card-body p-4">
                <div class="row align-items-center g-3">
                    <div class="col-auto">
                        <img src="{{ auth()->user()->img_url ? asset(auth()->user()->img_url) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=ffffff&color=4f46e5&size=128' }}"
                            class="rounded-4 border border-3 border-white border-opacity-50 object-fit-cover shadow" width="80"
                            height="80" alt="Foto Admin">
                    </div>
                    <div class="col">
                        <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-1 mb-2">PANEL KENDALI ADMINISTRATOR</span>
                        <h4 class="fw-bold mb-1">{{ auth()->user()->name }}</h4>
                        <div class="d-flex flex-wrap gap-3 small text-white text-opacity-90">
                            <span><i class="bi bi-at me-1"></i><strong>{{ auth()->user()->username }}</strong></span>
                            <span><i class="bi bi-envelope me-1"></i><strong>{{ auth()->user()->email }}</strong></span>
                        </div>
                    </div>
                    <div class="col-md-auto text-md-end d-flex flex-wrap gap-2 justify-content-md-end">
                        <a href="{{ route('users.index') }}"
                            class="btn btn-light text-primary fw-bold rounded-pill px-4 shadow-sm">
                            <i class="bi bi-person-gear me-1"></i> Kelola Pengguna
                        </a>
                        <a href="{{ route('students.export.pdf') }}"
                            class="btn btn-outline-light fw-semibold rounded-pill px-3">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if(auth()->user()->role === UserRole::Student->value && !$studentProfile)
        <div class="alert alert-warning rounded-4 mb-4" role="alert">
            Profil siswa belum terhubung ke akun ini. Minta admin mengaitkan akun login pada data siswa agar kelas,
            nilai, dan absensi Anda tampil.
        </div>
    @endif

    {{-- ========================================================== --}}
    {{-- KONTEN KHUSUS ROLE: STUDENT (KARTU PELAJAR DIGITAL) --}}
    {{-- ========================================================== --}}
    @if(auth()->user()->role === UserRole::Student->value)
        <div class="card border-0 rounded-4 shadow-sm mb-4 text-white overflow-hidden"
            style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #f472b6 100%);">
            <div class="card-body p-4">
                <div class="row align-items-center g-3">
                    <div class="col-auto">
                        <img src="{{ auth()->user()->img_url ? asset(auth()->user()->img_url) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=ffffff&color=6366f1&size=128' }}"
                            class="rounded-4 border border-3 border-white border-opacity-50 object-fit-cover shadow" width="80"
                            height="80" alt="Foto Siswa">
                    </div>
                    <div class="col">
                        <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-1 mb-2">KARTU PELAJAR DIGITAL</span>
                        <h4 class="fw-bold mb-1">{{ $studentProfile->name ?? auth()->user()->name }}</h4>
                        <div class="d-flex flex-wrap gap-3 small text-white text-opacity-90">
                            <span><i class="bi bi-upc-scan me-1"></i> NIS: <strong>{{ $studentProfile->nis ?? '-' }}</strong></span>
                            <span><i class="bi bi-building me-1"></i> Kelas: <strong>{{ $studentProfile->class_name ?? '-' }}</strong></span>
                        </div>
                    </div>
                    <div class="col-md-auto text-md-end">
                        @php
                            $profileStatus = !$studentProfile
                                ? 'Belum terhubung'
                                : ($studentProfile->status instanceof StudentStatus
                                    ? $studentProfile->status->value
                                    : ($studentProfile->status ?? StudentStatus::Aktif->value));
                        @endphp
                        <span class="badge bg-white text-primary fw-bold px-3 py-2 rounded-pill shadow-sm">
                            <i class="bi bi-patch-check-fill me-1"></i> {{ $profileStatus }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ========================================================== --}}
    {{-- KONTEN KHUSUS ROLE: TEACHER (KARTU IDENTITAS PENGAJAR) --}}
    {{-- ========================================================== --}}
    @if(auth()->user()->role === UserRole::Teacher->value)
        <div class="card border-0 rounded-4 shadow-sm mb-4 text-white overflow-hidden"
            style="background: linear-gradient(135deg, #0284c7 0%, #38bdf8 55%, #34d399 100%);">
            <div class="card-body p-4">
                <div class="row align-items-center g-3">
                    <div class="col-auto">
                        <img src="{{ auth()->user()->img_url ? asset(auth()->user()->img_url) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=ffffff&color=0284c7&size=128' }}"
                            class="rounded-4 border border-3 border-white border-opacity-50 object-fit-cover shadow" width="80"
                            height="80" alt="Foto Guru">
                    </div>
                    <div class="col">
                        <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-1 mb-2">PORTAL TENAGA PENDIDIK</span>
                        <h4 class="fw-bold mb-1">{{ $teacherProfile->name ?? auth()->user()->name }}</h4>
                        <div class="d-flex flex-wrap gap-3 small text-white text-opacity-90">
                            <span><i class="bi bi-person-vcard me-1"></i> NIP: <strong>{{ $teacherProfile->nip ?? '-' }}</strong></span>
                            <span><i class="bi bi-journal-bookmark-fill me-1"></i> Mapel: <strong>{{ $teacherProfile->subject_name ?? '-' }}</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-clean p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h6 class="fw-bold mb-1">Aksi Cepat Akademik</h6>
                <p class="text-muted small mb-0">Input nilai atau catat absensi untuk kelas yang ditugaskan.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('grades.index') }}" class="btn btn-outline-primary rounded-3">
                    <i class="bi bi-award-fill me-1"></i> Input Nilai
                </a>
                <a href="{{ route('attendances.index') }}" class="btn btn-outline-success rounded-3">
                    <i class="bi bi-clipboard-check-fill me-1"></i> Catat Absensi
                </a>
            </div>
        </div>

    @endif

    <!-- 4 Kartu Statistik Utama -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card-clean p-4 d-flex align-items-center gap-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width:52px;height:52px;background:rgba(99,102,241,0.12);color:#6366f1;">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium">
                        {{ $dashboardRole === UserRole::Admin->value ? 'Total Siswa' : ($dashboardRole === UserRole::Teacher->value ? 'Siswa Diampu' : 'Profil Siswa Saya') }}
                    </div>
                    <h3 class="fw-bold mb-0">{{ number_format($totalStudents, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card-clean p-4 d-flex align-items-center gap-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width:52px;height:52px;background:rgba(244,114,182,0.14);color:#ec4899;">
                    <i class="bi bi-person-workspace fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium">
                        {{ $dashboardRole === UserRole::Admin->value ? 'Total Guru' : ($dashboardRole === UserRole::Teacher->value ? 'Profil Guru' : 'Guru di Kelas Saya') }}
                    </div>
                    <h3 class="fw-bold mb-0">{{ number_format($totalTeachers, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card-clean p-4 d-flex align-items-center gap-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width:52px;height:52px;background:rgba(56,189,248,0.15);color:#0284c7;">
                    <i class="bi bi-building fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium">
                        {{ $dashboardRole === UserRole::Admin->value ? 'Total Kelas' : ($dashboardRole === UserRole::Teacher->value ? 'Kelas Diampu' : 'Kelas Saya') }}
                    </div>
                    <h3 class="fw-bold mb-0">{{ number_format($totalClasses, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card-clean p-4 d-flex align-items-center gap-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width:52px;height:52px;background:rgba(52,211,153,0.15);color:#059669;">
                    <i class="bi bi-journal-bookmark-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium">
                        {{ $dashboardRole === UserRole::Admin->value ? 'Mata Pelajaran' : ($dashboardRole === UserRole::Teacher->value ? 'Mapel Diampu' : 'Mapel di Kelas Saya') }}
                    </div>
                    <h3 class="fw-bold mb-0">{{ number_format($totalSubjects, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris Tengah: Grafik Jumlah Siswa per Kelas & Tabel Dinamis Sesuai Role -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            @if(auth()->user()->role === UserRole::Student->value)
                <div class="card-clean p-4 h-100">
                    <h6 class="fw-bold mb-2">Ruang Belajar Saya</h6>
                    <p class="text-muted small mb-3">Akses cepat ke informasi akademik pribadi.</p>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('grades.index') }}" class="btn btn-light border rounded-3 text-start">
                            <i class="bi bi-award-fill text-primary me-2"></i> Lihat Nilai Saya
                        </a>
                        <a href="{{ route('attendances.index') }}" class="btn btn-light border rounded-3 text-start">
                            <i class="bi bi-clipboard-check-fill text-success me-2"></i> Lihat Absensi Saya
                        </a>
                        @if($studentProfile)
                            <a href="{{ route('students.card.preview', $studentProfile->id) }}"
                                class="btn btn-light border rounded-3 text-start">
                                <i class="bi bi-person-vcard text-info me-2"></i> Kartu Pelajar Saya
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="card-clean p-4 h-100">
                    <h6 class="fw-bold mb-3">Jumlah Siswa per Kelas</h6>
                    <div style="height: 260px;">
                        <canvas id="studentsChart"></canvas>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-6">
            <div class="card-clean p-4 h-100">
                @if(auth()->user()->role === UserRole::Student->value && $studentProfile)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Profil Siswa Saya</h6>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">Pribadi</span>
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
                                    @php
                                        $mateStatus = $mate->status instanceof StudentStatus ? $mate->status->value : $mate->status;
                                    @endphp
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
                                            <span
                                                class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">{{ $mateStatus }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Data Siswa Terbaru</h6>
                        <a href="{{ route('students.index') }}" class="text-decoration-none small fw-semibold"
                            style="color:#6366f1;">Lihat Semua</a>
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
                                    @php
                                        $studentStatus = $student->status instanceof StudentStatus ? $student->status->value : $student->status;
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold text-muted text-nowrap">{{ $student->nis }}</td>
                                        <td class="fw-semibold">{{ $student->name }}</td>
                                        <td class="text-nowrap">{{ $student->schoolClass->name ?? '-' }}</td>
                                        <td class="text-muted small text-nowrap">
                                            {{ $student->created_at->translatedFormat('j M Y') }}</td>
                                        <td class="text-nowrap">
                                            @if($studentStatus === StudentStatus::Aktif->value)
                                                <span
                                                    class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">{{ StudentStatus::Aktif->value }}</span>
                                            @elseif($studentStatus === StudentStatus::Lulus->value)
                                                <span
                                                    class="badge rounded-pill bg-info bg-opacity-10 text-info px-3">{{ StudentStatus::Lulus->value }}</span>
                                            @else
                                                <span
                                                    class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3">{{ $studentStatus }}</span>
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

    <!-- Widget Pengumuman Terbaru -->
    <div class="card-clean p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Pengumuman Terbaru</h6>
            <a href="{{ route('announcements.index') }}" class="text-decoration-none small fw-semibold"
                style="color:#6366f1;">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if($latestAnnouncements->isEmpty())
            <div class="text-center text-muted py-4 small">
                Belum ada pengumuman yang dipublikasikan.
            </div>
        @else
            <div class="row g-3">
                @foreach($latestAnnouncements as $ann)
                    @php
                        $targetBadge = match ($ann->target_role) {
                            'teacher' => ['label' => 'Guru', 'class' => 'bg-info bg-opacity-10 text-info'],
                            'student' => ['label' => 'Siswa', 'class' => 'bg-success bg-opacity-10 text-success'],
                            default => ['label' => 'Semua', 'class' => 'bg-primary bg-opacity-10 text-primary'],
                        };
                    @endphp
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 border h-100 d-flex flex-column justify-content-between bg-light bg-opacity-50">
                            <div>
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    @if($ann->is_pinned)
                                        <span class="badge rounded-pill bg-warning text-dark" style="font-size: 11px;">
                                            <i class="bi bi-pin-angle-fill"></i> Pin
                                        </span>
                                    @else
                                        <span class="badge rounded-pill {{ $targetBadge['class'] }}" style="font-size: 11px;">
                                            {{ $targetBadge['label'] }}
                                        </span>
                                    @endif
                                    <small class="text-muted"
                                        style="font-size: 11px;">{{ $ann->created_at?->translatedFormat('d M Y') }}</small>
                                </div>
                                <h6 class="fw-bold mb-1 text-dark">{{ $ann->title }}</h6>
                                <p class="text-muted small mb-2">{{ \Illuminate\Support\Str::limit($ann->content, 80) }}</p>
                            </div>
                            <div class="pt-2">
                                <a href="{{ route('announcements.index') }}" class="text-decoration-none fw-semibold"
                                    style="font-size: 12px; color:#6366f1;">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        function renderStudentsChart() {
            const ctx = document.getElementById('studentsChart');
            if (!ctx || !window.Chart || ctx.dataset.chartRendered) {
                return;
            }
            ctx.dataset.chartRendered = '1';

            new window.Chart(ctx, {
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
        }

        document.addEventListener('DOMContentLoaded', renderStudentsChart);
        window.addEventListener('load', renderStudentsChart);
    </script>
@endpush