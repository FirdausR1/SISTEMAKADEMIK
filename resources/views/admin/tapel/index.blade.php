@extends('template_backend.home')
@section('heading', 'Data Tahun Akademik')
@section('page')
  <li class="breadcrumb-item active">Data Tahun Akademik</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambahTapel">
                    <i class="nav-icon fas fa-folder-plus"></i> &nbsp; Tambah Data Tapel
                </button>
            </h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
          <table id="example1" class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tahun Pelajaran</th>
                    <th>Semester</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tapel as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data->tahun_pelajaran }}</td>
                    <td>{{ $data->semester }}</td>
                    <td>
                        @if ($data->status == 1)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('tapel.destroy', $data->id) }}" method="post">
                            @csrf
                            @method('delete')
                            
                            @if ($data->status == 0)
                                <button type="button" class="btn btn-success btn-sm" onclick="event.preventDefault(); document.getElementById('set-aktif-{{ $data->id }}').submit();">
                                    <i class="nav-icon fas fa-check"></i> &nbsp; Set Aktif
                                </button>
                            @endif

                            <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editTapel{{ $data->id }}">
                                <i class="nav-icon fas fa-edit"></i> &nbsp; Edit
                            </button>
                            
                            @if ($data->status == 0)
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i class="nav-icon fas fa-trash-alt"></i> &nbsp; Hapus</button>
                            @endif
                        </form>

                        @if ($data->status == 0)
                        <form id="set-aktif-{{ $data->id }}" action="{{ route('tapel.set_aktif', $data->id) }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        @endif

                        <!-- Modal Edit -->
                        <div class="modal fade" id="editTapel{{ $data->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Edit Tahun Akademik</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('tapel.update', $data->id) }}" method="post">
                                        @csrf
                                        @method('put')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="tahun_pelajaran">Tahun Pelajaran</label>
                                                <input type="text" id="tahun_pelajaran" name="tahun_pelajaran" value="{{ $data->tahun_pelajaran }}" class="form-control @error('tahun_pelajaran') is-invalid @enderror" placeholder="Contoh: 2023/2024" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="semester">Semester</label>
                                                <select id="semester" name="semester" class="form-control @error('semester') is-invalid @enderror" required>
                                                    <option value="Ganjil" {{ $data->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                                    <option value="Genap" {{ $data->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer justify-content-between">
                                            <button type="button" class="btn btn-default" data-dismiss="modal"><i class='nav-icon fas fa-arrow-left'></i> &nbsp; Kembali</button>
                                            <button type="submit" class="btn btn-primary"><i class="nav-icon fas fa-save"></i> &nbsp; Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- /Modal Edit -->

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

<!-- Modal Tambah -->
<div class="modal fade" id="tambahTapel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Tahun Akademik</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('tapel.store') }}" method="post">
        @csrf
        <div class="modal-body">
            <div class="form-group">
                <label for="tahun_pelajaran">Tahun Pelajaran</label>
                <input type="text" id="tahun_pelajaran" name="tahun_pelajaran" class="form-control @error('tahun_pelajaran') is-invalid @enderror" placeholder="Contoh: 2023/2024" required>
            </div>
            <div class="form-group">
                <label for="semester">Semester</label>
                <select id="semester" name="semester" class="form-control @error('semester') is-invalid @enderror" required>
                    <option value="">-- Pilih Semester --</option>
                    <option value="Ganjil">Ganjil</option>
                    <option value="Genap">Genap</option>
                </select>
            </div>
        </div>
        <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal"><i class='nav-icon fas fa-arrow-left'></i> &nbsp; Kembali</button>
            <button type="submit" class="btn btn-primary"><i class="nav-icon fas fa-save"></i> &nbsp; Tambahkan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
@section('script')
    <script>
        $("#MasterData").addClass("active");
        $("#liMasterData").addClass("menu-open");
        $("#DataTapel").addClass("active");
    </script>
@endsection