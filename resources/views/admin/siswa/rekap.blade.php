@extends('template_backend.home')
@section('heading', 'Rekap Absensi Siswa')
@section('page')
  <li class="breadcrumb-item active"><a href="{{ route('siswa.index') }}">Siswa</a></li>
  <li class="breadcrumb-item active">Rekap Absensi</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-calendar-alt text-primary mr-1"></i> Filter Rekap Absensi</h3>
        </div>
        <div class="card-body">
            <form method="get" action="{{ route('absensi.siswa.rekap') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="kelas_id">Pilih Kelas <span class="text-danger">*</span></label>
                            <select id="kelas_id" name="kelas_id" class="form-control" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($kelas as $k)
                                    <option value="{{ $k->id }}" {{ $selectedKelas == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="tanggal">Pilih Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" value="{{ $selectedTanggal }}" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="status">Status Kehadiran</label>
                            <select id="status" name="status" class="form-control">
                                <option value="all" {{ $selectedStatus == 'all' ? 'selected' : '' }}>Semua</option>
                                <option value="sudah" {{ $selectedStatus == 'sudah' ? 'selected' : '' }}>Sudah Absen / Hadir</option>
                                <option value="tidak" {{ $selectedStatus == 'tidak' ? 'selected' : '' }}>Tidak Absen / Alpa</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-group btn-block">
                            <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                                <i class="fas fa-search mr-1"></i> Filter Data
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($selectedKelas)
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold mb-0">
                    <i class="fas fa-list mr-1"></i> Data Kehadiran Tanggal: {{ date('d-m-Y', strtotime($selectedTanggal)) }}
                </h3>
                <div class="card-tools ml-auto">
                    <a href="{{ route('absensi.siswa.rekap.export', ['kelas_id' => $selectedKelas, 'tanggal' => $selectedTanggal, 'status' => $selectedStatus]) }}" class="btn btn-success font-weight-bold btn-sm">
                        <i class="fas fa-file-excel mr-1"></i> Export Excel
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Siswa</th>
                            <th>No Induk</th>
                            <th>Kelas</th>
                            <th>Tanggal</th>
                            <th>Jam Hadir</th>
                            <th>Jam Pulang</th>
                            <th>Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswa as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->nama_siswa }}</td>
                                <td>{{ $data->no_induk }}</td>
                                <td>{{ $data->kelas->nama_kelas ?? '-' }}</td>
                                <td>{{ date('d-m-Y', strtotime($data->tanggal_rekap)) }}</td>
                                <td>{{ $data->jam_masuk ?? '-' }}</td>
                                <td>{{ $data->jam_pulang ?? '-' }}</td>
                                <td>
                                    @if($data->status_absen == 'Tidak Absen (Alpa)')
                                        <span class="badge badge-danger py-1 px-2">{{ $data->status_absen }}</span>
                                    @elseif($data->status_absen == 'Hadir')
                                        <span class="badge badge-success py-1 px-2">{{ $data->status_absen }}</span>
                                    @else
                                        <span class="badge badge-warning py-1 px-2">{{ $data->status_absen }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Silahkan pilih kelas dan tanggal untuk memuat rekap absensi siswa.</h5>
            </div>
        </div>
    @endif
</div>
@endsection
@section('script')
    <script>
        $("#AbsensiSiswa").addClass("active");
        $("#RekapAbsensiSiswa").addClass("active");
    </script>
@endsection
