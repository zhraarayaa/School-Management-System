@extends('layouts.app')

@section('title', 'Pengumuman Sekolah')
@section('breadcrumb', 'Informasi / Pengumuman')

@php
    use App\Enums\UserRole;
    $isAdmin = auth()->user()->role === UserRole::Admin->value;
@endphp

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Papan Pengumuman Sekolah</h4>
        <p class="text-muted small mb-0">Informasi resmi kegiatan akademik, edaran guru, dan pengumuman siswa</p>
    </div>
    @if($isAdmin)
    <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addAnnouncementModal">
        <i class="bi bi-megaphone-fill me-1"></i> Buat Pengumuman
    </button>
    @endif
</div>

<div class="card-clean p-3 mb-4">
    <form method="GET" action="{{ route('announcements.index') }}" class="row g-2 align-items-end">
        <div class="col-md-9">
            <label class="form-label small fw-semibold">Cari pengumuman</label>
            <input type="search" name="search" value="{{ request('search') }}" class="form-control rounded-3"
                placeholder="Judul atau isi pengumuman">
        </div>
        <div class="col-md-3 d-flex gap-2 justify-content-end">
            <button type="submit" class="btn btn-accent btn-search" title="Cari" aria-label="Cari">
                <i class="bi bi-search" aria-hidden="true"></i>
            </button>
            <a href="{{ route('announcements.index') }}" class="btn btn-light border rounded-3">Reset</a>
        </div>
    </form>
</div>

@if($announcements->isEmpty())
    <div class="card-clean p-5 text-center text-muted">
        <i class="bi bi-megaphone fs-1 d-block mb-2 opacity-50"></i>
        <h6 class="fw-semibold text-dark mb-1">Belum Ada Pengumuman</h6>
        <p class="small mb-0">Informasi atau edaran terbaru dari sekolah akan muncul di halaman ini.</p>
    </div>
@else
    <div class="row g-4">
        @foreach($announcements as $item)
        @php
            $targetBadge = match($item->target_role) {
                'teacher' => ['label' => 'Khusus Guru', 'class' => 'bg-info bg-opacity-10 text-info'],
                'student' => ['label' => 'Khusus Siswa', 'class' => 'bg-success bg-opacity-10 text-success'],
                default => ['label' => 'Semua Warga Sekolah', 'class' => 'bg-primary bg-opacity-10 text-primary'],
            };
        @endphp
        <div class="col-md-6">
            <div class="card-clean p-4 h-100 d-flex flex-column justify-content-between {{ $item->is_pinned ? 'border border-warning border-2' : '' }}">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            @if($item->is_pinned)
                                <span class="badge rounded-pill bg-warning bg-opacity-25 text-dark px-3 py-1">
                                    <i class="bi bi-pin-angle-fill text-warning me-1"></i> Disematkan
                                </span>
                            @endif
                            <span class="badge rounded-pill {{ $targetBadge['class'] }} px-3 py-1">
                                {{ $targetBadge['label'] }}
                            </span>
                        </div>
                        <small class="text-muted text-nowrap">{{ $item->created_at?->translatedFormat('d M Y') }}</small>
                    </div>

                    <h5 class="fw-bold mb-2">{{ $item->title }}</h5>
                    <p class="text-muted small mb-3" style="white-space: pre-line;">{{ \Illuminate\Support\Str::limit($item->content, 180) }}</p>
                </div>

                <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                    <div class="small text-muted">
                        <i class="bi bi-person-circle me-1"></i> {{ $item->author->name ?? 'Admin' }}
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <button type="button"
                                class="btn btn-sm btn-outline-info rounded-3 px-3 btn-read-announcement"
                                data-bs-toggle="modal"
                                data-bs-target="#readAnnouncementModal"
                                data-title="{{ $item->title }}"
                                data-content="{{ $item->content }}"
                                data-target="{{ $targetBadge['label'] }}"
                                data-author="{{ $item->author->name ?? 'Admin' }}"
                                data-date="{{ $item->created_at?->translatedFormat('d M Y, H:i') }}">
                            Baca
                        </button>
                        @if($isAdmin)
                        <button type="button"
                                class="btn btn-sm btn-outline-primary btn-icon btn-edit-announcement"
                                data-bs-toggle="modal"
                                data-bs-target="#editAnnouncementModal"
                                data-action="{{ route('announcements.update', $item->id) }}"
                                data-title="{{ $item->title }}"
                                data-content="{{ $item->content }}"
                                data-target-role="{{ $item->target_role }}"
                                data-is-pinned="{{ $item->is_pinned ? '1' : '0' }}"
                                title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <form action="{{ route('announcements.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Arsipkan pengumuman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Arsipkan">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-3">{{ $announcements->links() }}</div>
