@extends('template_backend.home')
@section('heading', 'CBT - Daftar Ujian Online')
@section('page')
  <li class="breadcrumb-item active">Ujian Online (CBT)</li>
@endsection
@section('content')
<div class="col-md-12">
  <div class="card card-primary card-outline">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title"><i class="fas fa-laptop-code mr-2"></i>Daftar Ujian Online (CBT)</h3>
      <a href="{{ route('cbt.create') }}" class="btn btn-primary btn-sm float-right"><i class="fas fa-plus mr-1"></i> Buat Ujian Baru</a>
    </div>
    <div class="card-body">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
      @endif

      <table id="example1" class="table table-bordered table-striped table-hover">
        <thead class="thead-light">
          <tr>
            <th style="width: 40px;" class="text-center">No.</th>
            <th>Judul Ujian</th>
            <th>Mata Pelajaran</th>
            <th>Kelas</th>
            <th class="text-center">Tipe</th>
            <th class="text-center">Durasi</th>
            <th class="text-center">Status</th>
            <th class="text-center" style="width: 210px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($ujian as $data)
            <tr>
              <td class="text-center">{{ $loop->iteration }}</td>
              <td><strong>{{ $data->judul }}</strong></td>
              <td>{{ $data->mapel->nama_mapel }}</td>
              <td>{{ $data->kelas->nama_kelas }}</td>
              <td class="text-center">
                @if($data->tipe == 'pg')
                  <span class="badge badge-info">Pilihan Ganda</span>
                @elseif($data->tipe == 'isian')
                  <span class="badge badge-warning">Isian / Essay</span>
                @elseif($data->tipe == 'penugasan')
                  <span class="badge badge-secondary">Penugasan</span>
                @else
                  <span class="badge badge-primary">Campuran</span>
                @endif
              </td>
              <td class="text-center">{{ $data->durasi ? $data->durasi . ' Menit' : 'Tanpa Batas' }}</td>
              <td class="text-center">
                @if($data->status == 'published')
                  <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Dipublikasikan</span>
                @elseif($data->status == 'closed')
                  <span class="badge badge-danger"><i class="fas fa-lock mr-1"></i> Ditutup</span>
                @else
                  <span class="badge badge-secondary"><i class="fas fa-edit mr-1"></i> Draft</span>
                @endif
              </td>
              <td class="text-center">
                <a href="{{ route('cbt.show', Crypt::encrypt($data->id)) }}" class="btn btn-info btn-xs" title="Kelola Soal"><i class="fas fa-list-ol"></i> Soal</a>
                <a href="{{ route('cbt.hasil', Crypt::encrypt($data->id)) }}" class="btn btn-success btn-xs" title="Lihat Hasil"><i class="fas fa-poll"></i> Hasil</a>
                <a href="{{ route('cbt.edit', Crypt::encrypt($data->id)) }}" class="btn btn-warning btn-xs" title="Edit Ujian"><i class="fas fa-edit"></i></a>
                <form action="{{ route('cbt.destroy', $data->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus ujian ini beserta seluruh soalnya?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-xs" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                </form>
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
