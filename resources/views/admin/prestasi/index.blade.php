@extends('template_backend.home')
@section('heading', 'Data Prestasi Siswa')
@section('page')
  <li class="breadcrumb-item active">Data Prestasi Siswa</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".tambah-prestasi">
                    <i class="nav-icon fas fa-folder-plus"></i> &nbsp; Tambah Data Prestasi
                </button>
            </h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
          <table id="example1" class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Siswa</th>
                    <th>Nama Prestasi</th>
                    <th>Tingkat</th>
                    <th>Juara</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($prestasi as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->siswa->nama_siswa ?? '-' }}</td>
                        <td>{{ $data->nama_prestasi }}</td>
                        <td>{{ $data->tingkat }}</td>
                        <td>{{ $data->juara }}</td>
                        <td>{{ date('d-m-Y', strtotime($data->tanggal)) }}</td>
                        <td>
                            <form action="{{ route('prestasi.destroy', $data->id) }}" method="post">
                                @csrf
                                @method('delete')
                                <a href="{{ route('prestasi.edit', Crypt::encrypt($data->id)) }}" class="btn btn-success btn-sm"><i class="nav-icon fas fa-edit"></i> &nbsp; Edit</a>
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin menghapus data prestasi ini?')"><i class="nav-icon fas fa-trash-alt"></i> &nbsp; Hapus</button>
                            </form>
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

<!-- Modal Tambah Prestasi -->
<div class="modal fade tambah-prestasi" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
      <div class="modal-header">
          <h4 class="modal-title font-weight-bold">Tambah Data Prestasi Baru</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body">
          <form action="{{ route('prestasi.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="siswa_id">Pilih Siswa <span class="text-danger">*</span></label>
                        <select id="siswa_id" name="siswa_id" class="form-control select2bs4" style="width: 100%;" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach ($siswa as $s)
                                <option value="{{ $s->id }}">{{ $s->nama_siswa }} ({{ $s->kelas->nama_kelas ?? '-' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nama_prestasi">Nama Prestasi <span class="text-danger">*</span></label>
                        <input type="text" id="nama_prestasi" name="nama_prestasi" class="form-control" placeholder="Contoh: Lomba Cerdas Cermat" required>
                    </div>
                    <div class="form-group">
                        <label for="tingkat">Tingkat <span class="text-danger">*</span></label>
                        <select id="tingkat" name="tingkat" class="form-control" required>
                            <option value="">-- Pilih Tingkat --</option>
                            <option value="Sekolah">Sekolah</option>
                            <option value="Kabupaten">Kabupaten / Kota</option>
                            <option value="Provinsi">Provinsi</option>
                            <option value="Nasional">Nasional</option>
                            <option value="Internasional">Internasional</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="juara">Juara / Peringkat <span class="text-danger">*</span></label>
                        <input type="text" id="juara" name="juara" class="form-control" placeholder="Contoh: Juara 1" required>
                    </div>
                    <div class="form-group">
                        <label for="tanggal">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                        <input type="date" id="tanggal" name="tanggal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="penyelenggara">Penyelenggara</label>
                        <input type="text" id="penyelenggara" name="penyelenggara" class="form-control" placeholder="Contoh: Dinas Pendidikan">
                    </div>
                    <div class="form-group">
                        <label for="bukti_sertifikat">Bukti / Sertifikat (Opsional)</label>
                        <input type="file" id="bukti_sertifikat" name="bukti_sertifikat" accept="image/jpeg,image/png,image/jpg,application/pdf" class="form-control-file border p-1 rounded">
                    </div>
                </div>
            </div>
          </div>
          <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Kembali</button>
              <button type="submit" class="btn btn-primary"><i class="nav-icon fas fa-save"></i> &nbsp; Simpan Data</button>
          </form>
      </div>
      </div>
    </div>
</div>
@endsection
@section('script')
    <script>
        $("#MasterData").addClass("active");
        $("#liMasterData").addClass("menu-open");
        $("#DataPrestasi").addClass("active");
    </script>
@endsection
