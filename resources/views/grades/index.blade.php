@extends('layouts.app')

@section('title', 'Penilaian Siswa')
@section('breadcrumb', 'Akademik / Penilaian')

@php
  use App\Enums\UserRole;
  $isStudent = auth()->user()->role === UserRole::Student->value;
@endphp

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1">Penilaian / Nilai</h4>
      <p class="text-muted small mb-0">
        {{ $isStudent ? 'Rekap nilai akademik Anda pada periode aktif' : 'Input nilai dan lihat hasil yang sudah tersimpan' }}
      </p>
    </div>
  </div>

  @if($isStudent)
    <div class="card-clean p-4">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>Mata Pelajaran</th>
              <th>Guru</th>
              <th class="text-center">Tugas</th>
              <th class="text-center">UTS</th>
              <th class="text-center">UAS</th>
              <th class="text-center">Rata-rata</th>
              <th>Catatan</th>
            </tr>
          </thead>
          <tbody>
            @forelse($grades as $grade)
              <tr>
                <td class="fw-semibold">{{ $grade->subject->name ?? '-' }}</td>
                <td class="text-muted">{{ $grade->teacher->name ?? '-' }}</td>
                <td class="text-center">{{ number_format($grade->assignment_score, 2) }}</td>
                <td class="text-center">{{ number_format($grade->midterm_score, 2) }}</td>
                <td class="text-center">{{ number_format($grade->final_score, 2) }}</td>
                <td class="text-center">
                  <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                    {{ number_format($grade->average_score, 2) }}
                  </span>
                </td>
                <td class="text-muted small">{{ $grade->notes ?? '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-4">Belum ada nilai yang diinput untuk periode ini.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  @else
    <div class="card-clean p-4 mb-4">
      <form method="GET" action="{{ route('grades.index') }}" class="row g-3 align-items-end">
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
          <label class="form-label small fw-semibold">Mata Pelajaran</label>
          <select name="subject_id" class="form-select rounded-3" required>
            <option value="">-- Pilih Mata Pelajaran --</option>
            @foreach($subjects as $sub)
              <option value="{{ $sub->id }}" {{ (string) $selectedSubjectId === (string) $sub->id ? 'selected' : '' }}>
                {{ $sub->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-accent w-100">Tampilkan</button>
        </div>
      </form>
    </div>

    @if($selectedClassId && $selectedSubjectId)
      <div class="card-clean p-4">
        <form method="POST" action="{{ route('grades.store') }}">
          @csrf
          <input type="hidden" name="school_class_id" value="{{ $selectedClassId }}">
          <input type="hidden" name="subject_id" value="{{ $selectedSubjectId }}">

          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead>
                <tr>
                  <th>NIS</th>
                  <th>Nama Siswa</th>
                  <th width="12%">Tugas</th>
                  <th width="12%">UTS</th>
                  <th width="12%">UAS</th>
                  <th width="12%" class="text-center">Rata-rata</th>
                  <th>Catatan</th>
                </tr>
              </thead>
              <tbody>
                @forelse($students as $student)
                  @php $g = $existingGrades->get($student->id); @endphp
                  <tr>
                    <td class="text-muted fw-semibold">{{ $student->nis ?? '-' }}</td>
                    <td class="fw-semibold">{{ $student->name }}</td>
                    <td>
                      <input type="number" step="0.01" min="0" max="100" name="grades[{{ $student->id }}][assignment_score]"
                        value="{{ old('grades.' . $student->id . '.assignment_score', $g->assignment_score ?? 0) }}"
                        class="form-control form-control-sm rounded-3">
                    </td>
                    <td>
                      <input type="number" step="0.01" min="0" max="100" name="grades[{{ $student->id }}][midterm_score]"
                        value="{{ old('grades.' . $student->id . '.midterm_score', $g->midterm_score ?? 0) }}"
                        class="form-control form-control-sm rounded-3">
                    </td>
                    <td>
                      <input type="number" step="0.01" min="0" max="100" name="grades[{{ $student->id }}][final_score]"
                        value="{{ old('grades.' . $student->id . '.final_score', $g->final_score ?? 0) }}"
                        class="form-control form-control-sm rounded-3">
                    </td>
                    <td class="text-center">
                      <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
                        {{ number_format($g->average_score ?? 0, 2) }}
                      </span>
                    </td>
                    <td>
                      <input type="text" name="grades[{{ $student->id }}][notes]"
                        value="{{ old('grades.' . $student->id . '.notes', $g->notes ?? '') }}"
                        class="form-control form-control-sm rounded-3" placeholder="Opsional">
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="text-center text-muted py-4">Tidak ada siswa di kelas ini.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          @if($students->isNotEmpty())
            <div class="d-flex justify-content-end mt-3">
              <button type="submit" class="btn btn-accent">
                <i class="bi bi-save me-1"></i> Simpan Nilai
              </button>
            </div>
          @endif
        </form>
      </div>
    @endif

    <div class="card-clean p-4 mt-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h5 class="fw-bold mb-1">Nilai Tersimpan</h5>
          <p class="text-muted small mb-0">
            @if($activeYear)
              {{ $activeYear->name }} · Semester {{ $activeYear->semester }}
            @else
              Belum ada tahun ajaran aktif.
            @endif
            @if($selectedClassId || $selectedSubjectId)
              · Hasil mengikuti filter yang dipilih
            @else
              · Seluruh kelas dan mata pelajaran
            @endif
          </p>
        </div>
        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2">
          {{ $recordedGrades->total() }} data
        </span>
      </div>

      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>NIS</th>
              <th>Nama Siswa</th>
              <th>Kelas</th>
              <th>Mata Pelajaran</th>
              <th class="text-center">Tugas</th>
              <th class="text-center">UTS</th>
              <th class="text-center">UAS</th>
              <th class="text-center">Rata-rata</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recordedGrades as $grade)
              <tr>
                <td class="text-muted fw-semibold">{{ $grade->student->nis ?? '-' }}</td>
                <td class="fw-semibold">{{ $grade->student->name ?? 'Siswa tidak tersedia' }}</td>
                <td>{{ $grade->student->schoolClass->name ?? '-' }}</td>
                <td>{{ $grade->subject->name ?? '-' }}</td>
                <td class="text-center">{{ number_format($grade->assignment_score, 2) }}</td>
                <td class="text-center">{{ number_format($grade->midterm_score, 2) }}</td>
                <td class="text-center">{{ number_format($grade->final_score, 2) }}</td>
                <td class="text-center">
                  <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2">
                    {{ number_format($grade->average_score, 2) }}
                  </span>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-4">
                  Belum ada nilai tersimpan untuk periode atau filter ini.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="mt-3">{{ $recordedGrades->links() }}</div>
    </div>
  @endif
@endsection