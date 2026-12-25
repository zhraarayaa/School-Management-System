@extends('layouts.app')

@section('title', 'Tahun Ajaran')
@section('breadcrumb', 'Akademik / Tahun Ajaran')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tahun Ajaran</h4>
            <p class="text-muted small mb-0">Kelola periode akademik dan pilih periode aktif untuk nilai serta absensi.</p>
        </div>
        <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addAcademicYearModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tahun Ajaran
        </button>
    </div>

    <div class="card-clean p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tahun Ajaran</th>
                        <th>Semester</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($academicYears as $academicYear)
                        <tr>
                            <td class="fw-semibold">{{ $academicYear->name }}</td>
                            <td>{{ $academicYear->semester }}</td>
                            <td>
                                @if($academicYear->is_active)
                                    <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">Aktif</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary px-3">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @unless($academicYear->is_active)
                                    <form action="{{ route('academic-years.activate', $academicYear) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success rounded-3">Jadikan Aktif</button>
                                    </form>
                                @endunless
                                <button type="button" class="btn btn-sm btn-outline-primary btn-icon btn-edit-academic-year"
                                    data-bs-toggle="modal" data-bs-target="#editAcademicYearModal"
                                    data-action="{{ route('academic-years.update', $academicYear) }}"
                                    data-name="{{ $academicYear->name }}" data-semester="{{ $academicYear->semester }}"
                                    title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada tahun ajaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $academicYears->links() }}</div>
    </div>

    <div class="modal fade" id="addAcademicYearModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Tahun Ajaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('academic-years.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <label class="form-label small fw-semibold">Tahun Ajaran</label>
                        <input type="text" name="name" class="form-control rounded-3 mb-3" placeholder="2026/2027" required>
                        <label class="form-label small fw-semibold">Semester</label>
                        <select name="semester" class="form-select rounded-3" required>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-accent">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editAcademicYearModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Edit Tahun Ajaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editAcademicYearForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <label class="form-label small fw-semibold">Tahun Ajaran</label>
                        <input type="text" name="name" id="edit_academic_year_name" class="form-control rounded-3 mb-3" required>
                        <label class="form-label small fw-semibold">Semester</label>
                        <select name="semester" id="edit_academic_year_semester" class="form-select rounded-3" required>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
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
            const button = event.target.closest('.btn-edit-academic-year');
            if (!button) return;

            document.getElementById('editAcademicYearForm').action = button.dataset.action;
            document.getElementById('edit_academic_year_name').value = button.dataset.name;
            document.getElementById('edit_academic_year_semester').value = button.dataset.semester;
        });
    </script>
@endpush
