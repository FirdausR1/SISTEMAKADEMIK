@extends('template_backend.home')
@section('heading', 'Edit Siswa')
@section('page')
  <li class="breadcrumb-item active"><a href="{{ route('siswa.index') }}">Siswa</a></li>
  <li class="breadcrumb-item active">Edit Siswa</li>
@endsection
@section('content')
<div class="col-md-12">
    <!-- general form elements -->
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Edit Data Siswa</h3>
      </div>
      <!-- /.card-header -->
      <!-- form start -->
    <form action="{{ route('siswa.update', $siswa->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('patch')
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="no_induk">Nomor Induk</label>
                    <input type="text" id="no_induk" name="no_induk" value="{{ $siswa->no_induk }}" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="nama_siswa">Nama Siswa</label>
                    <input type="text" id="nama_siswa" name="nama_siswa" value="{{ $siswa->nama_siswa }}" class="form-control @error('nama_siswa') is-invalid @enderror">
                </div>
                <div class="form-group">
                    <label for="jk">Jenis Kelamin</label>
                    <select id="jk" name="jk" class="select2bs4 form-control @error('jk') is-invalid @enderror">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L"
                            @if ($siswa->jk == 'L')
                                selected
                            @endif
                        >Laki-Laki</option>
                        <option value="P"
                            @if ($siswa->jk == 'P')
                                selected
                            @endif
                        >Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tmp_lahir">Tempat Lahir</label>
                    <input type="text" id="tmp_lahir" name="tmp_lahir" value="{{ $siswa->tmp_lahir }}" class="form-control @error('tmp_lahir') is-invalid @enderror">
                </div>
                <div class="form-group">
                    <label for="agama">Agama</label>
                    <select id="agama" name="agama" class="form-control @error('agama') is-invalid @enderror">
                        <option value="">-- Pilih Agama --</option>
                        <option value="Islam" @if($siswa->agama == 'Islam') selected @endif>Islam</option>
                        <option value="Kristen" @if($siswa->agama == 'Kristen') selected @endif>Kristen</option>
                        <option value="Katolik" @if($siswa->agama == 'Katolik') selected @endif>Katolik</option>
                        <option value="Hindu" @if($siswa->agama == 'Hindu') selected @endif>Hindu</option>
                        <option value="Buddha" @if($siswa->agama == 'Buddha') selected @endif>Buddha</option>
                        <option value="Konghucu" @if($siswa->agama == 'Konghucu') selected @endif>Konghucu</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="2">{{ $siswa->alamat }}</textarea>
                </div>
                <div class="form-group">
                    <label for="nama_ayah">Nama Ayah</label>
                    <input type="text" id="nama_ayah" name="nama_ayah" value="{{ $siswa->nama_ayah }}" class="form-control @error('nama_ayah') is-invalid @enderror">
                </div>
                <div class="form-group">
                    <label for="pekerjaan_ayah">Pekerjaan Ayah</label>
                    <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" value="{{ $siswa->pekerjaan_ayah }}" class="form-control @error('pekerjaan_ayah') is-invalid @enderror">
                </div>
                <div class="form-group">
                    <label for="foto">Foto Profil Siswa</label>
                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control-file border p-1 rounded @error('foto') is-invalid @enderror">
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="nis">NIS</label>
                    <input type="text" id="nis" name="nis" onkeypress="return inputAngka(event)" value="{{ $siswa->nis }}" class="form-control @error('nis') is-invalid @enderror">
                </div>
                <div class="form-group">
                    <label for="nisn">NISN</label>
                    <input type="text" id="nisn" name="nisn" onkeypress="return inputAngka(event)" value="{{ $siswa->nisn }}" class="form-control @error('nisn') is-invalid @enderror">
                </div>
                <div class="form-group">
                    <label for="kelas_id">Kelas</label>
                    <select id="kelas_id" name="kelas_id" class="select2bs4 form-control @error('kelas_id') is-invalid @enderror">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelas as $data)
                            <option value="{{ $data->id }}"
                                @if ($siswa->kelas_id == $data->id)
                                    selected
                                @endif
                            >{{ $data->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="tapel_id">Tahun Pelajaran / Semester</label>
                    <select id="tapel_id" name="tapel_id" class="select2bs4 form-control @error('tapel_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Tahun Pelajaran / Semester --</option>
                        @foreach ($tapel as $data)
                            <option value="{{ $data->id }}" @if ($siswa->tapel_id == $data->id) selected @endif>{{ $data->tahun_pelajaran }} / Semester {{ $data->semester }}{{ $data->status ? ' (Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="telp">Nomor Telpon/HP</label>
                    <input type="text" id="telp" name="telp" value="{{ $siswa->telp }}" onkeypress="return inputAngka(event)" class="form-control @error('telp') is-invalid @enderror">
                </div>
                <div class="form-group">
                    <label for="tgl_lahir">Tanggal Lahir</label>
                    <input type="date" id="tgl_lahir" name="tgl_lahir" value="{{ $siswa->tgl_lahir }}" class="form-control @error('tgl_lahir') is-invalid @enderror">
                </div>
                <div class="form-group">
                    <label for="nama_ibu">Nama Ibu</label>
                    <input type="text" id="nama_ibu" name="nama_ibu" value="{{ $siswa->nama_ibu }}" class="form-control @error('nama_ibu') is-invalid @enderror">
                </div>
                <div class="form-group">
                    <label for="pekerjaan_ibu">Pekerjaan Ibu</label>
                    <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" value="{{ $siswa->pekerjaan_ibu }}" class="form-control @error('pekerjaan_ibu') is-invalid @enderror">
                </div>
                <div class="form-group">
                    <label for="no_telp_ortu">No. Telp Orang Tua</label>
                    <input type="text" id="no_telp_ortu" name="no_telp_ortu" value="{{ $siswa->no_telp_ortu }}" onkeypress="return inputAngka(event)" class="form-control @error('no_telp_ortu') is-invalid @enderror">
                </div>
                <div class="form-group">
                    <label for="ttd">Tanda Tangan Siswa</label>
                    <canvas id="signaturePadEdit" width="500" height="180" class="border rounded w-100" style="touch-action: none; background: #fff;"></canvas>
                    <input type="hidden" id="ttdEdit" name="ttd">
                    <button type="button" class="btn btn-sm btn-secondary mt-2" id="clearSignatureEdit"><i class="fas fa-eraser mr-1"></i> Hapus Coretan</button>
                    <small class="form-text text-muted">Coret tanda tangan baru. Kosongkan jika tidak ingin mengganti.</small>
                </div>
            </div>
          </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
          <a href="#" name="kembali" class="btn btn-default" id="back"><i class='nav-icon fas fa-arrow-left'></i> &nbsp; Kembali</a> &nbsp;
          <button name="submit" class="btn btn-primary"><i class="nav-icon fas fa-save"></i> &nbsp; Update</button>
        </div>
      </form>
    </div>
    <!-- /.card -->
</div>
@endsection
@section('script')
<script type="text/javascript">
    (function() {
        var canvas = document.getElementById('signaturePadEdit');
        var input = document.getElementById('ttdEdit');
        var context = canvas.getContext('2d');
        var drawing = false;
        context.lineWidth = 2;
        context.lineCap = 'round';
        context.strokeStyle = '#111';
        function point(event) {
            var rect = canvas.getBoundingClientRect();
            return {x: (event.clientX - rect.left) * canvas.width / rect.width, y: (event.clientY - rect.top) * canvas.height / rect.height};
        }
        canvas.addEventListener('pointerdown', function(event) { drawing = true; context.beginPath(); var position = point(event); context.moveTo(position.x, position.y); });
        canvas.addEventListener('pointermove', function(event) { if (!drawing) return; var position = point(event); context.lineTo(position.x, position.y); context.stroke(); });
        canvas.addEventListener('pointerup', function() { drawing = false; input.value = canvas.toDataURL('image/png'); });
        canvas.addEventListener('pointerleave', function() { drawing = false; });
        document.getElementById('clearSignatureEdit').addEventListener('click', function() { context.clearRect(0, 0, canvas.width, canvas.height); input.value = ''; });
    })();

    $(document).ready(function() {
        $('#back').click(function() {
        window.location="{{ route('siswa.kelas', Crypt::encrypt($siswa->kelas_id)) }}";
        });
    });
    $("#MasterData").addClass("active");
    $("#liMasterData").addClass("menu-open");
    $("#DataSiswa").addClass("active");
</script>
@endsection