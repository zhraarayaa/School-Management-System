@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')
@section('breadcrumb', 'Akademik / Jadwal Pelajaran')

@php
    use App\Enums\UserRole;
    $isAdmin = auth()->user()->role === UserRole::Admin->value;
@endphp

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Jadwal Pelajaran</h4>
        <p class="text-muted small mb-0">
            @if($isAdmin)
                Pengaturan jadwal kelas, mata pelajaran, guru pengampu, dan ruang belajar
            @elseif(auth()->user()->role === UserRole::Teacher->value)
                Jadwal mengajar kelas dan mata pelajaran yang ditugaskan kepada Anda
            @else
                Jadwal pelajaran untuk kelas Anda
            @endif
        </p>
    </div>
    @if($isAdmin)
    <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addScheduleModal">
        <i class="bi bi-calendar-plus me-1"></i> Tambah Jadwal
    </button>
    @endif
</div>

{{-- Filter Kelas & Hari --}}
<div class="card-clean p-3 mb-4">
    <form action="{{ route('schedules.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold text-muted mb-1">Filter Kelas</label>
            <select name="class_id" class="form-select rounded-3">
                <option value="">-- Semua Kelas --</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" {{ (string)$selectedClassId === (string)$cls->id ? 'selected' : '' }}>
                        {{ $cls->name }} ({{ $cls->code }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold text-muted mb-1">Filter Hari</label>
            <select name="day" class="form-select rounded-3">
                <option value="">-- Semua Hari --</option>
                @foreach($days as $day)
                    <option value="{{ $day }}" {{ $selectedDay === $day ? 'selected' : '' }}>{{ $day }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">
                <i class="bi bi-funnel me-1"></i> Terapkan
            </button>
            <a href="{{ route('schedules.index') }}" class="btn btn-light border rounded-3 px-3">
                Reset
            </a>
        </div>
    </form>
</div>

<div class="card-clean p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru Pengampu</th>
                    <th>Ruang</th>
                    @if($isAdmin)
                    <th width="12%" class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($schedules as $item)
                @php
                    $dayBadge = match($item->day_of_week) {
                        'Senin' => 'bg-primary bg-opacity-10 text-primary',
                        'Selasa' => 'bg-info bg-opacity-10 text-info',
                        'Rabu' => 'bg-success bg-opacity-10 text-success',
                        'Kamis' => 'bg-warning bg-opacity-25 text-dark',
                        'Jumat' => 'bg-danger bg-opacity-10 text-danger',
                        default => 'bg-secondary bg-opacity-10 text-secondary',
                    };
                    $startFmt = substr($item->start_time, 0, 5);
                    $endFmt = substr($item->end_time, 0, 5);
                @endphp
                <tr>
                    <td>
                        <span class="badge rounded-pill {{ $dayBadge }} px-3 py-2 fw-semibold">
                            {{ $item->day_of_week }}
                        </span>
                    </td>
                    <td class="fw-semibold text-nowrap">
                        <i class="bi bi-clock text-muted me-1"></i> {{ $startFmt }} - {{ $endFmt }}
                    </td>
                    <td>
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                            {{ $item->schoolClass->name ?? '-' }}
                        </span>
                    </td>
                    <td class="fw-semibold">{{ $item->subject->name ?? '-' }}</td>
                    <td>{{ $item->teacher->name ?? '-' }}</td>
                    <td class="text-muted">{{ $item->room ?: '-' }}</td>
                    @if($isAdmin)
                    <td class="text-center">
                        <button type="button"
                                class="btn btn-sm btn-outline-primary btn-icon me-1 btn-edit-schedule"
                                data-bs-toggle="modal"
                                data-bs-target="#editScheduleModal"
                                data-action="{{ route('schedules.update', $item->id) }}"
                                data-class-id="{{ $item->class_id }}"
                                data-subject-id="{{ $item->subject_id }}"
                                data-teacher-id="{{ $item->teacher_id }}"
                                data-day="{{ $item->day_of_week }}"
                                data-start-time="{{ $startFmt }}"
                                data-end-time="{{ $endFmt }}"
                                data-room="{{ $item->room }}"
                                title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <form action="{{ route('schedules.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Arsipkan jadwal pelajaran ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Arsipkan">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $schedules->links() }}</div>
</div>

@if($isAdmin)
<!-- Modal Tambah Jadwal -->
<div class="modal fade" id="addScheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Jadwal Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('schedules.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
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
                            <label class="form-label small fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select name="subject_id" class="form-select rounded-3" required>
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                @foreach($subjects as $sub)
                                    <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Guru Pengampu <span class="text-danger">*</span></label>
                            <select name="teacher_id" class="form-select rounded-3" required>
                                <option value="">-- Pilih Guru --</option>
                                @foreach($teachers as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->subject->name ?? '-' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Hari <span class="text-danger">*</span></label>
                            <select name="day_of_week" class="form-select rounded-3" required>
                                @foreach($days as $day)
                                    <option value="{{ $day }}">{{ $day }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="start_time" class="form-control rounded-3" value="07:30" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" name="end_time" class="form-control rounded-3" value="09:00" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Ruang Kelas</label>
                            <input type="text" name="room" class="form-control rounded-3" placeholder="Contoh: R. 101 / Lab IPA">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-accent">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Jadwal Global -->
<div class="modal fade" id="editScheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Jadwal Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editScheduleForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kelas <span class="text-danger">*</span></label>
                            <select name="class_id" id="edit_sched_class" class="form-select rounded-3" required>
                                @foreach($classes as $cls)
                                    <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select name="subject_id" id="edit_sched_subject" class="form-select rounded-3" required>
                                @foreach($subjects as $sub)
                                    <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Guru Pengampu <span class="text-danger">*</span></label>
                            <select name="teacher_id" id="edit_sched_teacher" class="form-select rounded-3" required>
                                @foreach($teachers as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->subject->name ?? '-' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Hari <span class="text-danger">*</span></label>
                            <select name="day_of_week" id="edit_sched_day" class="form-select rounded-3" required>
                                @foreach($days as $day)
                                    <option value="{{ $day }}">{{ $day }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="start_time" id="edit_sched_start" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" name="end_time" id="edit_sched_end" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Ruang Kelas</label>
                            <input type="text" name="room" id="edit_sched_room" class="form-control rounded-3">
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
    $(document).on('click', '.btn-edit-schedule', function () {
        const btn = $(this);
        $('#editScheduleForm').attr('action', btn.data('action'));
        $('#edit_sched_class').val(btn.data('class-id'));
        $('#edit_sched_subject').val(btn.data('subject-id'));
        $('#edit_sched_teacher').val(btn.data('teacher-id'));
        $('#edit_sched_day').val(btn.data('day'));
        $('#edit_sched_start').val(btn.data('start-time'));
        $('#edit_sched_end').val(btn.data('end-time'));
        $('#edit_sched_room').val(btn.data('room') || '');
    });
</script>
@endif
@endpush