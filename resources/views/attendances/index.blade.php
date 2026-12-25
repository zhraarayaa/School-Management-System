@extends('layouts.app')

@section('title', 'Absensi Siswa')
@section('breadcrumb', 'Akademik / Absensi')

@section('content')
  @if(auth()->user()->role === \App\Enums\UserRole::Student->value)
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h4 class="fw-bold mb-1">Riwayat Absensi</h4>
        <p class="text-muted small mb-0">{{ $student?->name ?? 'Akun ini belum terhubung ke data siswa.' }}</p>
      </div>
    </div>
    <div class="card-clean p-4">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr><th>Tanggal</th><th>Kelas</th><th>Status</th><th>Catatan</th></tr>
          </thead>
          <tbody>
            @forelse($myAttendances as $attendance)
              <tr>
                <td>{{ $attendance->date->translatedFormat('d M Y') }}</td>
                <td>{{ $attendance->schoolClass->name ?? '-' }}</td>
                <td>{{ $attendance->status }}</td>
                <td>{{ $attendance->notes ?? '-' }}</td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data absensi pada tahun ajaran aktif.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="mt-3">{{ $myAttendances->links() }}</div>
    </div>
  @else
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1">Absensi / Kehadiran</h4>
      <p class="text-muted small mb-0">Catat kehadiran siswa (Hadir, Sakit, Izin, Alpa) per kelas dan tanggal</p>
    </div>
  </div>

  <div class="card-clean p-4 mb-4">
    <form method="GET" action="{{ route('attendances.index') }}" class="row g-3 align-items-end">
      <div class="col-md-5">
        <label class="form-label small fw-semibold">Kelas</label>
        <select name="class_id" class="form-select rounded-3" required>
          <option value="">-- Pilih Kelas --</option>
          @foreach($classes as $cls)
            <option value="{{ $cls->id }}" {{ (string) $selectedClassId === (string) $cls->id ? 'selected' : '' }}>
              {{ $cls->name ?? $cls->class_name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-5">
        <label class="form-label small fw-semibold">Tanggal</label>
        <input type="date" name="date" value="{{ $selectedDate }}" class="form-control rounded-3" required>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-accent w-100">Tampilkan</button>
      </div>
    </form>
  </div>

  @if($selectedClassId)
    @php
      $recordedCount = array_sum($attendanceSummary);
      $notRecordedCount = max(0, $students->count() - $recordedCount);
    @endphp
    <div class="row g-3 mb-4">
      @foreach([
        ['label' => 'Hadir', 'value' => $attendanceSummary['Hadir'], 'color' => 'success', 'icon' => 'bi-person-check'],
        ['label' => 'Sakit', 'value' => $attendanceSummary['Sakit'], 'color' => 'warning', 'icon' => 'bi-thermometer-half'],
        ['label' => 'Izin', 'value' => $attendanceSummary['Izin'], 'color' => 'info', 'icon' => 'bi-envelope-paper'],
        ['label' => 'Alpa', 'value' => $attendanceSummary['Alpa'], 'color' => 'danger', 'icon' => 'bi-person-x'],
      ] as $summary)
        <div class="col-6 col-lg">
          <div class="card-clean p-3 h-100">
            <div class="d-flex align-items-center gap-3">
              <span class="rounded-circle bg-{{ $summary['color'] }} bg-opacity-10 text-{{ $summary['color'] }} d-flex align-items-center justify-content-center"
                style="width: 42px; height: 42px;">
                <i class="bi {{ $summary['icon'] }}"></i>
              </span>
              <div>
                <div class="text-muted small">{{ $summary['label'] }}</div>
                <div class="fw-bold fs-5">{{ $summary['value'] }}</div>
              </div>
            </div>
          </div>
        </div>
      @endforeach
      <div class="col-6 col-lg">
        <div class="card-clean p-3 h-100">
          <div class="d-flex align-items-center gap-3">
            <span class="rounded-circle bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center"
              style="width: 42px; height: 42px;">
              <i class="bi bi-hourglass-split"></i>
            </span>
            <div>
              <div class="text-muted small">Belum Diisi</div>
              <div class="fw-bold fs-5">{{ $notRecordedCount }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <p class="text-muted small mb-2">
      Rekap berdasarkan absensi yang sudah disimpan untuk tanggal {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}.
    </p>
    <div class="card-clean p-4">
      <form method="POST" action="{{ route('attendances.store') }}">
        @csrf
        <input type="hidden" name="school_class_id" value="{{ $selectedClassId }}">
        <input type="hidden" name="date" value="{{ $selectedDate }}">

        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th width="20%">Status Kehadiran</th>
                <th>Catatan</th>
              </tr>
            </thead>
            <tbody>
              @forelse($students as $student)
                @php
                  $att = $existingAttendances->get($student->id);
                  $currentStatus = old('attendances.' . $student->id . '.status', $att->status ?? 'Hadir');
                @endphp
                <tr>
                  <td class="text-muted fw-semibold">{{ $student->nis ?? '-' }}</td>
                  <td class="fw-semibold">{{ $student->name }}</td>
                  <td>
                    <select name="attendances[{{ $student->id }}][status]" class="form-select form-select-sm rounded-3">
                      @foreach(['Hadir', 'Sakit', 'Izin', 'Alpa'] as $status)
                        <option value="{{ $status }}" {{ $currentStatus === $status ? 'selected' : '' }}>
                          {{ $status }}
                        </option>
                      @endforeach
                    </select>
                  </td>
                  <td>
                    <input type="text" name="attendances[{{ $student->id }}][notes]"
                      value="{{ old('attendances.' . $student->id . '.notes', $att->notes ?? '') }}"
                      class="form-control form-control-sm rounded-3" placeholder="Keterangan (opsional)">
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center text-muted py-4">Tidak ada siswa di kelas ini.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if($students->isNotEmpty())
          <div class="d-flex justify-content-end mt-3">
            <button type="submit" class="btn btn-accent">
              <i class="bi bi-save me-1"></i> Simpan Absensi
            </button>
          </div>
        @endif
      </form>
    </div>
  @endif

  <div class="card-clean p-4 mt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h5 class="fw-bold mb-1">Riwayat Absensi Tersimpan</h5>
        <p class="text-muted small mb-0">
          @if($activeYear)
            {{ $activeYear->name }} · Semester {{ $activeYear->semester }}
          @else
            Belum ada tahun ajaran aktif.
          @endif
          @if($selectedClassId)
            · {{ $classes->firstWhere('id', (int) $selectedClassId)?->name ?? 'Kelas terpilih' }} · {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}
          @else
            · Absensi terbaru dari seluruh kelas
          @endif
        </p>
      </div>
      <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2">
        {{ $attendanceHistory->total() }} data
      </span>
    </div>

    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Status</th>
            <th>Catatan</th>
          </tr>
        </thead>
        <tbody>
          @forelse($attendanceHistory as $attendance)
            @php
              $attendanceBadge = match($attendance->status) {
                'Hadir' => 'bg-success bg-opacity-10 text-success',
                'Sakit' => 'bg-warning bg-opacity-25 text-dark',
                'Izin' => 'bg-info bg-opacity-10 text-info',
                default => 'bg-danger bg-opacity-10 text-danger',
              };
            @endphp
            <tr>
              <td class="text-nowrap">{{ $attendance->date->translatedFormat('d M Y') }}</td>
              <td class="text-muted fw-semibold">{{ $attendance->student->nis ?? '-' }}</td>
              <td class="fw-semibold">{{ $attendance->student->name ?? 'Siswa tidak tersedia' }}</td>
              <td>{{ $attendance->schoolClass->name ?? '-' }}</td>
              <td>
                <span class="badge rounded-pill {{ $attendanceBadge }} px-3 py-2">{{ $attendance->status }}</span>
              </td>
              <td class="text-muted">{{ $attendance->notes ?: '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">
                Belum ada absensi tersimpan untuk periode atau filter ini.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="mt-3">{{ $attendanceHistory->links() }}</div>
  </div>
  @endif
@endsection