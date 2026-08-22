@extends('layouts.app')
@section('page', 'Pendaftaran Akun Siswa')
@section('content')
<div class="card-body login-card-body">
  <div class="text-center mb-3">
    <h5 class="font-weight-bold text-dark mb-1" style="letter-spacing: -0.3px;">Pendaftaran Akun Siswa</h5>
    <p class="text-muted small mb-0">Daftarkan akun menggunakan Nomor Induk Siswa (NIS)</p>
  </div>

  <div class="alert alert-info py-2 px-3 mb-3 border-0" style="background: rgba(14, 165, 233, 0.12); color: #0369a1; border-radius: 10px; font-size: 0.82rem; line-height: 1.45;">
    <i class="fas fa-info-circle mr-1"></i> <strong>Informasi:</strong> Pendaftaran mandiri ini khusus untuk <b>Siswa</b>. Untuk akun <b>Bapak/Ibu Guru</b> dibuatkan langsung oleh <b>Admin Sekolah</b>.
  </div>

  <form action="{{ route('register') }}" method="post">
    @csrf
    <input type="hidden" name="role" value="Siswa">

    <div class="input-group mb-3">
      <input id="nomer" type="text" placeholder="Nomor Induk Siswa (NIS)" class="form-control @error('nomer') is-invalid @enderror" name="nomer" value="{{ old('nomer') }}" onkeypress="return inputAngka(event)" autocomplete="off" autofocus required>
      <div class="input-group-append">
        <div class="input-group-text">
          <span class="fas fa-id-card"></span>
        </div>
      </div>
      @error('nomer')
        <span class="invalid-feedback d-block" role="alert">
          <strong>{{ $message }}</strong>
        </span>
      @enderror
    </div>

    <div class="input-group mb-3">
      <input id="email" type="email" placeholder="{{ __('Alamat E-Mail') }}" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" autocomplete="off" required>
      <div class="input-group-append">
        <div class="input-group-text">
          <span class="fas fa-envelope"></span>
        </div>
      </div>
      @error('email')
        <span class="invalid-feedback d-block" role="alert">
          <strong>{{ $message }}</strong>
        </span>
      @enderror
    </div>

    <div class="input-group mb-3">
      <input id="password" type="password" placeholder="{{ __('Password (Min. 8 Karakter)') }}" class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="new-password" required>
      <div class="input-group-append">
        <div class="input-group-text">
          <span class="fas fa-lock"></span>
        </div>
      </div>
      @error('password')
        <span class="invalid-feedback d-block" role="alert">
          <strong>{{ $message }}</strong>
        </span>
      @enderror
    </div>

    <div class="input-group mb-3">
      <input id="password-confirm" type="password" placeholder="{{ __('Konfirmasi Password') }}" class="form-control" name="password_confirmation" autocomplete="new-password" required>
      <div class="input-group-append">
        <div class="input-group-text">
          <span class="fas fa-check-double"></span>
        </div>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-12">
        <button type="submit" class="btn btn-primary btn-block shadow-sm">
          <i class="fas fa-user-plus mr-1"></i> {{ __('Daftar Akun Siswa') }}
        </button>
      </div>
    </div>

    <div class="text-center pt-2 border-top" style="font-size: 0.85rem;">
      <span class="text-muted">Sudah punya akun?</span>
      <a href="{{ route('login') }}" class="text-primary font-weight-bold ml-1">Masuk di sini</a>
    </div>
  </form>
</div>
@endsection
