<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pratinjau Laporan Siswa - Gamelab</title>
    @vite(['resources/css/app.css'])
    <style>
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 12% 18%, rgba(244, 114, 182, .12), transparent 34%),
                radial-gradient(circle at 88% 12%, rgba(99, 102, 241, .14), transparent 40%),
                #f4f7fe;
            color: #1e293b;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .preview-shell {
            width: min(100% - 2rem, 1180px);
            margin: 2rem auto;
        }

        .preview-panel {
            background: rgba(255, 255, 255, .96);
            border: 1px solid #e8ebf5;
            border-radius: 22px;
            box-shadow: 0 16px 45px rgba(51, 65, 110, .09);
        }

        .btn-accent {
            background: linear-gradient(135deg, #6366f1, #60a5fa);
            border: 0;
            color: #fff;
        }

        .btn-accent:hover {
            color: #fff;
            filter: brightness(.97);
        }

        .brand-name {
            color: #3542a5;
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .12em;
        }

        .report-meta {
            color: #64748b;
            font-size: .82rem;
        }

        .pdf-frame {
            background: #f1f3f9;
            border: 0;
            border-radius: 14px;
            display: block;
            height: min(76vh, 900px);
            min-height: 520px;
            width: 100%;
        }

        @media (max-width: 575.98px) {
            .preview-shell {
                width: min(100% - 1rem, 1180px);
                margin: 1rem auto;
            }

            .preview-panel {
                padding: 1rem !important;
            }

            .pdf-frame {
                height: 70vh;
                min-height: 420px;
            }
        }

        @media print {
            body {
                background: #fff;
            }

            .preview-shell {
                margin: 0;
                width: 100%;
            }

            .preview-actions,
            .back-link {
                display: none !important;
            }

            .preview-panel {
                border: 0;
                box-shadow: none;
                padding: 0 !important;
            }
        }
    </style>
</head>

<body>
    <main class="preview-shell">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <a href="{{ route('students.index', request()->query()) }}"
                    class="back-link text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Siswa
                </a>
                <div class="brand-name mt-3">GAMELAB <span class="text-muted fw-normal">/ SCHOOL MANAGEMENT SYSTEM</span></div>
                <h1 class="h4 fw-bold mt-2 mb-1">Pratinjau Laporan Data Siswa</h1>
                <p class="report-meta mb-0">{{ $studentCount }} siswa · {{ now()->translatedFormat('j M Y, H:i') }}</p>
            </div>
            <div class="preview-actions d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-light border rounded-3" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Cetak
                </button>
                <a href="{{ route('students.export.pdf', request()->query()) }}"
                    class="btn btn-accent rounded-3 px-4 py-2 fw-semibold">
                    <i class="bi bi-download me-2"></i>Unduh PDF
                </a>
            </div>
        </div>

        <section class="preview-panel p-4 p-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-4">
                <div>
                    <div class="text-uppercase small fw-bold text-primary mb-1">Laporan Akademik</div>
                    <h2 class="h5 fw-bold mb-1">Rekapitulasi Data Siswa</h2>
                    <p class="report-meta mb-0">Data siswa tersimpan pada Gamelab School Management System.</p>
                </div>
                <div class="text-md-end report-meta">
                    <div><strong class="text-dark">Total data</strong> {{ $studentCount }} siswa</div>
                    <div><strong class="text-dark">Dibuat</strong> {{ now()->translatedFormat('j M Y, H:i') }}</div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-4">
                @foreach($filters as $filter)
                    <span class="badge rounded-pill bg-light text-secondary border px-3 py-2">{{ $filter }}</span>
                @endforeach
            </div>

            <iframe class="pdf-frame" title="Pratinjau PDF laporan data siswa"
                src="{{ route('students.export.pdf.stream', request()->query()) }}"></iframe>
        </section>
    </main>
</body>

</html>
