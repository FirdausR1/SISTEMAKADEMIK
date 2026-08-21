<!DOCTYPE html>
<html lang="id">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
  <title>{{ isset($sekolah_setting) && $sekolah_setting->nama_sekolah ? $sekolah_setting->nama_sekolah : 'Sistem Informasi Akademik Sekolah' }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('plugins/toastr/toastr.min.css') }}">
  <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
  <link rel="shortcut icon" href="{{ isset($sekolah_setting) && $sekolah_setting->logo ? asset($sekolah_setting->logo) : asset('img/favicon.ico') }}">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="{{ asset('dist/css/custom-modern.css') }}">
  
  <style>
    :root {
      --login-grad-start: #0284c7;
      --login-grad-mid: #2563eb;
      --login-grad-end: #06b6d4;
    }

    body.login-page {
      min-height: 100vh;
      font-family: 'Plus Jakarta Sans', sans-serif !important;
      background: linear-gradient(135deg, #0284c7 0%, #2563eb 50%, #06b6d4 100%) !important;
      background-size: 200% 200% !important;
      animation: gradientShift 15s ease infinite !important;
      position: relative;
      overflow-x: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    @if(isset($sekolah_setting) && $sekolah_setting->background_login)
    body.login-page::before {
      content: '';
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background-image: url('{{ asset($sekolah_setting->background_login) }}');
      background-size: cover;
      background-position: center;
      opacity: 0.25;
      pointer-events: none;
      z-index: 1;
    }
    @endif

    /* Ambient glowing circles */
    .ambient-glow-1 {
      position: fixed;
      top: -10%;
      right: -5%;
      width: 450px;
      height: 450px;
      background: radial-gradient(circle, rgba(56, 189, 248, 0.4) 0%, rgba(56, 189, 248, 0) 70%);
      border-radius: 50%;
      pointer-events: none;
      z-index: 1;
    }

    .ambient-glow-2 {
      position: fixed;
      bottom: -10%;
      left: -5%;
      width: 500px;
      height: 500px;
      background: radial-gradient(circle, rgba(14, 165, 233, 0.35) 0%, rgba(14, 165, 233, 0) 70%);
      border-radius: 50%;
      pointer-events: none;
      z-index: 1;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .login-box {
      width: 440px;
      max-width: 92%;
      margin: 30px auto;
      position: relative;
      z-index: 2;
    }

    /* Brand Logo Area */
    .login-brand-wrapper {
      text-align: center;
      margin-bottom: 24px;
    }

    .login-logo-circle {
      width: 105px;
      height: 105px;
      margin: 0 auto 14px;
      background: #ffffff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2), 0 0 0 5px rgba(255, 255, 255, 0.35);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      padding: 10px;
    }

    .login-logo-circle:hover {
      transform: scale(1.06) translateY(-3px);
      box-shadow: 0 16px 36px rgba(0, 0, 0, 0.25), 0 0 0 6px rgba(255, 255, 255, 0.5);
    }

    .login-app-logo {
      width: 80px;
      height: 80px;
      object-fit: contain;
    }

    .login-brand-name {
      color: #ffffff;
      font-weight: 800;
      font-size: 1.35rem;
      letter-spacing: -0.4px;
      margin-bottom: 2px;
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
    }

    .login-brand-sub {
      color: rgba(255, 255, 255, 0.9);
      font-size: 0.85rem;
      font-weight: 500;
      letter-spacing: 0.2px;
      text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
    }

    /* Card Glassmorphic */
    .login-box .card {
      border-radius: 20px !important;
      border: 1px solid rgba(255, 255, 255, 0.6) !important;
      background: rgba(255, 255, 255, 0.96) !important;
      box-shadow: 0 20px 45px -10px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(255, 255, 255, 0.4) !important;
      backdrop-filter: blur(20px);
      overflow: hidden;
    }

    .login-card-body {
      padding: 28px 28px 24px !important;
      border-radius: 20px !important;
    }

    .login-box-msg {
      font-weight: 700;
      color: #1e293b;
      font-size: 0.95rem;
      margin-bottom: 20px;
      padding: 0;
    }

    /* Input Styling */
    .login-box .form-control {
      height: 46px;
      border-radius: 10px 0 0 10px !important;
      border: 1.5px solid #cbd5e1;
      border-right: none;
      font-size: 0.9rem;
      padding: 10px 14px;
      color: #1e293b;
      transition: all 0.2s ease;
    }

    .login-box .input-group-append .input-group-text {
      border-radius: 0 10px 10px 0 !important;
      border: 1.5px solid #cbd5e1;
      border-left: none;
      background-color: #f8fafc;
      color: #64748b;
      padding: 0 14px;
      transition: all 0.2s ease;
    }

    .login-box .form-control:focus {
      border-color: #0284c7;
      box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
      background: #ffffff;
    }

    .login-box .form-control:focus + .input-group-append .input-group-text {
      border-color: #0284c7;
      color: #0284c7;
      background: #f0f9ff;
    }

    /* Button Styling */
    #btn-login, .btn-primary.btn-block {
      background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%) !important;
      border: none !important;
      color: #ffffff !important;
      font-weight: 700 !important;
      padding: 11px 18px !important;
      border-radius: 10px !important;
      box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35) !important;
      transition: all 0.25s ease !important;
      font-size: 0.92rem;
    }

    #btn-login:hover, .btn-primary.btn-block:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(37, 99, 235, 0.45) !important;
      background: linear-gradient(135deg, #0369a1 0%, #1d4ed8 100%) !important;
    }

    /* Footer */
    .login-footer {
      text-align: center;
      margin-top: 18px;
      color: rgba(255, 255, 255, 0.9);
      font-size: 0.8rem;
      text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    }
  </style>
