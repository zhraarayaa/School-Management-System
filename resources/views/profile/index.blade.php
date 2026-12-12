@extends('layouts.app')

@section('title', 'Profil Saya')
@section('breadcrumb', 'Pengaturan / Profil Saya')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-clean p-4">
            <div class="d-flex align-items-center gap-3 pb-4 mb-4 border-bottom">
                <img src="{{ $user->img_url ? asset($user->img_url) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=6366f1&color=fff&size=128' }}"
                     class="rounded-circle object-fit-cover shadow-sm" width="76" height="76" alt="Avatar">
                <div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <div class="text-muted small mb-1">{{ '@' . $user->username }} • {{ $user->email }}</div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 text-uppercase">{{ $user->role }}</span>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-3" value="{{ old('name', $user->name) }}" required autofocus>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Username</label>
                        <input type="text" class="form-control rounded-3 bg-light" value="{{ $user->username }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control rounded-3" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Ganti Foto Profil <small class="text-muted fw-normal">(JPG/PNG, maks 2MB)</small></label>
                        <input type="file" name="photo" class="form-control rounded-3" accept="image/png, image/jpeg">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Password Baru <small class="text-muted fw-normal">(Opsional)</small></label>
                        <input type="password" name="password" class="form-control rounded-3" placeholder="Kosongkan jika tetap">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control rounded-3" placeholder="Ulangi password baru">
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection