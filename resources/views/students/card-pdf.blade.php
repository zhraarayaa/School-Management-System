<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <style>
    body {
      font-family: DejaVu Sans, sans-serif;
      margin: 0;
      padding: 10px;
      background: #eef2ff;
    }

    .card {
      border: 1px solid #c7d2fe;
      border-radius: 10px;
      background: #ffffff;
      padding: 12px;
    }

    .title {
      font-size: 10px;
      font-weight: bold;
      color: #4f46e5;
      text-transform: uppercase;
      margin-bottom: 8px;
    }

    .name {
      font-size: 13px;
      font-weight: bold;
      color: #0f172a;
      margin-bottom: 4px;
    }

    .meta {
      font-size: 9.5px;
      color: #475569;
      line-height: 1.5;
    }
  </style>
</head>

<body>
  <div class="card">
    <div class="title">Kartu Pelajar • Gamelab SMS</div>
    <div class="name">{{ $student->name }}</div>
    <div class="meta">
      <div>NIS: {{ $student->nis ?? '-' }}</div>
      <div>Kelas: {{ $student->schoolClass->name ?? $student->schoolClass->class_name ?? '-' }}</div>
      <div>Status: {{ $student->status instanceof \App\Enums\StudentStatus ? $student->status->value : ($student->status ?? 'Aktif') }}</div>
    </div>
  </div>
</body>

</html>