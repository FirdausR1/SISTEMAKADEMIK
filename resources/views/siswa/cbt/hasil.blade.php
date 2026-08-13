@extends('template_backend.home')
@section('heading', 'Hasil Ujian Online (CBT)')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('ujian.index') }}">Ujian Online</a></li>
  <li class="breadcrumb-item active">Hasil Ujian</li>
@endsection
@section('content')
<div class="col-md-12">
  <div class="card card-primary card-outline text-center py-4">
    <div class="card-body">
      <div class="mb-3">
        <i class="fas fa-check-circle text-success" style="font-size: 64px;"></i>
      </div>
      <h3 class="font-weight-bold mb-1">Ujian Berhasil Diselesaikan!</h3>
      <p class="text-muted mb-4">{{ $sesi->ujian->judul }} &nbsp;|&nbsp; {{ $sesi->ujian->mapel->nama_mapel }}</p>

      <div class="row justify-content-center">
        <div class="col-md-6">
          <table class="table table-bordered text-left bg-light">
            <tr>
              <td><strong>Nama Siswa:</strong></td>
              <td>{{ $sesi->siswa->nama_siswa }}</td>
            </tr>
            <tr>
              <td><strong>Waktu Mulai:</strong></td>
              <td>{{ date('d-m-Y H:i', strtotime($sesi->waktu_mulai)) }}</td>
            </tr>
            <tr>
              <td><strong>Waktu Selesai:</strong></td>
              <td>{{ $sesi->waktu_selesai ? date('d-m-Y H:i', strtotime($sesi->waktu_selesai)) : '-' }}</td>
            </tr>
            <tr>
              <td><strong>Nilai Akhir Ujian:</strong></td>
              <td>
                @if(!$sesi->ujian->tampil_nilai)
                  <span class="badge badge-secondary p-2" style="font-size: 14px;"><i class="fas fa-eye-slash mr-1"></i> Nilai Disembunyikan Guru</span>
                @elseif($sesi->total_nilai !== null)
                  <span class="font-weight-bold display-4 @if($sesi->total_nilai >= 75) text-success @else text-danger @endif" style="font-size: 28px;">
                    {{ $sesi->total_nilai }}
                  </span>
                @else
                  <span class="badge badge-info p-2" style="font-size: 14px;"><i class="fas fa-hourglass-half mr-1"></i> Menunggu Koreksi Guru (Essay/Penugasan)</span>
                @endif
              </td>
            </tr>
          </table>

          <div class="mt-4">
            <a href="{{ route('ujian.index') }}" class="btn btn-primary btn-lg"><i class="fas fa-arrow-left mr-1"></i> Kembali Ke Daftar Ujian</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@section('script')
<script>$('#CbtSiswa').addClass('active');</script>
@endsection