</head>
<body class="hold-transition login-page">
  <div class="ambient-glow-1"></div>
  <div class="ambient-glow-2"></div>

  <div class="login-box">
    <!-- Brand Header Area -->
    <div class="login-brand-wrapper">
      <div class="login-logo-circle">
        <img src="{{ isset($sekolah_setting) && $sekolah_setting->logo ? asset($sekolah_setting->logo) : asset('img/favicon.png') }}" class="login-app-logo" alt="Logo Sekolah">
      </div>
      <h3 class="login-brand-name">{{ isset($sekolah_setting) && $sekolah_setting->nama_sekolah ? $sekolah_setting->nama_sekolah : 'SIAKAD SEKOLAH' }}</h3>
      <div class="login-brand-sub">Sistem Informasi Akademik Sekolah Terpadu</div>
    </div>

    <!-- Login / Auth Card -->
    <div class="card">
      @yield('content')
    </div>

    <!-- Footer Copyright -->
    <div class="login-footer">
      <strong>Copyright &copy; <script>document.write(new Date().getFullYear());</script> &bull; {{ isset($sekolah_setting) && $sekolah_setting->nama_sekolah ? $sekolah_setting->nama_sekolah : 'SIAKAD' }}</strong>
    </div>
  </div>

<!-- jQuery -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/toastr/toastr.min.js') }}"></script>
<!-- page script -->
<script>
  $(document).ready(function(){
      $('#role').change(function(){
          var kel = $('#role option:selected').val();
          if (kel == "Guru") {
            $("#noId").addClass("mb-3");
            $("#noId").html(`
              <input id="nomer" type="text" maxlength="20" placeholder="NIP / No Id Card" class="form-control @error('nomer') is-invalid @enderror" name="nomer" autocomplete="nomer">
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-id-card"></span>
                </div>
              </div>
              `);
            $("#pesan").html(`
              @error('nomer')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
              @enderror
            `);
          } else if(kel == "Siswa") {
            $("#noId").addClass("mb-3");
            $("#noId").html(`
              <input id="nomer" type="text" placeholder="NIS / No Induk Siswa" class="form-control @error('nomer') is-invalid @enderror" name="nomer" autocomplete="nomer">
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-id-card"></span>
                </div>
              </div>
            `);
            $("#pesan").html(`
              @error('nomer')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
              @enderror
            `);
          } else {
            $('#noId').removeClass("mb-3");
            $('#noId').html('');
          }
      });
  });
  function inputAngka(e) {
    var charCode = (e.which) ? e.which : event.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57)){
      return false;
    }
    return true;
  }
</script>
@yield('script')

@error('id_card')
  <script>
    toastr.error("Maaf User ini tidak terdaftar sebagai Guru {{ isset($sekolah_setting) && $sekolah_setting->nama_sekolah ? $sekolah_setting->nama_sekolah : 'Sekolah Ini' }}!");
  </script>
@enderror
@error('guru')
  <script>
    toastr.error("Maaf Guru ini sudah terdaftar sebagai User!");
  </script>
@enderror
@error('no_induk')
  <script>
    toastr.error("Maaf User ini tidak terdaftar sebagai Siswa {{ isset($sekolah_setting) && $sekolah_setting->nama_sekolah ? $sekolah_setting->nama_sekolah : 'Sekolah Ini' }}!");
  </script>
@enderror
@error('siswa')
  <script>
    toastr.error("Maaf Siswa ini sudah terdaftar sebagai User!");
  </script>
@enderror
@if (session('status'))
  <script>
    toastr.success("{{ Session('success') }}");
  </script>
@endif
@if (Session::has('error'))
    <script>
        toastr.error("{{ Session('error') }}");
    </script>
@endif

</body>
</html>
