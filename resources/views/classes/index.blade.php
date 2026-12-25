@extends('layouts.app')

@section('title', 'Data Kelas')
@section('breadcrumb', 'Data Master / Data Kelas')

@php
    use App\Enums\UserRole;
    $isAdmin = auth()->user()->role === UserRole::Admin->value;
@endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Kelas</h4>
            <p class="text-muted small mb-0">Kelola daftar rombongan belajar sekolah</p>
        </div>
        @if($isAdmin)
            <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addClassModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kelas
            </button>
        @endif
    </div>

    <div class="card-clean p-4 mb-4">
        <form method="GET" action="{{ route('classes.index') }}" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label class="form-label small fw-semibold">Cari kelas</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control rounded-3"
                    placeholder="Nama atau kode kelas">
            </div>
            <div class="col-md-4 d-flex gap-2 justify-content-end">
                <button type="submit" class="btn btn-accent btn-search" title="Cari" aria-label="Cari">
                    <i class="bi bi-search" aria-hidden="true"></i>
                </button>
                <a href="{{ route('classes.index') }}" class="btn btn-light border rounded-3">Reset</a>
            </div>
        </form>
    </div>

    <div class="card-clean p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Kelas</th>
                        <th>Nama Kelas</th>
                        <th>Jumlah Siswa</th>
                        <th>Keterangan</th>
                        <th>Dibuat</th>
                        <th width="14%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($classes as $item)
                        <tr>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">{{ $item->code }}</span>
                            </td>
                            <td class="fw-semibold">{{ $item->name }}</td>
                            <td>
                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">
                                    {{ $item->students_count }} Siswa
                                </span>
                            </td>
                            <td class="text-muted">{{ $item->description ?? '-' }}</td>
                            <td class="text-muted small">{{ $item->created_at?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('classes.show', $item->id) }}"
                                    class="btn btn-sm btn-outline-info btn-icon me-1" title="Detail Kelas">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($isAdmin)
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-icon me-1 btn-edit-class"
                                        data-bs-toggle="modal" data-bs-target="#editClassModal"
                                        data-action="{{ route('classes.update', $item->id) }}" data-code="{{ $item->code }}"
                                        data-name="{{ $item->name }}" data-description="{{ $item->description }}" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('classes.destroy', $item->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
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
        <div class="mt-3">{{ $classes->links() }}</div>
    </div>

    @if($isAdmin)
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
                                <label class="form-label small fw-semibold">Kode Kelas <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="code" class="form-control rounded-3" placeholder="Contoh: X-IPA-2"
                                    required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Kelas <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: 10 IPA 2"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Keterangan</label>
                                <textarea name="description" class="form-control rounded-3" rows="3"
                                    placeholder="Opsional"></textarea>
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

        <!-- Modal Edit Kelas Global -->
        <div class="modal fade" id="editClassModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold">Edit Data Kelas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="editClassForm" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Kode Kelas <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="code" id="edit_class_code" class="form-control rounded-3"
                                    placeholder="Contoh: X-IPA-1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Kelas <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit_class_name" class="form-control rounded-3"
                                    placeholder="Contoh: 10 IPA 1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Keterangan</label>
                                <textarea name="description" id="edit_class_description" class="form-control rounded-3" rows="3"
                                    placeholder="Deskripsi singkat kelas"></textarea>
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
            $(document).on('click', '.btn-edit-class', function () {
                const btn = $(this);
                $('#editClassForm').attr('action', btn.data('action'));
                $('#edit_class_code').val(btn.data('code'));
                $('#edit_class_name').val(btn.data('name'));
                $('#edit_class_description').val(btn.data('description') || '');
            });
        </script>
    @endif
@endpush