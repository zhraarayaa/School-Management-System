@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('breadcrumb', 'Sistem / Log Aktivitas')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1">Log Aktivitas Sistem</h4>
      <p class="text-muted small mb-0">Riwayat perubahan data oleh pengguna (khusus Admin)</p>
    </div>
  </div>

  <div class="card-clean p-4 mb-4">
    <form method="GET" action="{{ route('activity-logs.index') }}" class="row g-3 align-items-end">
      <div class="col-md-5">
        <label class="form-label small fw-semibold">Cari Pengguna / Aktivitas</label>
        <input type="text" name="search" value="{{ request('search') }}" class="form-control rounded-3"
          placeholder="Nama user atau deskripsi...">
      </div>
      <div class="col-md-4">
        <label class="form-label small fw-semibold">Aksi</label>
        <select name="action" class="form-select rounded-3">
          <option value="">-- Semua Aksi --</option>
          @foreach(['create', 'update', 'archive', 'restore', 'force_delete', 'login', 'logout', 'password_reset_request', 'password_reset'] as $act)
            <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>
              {{ ucfirst($act) }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2 justify-content-end">
        <button type="submit" class="btn btn-accent btn-search" title="Cari" aria-label="Cari">
          <i class="bi bi-search" aria-hidden="true"></i>
        </button>
        <a href="{{ route('activity-logs.index') }}" class="btn btn-light border rounded-3">Reset</a>
      </div>
    </form>
  </div>

  <div class="card-clean p-4">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Waktu</th>
            <th>Pengguna</th>
            <th>Aksi</th>
            <th>Deskripsi</th>
            <th>IP Address</th>
          </tr>
        </thead>
        <tbody>
          @forelse($logs as $log)
            @php
              $badgeClass = match ($log->action) {
                'create' => 'bg-success bg-opacity-10 text-success',
                'update' => 'bg-primary bg-opacity-10 text-primary',
                'archive' => 'bg-danger bg-opacity-10 text-danger',
                default => 'bg-secondary bg-opacity-10 text-secondary',
              };
            @endphp
            <tr>
              <td class="text-muted small">{{ $log->created_at->format('d M Y, H:i') }}</td>
              <td class="fw-semibold">{{ $log->user->name ?? 'System' }}</td>
              <td>
                <span class="badge {{ $badgeClass }} text-uppercase px-2 py-1 rounded-pill" style="font-size: 10px;">
                  {{ $log->action }}
                </span>
              </td>
              <td>{{ $log->description ?? '-' }}</td>
              <td class="text-muted small">{{ $log->ip_address ?? '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">Belum ada log aktivitas.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $logs->links() }}
    </div>
  </div>
@endsection