@extends('template_backend.home')
@section('heading', 'Rekap Hasil Ujian')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('cbt.index') }}">Ujian Online</a></li>
  <li class="breadcrumb-item active">Hasil Ujian</li>
@endsection
@section('content')
<div class="col-md-12">
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>
  @endif

  <div class="card card-primary card-outline mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title"><i class="fas fa-poll mr-2"></i>Rekap Hasil Ujian — {{ $ujian->judul }}</h3>
      <a href="{{ route('cbt.show', Crypt::encrypt($ujian->id)) }}" class="btn btn-default btn-sm"><i class="fas fa-arrow-left mr-1"></i> Kembali Ke Soal</a>
    </div>
    <div class="card-body">
      <p class="mb-1"><strong>Mata Pelajaran:</strong> {{ $ujian->mapel->nama_mapel }} &nbsp;|&nbsp; <strong>Kelas:</strong> {{ $ujian->kelas->nama_kelas }}</p>
      <p class="mb-0"><strong>Status Ujian:</strong> 
        @if($ujian->status == 'published') <span class="badge badge-success">Dipublikasikan</span>
        @elseif($ujian->status == 'closed') <span class="badge badge-danger">Ditutup</span>
        @else <span class="badge badge-secondary">Draft</span> @endif
      </p>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Daftar Nilai Siswa (Total: {{ $siswa->count() }} Siswa)</h3></div>
    <div class="card-body">
      <table id="example1" class="table table-bordered table-striped table-hover">
        <thead class="thead-light">
          <tr>
            <th class="text-center" style="width: 40px;">No.</th>
            <th>NIS / No. Induk</th>
            <th>Nama Siswa</th>
            <th class="text-center">Waktu Mulai</th>
            <th class="text-center">Status Pengerjaan</th>
            <th class="text-center" style="width: 120px;">Nilai Akhir</th>
            <th class="text-center" style="width: 120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($siswa as $s)
            @php
              $sesi = $sesiList->get($s->id);
            @endphp
            <tr>
              <td class="text-center">{{ $loop->iteration }}</td>
              <td>{{ $s->no_induk }}</td>
              <td><strong>{{ $s->nama_siswa }}</strong></td>
              <td class="text-center">{{ $sesi ? date('d-m-Y H:i', strtotime($sesi->waktu_mulai)) : '-' }}</td>
              <td class="text-center">
                @if(!$sesi)
                  <span class="badge badge-light border">Belum Mengerjakan</span>
                @elseif($sesi->status == 'sedang')
                  <span class="badge badge-warning"><i class="fas fa-spinner fa-spin mr-1"></i> Sedang Mengerjakan</span>
                @else
                  <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Selesai</span>
                @endif
              </td>
              <td class="text-center font-weight-bold" style="font-size: 16px;">
                @if($sesi && $sesi->total_nilai !== null)
                  <span class="@if($sesi->total_nilai >= 75) text-success @else text-danger @endif">{{ $sesi->total_nilai }}</span>
                @elseif($sesi && $sesi->status == 'selesai')
                  <span class="badge badge-info">Perlu Koreksi</span>
                @else
                  -
                @endif
              </td>
              <td class="text-center">
                @if($sesi)
                  <a href="{{ route('cbt.nilai.detail', ['ujian' => Crypt::encrypt($ujian->id), 'siswa' => Crypt::encrypt($s->id)]) }}" class="btn btn-primary btn-xs"><i class="fas fa-search mr-1"></i> Detail / Koreksi</a>
                @else
                  <button class="btn btn-secondary btn-xs" disabled>Belum Ada Sesi</button>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
@section('script')
<script>
  $('#CbtGuru').addClass('active'); $('#CbtAdmin').addClass('active'); $('#NilaiGuru').addClass('active');
</script>
@endsection
