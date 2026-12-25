@extends('layouts.app')

@section('title', 'Data Guru')
@section('breadcrumb', 'Data Master / Data Guru')

@php
    use App\Enums\UserRole;
    $isAdmin = auth()->user()->role === UserRole::Admin->value;
@endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Guru</h4>
            <p class="text-muted small mb-0">Kelola tenaga pendidik dan mata pelajaran yang diampu</p>
        </div>
        @if($isAdmin)
            <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addTeacherModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Guru
            </button>
        @endif
    </div>

    <div class="card-clean p-4 mb-4">
        <form method="GET" action="{{ route('teachers.index') }}" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label class="form-label small fw-semibold">Cari guru</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control rounded-3"
                    placeholder="Nama atau NIP">
            </div>
            <div class="col-md-4 d-flex gap-2 justify-content-end">
                <button type="submit" class="btn btn-accent btn-search" title="Cari" aria-label="Cari">
                    <i class="bi bi-search" aria-hidden="true"></i>
                </button>
                <a href="{{ route('teachers.index') }}" class="btn btn-light border rounded-3">Reset</a>
            </div>
        </form>
    </div>

    <div class="card-clean p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>No. Telepon</th>
                        <th>Terdaftar</th>
                        <th width="14%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                        <tr>
                            <td class="fw-semibold text-muted">{{ $teacher->nip }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $teacher->img_url ? asset($teacher->img_url) : 'https://ui-avatars.com/api/?name=' . urlencode($teacher->name) . '&background=e0f2fe&color=0284c7' }}"
                                        class="rounded-circle object-fit-cover" width="38" height="38" alt="Foto">
                                    <div>
                                        <div class="fw-semibold">{{ $teacher->name }}</div>
                                        <small
                                            class="text-muted">{{ $teacher->account_username ? '@' . $teacher->account_username : 'Belum terhubung akun' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span
                                    class="badge bg-info bg-opacity-10 text-info px-3 py-2">{{ $teacher->subject_name ?? '-' }}</span>
                            </td>
                            <td>{{ $teacher->phone ?? '-' }}</td>
                            <td class="text-muted small">{{ $teacher->created_at?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('teachers.show', $teacher->id) }}"
                                    class="btn btn-sm btn-outline-info btn-icon me-1" title="Detail Guru">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($isAdmin)
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-icon me-1 btn-edit-teacher"
                                        data-bs-toggle="modal" data-bs-target="#editTeacherModal"
                                        data-action="{{ route('teachers.update', $teacher->id) }}" data-nip="{{ $teacher->nip }}"
                                        data-name="{{ $teacher->name }}" data-subject-id="{{ $teacher->subject_id }}"
                                        data-user-id="{{ $teacher->user_id }}" data-phone="{{ $teacher->phone }}" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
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
        <div class="mt-3">{{ $teachers->links() }}</div>
    </div>

    @if($isAdmin)
        <!-- Modal Tambah Guru -->
        <div class="modal fade" id="addTeacherModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold">Tambah Guru Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">NIP <span class="text-danger">*</span></label>
                                <input type="text" name="nip" class="form-control rounded-3" placeholder="Masukkan NIP guru"
                                    required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama & Gelar <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control rounded-3"
                                    placeholder="Contoh: Siti Rahmawati, S.Pd." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Mata Pelajaran <span
                                        class="text-danger">*</span></label>
                                <select name="subject_id" class="form-select rounded-3" required>
                                    <option value="">-- Pilih Mata Pelajaran --</option>
                                    @foreach($subjects as $sub)
                                        <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Akun Login Guru <small
                                        class="text-muted fw-normal">(Opsional)</small></label>
                                <select name="user_id" class="form-select rounded-3">
                                    <option value="">-- Tidak dihubungkan --</option>
                                    @foreach($teacherUsers as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ '@' . $u->username }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">No. Telepon</label>
                                <input type="text" name="phone" class="form-control rounded-3" placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Foto Guru <small
                                        class="text-muted fw-normal">(JPG/PNG, maks 2MB)</small></label>
                                <input type="file" name="photo" class="form-control rounded-3" accept="image/png, image/jpeg">
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 pt-0">
                            <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-accent">Simpan Guru</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit Guru Global -->
        <div class="modal fade" id="editTeacherModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold">Edit Data Guru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="editTeacherForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">NIP <span class="text-danger">*</span></label>
                                <input type="text" name="nip" id="edit_teacher_nip" class="form-control rounded-3" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama & Gelar <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit_teacher_name" class="form-control rounded-3" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Mata Pelajaran <span
                                        class="text-danger">*</span></label>
                                <select name="subject_id" id="edit_teacher_subject_id" class="form-select rounded-3" required>
                                    @foreach($subjects as $sub)
                                        <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Akun Login Guru <small
                                        class="text-muted fw-normal">(Opsional)</small></label>
                                <select name="user_id" id="edit_teacher_user_id" class="form-select rounded-3">
                                    <option value="">-- Tidak dihubungkan --</option>
                                    @foreach($teacherUsers as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ '@' . $u->username }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">No. Telepon</label>
                                <input type="text" name="phone" id="edit_teacher_phone" class="form-control rounded-3"
                                    placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Foto Guru <small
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
    @endif
@endsection

@push('scripts')
    @if($isAdmin)
        <script>
            document.addEventListener('click', function (event) {
                const btn = event.target.closest('.btn-edit-teacher');
                if (!btn) {
                    return;
                }

                const form = document.getElementById('editTeacherForm');
                const action = btn.getAttribute('data-action');
                if (form && action) {
                    form.setAttribute('action', action);
                }

                const nipInput = document.getElementById('edit_teacher_nip');
                const nameInput = document.getElementById('edit_teacher_name');
                const subjectSelect = document.getElementById('edit_teacher_subject_id');
                const userSelect = document.getElementById('edit_teacher_user_id');
                const phoneInput = document.getElementById('edit_teacher_phone');

                if (nipInput) nipInput.value = btn.getAttribute('data-nip') || '';
                if (nameInput) nameInput.value = btn.getAttribute('data-name') || '';
                if (subjectSelect) subjectSelect.value = btn.getAttribute('data-subject-id') || '';
                if (userSelect) userSelect.value = btn.getAttribute('data-user-id') || '';
                if (phoneInput) phoneInput.value = btn.getAttribute('data-phone') || '';
            });

            document.addEventListener('submit', function (event) {
                const form = event.target;
                if (form && form.id === 'editTeacherForm' && !form.getAttribute('action')) {
                    event.preventDefault();
                    alert('URL edit guru belum terpasang. Tutup modal lalu klik tombol Edit kembali.');
                }
            });
        </script>
    @endif
@endpush