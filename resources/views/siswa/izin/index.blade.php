@extends('template_backend.home')
@section('heading', 'Pengajuan Izin Mandiri')
@section('page')
  <li class="breadcrumb-item active">Izin Siswa</li>
@endsection
@section('content')
<div class="col-md-5">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Form Pengajuan Izin</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('izin.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Siswa</label>
                    <input type="text" class="form-control" value="{{ $siswa->nama_siswa }}" readonly>
                </div>
                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" class="form-control" value="{{ $siswa->kelas->nama_kelas }}" readonly>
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
                    <i class="fas fa-paper-plane mr-1"></i> Kirim Pengajuan
                </button>
            </form>
        </div>
    </div>
</div>

<div class="col-md-7">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-list mr-1"></i> Riwayat Pengajuan Izin</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($izin as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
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
                                        <span class="badge badge-secondary">Menunggu Persetujuan</span>
                                    @elseif($data->status == 'Disetujui')
                                        <span class="badge badge-success">Disetujui</span>
                                    @else
                                        <span class="badge badge-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    @if($data->status == 'Pending')
                                        <form action="{{ route('izin.destroy', $data->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Yakin ingin membatalkan pengajuan izin ini?')">
                                                <i class="fas fa-times"></i> Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('izin.print', Crypt::encrypt($data->id)) }}" target="_blank" class="btn btn-primary btn-xs">
                                            <i class="fas fa-print"></i> Cetak Surat
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat pengajuan izin.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
