<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password - School Management System</title>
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
      <h4 class="fw-bold text-dark mb-1">Buat Password Baru</h4>
      <p class="text-muted small mb-0">Silakan masukkan password baru untuk akunmu (minimal 8 karakter).</p>
    </div>

    @if($errors->any())
      <div class="alert alert-danger border-0 rounded-3 small mb-3">
        <ul class="mb-0 ps-3">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">

      <div class="mb-3">
        <label class="form-label small fw-semibold text-dark">Alamat Email</label>
        <input type="email" name="email" value="{{ old('email', $email) }}" required class="form-control rounded-3 py-2"
          placeholder="nama@email.com">
      </div>

      <div class="mb-3">
        <label class="form-label small fw-semibold text-dark">Password Baru</label>
        <input type="password" name="password" required class="form-control rounded-3 py-2"
          placeholder="Minimal 8 karakter">
      </div>

      <div class="mb-4">
        <label class="form-label small fw-semibold text-dark">Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" required class="form-control rounded-3 py-2"
          placeholder="Ulangi password baru">
      </div>

      <button type="submit" class="btn btn-accent w-100">
        Simpan Password Baru
      </button>
    </form>
  </div>
</body>

</html>