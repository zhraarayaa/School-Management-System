@extends('layouts.app')

@section('title', 'Mata Pelajaran')
@section('breadcrumb', 'Data Master / Mata Pelajaran')

@php
    use App\Enums\UserRole;
    $isAdmin = auth()->user()->role === UserRole::Admin->value;
@endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Mata Pelajaran</h4>
            <p class="text-muted small mb-0">Kelola daftar kurikulum mata pelajaran sekolah</p>
        </div>
        @if($isAdmin)
            <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Mapel
            </button>
        @endif
    </div>

    <div class="card-clean p-4 mb-4">
        <form method="GET" action="{{ route('subjects.index') }}" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label class="form-label small fw-semibold">Cari mata pelajaran</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control rounded-3"
                    placeholder="Nama atau kode mata pelajaran">
            </div>
            <div class="col-md-4 d-flex gap-2 justify-content-end">
                <button type="submit" class="btn btn-accent btn-search" title="Cari" aria-label="Cari">
                    <i class="bi bi-search" aria-hidden="true"></i>
                </button>
                <a href="{{ route('subjects.index') }}" class="btn btn-light border rounded-3">Reset</a>
            </div>
        </form>
    </div>

    <div class="card-clean p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Mapel</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        <th>Deskripsi</th>
                        <th>Dibuat</th>
                        <th width="14%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $subject)
                        <tr>
                            <td><span class="badge bg-success bg-opacity-10 text-success px-3 py-2">{{ $subject->code }}</span>
                            </td>
                            <td class="fw-semibold">{{ $subject->name }}</td>
                            <td>
                                <span class="badge rounded-pill bg-info bg-opacity-10 text-info px-3">
                                    {{ $subject->teachers_count }} Guru
                                </span>
                            </td>
                            <td class="text-muted">{{ $subject->description ?? '-' }}</td>
                            <td class="text-muted small">{{ $subject->created_at?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('subjects.show', $subject->id) }}"
                                    class="btn btn-sm btn-outline-info btn-icon me-1" title="Detail Mata Pelajaran">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($isAdmin)
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-icon me-1 btn-edit-subject"
                                        data-bs-toggle="modal" data-bs-target="#editSubjectModal"
                                        data-action="{{ route('subjects.update', $subject->id) }}" data-code="{{ $subject->code }}"
                                        data-name="{{ $subject->name }}" data-description="{{ $subject->description }}"
                                        title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">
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
        <div class="mt-3">{{ $subjects->links() }}</div>
    </div>

    @if($isAdmin)
        <!-- Modal Tambah Mapel -->
        <div class="modal fade" id="addSubjectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold">Tambah Mata Pelajaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('subjects.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Kode Mapel <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="code" class="form-control rounded-3" placeholder="Contoh: BIO-10"
                                    required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Mata Pelajaran <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: Biologi"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Deskripsi</label>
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

        <!-- Modal Edit Mapel Global -->
        <div class="modal fade" id="editSubjectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold">Edit Mata Pelajaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="editSubjectForm" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Kode Mapel <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="code" id="edit_subject_code" class="form-control rounded-3"
                                    placeholder="Contoh: MTK-10" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Mata Pelajaran <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit_subject_name" class="form-control rounded-3"
                                    placeholder="Contoh: Matematika Wajib" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Deskripsi</label>
                                <textarea name="description" id="edit_subject_description" class="form-control rounded-3"
                                    rows="3" placeholder="Deskripsi mata pelajaran"></textarea>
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
            $(document).on('click', '.btn-edit-subject', function () {
                const btn = $(this);
                $('#editSubjectForm').attr('action', btn.data('action'));
                $('#edit_subject_code').val(btn.data('code'));
                $('#edit_subject_name').val(btn.data('name'));
                $('#edit_subject_description').val(btn.data('description') || '');
            });
        </script>
    @endif
@endpush