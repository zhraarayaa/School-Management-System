<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kartu Pelajar {{ $student->name }} - Gamelab</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
            width: min(100% - 2rem, 1020px);
            margin: 3rem auto;
        }

        .preview-panel {
            background: rgba(255, 255, 255, .92);
            border: 1px solid #e8ebf5;
            border-radius: 22px;
            box-shadow: 0 16px 45px rgba(51, 65, 110, .09);
        }

        .card-artwork {
            display: block;
            width: 100%;
            height: auto;
            filter: drop-shadow(0 18px 26px rgba(44, 62, 120, .16));
        }

        .btn-accent {
            background: linear-gradient(135deg, #6366f1, #60a5fa);
            border: 0;
            color: white;
            font-weight: 600;
        }

        .btn-accent:hover {
            color: white;
            filter: brightness(.97);
        }

        @media (max-width: 575.98px) {
            .preview-shell {
                width: min(100% - 1rem, 1020px);
                margin: 1rem auto;
            }

            .preview-panel {
                padding: 1rem !important;
            }
        }
    </style>
</head>

<body>
    <main class="preview-shell">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <a href="{{ route('students.index') }}" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Siswa
                </a>
                <h1 class="h4 fw-bold mt-2 mb-1">Kartu Pelajar</h1>
                <p class="text-muted small mb-0">Pratinjau kartu untuk {{ $student->name }}. Unduh JPG jika diperlukan.</p>
            </div>
            <button type="button" class="btn btn-accent rounded-3 px-4 py-2" id="downloadStudentCard">
                <i class="bi bi-download me-2"></i>Unduh JPG
            </button>
        </div>

        <section class="preview-panel p-4 p-md-5">
            <img id="studentCardJpgPreview" class="card-artwork d-none" alt="Kartu Pelajar {{ $student->name }}">
            <svg id="studentCardArtwork" class="card-artwork" xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink" width="1010" height="638" viewBox="0 0 1010 638"
                role="img" aria-labelledby="studentCardTitle studentCardDescription">
                <title id="studentCardTitle">Kartu Pelajar {{ $student->name }}</title>
                <desc id="studentCardDescription">Kartu identitas siswa Gamelab School Management System</desc>
                <defs>
                    <linearGradient id="headerGradient" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#4f46e5" />
                        <stop offset="58%" stop-color="#3989e8" />
                        <stop offset="100%" stop-color="#42c7d7" />
                    </linearGradient>
                    <linearGradient id="accentGradient" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#f9a8d4" />
                        <stop offset="100%" stop-color="#c4b5fd" />
                    </linearGradient>
                    <clipPath id="studentPhotoClip">
                        <rect x="64" y="221" width="226" height="270" rx="22" />
                    </clipPath>
                    <pattern id="cardPattern" width="28" height="28" patternUnits="userSpaceOnUse">
                        <circle cx="3" cy="3" r="1.5" fill="#dbeafe" />
                    </pattern>
                </defs>

                <rect x="5" y="5" width="1000" height="628" rx="42" fill="#fff" stroke="#dbe4f3" stroke-width="4" />
                <rect x="7" y="7" width="996" height="184" rx="39" fill="url(#headerGradient)" />
                <path d="M7 154 C245 224 540 146 1003 174 L1003 215 L7 215 Z" fill="#fff" opacity=".12" />
                <circle cx="917" cy="74" r="122" fill="#fff" opacity=".08" />
                <circle cx="853" cy="168" r="78" fill="url(#accentGradient)" opacity=".34" />

                <g transform="translate(55 32)">
                    <image x="0" y="0" width="88" height="88" preserveAspectRatio="xMidYMid meet"
                        href="{{ $logoDataUri }}" xlink:href="{{ $logoDataUri }}" />
                    <text x="0" y="137" fill="#fff" font-family="Arial, sans-serif" font-size="16" font-weight="700"
                        letter-spacing="1.5">GAMELAB SCHOOL</text>
                </g>

                <text x="372" y="80" fill="#fff" font-family="Arial, sans-serif" font-size="27" font-weight="700"
                    letter-spacing="2">KARTU PELAJAR</text>
                <text x="373" y="116" fill="#eaf4ff" font-family="Arial, sans-serif" font-size="17"
                    letter-spacing="2">STUDENT IDENTITY CARD</text>
                <rect x="797" y="66" width="144" height="43" rx="21" fill="#fff" opacity=".18" />
                <text x="869" y="94" fill="#fff" text-anchor="middle" font-family="Arial, sans-serif"
                    font-size="17" font-weight="700">IDENTITAS SISWA</text>

                <rect x="48" y="205" width="258" height="302" rx="28" fill="#eef2ff" />
                @if($photoDataUri)
                    <image x="64" y="221" width="226" height="270" preserveAspectRatio="xMidYMid slice"
                        clip-path="url(#studentPhotoClip)" href="{{ $photoDataUri }}"
                        xlink:href="{{ $photoDataUri }}" />
                @else
                    <rect x="64" y="221" width="226" height="270" rx="22" fill="url(#headerGradient)" />
                    <circle cx="177" cy="321" r="68" fill="#fff" opacity=".18" />
                    <text x="177" y="343" text-anchor="middle" fill="#fff" font-family="Arial, sans-serif"
                        font-size="62" font-weight="700">{{ $initials ?: 'GS' }}</text>
                @endif
                <rect x="64" y="221" width="226" height="270" rx="22" fill="none" stroke="#fff" stroke-width="7" />

                <rect x="342" y="207" width="4" height="299" rx="2" fill="#e8edf7" />
                <text x="382" y="248" fill="#818da5" font-family="Arial, sans-serif" font-size="16"
                    font-weight="700" letter-spacing="2">NAMA LENGKAP</text>
                <text x="380" y="294" fill="#18243a" font-family="Arial, sans-serif" font-size="34"
                    font-weight="700" textLength="{{ min(560, max(240, mb_strlen($student->name) * 19)) }}"
                    lengthAdjust="spacingAndGlyphs">{{ $student->name }}</text>

                <text x="382" y="349" fill="#818da5" font-family="Arial, sans-serif" font-size="15"
                    font-weight="700" letter-spacing="1.5">NIS</text>
                <text x="382" y="381" fill="#273750" font-family="Arial, sans-serif" font-size="24"
                    font-weight="700">{{ $student->nis ?: '-' }}</text>
                <text x="656" y="349" fill="#818da5" font-family="Arial, sans-serif" font-size="15"
                    font-weight="700" letter-spacing="1.5">KELAS</text>
                <text x="656" y="381" fill="#273750" font-family="Arial, sans-serif" font-size="23"
                    font-weight="700">{{ $student->schoolClass->name ?? '-' }}</text>

                <text x="382" y="430" fill="#818da5" font-family="Arial, sans-serif" font-size="15"
                    font-weight="700" letter-spacing="1.5">JENIS KELAMIN</text>
                <text x="382" y="462" fill="#273750" font-family="Arial, sans-serif" font-size="20">
                    {{ $student->gender === 'P' ? 'Perempuan' : 'Laki-laki' }}
                </text>
                <text x="656" y="430" fill="#818da5" font-family="Arial, sans-serif" font-size="15"
                    font-weight="700" letter-spacing="1.5">TANGGAL LAHIR</text>
                <text x="656" y="462" fill="#273750" font-family="Arial, sans-serif" font-size="20">
                    {{ $student->birth_date?->translatedFormat('d M Y') ?? '-' }}
                </text>

                <rect x="64" y="535" width="882" height="1.5" fill="#e7edf5" />
                <rect x="64" y="558" width="139" height="39" rx="19" fill="#e8f7f1" />
                <circle cx="86" cy="577" r="6" fill="{{ $status === 'Aktif' ? '#10b981' : '#f59e0b' }}" />
                <text x="103" y="583" fill="#246b57" font-family="Arial, sans-serif" font-size="16"
                    font-weight="700">{{ mb_strtoupper($status) }}</text>
                <text x="227" y="582" fill="#7b879b" font-family="Arial, sans-serif" font-size="15">
                    TAHUN AJARAN {{ $activeYear ? $activeYear->name.' · '.$activeYear->semester : '-' }}
                </text>
                <rect x="817" y="558" width="129" height="39" rx="19" fill="#f2f4ff" />
                <text x="881" y="583" fill="#5b63b7" text-anchor="middle" font-family="Arial, sans-serif"
                    font-size="15" font-weight="700">GAMELAB ID</text>
                <rect x="5" y="619" width="1000" height="14" rx="7" fill="url(#headerGradient)" />
            </svg>
        </section>

        <p id="downloadMessage" class="small text-danger mt-3 mb-0" role="status" aria-live="polite"></p>
    </main>

    <script>
        const downloadButton = document.getElementById('downloadStudentCard');
        const downloadMessage = document.getElementById('downloadMessage');
        const studentCardSvg = document.getElementById('studentCardArtwork');
        const studentCardPreview = document.getElementById('studentCardJpgPreview');
        let studentCardJpg = null;
        let studentCardPreviewUrl = null;

        function prepareStudentCardJpg() {
            downloadButton.disabled = true;
            downloadMessage.textContent = '';
            const svg = document.getElementById('studentCardArtwork');
            const svgData = new XMLSerializer().serializeToString(svg);
            const svgUrl = URL.createObjectURL(new Blob([svgData], { type: 'image/svg+xml;charset=utf-8' }));
            const image = new Image();

            image.onload = function () {
                const canvas = document.createElement('canvas');
                canvas.width = 3030;
                canvas.height = 1914;
                const context = canvas.getContext('2d');
                if (!context) {
                    URL.revokeObjectURL(svgUrl);
                    downloadButton.disabled = false;
                    downloadMessage.textContent = 'Browser tidak dapat menyiapkan gambar kartu.';
                    return;
                }

                context.fillStyle = '#ffffff';
                context.fillRect(0, 0, canvas.width, canvas.height);
                context.drawImage(image, 0, 0, canvas.width, canvas.height);
                URL.revokeObjectURL(svgUrl);

                canvas.toBlob(function (jpgBlob) {
                    if (!jpgBlob) {
                        downloadButton.disabled = false;
                        downloadMessage.textContent = 'Gambar JPG gagal dibuat. Silakan coba lagi.';
                        return;
                    }

                    studentCardJpg = jpgBlob;
                    studentCardPreviewUrl = URL.createObjectURL(jpgBlob);
                    studentCardPreview.src = studentCardPreviewUrl;
                    studentCardPreview.classList.remove('d-none');
                    studentCardSvg.classList.add('d-none');
                    downloadButton.disabled = false;
                }, 'image/jpeg', 0.94);
            };

            image.onerror = function () {
                URL.revokeObjectURL(svgUrl);
                downloadButton.disabled = false;
                downloadMessage.textContent = 'Pratinjau JPG gagal dibuat. Kartu tetap dapat dilihat di atas; silakan coba lagi untuk mengunduh.';
            };

            image.src = svgUrl;
        }

        downloadButton.addEventListener('click', function () {
            if (!studentCardJpg) {
                prepareStudentCardJpg();
                return;
            }

            const downloadUrl = URL.createObjectURL(studentCardJpg);
            const link = document.createElement('a');
            link.href = downloadUrl;
            link.download = @json($downloadName);
            link.click();
            setTimeout(() => URL.revokeObjectURL(downloadUrl), 1000);
        });

        window.addEventListener('beforeunload', function () {
            if (studentCardPreviewUrl) URL.revokeObjectURL(studentCardPreviewUrl);
        });

        prepareStudentCardJpg();
    </script>
</body>

</html>
