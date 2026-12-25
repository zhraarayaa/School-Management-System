<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Password - School Management System</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      min-height: 100vh;
      background: linear-gradient(135deg, #eef2ff 0%, #e0f2fe 50%, #fce7f3 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
    }

    .auth-card {
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.8);
      border-radius: 22px;
      box-shadow: 0 20px 50px rgba(99, 102, 241, 0.12);
      width: 100%;
      max-width: 430px;
      padding: 2.25rem;
    }

    .btn-accent {
      background: linear-gradient(135deg, #6366f1 0%, #60a5fa 100%);
      border: none;
      color: #ffffff;
      font-weight: 600;
      border-radius: 12px;
      padding: 0.7rem;
      box-shadow: 0 6px 18px rgba(99, 102, 241, 0.25);
    }

    .btn-accent:hover {
      color: #ffffff;
      opacity: 0.95;
    }
  </style>
</head>

<body>
  <div class="auth-card">
    <div class="text-center mb-4">
      <h4 class="fw-bold text-dark mb-1">Lupa Password?</h4>
      <p class="text-muted small mb-0">Masukkan email akun aktifmu untuk menerima tautan reset password.</p>
    </div>

    @if(config('mail.default') === 'log')
      <div class="alert alert-info border-0 rounded-3 small">
        Email masih memakai mode log. Tautan reset dicatat di log aplikasi, belum dikirim ke kotak masuk.
      </div>
    @endif

    @if(session('status'))
      <div class="alert alert-success border-0 rounded-3 small mb-3">
        <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger border-0 rounded-3 small mb-3">
        <ul class="mb-0 ps-3">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label small fw-semibold text-dark">Alamat Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus
          class="form-control rounded-3 py-2" placeholder="nama@email.com">
      </div>

      <button type="submit" class="btn btn-accent w-100 mb-3">
        Kirim Tautan Reset Password
      </button>

      <div class="text-center">
        <a href="{{ route('login') }}" class="text-decoration-none small fw-semibold text-primary">
          <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Login
        </a>
      </div>
    </form>
  </div>
</body>

</html>