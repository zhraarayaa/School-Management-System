@extends('layouts.app')

@section('title', 'Data Pengguna')
@section('breadcrumb', 'Data Master / Data Pengguna')

@php
    use App\Enums\UserRole;
@endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Pengguna</h4>
            <p class="text-muted small mb-0">Kelola akun login dan hak akses sistem (Admin, Guru, Siswa)</p>
        </div>
        <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
        </button>
    </div>

    <div class="card-clean p-4 mb-4">
        <form method="GET" action="{{ route('users.index') }}" class="row g-3 align-items-end">
            <div class="col-md-7">
                <label class="form-label small fw-semibold">Cari Pengguna</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control rounded-3"
                    placeholder="Nama, username, atau email">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Role</label>
                <select name="role" class="form-select rounded-3">
                    <option value="">Semua Role</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="teacher" @selected(request('role') === 'teacher')>Guru</option>
                    <option value="student" @selected(request('role') === 'student')>Siswa</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2 justify-content-end">
                <button type="submit" class="btn btn-accent btn-search" title="Cari" aria-label="Cari">
                    <i class="bi bi-search" aria-hidden="true"></i>
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-light border rounded-3">Reset</a>
            </div>
        </form>
    </div>

    <div class="card-clean p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Terdaftar</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="fw-semibold text-muted">{{ '@' . $user->username }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $user->img_url ? asset($user->img_url) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=e0e7ff&color=4f46e5' }}"
                                        class="rounded-circle object-fit-cover" width="36" height="36" alt="Avatar">
                                    <span class="fw-semibold">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @php
                                    $badgeColor = match ($user->role) {
                                        UserRole::Admin->value => 'bg-primary text-primary',
                                        UserRole::Teacher->value => 'bg-info text-info',
                                        default => 'bg-success text-success',
                                    };
                                @endphp
                                <span
                                    class="badge {{ $badgeColor }} bg-opacity-10 rounded-pill px-3 text-uppercase">{{ $user->role }}</span>
                            </td>
                            <td class="text-muted small">{{ $user->created_at?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary btn-icon me-1 btn-edit-user"
                                    data-bs-toggle="modal" data-bs-target="#editUserModal"
                                    data-action="{{ route('users.update', $user->id) }}" data-name="{{ $user->name }}"
                                    data-username="{{ $user->username }}" data-role="{{ $user->role }}"
                                    data-email="{{ $user->email }}" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $users->links() }}</div>
    </div>

    <!-- Modal Tambah User -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Pengguna Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control rounded-3"
                                placeholder="Masukkan nama lengkap" required autofocus>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Username <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control rounded-3"
                                    placeholder="Username unik" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Role <span class="text-danger">*</span></label>
                                <select name="role" class="form-select rounded-3" required>
                                    <option value="{{ UserRole::Student->value }}">Student (Siswa)</option>
                                    <option value="{{ UserRole::Teacher->value }}">Teacher (Guru)</option>
                                    <option value="{{ UserRole::Admin->value }}">Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control rounded-3" placeholder="nama@school.test"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control rounded-3"
                                placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Foto Profil <small
                                    class="text-muted fw-normal">(JPG/PNG, maks 2MB)</small></label>
                            <input type="file" name="photo" class="form-control rounded-3" accept="image/png, image/jpeg">
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-accent">Simpan Pengguna</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit User Global -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Edit Data Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editUserForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_user_name" class="form-control rounded-3" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Username <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="username" id="edit_user_username" class="form-control rounded-3"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Role <span class="text-danger">*</span></label>
                                <select name="role" id="edit_user_role" class="form-select rounded-3" required>
                                    <option value="{{ UserRole::Admin->value }}">Admin</option>
                                    <option value="{{ UserRole::Teacher->value }}">Teacher (Guru)</option>
                                    <option value="{{ UserRole::Student->value }}">Student (Siswa)</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="edit_user_email" class="form-control rounded-3" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password Baru <small
                                    class="text-muted fw-normal">(Kosongkan jika tidak diubah)</small></label>
                            <input type="password" name="password" class="form-control rounded-3"
                                placeholder="Minimal 6 karakter">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Foto Profil <small
                                    class="text-muted fw-normal">(JPG/PNG, maks 2MB)</small></label>
                            <input type="file" name="photo" class="form-control rounded-3" accept="image/png, image/jpeg">
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-accent">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('click', function (event) {
            const btn = event.target.closest('.btn-edit-user');
            if (!btn) {
                return;
            }

            const form = document.getElementById('editUserForm');
            const action = btn.getAttribute('data-action');
            if (form && action) {
                form.setAttribute('action', action);
            }

            const nameInput = document.getElementById('edit_user_name');
            const usernameInput = document.getElementById('edit_user_username');
            const roleInput = document.getElementById('edit_user_role');
            const emailInput = document.getElementById('edit_user_email');

            if (nameInput) nameInput.value = btn.getAttribute('data-name') || '';
            if (usernameInput) usernameInput.value = btn.getAttribute('data-username') || '';
            if (roleInput) roleInput.value = btn.getAttribute('data-role') || '';
            if (emailInput) emailInput.value = btn.getAttribute('data-email') || '';
        });

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (form && form.id === 'editUserForm') {
                const action = form.getAttribute('action');
                if (!action) {
                    event.preventDefault();
                    alert('URL edit pengguna belum terpasang. Tutup modal lalu klik tombol Edit kembali.');
                }
            }
        });
    </script>
@endpush