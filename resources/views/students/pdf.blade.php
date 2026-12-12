<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Siswa - Gamelab</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #6366f1;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .header h2 {
            margin: 0;
            color: #1e293b;
            font-size: 18px;
        }
        .header p {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 11px;
        }
        .meta {
            margin-bottom: 12px;
            font-size: 11px;
            color: #475569;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #6366f1;
            color: #ffffff;
            text-align: left;
            padding: 8px 10px;
            font-size: 11px;
            text-transform: uppercase;
        }
        td {
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 10px;
            font-size: 11.5px;
        }
        tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-aktif {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-nonaktif {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .footer {
            margin-top: 24px;
            text-align: right;
            font-size: 11px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>GAMELAB — SCHOOL MANAGEMENT SYSTEM</h2>
        <p>Laporan Rekapitulasi Data Siswa Akademik</p>
    </div>

    <div class="meta">
        Tanggal Cetak: <strong>{{ date('d M Y, H:i') }} WIB</strong> • Total Siswa: <strong>{{ $students->count() }} Siswa</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">NIS</th>
                <th style="width: 30%;">Nama Lengkap</th>
                <th style="width: 18%;">Kelas</th>
                <th style="width: 17%;">Jenis Kelamin</th>
                <th style="width: 15%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $student->nis }}</strong></td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->schoolClass->name ?? '-' }}</td>
                    <td>{{ $student->gender === 'L' ? 'Laki-laki' : ($student->gender === 'P' ? 'Perempuan' : ($student->gender ?? '-')) }}</td>
                    <td>
                        <span class="badge {{ strtolower($student->status ?? '') === 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                            {{ ucfirst($student->status ?? 'Aktif') }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 16px;">Belum ada data siswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh: {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
    </div>

</body>
</html>