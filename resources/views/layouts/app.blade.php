<!DOCTYPE html>
<html lang="id" data-theme="light" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - School Management System</title>
    <script>
        (() => {
            const theme = localStorage.getItem('gamelab-theme') === 'dark' ? 'dark' : 'light';
            document.documentElement.dataset.theme = theme;
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="{{ asset('css/animations.css') }}" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f4f7fe;
            --primary-accent: #6366f1;
            --pastel-grad: linear-gradient(135deg, #6366f1 0%, #7dd3fc 60%, #f9a8d4 100%);
            --pastel-soft: linear-gradient(135deg, rgba(99, 102, 241, 0.12) 0%, rgba(249, 168, 212, 0.18) 100%);
            --text-main: #1e293b;
            --text-sub: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            height: 100vh;
            min-height: 0;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            height: 70px;
            flex-shrink: 0;
            padding: 0 1.25rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .sidebar-menu {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        .menu-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #94a3b8;
            padding: 1rem 1.5rem 0.4rem;
            text-transform: uppercase;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 3px 14px;
            padding: 10px 14px;
            border-radius: 12px;
            color: var(--text-sub);
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .nav-item-link:hover {
            background-color: #f8fafc;
            color: var(--primary-accent);
        }

        .nav-item-link.active {
            background: var(--pastel-soft);
            color: var(--primary-accent);
            font-weight: 700;
        }

        /* Topbar & Main Content */
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 70px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .content-body {
            padding: 1.5rem 2rem 2.25rem;
            flex: 1;
        }

        /* Cards & Buttons */
        .card-clean {
            background: #ffffff;
            border: 1px solid #eef2f6;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
        }

        .btn-accent {
            background: linear-gradient(135deg, #6366f1 0%, #60a5fa 100%);
            border: none;
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
            border-radius: 11px;
            padding: 0.55rem 1.15rem;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
            transition: all 0.2s;
        }

        .btn-accent:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.35);
        }

        .table thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1rem;
        }

        .table tbody td {
            padding: 0.9rem 1rem;
            vertical-align: middle;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .btn-icon {
            width: 34px;
            height: 34px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
        }

        .btn-search {
            width: 46px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
        }

        .theme-toggle {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Footer */
        .app-footer {
            padding: 0.75rem 2rem 1.5rem;
            text-align: center;
            font-size: 12.5px;
            color: var(--text-sub);
        }
    </style>
    @stack('styles')
</head>

<body>
    @php
        use App\Enums\UserRole;
        $isAdmin = auth()->user()->role === UserRole::Admin->value;
    @endphp

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                style="width: 48px; height: 48px;">
                <svg viewBox="0 0 120 120" width="48" height="48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M88 18 L104 18 L92 38 C98 46 101 56 98 67 C94 82 79 90 60 90 C38 90 22 76 22 54 C22 32 38 18 60 18 C71 18 81 22 88 18 Z M60 35 C48 35 40 43 40 54 C40 65 48 73 60 73 C72 73 80 65 80 54 C80 43 72 35 60 35 Z"
                        fill="#29ABE2" />
                    <path
                        d="M22 78 L39 78 C43 89 50 94 60 94 C70 94 77 89 81 78 L98 78 C93 99 78 110 60 110 C42 110 27 99 22 78 Z"
                        fill="#FFD200" />
                </svg>
            </div>
            <div>
                <div class="fw-bold text-dark lh-1 wave-text" style="font-size: 19px;">Gamelab</div>
                <small class="text-muted" style="font-size: 10px;">School Management System</small>
            </div>
        </div>

        <div class="sidebar-menu py-2">
            <div class="menu-label">Utama</div>
            <a href="{{ route('dashboard') }}"
                class="nav-item-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <a href="{{ route('announcements.index') }}"
                class="nav-item-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone-fill"></i> Pengumuman
            </a>

            <a href="{{ route('schedules.index') }}"
                class="nav-item-link {{ request()->routeIs('schedules.*') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Jadwal Pelajaran
            </a>

            <div class="menu-label">Akademik</div>
            <a href="{{ route('grades.index') }}"
                class="nav-item-link {{ request()->routeIs('grades.*') ? 'active' : '' }}">
                <i class="bi bi-award-fill"></i> Penilaian / Nilai
            </a>
            <a href="{{ route('attendances.index') }}"
                class="nav-item-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check-fill"></i> Absensi
            </a>
            @if($isAdmin)
                <a href="{{ route('academic-years.index') }}"
                    class="nav-item-link {{ request()->routeIs('academic-years.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-range"></i> Tahun Ajaran
                </a>
            @endif

            <div class="menu-label">Data Master</div>
            @if($isAdmin)
                <a href="{{ route('users.index') }}"
                    class="nav-item-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-check"></i> Data Pengguna
                </a>
            @endif

            <a href="{{ route('teachers.index') }}"
                class="nav-item-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}">
                <i class="bi bi-person-workspace"></i> Data Guru
            </a>

            <a href="{{ route('students.index') }}"
                class="nav-item-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Data Siswa
            </a>

            <a href="{{ route('classes.index') }}"
                class="nav-item-link {{ request()->routeIs('classes.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Data Kelas
            </a>

            <a href="{{ route('subjects.index') }}"
                class="nav-item-link {{ request()->routeIs('subjects.*') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark-fill"></i> Mata Pelajaran
            </a>

            @if($isAdmin)
                <div class="menu-label">Sistem</div>
                <a href="{{ route('archives.index') }}"
                    class="nav-item-link {{ request()->routeIs('archives.*') ? 'active' : '' }}">
                    <i class="bi bi-archive-fill"></i> Arsip Data
                </a>
                <a href="{{ route('activity-logs.index') }}"
                    class="nav-item-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Log Aktivitas
                </a>
            @endif
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Topbar -->
        <header class="topbar">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"
                            class="text-decoration-none text-muted">Home</a></li>
                    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">
                        @yield('breadcrumb', 'Dashboard')
                    </li>
                </ol>
            </nav>

            <div class="d-flex align-items-center gap-2">
                <button type="button" id="themeToggle" class="btn btn-outline-secondary rounded-circle theme-toggle"
                    aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap">
                    <i class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                </button>
                <div class="dropdown">
                    <button class="btn border-0 d-flex align-items-center gap-2 p-1 rounded-pill" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ auth()->user()->img_url ? asset(auth()->user()->img_url) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=6366f1&color=fff' }}"
                            alt="Profile" class="rounded-circle object-fit-cover" width="38" height="38">
                        <div class="text-start lh-1 d-none d-md-block">
                            <div class="fw-bold text-dark" style="font-size: 13px;">{{ auth()->user()->name }}</div>
                            <small class="text-muted text-capitalize"
                                style="font-size: 11px;">{{ auth()->user()->role }}</small>
                        </div>
                        <i class="bi bi-chevron-down small text-muted ms-1"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-2 mt-2"
                        style="min-width: 210px;">
                        <li class="px-3 py-2 border-bottom mb-1">
                            <div class="fw-semibold small text-dark">{{ auth()->user()->email }}</div>
                            <span class="badge bg-primary bg-opacity-10 text-primary text-uppercase"
                                style="font-size: 10px;">Role: {{ auth()->user()->role }}</span>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-3 py-2 small" href="{{ route('profile.index') }}">
                                <i class="bi bi-person me-2 text-primary"></i>Profil Saya
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-3 py-2 small text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Content Body -->
        <div class="content-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="app-footer">
            © {{ date('Y') }} <strong class="text-dark">Gamelab</strong> • School Management System
        </footer>
    </div>

    <script>
        (() => {
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = themeToggle.querySelector('i');

            function setTheme(theme) {
                document.documentElement.dataset.theme = theme;
                document.documentElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('gamelab-theme', theme);

                const darkModeEnabled = theme === 'dark';
                themeIcon.className = darkModeEnabled ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
                themeToggle.setAttribute('aria-label', darkModeEnabled ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
                themeToggle.title = darkModeEnabled ? 'Aktifkan mode terang' : 'Aktifkan mode gelap';
            }

            setTheme(document.documentElement.dataset.theme);
            themeToggle.addEventListener('click', function () {
                const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
                setTheme(nextTheme);
            });
        })();

        document.addEventListener('DOMContentLoaded', function () {
            if (window.jQuery && $.fn.DataTable) {
                $('.datatable').each(function () {
                    if (!$.fn.DataTable.isDataTable(this)) {
                        $(this).DataTable({
                            language: {
                                search: "",
                                searchPlaceholder: "Cari data...",
                                lengthMenu: "Tampilkan _MENU_",
                                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                                paginate: { previous: "‹", next: "›" }
                            }
                        });
                    }
                });
            }
        });
    </script>
    <script src="{{ asset('js/animations.js') }}"></script>
    @stack('scripts')
</body>

</html>