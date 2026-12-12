@extends('layouts.app')

@section('title', 'Data Siswa')
@section('breadcrumb', 'Data Master / Data Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Siswa</h4>
        <p class="text-muted small mb-0">Kelola biodata siswa, kelas, dan status akademik</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('students.export.pdf') }}" class="btn btn-outline-danger rounded-3 fw-semibold" style="font-size: 14px; padding: 0.55rem 1rem;">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
        </a>
        @if(auth()->user()->role === 'admin')
        <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addStudentModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Siswa
        </button>
        @endif
    </div>
</div>

<div class="card-clean p-4">
    <div class="table-responsive">
        <table class="table datatable align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Siswa</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>L/P</th>
                    <th>Tgl Lahir</th>
                    <th>Status</th>
                    @if(auth()->user()->role === 'admin')
                    <th width="12%" class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($students as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $student->img_url ? asset($student->img_url) : 'https://ui-avatars.com/api/?name='.urlencode($student->name).'&background=fce7f3&color=db2777' }}"
                                 class="rounded-circle object-fit-cover" width="38" height="38" alt="Foto">
                            <div>
                                <div class="fw-semibold">{{ $student->name }}</div>
                                <small class="text-muted">{{ $student->account_username ? '@' . $student->account_username : 'Belum terhubung akun' }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="fw-semibold text-muted">{{ $student->nis }}</td>
                    <td><span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">{{ $student->class_name ?? '-' }}</span></td>
                    <td>{{ $student->gender }}</td>
                    <td class="text-muted small">{{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('j M Y') : '-' }}</td>
                    <td>
                        @if($student->status === 'Aktif')
                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">Aktif</span>
                        @elseif($student->status === 'Lulus')
                            <span class="badge rounded-pill bg-info bg-opacity-10 text-info px-3">Lulus</span>
                        @else
                            <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3">Pindah</span>
                        @endif
                    </td>
                    @if(auth()->user()->role === 'admin')
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary btn-icon me-1" data-bs-toggle="modal" data-bs-target="#editStudentModal{{ $student->id }}" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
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
                <!-- Modal Edit Siswa -->
                <div class="modal fade" id="editStudentModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0">
                            <div class="modal-header border-bottom-0 pb-0">
                                <h5 class="modal-title fw-bold">Edit Data Siswa</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">NIS <span class="text-danger">*</span></label>
                                            <input type="text" name="nis" class="form-control rounded-3" value="{{ $student->nis }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control rounded-3" value="{{ $student->name }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Kelas <span class="text-danger">*</span></label>
                                            <select name="class_id" class="form-select rounded-3" required>
                                                @foreach($classes as $cls)
                                                    <option value="{{ $cls->id }}" {{ $student->class_id == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Akun Login Siswa <small class="text-muted fw-normal">(Opsional)</small></label>
                                            <select name="user_id" class="form-select rounded-3">
                                                <option value="">-- Tidak dihubungkan --</option>
                                                @foreach($studentUsers as $u)
                                                    <option value="{{ $u->id }}" {{ $student->user_id == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ '@' . $u->username }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                                            <select name="gender" class="form-select rounded-3" required>
                                                <option value="L" {{ $student->gender === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                                                <option value="P" {{ $student->gender === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold">Tanggal Lahir</label>
                                            <input type="date" name="birth_date" class="form-control rounded-3" value="{{ $student->birth_date }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                                            <select name="status" class="form-select rounded-3" required>
                                                <option value="Aktif" {{ $student->status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="Pindah" {{ $student->status === 'Pindah' ? 'selected' : '' }}>Pindah</option>
                                                <option value="Lulus" {{ $student->status === 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Alamat</label>
                                            <input type="text" name="address" class="form-control rounded-3" value="{{ $student->address }}" placeholder="Alamat domisili">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Foto Siswa <small class="text-muted fw-normal">(JPG/PNG, maks 2MB)</small></label>
                                            <input type="file" name="photo" class="form-control rounded-3" accept="image/png, image/jpeg">
                                        </div>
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
<!-- Modal Tambah Siswa -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Siswa Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" class="form-control rounded-3" placeholder="Contoh: STD-004" required autofocus>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control rounded-3" placeholder="Masukkan nama siswa" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kelas <span class="text-danger">*</span></label>
                            <select name="class_id" class="form-select rounded-3" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($classes as $cls)
                                    <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Akun Login Siswa <small class="text-muted fw-normal">(Opsional)</small></label>
                            <select name="user_id" class="form-select rounded-3">
                                <option value="">-- Tidak dihubungkan --</option>
                                @foreach($studentUsers as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ '@' . $u->username }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="gender" class="form-select rounded-3" required>
                                <option value="L">Laki-laki (L)</option>
                                <option value="P">Perempuan (P)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tanggal Lahir</label>
                            <input type="date" name="birth_date" class="form-control rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select rounded-3" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Pindah">Pindah</option>
                                <option value="Lulus">Lulus</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Alamat</label>
                            <input type="text" name="address" class="form-control rounded-3" placeholder="Alamat domisili">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Foto Siswa <small class="text-muted fw-normal">(JPG/PNG, maks 2MB)</small></label>
                            <input type="file" name="photo" class="form-control rounded-3" accept="image/png, image/jpeg">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-accent">Simpan Siswa</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection