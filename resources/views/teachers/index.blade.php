@extends('layouts.app')

@section('title', 'Data Guru')
@section('breadcrumb', 'Data Master / Data Guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Guru</h4>
        <p class="text-muted small mb-0">Kelola tenaga pendidik dan mata pelajaran yang diampu</p>
    </div>
    @if(auth()->user()->role === 'admin')
    <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addTeacherModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Guru
    </button>
    @endif
</div>

<div class="card-clean p-4">
    <div class="table-responsive">
        <table class="table datatable align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Mata Pelajaran</th>
                    <th>No. Telepon</th>
                    <th>Terdaftar</th>
                    @if(auth()->user()->role === 'admin')
                    <th width="12%" class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($teachers as $index => $teacher)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $teacher->img_url ? asset($teacher->img_url) : 'https://ui-avatars.com/api/?name='.urlencode($teacher->name).'&background=e0f2fe&color=0284c7' }}"
                                 class="rounded-circle object-fit-cover" width="38" height="38" alt="Foto">
                            <div>
                                <div class="fw-semibold">{{ $teacher->name }}</div>
                                <small class="text-muted">{{ $teacher->account_username ? '@' . $teacher->account_username : 'Belum terhubung akun' }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="fw-semibold text-muted">{{ $teacher->nip }}</td>
                    <td><span class="badge bg-info bg-opacity-10 text-info px-3 py-2">{{ $teacher->subject_name ?? '-' }}</span></td>
                    <td>{{ $teacher->phone ?? '-' }}</td>
                    <td class="text-muted small">{{ \Carbon\Carbon::parse($teacher->created_at)->format('j M Y') }}</td>
                    @if(auth()->user()->role === 'admin')
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary btn-icon me-1" data-bs-toggle="modal" data-bs-target="#editTeacherModal{{ $teacher->id }}" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                    @endif
                </tr>

                @if(auth()->user()->role === 'admin')
                <!-- Modal Edit Guru -->
                <div class="modal fade" id="editTeacherModal{{ $teacher->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0">
                            <div class="modal-header border-bottom-0 pb-0">
                                <h5 class="modal-title fw-bold">Edit Data Guru</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">NIP <span class="text-danger">*</span></label>
                                        <input type="text" name="nip" class="form-control rounded-3" value="{{ $teacher->nip }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Nama & Gelar <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control rounded-3" value="{{ $teacher->name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                                        <select name="subject_id" class="form-select rounded-3" required>
                                            @foreach($subjects as $sub)
                                                <option value="{{ $sub->id }}" {{ $teacher->subject_id == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Akun Login Guru <small class="text-muted fw-normal">(Opsional)</small></label>
                                        <select name="user_id" class="form-select rounded-3">
                                            <option value="">-- Tidak dihubungkan --</option>
                                            @foreach($teacherUsers as $u)
                                                <option value="{{ $u->id }}" {{ $teacher->user_id == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ '@' . $u->username }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">No. Telepon</label>
                                        <input type="text" name="phone" class="form-control rounded-3" value="{{ $teacher->phone }}" placeholder="08xxxxxxxxxx">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Foto Guru <small class="text-muted fw-normal">(JPG/PNG, maks 2MB)</small></label>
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
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->role === 'admin')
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
                        <input type="text" name="nip" class="form-control rounded-3" placeholder="Masukkan NIP guru" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama & Gelar <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: Siti Rahmawati, S.Pd." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                        <select name="subject_id" class="form-select rounded-3" required>
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach($subjects as $sub)
                                <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Akun Login Guru <small class="text-muted fw-normal">(Opsional)</small></label>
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
                        <label class="form-label small fw-semibold">Foto Guru <small class="text-muted fw-normal">(JPG/PNG, maks 2MB)</small></label>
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
@endif
@endsection