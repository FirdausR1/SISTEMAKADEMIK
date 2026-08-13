@extends('template_backend.home')
@section('heading', 'Data Ekstrakurikuler')
@section('page')
  <li class="breadcrumb-item active">Data Ekstrakurikuler</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".tambah-ekskul">
                    <i class="nav-icon fas fa-folder-plus"></i> &nbsp; Tambah Data Ekstrakurikuler
                </button>
            </h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
          <table id="example1" class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Ekstrakurikuler</th>
                    <th>Guru Pembina</th>
                    <th>Jadwal & Tempat</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ekstrakurikuler as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data->nama_ekskul }}</td>
                    <td>{{ $data->pembina ? $data->pembina->nama_guru : 'Belum Atur' }}</td>
                    <td>
                        {{ $data->hari ?? '-' }}, {{ $data->jam_mulai ? date('H:i', strtotime($data->jam_mulai)) : '-' }} - {{ $data->jam_selesai ? date('H:i', strtotime($data->jam_selesai)) : '-' }}<br>
                        <small>Tempat: {{ $data->tempat ?? '-' }}</small>
                    </td>
                    <td>{{ $data->deskripsi }}</td>
                    <td>
                        <form action="{{ route('ekstrakurikuler.destroy', $data->id) }}" method="post">
                            @csrf
                            @method('delete')
                            <a href="{{ route('ekstrakurikuler.edit', Crypt::encrypt($data->id)) }}" class="btn btn-success btn-sm"><i class="nav-icon fas fa-edit"></i> &nbsp; Edit</a>
                            <button class="btn btn-danger btn-sm"><i class="nav-icon fas fa-trash-alt"></i> &nbsp; Hapus</button>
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

<!-- Extra large modal -->
<div class="modal fade bd-example-modal-md tambah-ekskul" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title">Tambah Data Ekstrakurikuler</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <form action="{{ route('ekstrakurikuler.store') }}" method="post">
          @csrf
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label for="nama_ekskul">Nama Ekstrakurikuler</label>
                  <input type="text" id="nama_ekskul" name="nama_ekskul" class="form-control @error('nama_ekskul') is-invalid @enderror" placeholder="Contoh: Pramuka, Futsal" required>
                </div>
                <div class="form-group">
                  <label for="guru_id">Guru Pembina</label>
                  <select id="guru_id" name="guru_id" class="form-control select2bs4">
                    <option value="">-- Pilih Guru Pembina --</option>
                    @foreach ($guru as $data)
                      <option value="{{ $data->id }}">{{ $data->nama_guru }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="hari">Hari</label>
                      <select name="hari" id="hari" class="form-control">
                        <option value="">-- Pilih Hari --</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                        <option value="Minggu">Minggu</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="tempat">Tempat / Ruang</label>
                      <input type="text" name="tempat" id="tempat" class="form-control" placeholder="Contoh: Lapangan Utama">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="jam_mulai">Jam Mulai</label>
                      <input type="time" name="jam_mulai" id="jam_mulai" class="form-control">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="jam_selesai">Jam Selesai</label>
                      <input type="time" name="jam_selesai" id="jam_selesai" class="form-control">
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label for="deskripsi">Deskripsi Singkat</label>
                  <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" placeholder="Keterangan singkat tentang ekskul ini"></textarea>
                </div>
              </div>
            </div>
        </div>
        <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal"><i class='nav-icon fas fa-arrow-left'></i> &nbsp; Kembali</button>
            <button type="submit" class="btn btn-primary"><i class="nav-icon fas fa-save"></i> &nbsp; Tambahkan</button>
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
    $("#DataEkskul").addClass("active");
  </script>
@endsection
