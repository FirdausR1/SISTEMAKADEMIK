@extends('template_backend.home')
@section('heading', 'Kelola Izin Siswa')
@section('page')
  <li class="breadcrumb-item active"><a href="{{ route('siswa.index') }}">Siswa</a></li>
  <li class="breadcrumb-item active">Kelola Izin</li>
@endsection
@section('content')
<div class="col-md-4">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-plus mr-1"></i> Input Izin Siswa</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('izin.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="siswa_id">Pilih Siswa <span class="text-danger">*</span></label>
                    <select id="siswa_id" name="siswa_id" class="form-control select2bs4" style="width: 100%;" required>
                        <option value="">-- Cari Siswa --</option>
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id }}">{{ $s->nama_siswa }} (NIS: {{ $s->no_induk }} - {{ $s->kelas->nama_kelas ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="jenis_izin">Jenis Izin <span class="text-danger">*</span></label>
                    <select id="jenis_izin" name="jenis_izin" class="form-control" required>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tanggal_mulai">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tanggal_selesai">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="keterangan">Keterangan / Alasan <span class="text-danger">*</span></label>
                    <textarea id="keterangan" name="keterangan" class="form-control" rows="3" placeholder="Contoh: Sakit demam tinggi / Ada keperluan keluarga mendadak" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                    <i class="fas fa-save mr-1"></i> Simpan Data Izin
                </button>
            </form>
        </div>
    </div>
</div>

<div class="col-md-8">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-list mr-1"></i> Daftar Izin Siswa</h3>
        </div>
        <div class="card-body">
            <table id="example1" class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal Izin</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($izin as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $data->siswa->nama_siswa ?? '-' }}</td>
                            <td>{{ $data->siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>
                                @if($data->tanggal_mulai == $data->tanggal_selesai)
                                    {{ date('d-m-Y', strtotime($data->tanggal_mulai)) }}
                                @else
                                    {{ date('d-m-Y', strtotime($data->tanggal_mulai)) }} s/d {{ date('d-m-Y', strtotime($data->tanggal_selesai)) }}
                                @endif
                            </td>
                            <td>
                                @if($data->jenis_izin == 'Sakit')
                                    <span class="badge badge-warning">{{ $data->jenis_izin }}</span>
                                @else
                                    <span class="badge badge-info">{{ $data->jenis_izin }}</span>
                                @endif
                            </td>
                            <td>{{ $data->keterangan }}</td>
                            <td>
                                @if($data->status == 'Pending')
                                    <span class="badge badge-secondary">Pending</span>
                                @elseif($data->status == 'Disetujui')
                                    <span class="badge badge-success">Disetujui</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($data->status == 'Pending')
                                    <form action="{{ route('izin.approve', $data->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-xs" onclick="return confirm('Yakin ingin menyetujui izin ini?')">
                                            <i class="fas fa-check"></i> ACC
                                        </button>
                                    </form>
                                    <form action="{{ route('izin.reject', $data->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Yakin ingin menolak izin ini?')">
                                            <i class="fas fa-times"></i> Tolak
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('izin.destroy', $data->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('izin.print', Crypt::encrypt($data->id)) }}" target="_blank" class="btn btn-primary btn-xs">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Yakin ingin menghapus data izin ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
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
        $("#MasterData").addClass("active");
        $("#liMasterData").addClass("menu-open");
        $("#IzinSiswaMenu").addClass("active");
    </script>
@endsection
