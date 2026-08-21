<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
<!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link text-dark" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
        </li>
    </ul>
    <ul class="navbar-nav mx-auto">
        <li class="nav-item">
            @php $tapelAktif = App\Tapel::aktif(); @endphp
            <span class="nav-link font-weight-bold" style="color: #0284c7; background: #f0f9ff; border-radius: 50px; padding: 4px 16px; border: 1px solid #bae6fd; font-size: 0.84rem;">
                <i class="fas fa-calendar-check text-primary"></i> &nbsp; TA: {{ $tapelAktif ? $tapelAktif->tahun_pelajaran . ' - ' . $tapelAktif->semester : 'Belum diatur' }}
            </span>
        </li>
    </ul>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <div class="btn-group" role="group">
                <a id="btnGroupDrop1" style="color: #1e293b; margin-right: 20px; font-weight: 600;" type="button" class="dropdown-toggle text-capitalize" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="nav-icon fas fa-user-circle text-primary"></i> &nbsp; {{ Auth::user()->name }}
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="btnGroupDrop1">
                    <a class="dropdown-item" href="{{ route('profile') }}"><i class="nav-icon fas fa-user text-primary"></i> &nbsp; My Profile</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="nav-icon fas fa-sign-out-alt"></i> &nbsp; Log Out</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
              </div>
        </li>
    </ul>
</nav>
<!-- /.navbar -->
