@extends('layouts.app')
@section('page', 'Login Authentication')
@section('content')
<div class="card-body login-card-body">
  <div class="text-center mb-3">
    <h5 class="font-weight-bold text-dark mb-1" style="letter-spacing: -0.3px;">Selamat Datang Kembali</h5>
    <p class="text-muted small mb-0">Silakan masuk menggunakan kredensial akun Anda</p>
  </div>

  <form action="{{ route('login') }}" method="post">
    @csrf
    <div class="input-group mb-3">
      <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" placeholder="{{ __('Email / NIS / NIP') }}" name="email" value="{{ old('email') }}" autocomplete="off" autofocus>
      <div class="input-group-append">
        <div class="input-group-text">
          <span class="fas fa-user-shield"></span>
        </div>
      </div>
      @error('email')
        <span class="invalid-feedback" role="alert">
          <strong>{{ $message }}</strong>
        </span>
      @enderror
    </div>

    <div class="input-group mb-3">
      <input id="password" type="password" placeholder="{{ __('Password') }}" class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="current-password">
      <div class="input-group-append">
        <div class="input-group-text">
          <span class="fas fa-lock"></span>
        </div>
      </div>
      @error('password')
        <span class="invalid-feedback" role="alert">
          <strong>{{ $message }}</strong>
        </span>
      @enderror
    </div>

    <div class="row align-items-center mb-3">
      <div class="col-7">
        <div class="icheck-primary">
          <input type="checkbox" id="remember" class="form-check-input" name="remember" {{ old('remember') ? 'checked' : '' }}>
          <label for="remember" class="small text-muted font-weight-bold">
            {{ __('Ingat Saya') }}
          </label>
        </div>
      </div>
      <!-- /.col -->
      <div class="col-5 text-right">
        <button type="submit" id="btn-login" class="btn btn-primary btn-block shadow-sm">
          {{ __('Masuk') }} &nbsp; <i class="fas fa-arrow-right"></i>
        </button>
      </div>
      <!-- /.col -->
    </div>
  </form>

  <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top" style="font-size: 0.84rem;">
    @if (Route::has('password.request'))
      <a class="text-primary font-weight-bold" href="{{ route('password.request') }}">
        <i class="fas fa-key mr-1"></i> {{ __('Lupa Password?') }}
      </a>
    @endif
    <a class="text-secondary font-weight-bold" href="{{ route('register') }}">
      <i class="fas fa-user-graduate mr-1"></i> Daftar Akun Siswa
    </a>
  </div>
</div>
@endsection
@section('script')
  <!-- Validation script handled safely -->
@endsection
