<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <style>
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 12px;
      color: #1e293b;
    }

    .header {
      text-align: center;
      border-bottom: 2px solid #6366f1;
      padding-bottom: 8px;
      margin-bottom: 16px;
    }

    .meta td {
      padding: 3px 6px;
    }

    table.grades {
      width: 100%;
      border-collapse: collapse;
      margin-top: 12px;
    }

    table.grades th,
    table.grades td {
      border: 1px solid #cbd5e1;
      padding: 7px;
    }

    table.grades th {
      background: #f1f5f9;
      text-align: left;
    }

    .summary {
      margin-top: 14px;
    }
  </style>
</head>

<body>
  <div class="header">
    <h2 style="margin:0;">LAPORAN HASIL BELAJAR (RAPOR)</h2>
    <small>Gamelab School Management System</small>
  </div>

  <table class="meta">
    <tr>
      <td><strong>Nama Siswa</strong></td>
      <td>: {{ $student->name }}</td>
    </tr>
    <tr>
      <td><strong>NIS</strong></td>
      <td>: {{ $student->nis ?? '-' }}</td>
    </tr>
    <tr>
      <td><strong>Periode</strong></td>
      <td>: {{ $activeYear ? $activeYear->name . ' - ' . $activeYear->semester : 'Aktif' }}</td>
    </tr>
  </table>

  <table class="grades">
    <thead>
      <tr>
        <th>Mata Pelajaran</th>
        <th>Tugas</th>
        <th>UTS</th>
        <th>UAS</th>
        <th>Rata-rata</th>
      </tr>
    </thead>
    <tbody>
      @forelse($grades as $grade)
        <tr>
          <td>{{ $grade->subject->name ?? '-' }}</td>
          <td>{{ number_format($grade->assignment_score, 2) }}</td>
          <td>{{ number_format($grade->midterm_score, 2) }}</td>
          <td>{{ number_format($grade->final_score, 2) }}</td>
          <td>{{ number_format($grade->average_score, 2) }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="5" style="text-align:center;">Belum ada data nilai.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="summary">
    <p><strong>Rata-rata Keseluruhan:</strong> {{ number_format($averageAll, 2) }}</p>
    <p>
      <strong>Rekap Absensi:</strong>
      Hadir: {{ $attendances->hadir ?? 0 }} |
      Sakit: {{ $attendances->sakit ?? 0 }} |
      Izin: {{ $attendances->izin ?? 0 }} |
      Alpa: {{ $attendances->alpa ?? 0 }}
    </p>
  </div>
</body>

</html>