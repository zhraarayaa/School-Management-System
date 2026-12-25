@extends('layouts.app')

@section('title', 'Data Siswa')
@section('breadcrumb', 'Data Master / Data Siswa')

@php
    use App\Enums\StudentStatus;
    use App\Enums\UserRole;
    $isAdmin = auth()->user()->role === UserRole::Admin->value;
@endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Siswa</h4>
            <p class="text-muted small mb-0">Kelola biodata siswa, kelas, dan status akademik</p>
        </div>
        @if($isAdmin)
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('students.export.pdf.preview', request()->query()) }}"
                    class="btn btn-outline-danger rounded-3 fw-semibold" style="font-size: 14px; padding: 0.55rem 1rem;">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
                </a>
                <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Siswa
                </button>
            </div>
        @endif
    </div>

    <div class="card-clean p-4 mb-4">
        <form method="GET" action="{{ route('students.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Cari NIS / Nama</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control rounded-3"
                    placeholder="Ketik NIS atau nama siswa...">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Kelas</label>
                <select name="class_id" class="form-select rounded-3">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" {{ (string) request('class_id') === (string) $cls->id ? 'selected' : '' }}>
                            {{ $cls->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">L/P</label>
                <select name="gender" class="form-select rounded-3">
                    <option value="">Semua</option>
                    <option value="L" {{ request('gender') === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                    <option value="P" {{ request('gender') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select rounded-3">
                    <option value="">Semua Status</option>
                    @foreach(StudentStatus::cases() as $status)
                        <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>
                            {{ $status->value }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-accent btn-search" title="Cari" aria-label="Cari">
                    <i class="bi bi-search" aria-hidden="true"></i>
                </button>
                <a href="{{ route('students.index') }}" class="btn btn-light border rounded-3">Reset</a>
            </div>
        </form>
    </div>

    <div class="card-clean p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>L/P</th>
                        <th>Tgl Lahir</th>
                        <th>Status</th>
                        <th width="18%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td class="fw-semibold text-muted">{{ $student->nis }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $student->img_url ? asset($student->img_url) : 'https://ui-avatars.com/api/?name=' . urlencode($student->name) . '&background=fce7f3&color=db2777' }}"
                                        class="rounded-circle object-fit-cover" width="38" height="38" alt="Foto">
                                    <div>
                                        <div class="fw-semibold">{{ $student->name }}</div>
                                        <small
                                            class="text-muted">{{ $student->account_username ? '@' . $student->account_username : 'Belum terhubung akun' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span
                                    class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">{{ $student->class_name ?? '-' }}</span>
                            </td>
                            <td>{{ $student->gender }}</td>
                            <td class="text-muted small">{{ $student->formatted_birth_date }}</td>
                            <td>
                                @php
                                    $statusValue = $student->status instanceof StudentStatus ? $student->status->value : $student->status;
                                @endphp
                                @if($statusValue === StudentStatus::Aktif->value)
                                    <span
                                        class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">{{ StudentStatus::Aktif->value }}</span>
                                @elseif($statusValue === StudentStatus::Lulus->value)
                                    <span
                                        class="badge rounded-pill bg-info bg-opacity-10 text-info px-3">{{ StudentStatus::Lulus->value }}</span>
                                @else
                                    <span
                                        class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3">{{ $statusValue ?? StudentStatus::Pindah->value }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('students.show', $student->id) }}"
                                    class="btn btn-sm btn-outline-info btn-icon me-1" title="Detail Siswa">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('students.card.preview', $student->id) }}"
                                    class="btn btn-sm btn-outline-secondary btn-icon me-1" title="Lihat Kartu Pelajar">
                                    <i class="bi bi-person-vcard"></i>
                                </a>
                                @if($isAdmin)
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-icon me-1 btn-edit-student"
                                        data-bs-toggle="modal" data-bs-target="#editStudentModal"
                                        data-action="{{ route('students.update', $student->id) }}" data-nis="{{ $student->nis }}"
                                        data-name="{{ $student->name }}" data-class-id="{{ $student->class_id }}"
                                        data-user-id="{{ $student->user_id }}" data-gender="{{ $student->gender }}"
                                        data-birth-date="{{ $student->birth_date?->format('Y-m-d') }}"
                                        data-status="{{ $statusValue }}" data-address="{{ $student->address }}" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada data siswa yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($students, 'links'))
            <div class="mt-3">
                {{ $students->links() }}
            </div>
        @endif
    </div>

    @if($isAdmin)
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
                                    <input type="text" name="nis" class="form-control rounded-3" placeholder="Contoh: STD-004"
                                        required autofocus>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Nama Lengkap <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control rounded-3"
                                        placeholder="Masukkan nama siswa" required>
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
                                    <label class="form-label small fw-semibold">Akun Login Siswa <small
                                            class="text-muted fw-normal">(Opsional)</small></label>
                                    <select name="user_id" class="form-select rounded-3">
                                        <option value="">-- Tidak dihubungkan --</option>
                                        @foreach($studentUsers as $u)
                                            <option value="{{ $u->id }}">{{ $u->name }} ({{ '@' . $u->username }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Jenis Kelamin <span
                                            class="text-danger">*</span></label>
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
                                    <label class="form-label small fw-semibold">Status <span
                                            class="text-danger">*</span></label>
                                    <select name="status" class="form-select rounded-3" required>
                                        @foreach(StudentStatus::cases() as $status)
                                            <option value="{{ $status->value }}">{{ $status->value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Alamat</label>
                                    <input type="text" name="address" class="form-control rounded-3"
                                        placeholder="Alamat domisili">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Foto Siswa <small
                                            class="text-muted fw-normal">(JPG/PNG, maks 2MB)</small></label>
                                    <input type="file" name="photo" class="form-control rounded-3"
                                        accept="image/png, image/jpeg">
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

        <!-- Modal Edit Siswa Global -->
        <div class="modal fade" id="editStudentModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4 border-0">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold">Edit Data Siswa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="editStudentForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">NIS <span class="text-danger">*</span></label>
                                    <input type="text" name="nis" id="edit_nis" class="form-control rounded-3" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Nama Lengkap <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" id="edit_name" class="form-control rounded-3" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Kelas <span class="text-danger">*</span></label>
                                    <select name="class_id" id="edit_class_id" class="form-select rounded-3" required>
                                        @foreach($classes as $cls)
                                            <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Akun Login Siswa <small
                                            class="text-muted fw-normal">(Opsional)</small></label>
                                    <select name="user_id" id="edit_user_id" class="form-select rounded-3">
                                        <option value="">-- Tidak dihubungkan --</option>
                                        @foreach($studentUsers as $u)
                                            <option value="{{ $u->id }}">{{ $u->name }} ({{ '@' . $u->username }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Jenis Kelamin <span
                                            class="text-danger">*</span></label>
                                    <select name="gender" id="edit_gender" class="form-select rounded-3" required>
                                        <option value="L">Laki-laki (L)</option>
                                        <option value="P">Perempuan (P)</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Tanggal Lahir</label>
                                    <input type="date" name="birth_date" id="edit_birth_date" class="form-control rounded-3">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Status <span
                                            class="text-danger">*</span></label>
                                    <select name="status" id="edit_status" class="form-select rounded-3" required>
                                        @foreach(StudentStatus::cases() as $status)
                                            <option value="{{ $status->value }}">{{ $status->value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Alamat</label>
                                    <input type="text" name="address" id="edit_address" class="form-control rounded-3"
                                        placeholder="Alamat domisili">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Foto Siswa <small
                                            class="text-muted fw-normal">(JPG/PNG, maks 2MB)</small></label>
                                    <input type="file" name="photo" class="form-control rounded-3"
                                        accept="image/png, image/jpeg">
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
@endsection

@push('scripts')
    @if($isAdmin)
        <script>
            document.getElementById('editStudentModal').addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                if (!button || !button.classList.contains('btn-edit-student')) {
                    return;
                }

                const form = document.getElementById('editStudentForm');
                form.action = button.dataset.action;
                document.getElementById('edit_nis').value = button.dataset.nis;
                document.getElementById('edit_name').value = button.dataset.name;
                document.getElementById('edit_class_id').value = button.dataset.classId;
                document.getElementById('edit_user_id').value = button.dataset.userId || '';
                document.getElementById('edit_gender').value = button.dataset.gender;
                document.getElementById('edit_birth_date').value = button.dataset.birthDate || '';
                document.getElementById('edit_status').value = button.dataset.status;
                document.getElementById('edit_address').value = button.dataset.address || '';
            });
        </script>
    @endif
@endpush