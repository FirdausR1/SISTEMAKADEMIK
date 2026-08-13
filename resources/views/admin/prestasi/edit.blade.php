@extends('template_backend.home')
@section('heading', 'Edit Data Prestasi Siswa')
@section('page')
  <li class="breadcrumb-item active"><a href="{{ route('prestasi.index') }}">Prestasi</a></li>
  <li class="breadcrumb-item active">Edit Prestasi</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Edit Data Prestasi</h3>
      </div>
      <form action="{{ route('prestasi.update', $prestasi->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('patch')
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="siswa_id">Pilih Siswa <span class="text-danger">*</span></label>
                    <select id="siswa_id" name="siswa_id" class="form-control select2bs4" style="width: 100%;" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id }}" @if($prestasi->siswa_id == $s->id) selected @endif>{{ $s->nama_siswa }} ({{ $s->kelas->nama_kelas ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="nama_prestasi">Nama Prestasi <span class="text-danger">*</span></label>
                    <input type="text" id="nama_prestasi" name="nama_prestasi" value="{{ $prestasi->nama_prestasi }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="tingkat">Tingkat <span class="text-danger">*</span></label>
                    <select id="tingkat" name="tingkat" class="form-control" required>
                        <option value="Sekolah" @if($prestasi->tingkat == 'Sekolah') selected @endif>Sekolah</option>
                        <option value="Kabupaten" @if($prestasi->tingkat == 'Kabupaten') selected @endif>Kabupaten / Kota</option>
                        <option value="Provinsi" @if($prestasi->tingkat == 'Provinsi') selected @endif>Provinsi</option>
                        <option value="Nasional" @if($prestasi->tingkat == 'Nasional') selected @endif>Nasional</option>
                        <option value="Internasional" @if($prestasi->tingkat == 'Internasional') selected @endif>Internasional</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="juara">Juara / Peringkat <span class="text-danger">*</span></label>
                    <input type="text" id="juara" name="juara" value="{{ $prestasi->juara }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="tanggal">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ $prestasi->tanggal }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="penyelenggara">Penyelenggara</label>
                    <input type="text" id="penyelenggara" name="penyelenggara" value="{{ $prestasi->penyelenggara }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="bukti_sertifikat">Bukti / Sertifikat (Opsional)</label>
                    <input type="file" id="bukti_sertifikat" name="bukti_sertifikat" accept="image/jpeg,image/png,image/jpg,application/pdf" class="form-control-file border p-1 rounded">
                    @if($prestasi->bukti_sertifikat)
                        <small class="form-text text-muted">File saat ini: <a href="{{ asset($prestasi->bukti_sertifikat) }}" target="_blank">Lihat Bukti</a>. Kosongkan jika tidak ingin mengubah.</small>
                    @endif
                </div>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <a href="{{ route('prestasi.index') }}" class="btn btn-default"><i class='nav-icon fas fa-arrow-left'></i> &nbsp; Kembali</a> &nbsp;
          <button type="submit" class="btn btn-primary"><i class="nav-icon fas fa-save"></i> &nbsp; Update</button>
        </div>
      </form>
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
