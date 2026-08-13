@extends('template_backend.home')
@section('heading', 'Edit Ekstrakurikuler')
@section('page')
  <li class="breadcrumb-item active"><a href="{{ route('ekstrakurikuler.index') }}">Ekstrakurikuler</a></li>
  <li class="breadcrumb-item active">Edit Data</li>
@endsection
@section('content')
<div class="col-md-12">
    <!-- general form elements -->
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Edit Data Ekstrakurikuler</h3>
      </div>
      <!-- /.card-header -->
      <!-- form start -->
      <form action="{{ route('ekstrakurikuler.update', $ekstrakurikuler->id) }}" method="post">
        @csrf
        @method('patch')
        <div class="card-body">
          <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                  <label for="nama_ekskul">Nama Ekstrakurikuler</label>
                  <input type="text" id="nama_ekskul" name="nama_ekskul" value="{{ $ekstrakurikuler->nama_ekskul }}" class="form-control @error('nama_ekskul') is-invalid @enderror" required>
                </div>
                <div class="form-group">
                  <label for="guru_id">Guru Pembina</label>
                  <select id="guru_id" name="guru_id" class="form-control select2bs4">
                    <option value="">-- Pilih Guru Pembina --</option>
                    @foreach ($guru as $data)
                      <option value="{{ $data->id }}" {{ $ekstrakurikuler->guru_id == $data->id ? 'selected' : '' }}>{{ $data->nama_guru }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="hari">Hari</label>
                      <select name="hari" id="hari" class="form-control">
                        <option value="">-- Pilih Hari --</option>
                        <option value="Senin" {{ $ekstrakurikuler->hari == 'Senin' ? 'selected' : '' }}>Senin</option>
                        <option value="Selasa" {{ $ekstrakurikuler->hari == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                        <option value="Rabu" {{ $ekstrakurikuler->hari == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                        <option value="Kamis" {{ $ekstrakurikuler->hari == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                        <option value="Jumat" {{ $ekstrakurikuler->hari == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                        <option value="Sabtu" {{ $ekstrakurikuler->hari == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                        <option value="Minggu" {{ $ekstrakurikuler->hari == 'Minggu' ? 'selected' : '' }}>Minggu</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="tempat">Tempat / Ruang</label>
                      <input type="text" name="tempat" id="tempat" class="form-control" value="{{ $ekstrakurikuler->tempat }}">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="jam_mulai">Jam Mulai</label>
                      <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" value="{{ $ekstrakurikuler->jam_mulai }}">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="jam_selesai">Jam Selesai</label>
                      <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" value="{{ $ekstrakurikuler->jam_selesai }}">
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label for="deskripsi">Deskripsi</label>
                  <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3">{{ $ekstrakurikuler->deskripsi }}</textarea>
                </div>
            </div>
          </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
          <a href="{{ route('ekstrakurikuler.index') }}" class="btn btn-default"><i class='nav-icon fas fa-arrow-left'></i> &nbsp; Kembali</a> &nbsp;
          <button name="submit" class="btn btn-primary"><i class="nav-icon fas fa-save"></i> &nbsp; Update</button>
        </div>
      </form>
    </div>
    <!-- /.card -->
</div>
@endsection
@section('script')
<script type="text/javascript">
    $("#MasterData").addClass("active");
    $("#liMasterData").addClass("menu-open");
    $("#DataEkskul").addClass("active");
</script>
@endsection
