@extends('template_backend.home')
@section('heading', 'Data Pelanggaran Siswa')
@section('page')
  <li class="breadcrumb-item active">Bimbingan Konseling</li>
  <li class="breadcrumb-item active">Pelanggaran Siswa</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#tambahPelanggaran">
                    <i class="nav-icon fas fa-folder-plus"></i> &nbsp; Tambah Pelanggaran
                </button>
            </h3>
        </div>
        <div class="card-body">
          <table id="example1" class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Tanggal</th>
                    <th>Jenis Pelanggaran</th>
                    <th>Poin</th>
                    <th>Kategori</th>
                    <th>Status Sanksi</th>
                    <th>Tindakan / Sanksi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pelanggaran as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data->siswa->nama_siswa }}</td>
                    <td>{{ $data->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ date('d M Y', strtotime($data->tanggal)) }}</td>
                    <td>{{ $data->jenis_pelanggaran }}</td>
                    <td><span class="badge badge-danger">{{ $data->poin }}</span></td>
                    <td>
                        @if($data->kategori == 'Ringan')
                            <span class="badge badge-success">{{ $data->kategori }}</span>
                        @elseif($data->kategori == 'Sedang')
                            <span class="badge badge-warning">{{ $data->kategori }}</span>
                        @else
                            <span class="badge badge-danger">{{ $data->kategori }}</span>
                        @endif
                    </td>
                    <td>
                        @if($data->status_penyelesaian == 'Selesai')
                            <span class="badge badge-success"><i class="fas fa-check"></i> Selesai</span>
                        @else
                            <span class="badge badge-warning"><i class="fas fa-clock"></i> Belum Selesai</span>
                        @endif
                    </td>
                    <td>{{ $data->tindak_lanjut ?? '-' }}</td>
                    <td>
                        <form action="{{ route('pelanggaran.destroy', $data->id) }}" method="post" class="d-inline">
                            @csrf
                            @method('delete')
                            <a href="{{ route('pelanggaran.edit', Crypt::encrypt($data->id)) }}" class="btn btn-success btn-sm" title="Edit"><i class="nav-icon fas fa-edit"></i></a>
                            
                            @if($data->kategori == 'Berat')
                                <a href="{{ route('pelanggaran.cetak-sp', Crypt::encrypt($data->id)) }}" target="_blank" class="btn btn-info btn-sm" title="Cetak SP"><i class="fas fa-print"></i></a>
                            @endif
                            
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')" title="Hapus"><i class="nav-icon fas fa-trash-alt"></i></button>
                        </form>
                        
                        @if($data->status_penyelesaian == 'Belum Selesai')
                            <form action="{{ route('pelanggaran.markAsDone', Crypt::encrypt($data->id)) }}" method="post" class="d-inline">
                                @csrf
                                @method('patch')
                                <button type="submit" class="btn btn-primary btn-sm" title="Tandai Selesai" onclick="return confirm('Tandai sanksi ini sudah selesai dilakukan?')"><i class="fas fa-check-double"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
          </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Pelanggaran -->
<div class="modal fade" id="tambahPelanggaran" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data Pelanggaran</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('pelanggaran.store') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="siswa_id">Siswa</label>
                                <select name="siswa_id" id="siswa_id" class="form-control select2bs4" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($siswa as $s)
                                        <option value="{{ $s->id }}">{{ $s->nama_siswa }} ({{ $s->kelas->nama_kelas ?? '' }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="tanggal">Tanggal Pelanggaran</label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="poin">Poin Pelanggaran</label>
                                <input type="number" name="poin" id="poin" class="form-control" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jenis_pelanggaran">Jenis Pelanggaran</label>
                                <textarea name="jenis_pelanggaran" id="jenis_pelanggaran" class="form-control" rows="3" required placeholder="Contoh: Terlambat masuk sekolah, atribut tidak lengkap..."></textarea>
                            </div>
                            <div class="form-group">
                                <label for="tindak_lanjut">Tindakan / Sanksi</label>
                                <textarea name="tindak_lanjut" id="tindak_lanjut" class="form-control" rows="3" placeholder="Contoh: Teguran lisan, pemanggilan orang tua..."></textarea>
                            </div>
                            <div class="form-group">
                                <label for="kategori">Kategori Pelanggaran</label>
                                <select name="kategori" id="kategori" class="form-control" required>
                                    <option value="Ringan">Ringan</option>
                                    <option value="Sedang">Sedang</option>
                                    <option value="Berat">Berat</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="status_penyelesaian">Status Sanksi</label>
                                <select name="status_penyelesaian" id="status_penyelesaian" class="form-control" required>
                                    <option value="Belum Selesai">Belum Selesai</option>
                                    <option value="Selesai">Selesai</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class='nav-icon fas fa-arrow-left'></i> Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="nav-icon fas fa-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $("#ModulBk").addClass("active");
    $("#liModulBk").addClass("menu-open");
    $("#BukuKasus").addClass("active");
</script>
@endsection
