<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - School Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #eef2ff 0%, #e0f2fe 50%, #fce7f3 100%);
            padding: 20px;
        }

        .auth-container {
            position: relative;
            width: 850px;
            max-width: 100%;
            height: 520px;
            background: #ffffff;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(99, 102, 241, 0.14);
            overflow: hidden;
        }

        /* =========================================
           FORM & INFO BOXES (KIRI & KANAN)
           ========================================= */
        .form-box {
            position: absolute;
            right: 0;
            width: 50%;
            height: 100%;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #1e293b;
            text-align: center;
            padding: 40px;
            z-index: 1;
            transition: 0.6s ease-in-out 1.1s, visibility 0s 1s;
        }

        .auth-container.active .form-box.login {
            visibility: hidden;
        }

        .form-box.info-panel {
            visibility: hidden;
        }

        .auth-container.active .form-box.info-panel {
            right: 50%;
            visibility: visible;
        }

        form {
            width: 100%;
        }

        .form-box h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 6px;
            color: #1e293b;
        }

        .subtitle {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 22px;
        }

        .alert-msg {
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 12.5px;
            margin-bottom: 14px;
            text-align: left;
        }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }

        .input-box {
            position: relative;
            margin: 16px 0;
        }

        .input-box input {
            width: 100%;
            padding: 13px 45px 13px 18px;
            background: #f1f5f9;
            border-radius: 12px;
            border: 1.5px solid transparent;
            outline: none;
            font-size: 14px;
            color: #1e293b;
            font-weight: 500;
            transition: all 0.25s ease;
        }

        .input-box input::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }

        .input-box input:focus {
            background: #ffffff;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
        }

        .input-box i {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #64748b;
        }

        .forgot-link-wrap {
            display: flex;
            justify-content: flex-end;
            margin-top: -6px;
            margin-bottom: 10px;
        }

        .forgot-link {
            font-size: 12.5px;
            font-weight: 600;
            color: #6366f1;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            color: #4f46e5;
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            height: 46px;
            margin-top: 4px;
            background: linear-gradient(135deg, #6366f1 0%, #60a5fa 100%);
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.28);
            border: none;
            cursor: pointer;
            font-size: 15px;
            color: #ffffff;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(99, 102, 241, 0.36);
        }

        /* Kartu Daftar Akun Demo pada Panel Kedua */
        .demo-list {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
            text-align: left;
            margin-top: 6px;
        }

        .demo-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .demo-item:hover {
            border-color: #818cf8;
            background: #eef2ff;
            transform: translateX(3px);
        }

        .demo-role {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
        }

        .demo-cred {
            font-size: 12px;
            color: #6366f1;
            font-weight: 600;
        }

        /* =========================================
           SLIDING CURVED OVERLAY PANEL (SEPERTI VIDEO)
           ========================================= */
        .toggle-box {
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .toggle-box::before {
            content: '';
            position: absolute;
            left: -250%;
            width: 300%;
            height: 100%;
            background: linear-gradient(135deg, #6366f1 0%, #60a5fa 60%, #a5b4fc 100%);
            border-radius: 150px;
            z-index: 2;
            transition: 1.6s cubic-bezier(0.68, -0.15, 0.27, 1.15);
        }

        .auth-container.active .toggle-box::before {
            left: 50%;
        }

        .toggle-panel {
            position: absolute;
            width: 50%;
            height: 100%;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px;
            z-index: 2;
            transition: 0.6s ease-in-out;
        }

        .toggle-panel.toggle-left {
            left: 0;
            transition-delay: 1.1s;
        }

        .auth-container.active .toggle-panel.toggle-left {
            left: -50%;
            transition-delay: 0.5s;
        }

        .toggle-panel.toggle-right {
            right: -50%;
            transition-delay: 0.5s;
        }

        .auth-container.active .toggle-panel.toggle-right {
            right: 0;
            transition-delay: 1.1s;
        }

        .brand-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            margin-bottom: 14px;
        }

        .toggle-panel h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .toggle-panel p {
            font-size: 13.5px;
            line-height: 1.5;
            opacity: 0.92;
            margin-bottom: 22px;
        }

        .btn-outline-white {
            width: 170px;
            height: 44px;
            background: transparent;
            border: 2px solid #ffffff;
            border-radius: 12px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .btn-outline-white:hover {
            background: #ffffff;
            color: #6366f1;
        }

        /* Responsif Mobile */
        @media screen and (max-width: 720px) {
            .auth-container {
                height: 620px;
            }

            .form-box {
                bottom: 0;
                width: 100%;
                height: 70%;
                padding: 28px;
            }

            .auth-container.active .form-box.info-panel {
                right: 0;
                bottom: 30%;
            }

            .toggle-box::before {
                left: 0;
                top: -270%;
                width: 100%;
                height: 300%;
                border-radius: 20vw;
            }

            .auth-container.active .toggle-box::before {
                left: 0;
                top: 70%;
            }

            .toggle-panel {
                width: 100%;
                height: 30%;
                padding: 20px;
            }

            .toggle-panel.toggle-left {
                top: 0;
            }

            .auth-container.active .toggle-panel.toggle-left {
                left: 0;
                top: -30%;
            }

            .toggle-panel.toggle-right {
                right: 0;
                bottom: -30%;
            }

            .auth-container.active .toggle-panel.toggle-right {
                bottom: 0;
            }
        }
    </style>
</head>

<body>

    <div class="auth-container" id="authContainer">
        <!-- Panel Form Login (Kanan saat awal) -->
        <div class="form-box login">
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <h1>Login</h1>
                <p class="subtitle">Masuk ke sistem manajemen akademik sekolah</p>

                @if(session('success'))
                    <div class="alert-msg alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert-msg alert-error">{{ $errors->first() }}</div>
                @endif

                <div class="input-box">
                    <input type="text" id="usernameInput" name="username" placeholder="Username *"
                        value="{{ old('username') }}" required autofocus>
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="input-box">
                    <input type="password" id="passwordInput" name="password" placeholder="Password *" required>
                    <i class="bi bi-lock-fill"></i>
                </div>

                <div class="forgot-link-wrap">
                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa Password?</a>
                </div>

                <button type="submit" class="btn-submit">Login</button>
            </form>
        </div>

        <!-- Panel Kedua: Daftar Akun Uji Coba (Muncul saat tombol Akun Demo diklik) -->
        <div class="form-box info-panel">
            <h1>Akun Demo</h1>
            <p class="subtitle">Klik salah satu akun di bawah untuk mengisi otomatis</p>

            <div class="demo-list">
                <div class="demo-item" onclick="fillDemo('admin', 'password123')">
                    <div>
                        <div class="demo-role">Administrator</div>
                        <small style="color:#64748b;font-size:11px;">Full CRUD semua data master</small>
                    </div>
                    <span class="demo-cred">admin</span>
                </div>

                <div class="demo-item" onclick="fillDemo('guru1', 'password123')">
                    <div>
                        <div class="demo-role">Guru (Teacher)</div>
                        <small style="color:#64748b;font-size:11px;">Portal pendidik & read-only data</small>
                    </div>
                    <span class="demo-cred">guru1</span>
                </div>

                <div class="demo-item" onclick="fillDemo('siswa1', 'password123')">
                    <div>
                        <div class="demo-role">Siswa (Student)</div>
                        <small style="color:#64748b;font-size:11px;">Kartu pelajar & teman sekelas</small>
                    </div>
                    <span class="demo-cred">siswa1</span>
                </div>
            </div>
        </div>

        <!-- Sliding Curved Blue-Indigo Panel -->
        <div class="toggle-box">
            <div class="toggle-panel toggle-left">
                <span class="brand-badge"><i class="bi bi-mortarboard-fill"></i> GAMELAB</span>
                <h1>Hello, Welcome!</h1>
                <p>Belum tahu akun uji coba untuk masuk ke sistem sekolah?</p>
                <button type="button" class="btn-outline-white" id="showInfoBtn">Akun Demo</button>
            </div>

            <div class="toggle-panel toggle-right">
                <span class="brand-badge"><i class="bi bi-mortarboard-fill"></i> GAMELAB</span>
                <h1>Welcome Back!</h1>
                <p>Sudah memilih akun? Kembali ke halaman masuk untuk mulai mengelola data.</p>
                <button type="button" class="btn-outline-white" id="showLoginBtn">Login</button>
            </div>
        </div>
    </div>

    <script>
        const container = document.getElementById('authContainer');
        const showInfoBtn = document.getElementById('showInfoBtn');
        const showLoginBtn = document.getElementById('showLoginBtn');

        showInfoBtn.addEventListener('click', () => {
            container.classList.add('active');
        });

        showLoginBtn.addEventListener('click', () => {
            container.classList.remove('active');
        });

        // Klik kartu akun demo -> otomatis mengisi username & password lalu kembali ke form Login
        function fillDemo(username, password) {
            document.getElementById('usernameInput').value = username;
            document.getElementById('passwordInput').value = password;
            container.classList.remove('active');
        }
    </script>
</body>

</html>