@endif

<!-- Modal Baca Pengumuman (Semua Role) -->
<div class="modal fade" id="readAnnouncementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-bottom-0 pb-0">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 mb-2" id="read_target"></span>
                    <h5 class="modal-title fw-bold" id="read_title"></h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-muted small mb-3 pb-2 border-bottom">
                    Dipublikasikan oleh <strong id="read_author"></strong> • <span id="read_date"></span>
                </div>
                <div id="read_content" class="text-dark" style="white-space: pre-line; line-height: 1.7;"></div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@if($isAdmin)
<!-- Modal Tambah Pengumuman -->
<div class="modal fade" id="addAnnouncementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Buat Pengumuman Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('announcements.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul Pengumuman <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control rounded-3" placeholder="Contoh: Jadwal Ujian Tengah Semester Ganjil" required autofocus>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Audiens <span class="text-danger">*</span></label>
                            <select name="target_role" class="form-select rounded-3" required>
                                <option value="all">Semua Warga Sekolah (Guru & Siswa)</option>
                                <option value="teacher">Khusus Guru</option>
                                <option value="student">Khusus Siswa</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="add_is_pinned" name="is_pinned" value="1">
                                <label class="form-check-label small fw-semibold" for="add_is_pinned">Sematkan di bagian paling atas</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Isi Pengumuman <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control rounded-3" rows="6" placeholder="Tuliskan detail informasi atau edaran sekolah..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-accent">Publikasikan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Pengumuman Global -->
<div class="modal fade" id="editAnnouncementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Pengumuman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editAnnouncementForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul Pengumuman <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="edit_ann_title" class="form-control rounded-3" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Audiens <span class="text-danger">*</span></label>
                            <select name="target_role" id="edit_ann_target" class="form-select rounded-3" required>
                                <option value="all">Semua Warga Sekolah (Guru & Siswa)</option>
                                <option value="teacher">Khusus Guru</option>
                                <option value="student">Khusus Siswa</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="edit_ann_pinned" name="is_pinned" value="1">
                                <label class="form-check-label small fw-semibold" for="edit_ann_pinned">Sematkan di bagian paling atas</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Isi Pengumuman <span class="text-danger">*</span></label>
                        <textarea name="content" id="edit_ann_content" class="form-control rounded-3" rows="6" required></textarea>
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
<script>
    $(document).on('click', '.btn-read-announcement', function () {
        const btn = $(this);
        $('#read_title').text(btn.data('title'));
        $('#read_content').text(btn.data('content'));
        $('#read_target').text(btn.data('target'));
        $('#read_author').text(btn.data('author'));
        $('#read_date').text(btn.data('date'));
    });

    @if($isAdmin)
    $(document).on('click', '.btn-edit-announcement', function () {
        const btn = $(this);
        $('#editAnnouncementForm').attr('action', btn.data('action'));
        $('#edit_ann_title').val(btn.data('title'));
        $('#edit_ann_content').val(btn.data('content'));
        $('#edit_ann_target').val(btn.data('target-role'));
        $('#edit_ann_pinned').prop('checked', btn.data('is-pinned') == '1');
    });
    @endif
</script>
@endpush