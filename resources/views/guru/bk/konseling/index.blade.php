@extends('template_backend.home')
@section('heading', 'Catatan Konseling Siswa')
@section('page')
  <li class="breadcrumb-item active">Bimbingan Konseling</li>
  <li class="breadcrumb-item active">Konseling Siswa</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#tambahKonseling">
                    <i class="nav-icon fas fa-folder-plus"></i> &nbsp; Tambah Konseling
                </button>
                <a href="{{ route('konseling.cetak-pdf-masal') }}" target="_blank" class="btn btn-info btn-sm">
                    <i class="nav-icon fas fa-print"></i> &nbsp; Cetak Masal
                </a>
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
                    <th>Topik / Permasalahan</th>
                    <th>Hasil Konseling</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($konseling as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data->siswa->nama_siswa }}</td>
                    <td>{{ $data->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ date('d M Y', strtotime($data->tanggal)) }}</td>
                    <td>{{ $data->topik }}</td>
                    <td>{{ $data->hasil_konseling }}</td>
                    <td>
                        <form action="{{ route('konseling.destroy', $data->id) }}" method="post">
                            @csrf
                            @method('delete')
                            <a href="{{ route('konseling.edit', Crypt::encrypt($data->id)) }}" class="btn btn-success btn-sm"><i class="nav-icon fas fa-edit"></i></a>
                            <a href="{{ route('konseling.cetak-pdf', Crypt::encrypt($data->id)) }}" target="_blank" class="btn btn-info btn-sm" title="Cetak PDF"><i class="fas fa-print"></i></a>
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')"><i class="nav-icon fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
          </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Konseling -->
<div class="modal fade" id="tambahKonseling" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Catatan Konseling</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('konseling.store') }}" method="post">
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
                                <label for="tanggal">Tanggal Konseling</label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="topik">Topik / Permasalahan</label>
                                <textarea name="topik" id="topik" class="form-control" rows="3" required placeholder="Contoh: Kesulitan belajar, masalah keluarga..."></textarea>
                            </div>
                            <div class="form-group">
                                <label for="hasil_konseling">Hasil Konseling / Solusi</label>
                                <textarea name="hasil_konseling" id="hasil_konseling" class="form-control" rows="3" required placeholder="Contoh: Siswa berjanji akan..."></textarea>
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
    $("#BukuKonseling").addClass("active");
</script>
@endsection
