@extends('template_backend.home')
@section('heading', 'Absensi Ekstrakurikuler')
@section('page')
  <li class="breadcrumb-item active">Ekstrakurikuler</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Pilih Ekstrakurikuler</h3>
        </div>
        <div class="card-body">
            @if(count($ekstrakurikuler) > 0)
                <div class="row">
                    @foreach($ekstrakurikuler as $eks)
                    <div class="col-md-4">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-info"><i class="fas fa-futbol"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text font-weight-bold">{{ $eks->nama_ekskul }}</span>
                                <span class="info-box-number">Jadwal: {{ $eks->hari ?? '-' }}</span>
                                <span class="info-box-text">Tempat: {{ $eks->tempat ?? '-' }}</span>
                                <a href="{{ route('absen-ekskul.siswa', Crypt::encrypt($eks->id)) }}" class="btn btn-primary btn-sm mt-2"><i class="fas fa-user-check"></i> Absen Siswa</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-warning">
                    Anda belum ditugaskan sebagai Guru Pembina Ekstrakurikuler apapun.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    $("#Ekskul").addClass("active");
</script>
@endsection
