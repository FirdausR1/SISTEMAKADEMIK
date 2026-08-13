@extends('template_backend.home')
@section('heading', 'Rekap Kehadiran Mengajar')
@section('page')
    <li class="breadcrumb-item active"><a href="{{ route('guru.absensi') }}">Absensi guru</a></li>
    <li class="breadcrumb-item active">{{ $guru->nama_guru }}</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Riwayat Mengajar: {{ $guru->nama_guru }}</h3>
            <div class="card-tools">
                <a href="{{ route('guru.absensi') }}" class="btn btn-default btn-sm text-dark"><i class="nav-icon fas fa-arrow-left"></i> &nbsp; Kembali</a>
            </div>
        </div>
        <!-- /.card-header -->
        <div class="card-body table-responsive">
          <table id="example1" class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Jam Mengajar</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Materi</th>
                    <th>TTD Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($absen as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ date('d M Y', strtotime($data->tanggal)) }}</td>
                    <td>{{ $data->jam_masuk }}</td>
                    <td>{{ $data->jadwal->mapel->nama_mapel ?? 'N/A' }}</td>
                    <td>{{ $data->jadwal->kelas->nama_kelas ?? 'N/A' }}</td>
                    <td>{{ $data->materi }}</td>
                    <td class="text-center">
                        @if($data->tanda_tangan)
                            <img src="{{ $data->tanda_tangan }}" alt="TTD Guru" style="max-height: 50px; background: #f4f4f4; border-radius:4px; padding:2px;">
                        @else
                            <span class="badge badge-danger">Tidak Ada TTD</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
          </table>
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>
<!-- /.col -->
@endsection
@section('script')
    <script>
        $("#AbsensiGuru").addClass("active");
    </script>
@endsection