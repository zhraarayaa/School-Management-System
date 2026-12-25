@extends('layouts.app')

@section('title', 'Arsip Data')
@section('breadcrumb', 'Arsip Data')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Arsip Data (Trash)</h4>
            <p class="text-muted small mb-0">Kelola data yang telah dihapus sementara — pulihkan kembali atau hapus
                permanen.</p>
        </div>
    </div>

    <div class="card card-clean">
        <div class="card-header bg-white border-bottom pt-3 px-4">
            <ul class="nav nav-tabs card-header-tabs" id="archiveTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-students"
                        type="button">
                        Siswa <span class="badge bg-primary bg-opacity-10 text-primary ms-1">{{ $students->count() }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-teachers" type="button">
                        Guru <span class="badge bg-primary bg-opacity-10 text-primary ms-1">{{ $teachers->count() }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-classes" type="button">
                        Kelas <span class="badge bg-primary bg-opacity-10 text-primary ms-1">{{ $classes->count() }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-subjects" type="button">
                        Mapel <span class="badge bg-primary bg-opacity-10 text-primary ms-1">{{ $subjects->count() }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-users" type="button">
                        Users <span class="badge bg-primary bg-opacity-10 text-primary ms-1">{{ $users->count() }}</span>
                    </button>
                </li>
                            <li class="nav-item">
                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-announcements" type="button">
                    Pengumuman <span class="badge bg-primary bg-opacity-10 text-primary ms-1">{{ $announcements->count() }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-schedules" type="button">
                    Jadwal <span class="badge bg-primary bg-opacity-10 text-primary ms-1">{{ $schedules->count() }}</span>
                </button>
            </li>
            </ul>
        </div>

        <div class="card-body p-4 tab-content">
            {{-- Tab Siswa --}}
            <div class="tab-pane fade show active" id="tab-students">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->nis }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->schoolClass->name ?? '-' }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('archives.restore', ['students', $item->id]) }}" method="POST"
                                            class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-success rounded-3"><i
                                                    class="bi bi-arrow-counterclockwise me-1"></i>Restore</button>
                                        </form>
                                        <form action="{{ route('archives.force-destroy', ['students', $item->id]) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Hapus permanen data ini? Foto juga akan dihapus.')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger rounded-3"><i
                                                    class="bi bi-trash3 me-1"></i>Hapus Permanen</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Tidak ada arsip siswa.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $students->links() }}</div>
            </div>

            {{-- Tab Guru --}}
            <div class="tab-pane fade" id="tab-teachers">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>NIP</th>
                                <th>Nama Guru</th>
                                <th>Mata Pelajaran</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($teachers as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->nip }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->subject->name ?? '-' }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('archives.restore', ['teachers', $item->id]) }}" method="POST"
                                            class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-success rounded-3"><i
                                                    class="bi bi-arrow-counterclockwise me-1"></i>Restore</button>
                                        </form>
                                        <form action="{{ route('archives.force-destroy', ['teachers', $item->id]) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Hapus permanen data ini? Foto juga akan dihapus.')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger rounded-3"><i
                                                    class="bi bi-trash3 me-1"></i>Hapus Permanen</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Tidak ada arsip guru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $teachers->links() }}</div>
            </div>

            {{-- Tab Kelas --}}
            <div class="tab-pane fade" id="tab-classes">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Kelas</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($classes as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->code }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('archives.restore', ['classes', $item->id]) }}" method="POST"
                                            class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-success rounded-3"><i
                                                    class="bi bi-arrow-counterclockwise me-1"></i>Restore</button>
                                        </form>
                                        <form action="{{ route('archives.force-destroy', ['classes', $item->id]) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Hapus permanen data kelas ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger rounded-3"><i
                                                    class="bi bi-trash3 me-1"></i>Hapus Permanen</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Tidak ada arsip kelas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $classes->links() }}</div>
            </div>

            {{-- Tab Mapel --}}
            <div class="tab-pane fade" id="tab-subjects">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Mata Pelajaran</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subjects as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->code }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('archives.restore', ['subjects', $item->id]) }}" method="POST"
                                            class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-success rounded-3"><i
                                                    class="bi bi-arrow-counterclockwise me-1"></i>Restore</button>
                                        </form>
                                        <form action="{{ route('archives.force-destroy', ['subjects', $item->id]) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Hapus permanen mata pelajaran ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger rounded-3"><i
                                                    class="bi bi-trash3 me-1"></i>Hapus Permanen</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Tidak ada arsip mata pelajaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $subjects->links() }}</div>
            </div>

            {{-- Tab Users --}}
            <div class="tab-pane fade" id="tab-users">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->name }}</td>
                                    <td>{{ $item->username }}</td>
                                    <td><span
                                            class="badge bg-primary bg-opacity-10 text-primary text-uppercase">{{ $item->role }}</span>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('archives.restore', ['users', $item->id]) }}" method="POST"
                                            class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-success rounded-3"><i
                                                    class="bi bi-arrow-counterclockwise me-1"></i>Restore</button>
                                        </form>
                                        <form action="{{ route('archives.force-destroy', ['users', $item->id]) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Hapus permanen akun ini? Foto juga akan dihapus.')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger rounded-3"><i
                                                    class="bi bi-trash3 me-1"></i>Hapus Permanen</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Tidak ada arsip pengguna.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $users->links() }}</div>
            </div>

            {{-- Tab Pengumuman --}}
            <div class="tab-pane fade" id="tab-announcements">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Judul Pengumuman</th>
                                <th>Target</th>
                                <th>Pembuat</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($announcements as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->title }}</td>
                                    <td>
                                        <span class="badge bg-info bg-opacity-10 text-info text-uppercase">
                                            {{ $item->target_role === 'all' ? 'Semua' : $item->target_role }}
                                        </span>
                                    </td>
                                    <td class="text-muted small">{{ $item->author->name ?? 'Admin' }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('archives.restore', ['announcements', $item->id]) }}"
                                            method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-success rounded-3"><i
                                                    class="bi bi-arrow-counterclockwise me-1"></i>Restore</button>
                                        </form>
                                        <form action="{{ route('archives.force-destroy', ['announcements', $item->id]) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Hapus permanen pengumuman ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger rounded-3"><i
                                                    class="bi bi-trash3 me-1"></i>Hapus Permanen</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Tidak ada arsip pengumuman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $announcements->links() }}</div>
            </div>
            {{-- Tab Jadwal --}}
        <div class="tab-pane fade" id="tab-schedules">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Hari & Jam</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->day_of_week }}, {{ substr($item->start_time, 0, 5) }} - {{ substr($item->end_time, 0, 5) }}</td>
                            <td>{{ $item->schoolClass->name ?? '-' }}</td>
                            <td>{{ $item->subject->name ?? '-' }}</td>
                            <td>{{ $item->teacher->name ?? '-' }}</td>
                            <td class="text-end">
                                <form action="{{ route('archives.restore', ['schedules', $item->id]) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success rounded-3"><i class="bi bi-arrow-counterclockwise me-1"></i>Restore</button>
                                </form>
                                <form action="{{ route('archives.force-destroy', ['schedules', $item->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus permanen jadwal ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger rounded-3"><i class="bi bi-trash3 me-1"></i>Hapus Permanen</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada arsip jadwal pelajaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $schedules->links() }}</div>
        </div>
    </div>
</div>
@endsection