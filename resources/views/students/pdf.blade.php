<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Siswa - Gamelab</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 30px 32px 48px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            color: #24304a;
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
        }

        .masthead {
            background: #27345f;
            border-bottom: 4px solid #737bf0;
            border-collapse: collapse;
            color: #fff;
            width: 100%;
        }

        .masthead td {
            padding: 16px 20px;
            vertical-align: middle;
            width: 50%;
        }

        .brand-name {
            color: #fff;
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .brand-subtitle {
            color: #cbd5f5;
            font-size: 8px;
            letter-spacing: 1.1px;
            margin-top: 4px;
        }

        .report-kind {
            color: #cbd5f5;
            font-size: 8px;
            letter-spacing: 1.4px;
            text-align: right;
            text-transform: uppercase;
        }

        .report-title {
            color: #fff;
            font-size: 17px;
            font-weight: bold;
            margin: 5px 0 0;
            text-align: right;
        }

        .metadata {
            border-collapse: separate;
            border-spacing: 8px 12px;
            margin: 0 -8px;
            width: 100%;
        }

        .metadata td {
            background: #f4f6fc;
            border: 1px solid #e6eaf4;
            padding: 8px 10px;
            width: 33.33%;
        }

        .metadata-label {
            color: #77819a;
            font-size: 7px;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .metadata-value {
            color: #27345f;
            font-size: 9px;
            font-weight: bold;
            margin-top: 3px;
        }

        .filter-label {
            color: #77819a;
            font-size: 8px;
            font-weight: bold;
            margin: 0 0 6px;
        }

        .filter-chip {
            background: #eef1ff;
            border: 1px solid #e0e5ff;
            color: #4b568e;
            display: inline-block;
            font-size: 7px;
            margin: 0 4px 9px 0;
            padding: 4px 8px;
        }

        .student-table {
            border-collapse: collapse;
            table-layout: fixed;
            width: 100%;
        }

        .student-table thead {
            display: table-header-group;
        }

        .student-table th {
            background: #e9edfc;
            border-bottom: 2px solid #737bf0;
            color: #3c4778;
            font-size: 7px;
            letter-spacing: .5px;
            padding: 9px 7px;
            text-align: left;
            text-transform: uppercase;
        }

        .student-table td {
            border-bottom: 1px solid #e7eaf1;
            color: #34415d;
            font-size: 8px;
            padding: 8px 7px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .student-table tbody tr:nth-child(even) td {
            background: #f8f9fc;
        }

        .student-table tbody tr {
            page-break-inside: avoid;
        }

        .number-cell,
        .gender-cell {
            text-align: center !important;
        }

        .nis-cell {
            color: #4654a0 !important;
            font-weight: bold;
        }

        .status {
            font-size: 7px;
            font-weight: bold;
            padding: 3px 7px;
        }

        .status-active {
            background: #e4f5ee;
            color: #18764f;
        }

        .status-graduated {
            background: #e6f0ff;
            color: #2857a6;
        }

        .status-other {
            background: #fff2df;
            color: #9a5d0c;
        }

        .empty-row {
            color: #77819a !important;
            padding: 20px !important;
            text-align: center;
        }

        .footer {
            border-top: 1px solid #dfe4ef;
            bottom: -31px;
            color: #77819a;
            font-size: 7px;
            left: 0;
            padding-top: 7px;
            position: fixed;
            right: 0;
        }

        .page-number {
            float: right;
        }
    </style>
</head>

<body>
    <table class="masthead">
        <tr>
            <td>
                <div class="brand-name">GAMELAB</div>
                <div class="brand-subtitle">SCHOOL MANAGEMENT SYSTEM</div>
            </td>
            <td>
                <div class="report-kind">Laporan Akademik</div>
                <h1 class="report-title">Rekapitulasi Data Siswa</h1>
            </td>
        </tr>
    </table>

    <table class="metadata">
        <tr>
            <td>
                <div class="metadata-label">Total Siswa</div>
                <div class="metadata-value">{{ $students->count() }} siswa</div>
            </td>
            <td>
                <div class="metadata-label">Tanggal Dicetak</div>
                <div class="metadata-value">{{ $generatedAt->translatedFormat('j M Y, H:i') }} WIB</div>
            </td>
            <td>
                <div class="metadata-label">Dicetak Oleh</div>
                <div class="metadata-value">{{ $printedBy->name }}</div>
            </td>
        </tr>
    </table>

    <p class="filter-label">CAKUPAN LAPORAN</p>
    @foreach($filters as $filter)
        <span class="filter-chip">{{ $filter }}</span>
    @endforeach

    <table class="student-table">
        <thead>
            <tr>
                <th class="number-cell" style="width: 5%;">No</th>
                <th style="width: 13%;">NIS</th>
                <th style="width: 22%;">Nama Lengkap</th>
                <th style="width: 14%;">Kelas</th>
                <th class="gender-cell" style="width: 12%;">Jenis Kelamin</th>
                <th style="width: 14%;">Tanggal Lahir</th>
                <th style="width: 20%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $index => $student)
                @php
                    $statusValue = $student->status instanceof \App\Enums\StudentStatus
                        ? $student->status->value
                        : ($student->status ?? '-');
                    $statusClass = match ($statusValue) {
                        \App\Enums\StudentStatus::Aktif->value => 'status-active',
                        \App\Enums\StudentStatus::Lulus->value => 'status-graduated',
                        default => 'status-other',
                    };
                    $genderLabel = match ($student->gender) {
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                        default => '-',
                    };
                @endphp
                <tr>
                    <td class="number-cell">{{ $index + 1 }}</td>
                    <td class="nis-cell">{{ $student->nis ?: '-' }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->schoolClass->name ?? '-' }}</td>
                    <td class="gender-cell">{{ $genderLabel }}</td>
                    <td>{{ $student->birth_date?->translatedFormat('j M Y') ?? '-' }}</td>
                    <td><span class="status {{ $statusClass }}">{{ $statusValue }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-row">Tidak ada data siswa untuk cakupan laporan yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen resmi internal · Gamelab School Management System
        <span class="page-number">Rekapitulasi Data Siswa</span>
    </div>
</body>

</html>
