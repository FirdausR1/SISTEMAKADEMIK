@extends('template_backend.home')
@section('heading', 'Ujian Online (CBT)')
@section('page')
  <li class="breadcrumb-item active">Ujian Online (CBT)</li>
@endsection
@section('content')
<div class="col-md-12">
  <div class="card card-primary card-outline">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-edit mr-2"></i>Daftar Ujian Online (CBT) Dipublikasikan</h3></div>
    <div class="card-body">
      @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          {{ session('error') }}
          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
      @endif

      @if($ujian->isEmpty())
        <div class="text-center py-5">
          <i class="fas fa-clipboard-check text-muted mb-3" style="font-size: 48px;"></i>
          <p class="text-muted">Saat ini belum ada ujian online yang tersedia untuk kelas Anda ({{ $siswa->kelas->nama_kelas }}).</p>
        </div>
      @else
        <div class="row">
          @foreach($ujian as $u)
            @php
              $sesi = $sesiMap->get($u->id);
            @endphp
            <div class="col-md-6 mb-3">
              <div class="card h-100 border shadow-sm">
                <div class="card-body">
                  <h5 class="font-weight-bold text-primary mb-2">{{ $u->judul }}</h5>
                  <p class="mb-1"><strong>Mata Pelajaran:</strong> {{ $u->mapel->nama_mapel }}</p>
                  <p class="mb-1"><strong>Guru Pengampu:</strong> {{ $u->guru->nama_guru }}</p>
                  <p class="mb-1"><strong>Durasi:</strong> {{ $u->durasi ? $u->durasi . ' Menit' : 'Tanpa Batas Waktu' }}</p>
                  <p class="mb-3"><strong>Tipe Soal:</strong> 
                    @if($u->tipe == 'pg') Pilihan Ganda
                    @elseif($u->tipe == 'isian') Isian / Essay
                    @elseif($u->tipe == 'penugasan') Penugasan
                    @else Campuran @endif
                  </p>

                  @if($sesi)
                    @if($sesi->status == 'selesai')
                      <div class="alert alert-success py-2 mb-0 d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-check-circle mr-1"></i> Selesai Dikerjakan</span>
                        <a href="{{ route('ujian.hasil', Crypt::encrypt($sesi->id)) }}" class="btn btn-outline-success btn-sm font-weight-bold">Lihat Hasil</a>
                      </div>
                    @else
                      <a href="{{ route('ujian.soal', Crypt::encrypt($sesi->id)) }}" class="btn btn-warning btn-block font-weight-bold"><i class="fas fa-play mr-1"></i> Lanjutkan Pengerjaan Ujian</a>
                    @endif
                  @else
                    <form action="{{ route('ujian.mulai', Crypt::encrypt($u->id)) }}" method="POST">
                      @csrf
                      <button type="submit" class="btn btn-primary btn-block font-weight-bold"><i class="fas fa-pen-alt mr-1"></i> Mulai Kerjakan Ujian</button>
                    </form>
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
@section('script')
<script>$('#CbtSiswa').addClass('active');</script>
@endsection
