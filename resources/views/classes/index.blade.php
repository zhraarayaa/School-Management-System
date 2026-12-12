@extends('layouts.app')

@section('title', 'Data Kelas')
@section('breadcrumb', 'Data Master / Data Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Kelas</h4>
        <p class="text-muted small mb-0">Kelola daftar rombongan belajar sekolah</p>
    </div>
    @if(auth()->user()->role === 'admin')
    <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addClassModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kelas
    </button>
    @endif
</div>

<div class="card-clean p-4">
    <div class="table-responsive">
        <table class="table datatable align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Kode Kelas</th>
                    <th>Nama Kelas</th>
                    <th>Keterangan</th>
                    <th>Dibuat</th>
                    @if(auth()->user()->role === 'admin')
                    <th width="12%" class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($classes as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">{{ $item->code }}</span></td>
                    <td class="fw-semibold">{{ $item->name }}</td>
                    <td class="text-muted">{{ $item->description ?? '-' }}</td>
                    <td class="text-muted small">{{ $item->created_at->format('j M Y') }}</td>
                    @if(auth()->user()->role === 'admin')
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary btn-icon me-1" data-bs-toggle="modal" data-bs-target="#editClassModal{{ $item->id }}" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <form action="{{ route('classes.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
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
                <!-- Modal Edit Kelas -->
                <div class="modal fade" id="editClassModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0">
                            <div class="modal-header border-bottom-0 pb-0">
                                <h5 class="modal-title fw-bold">Edit Data Kelas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('classes.update', $item->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Kode Kelas <span class="text-danger">*</span></label>
                                        <input type="text" name="code" class="form-control rounded-3" value="{{ $item->code }}" placeholder="Contoh: X-IPA-1" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Nama Kelas <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control rounded-3" value="{{ $item->name }}" placeholder="Contoh: 10 IPA 1" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Keterangan</label>
                                        <textarea name="description" class="form-control rounded-3" rows="3" placeholder="Deskripsi singkat kelas">{{ $item->description }}</textarea>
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
<!-- Modal Tambah Kelas -->
<div class="modal fade" id="addClassModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Kelas Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('classes.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kode Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control rounded-3" placeholder="Contoh: X-IPA-2" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: 10 IPA 2" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Keterangan</label>
                        <textarea name="description" class="form-control rounded-3" rows="3" placeholder="Opsional"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-accent">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection