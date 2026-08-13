@extends('template_backend.home')
@section('heading', 'Data Siswa')
@section('page')
  <li class="breadcrumb-item active">Data Siswa</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg">
                    <i class="nav-icon fas fa-folder-plus"></i> &nbsp; Tambah Data Siswa
                </button>
                <a href="{{ route('siswa.export_excel') }}" class="btn btn-success btn-sm my-3" target="_blank"><i class="nav-icon fas fa-file-export"></i> &nbsp; EXPORT EXCEL</a>
                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#importExcel">
                    <i class="nav-icon fas fa-file-import"></i> &nbsp; IMPORT EXCEL
                </button>
                <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#dropTable">
                    <i class="nav-icon fas fa-minus-circle"></i> &nbsp; Drop
                </button>
            </h3>
        </div>
        <div class="modal fade" id="importExcel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<form method="post" action="{{ route('siswa.import_excel') }}" enctype="multipart/form-data">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title font-weight-bold" id="exampleModalLabel">Import Data Siswa Masal</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						</div>
						<div class="modal-body">
							@csrf
                            <div class="form-group">
                                <label for="import_tapel_id">Tahun Pelajaran / Semester <span class="text-danger">*</span></label>
                                <select id="import_tapel_id" name="tapel_id" class="form-control" required>
                                    <option value="">-- Pilih Tahun Pelajaran / Semester --</option>
                                    @foreach ($tapel as $data)
                                        <option value="{{ $data->id }}">{{ $data->tahun_pelajaran }} / Semester {{ $data->semester }}{{ $data->status ? ' (Aktif)' : '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="alert alert-info py-2" style="font-size: 13px;">
                                <i class="fas fa-info-circle mr-1"></i> Mengimport data siswa sekaligus membuatkan akun login User Siswa secara otomatis!
                            </div>
                            <div class="text-center mb-3">
                                <a href="{{ route('siswa.download_template') }}" class="btn btn-success btn-block font-weight-bold">
                                    <i class="fas fa-download mr-1"></i> Download Format Template Excel Siswa (.csv)
                                </a>
                            </div>
                            <div class="card card-outline card-primary mb-3">
                                <div class="card-header py-2">
                                    <h6 class="modal-title font-weight-bold" style="font-size: 14px;">Urutan Kolom File Excel / CSV:</h6>
                                </div>
                                <div class="card-body p-2" style="font-size: 13px;">
                                    <ol class="pl-3 mb-0">
                                        <li>Kolom 1: <strong>Nama Siswa</strong></li>
                                        <li>Kolom 2: <strong>No Induk / NIS</strong> (Akan jadi Password Login default)</li>
                                        <li>Kolom 3: <strong>Jenis Kelamin</strong> (L/P)</li>
                                        <li>Kolom 4: <strong>Nama Kelas</strong> (Contoh: X RPL 1)</li>
                                        <li>Kolom 5: <strong>Email</strong> (Opsional, jika kosong otomatis [no_induk]@siswa.com)</li>
                                    </ol>
                                </div>
                            </div>
							<label class="font-weight-bold">Pilih File Excel (.xlsx, .xls, .csv)</label>
							<div class="form-group">
								<input type="file" name="file" class="form-control-file border p-1 rounded" required="required">
							</div>
						</div>
						<div class="modal-footer justify-content-between">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
							<button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-upload mr-1"></i> Import Data Sekarang</button>
						</div>
					</div>
				</form>
			</div>
		</div>
        <div class="modal fade" id="dropTable" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<form method="post" action="{{ route('siswa.deleteAll') }}">
                    @csrf
                    @method('delete')
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Sure you drop all data?</h5>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Cencel</button>
							<button type="submit" class="btn btn-danger">Drop</button>
						</div>
					</div>
				</form>
			</div>
		</div>
        <!-- /.card-header -->
        <div class="card-body">
          <table id="example1" class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kelas as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->nama_kelas }}</td>
                        <td>
                            <a href="{{ route('siswa.kelas', Crypt::encrypt($data->id)) }}" class="btn btn-info btn-sm"><i class="nav-icon fas fa-search-plus"></i> &nbsp; Ditails</a>
                            <a href="{{ route('siswa.kelas.cetak-kartu', Crypt::encrypt($data->id)) }}" class="btn btn-primary btn-sm"><i class="fas fa-file-pdf"></i> &nbsp; Cetak PDF</a>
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

<!-- Extra large modal -->
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
      <div class="modal-header">
          <h4 class="modal-title font-weight-bold"><i class="fas fa-user-plus mr-2 text-primary"></i>Tambah Data Siswa Baru</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body">
          <div class="alert alert-info py-2" style="font-size: 13px;">
            <i class="fas fa-shield-alt mr-1"></i> Saat data siswa disimpan, akun login User Siswa akan <strong>otomatis dibuat</strong> oleh sistem.
          </div>
          <form action="{{ route('siswa.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="no_induk">Nomor Induk / NIS <span class="text-danger">*</span></label>
                        <input type="text" id="no_induk" name="no_induk" onkeypress="return inputAngka(event)" class="form-control @error('no_induk') is-invalid @enderror" placeholder="Contoh: 1001" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_siswa">Nama Siswa <span class="text-danger">*</span></label>
                        <input type="text" id="nama_siswa" name="nama_siswa" class="form-control @error('nama_siswa') is-invalid @enderror" placeholder="Contoh: Ahmad Fauzi" required>
                    </div>
                    <div class="form-group">
                        <label for="jk">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select id="jk" name="jk" class="select2bs4 form-control @error('jk') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L">Laki-Laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tmp_lahir">Tempat Lahir</label>
                        <input type="text" id="tmp_lahir" name="tmp_lahir" class="form-control @error('tmp_lahir') is-invalid @enderror">
                    </div>
                    <div class="form-group">
                        <label for="agama">Agama</label>
                        <select id="agama" name="agama" class="form-control @error('agama') is-invalid @enderror">
                            <option value="">-- Pilih Agama --</option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="nama_ayah">Nama Ayah</label>
                        <input type="text" id="nama_ayah" name="nama_ayah" class="form-control @error('nama_ayah') is-invalid @enderror">
                    </div>
                    <div class="form-group">
                        <label for="pekerjaan_ayah">Pekerjaan Ayah</label>
                        <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" class="form-control @error('pekerjaan_ayah') is-invalid @enderror">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Login User (Opsional)</label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Kosongkan jika ingin auto: [no_induk]@siswa.com">
                    </div>
                    <div class="form-group">
                        <label for="foto">Foto Profil Siswa</label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" name="foto" class="custom-file-input @error('foto') is-invalid @enderror" id="foto">
                                <label class="custom-file-label" for="foto">Pilih Foto</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="ttd">Tanda Tangan Siswa</label>
                        <canvas id="signaturePadCreate" width="500" height="180" class="border rounded w-100" style="touch-action: none; background: #fff;"></canvas>
                        <input type="hidden" id="ttdCreate" name="ttd">
                        <button type="button" class="btn btn-sm btn-secondary mt-2" id="clearSignatureCreate"><i class="fas fa-eraser mr-1"></i> Hapus Coretan</button>
                        <small class="form-text text-muted">Bubuhkan tanda tangan langsung pada kotak di atas.</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nis">NIS</label>
                        <input type="text" id="nis" name="nis" onkeypress="return inputAngka(event)" class="form-control @error('nis') is-invalid @enderror">
                    </div>
                    <div class="form-group">
                        <label for="nisn">NISN</label>
                        <input type="text" id="nisn" name="nisn" onkeypress="return inputAngka(event)" class="form-control @error('nisn') is-invalid @enderror">
                    </div>
                    <div class="form-group">
                        <label for="kelas_id">Kelas <span class="text-danger">*</span></label>
                        <select id="kelas_id" name="kelas_id" class="select2bs4 form-control @error('kelas_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($kelas as $data)
                                <option value="{{ $data->id }}">{{ $data->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tapel_id">Tahun Pelajaran / Semester <span class="text-danger">*</span></label>
                        <select id="tapel_id" name="tapel_id" class="select2bs4 form-control @error('tapel_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Tahun Pelajaran / Semester --</option>
                            @foreach ($tapel as $data)
                                <option value="{{ $data->id }}">{{ $data->tahun_pelajaran }} / Semester {{ $data->semester }}{{ $data->status ? ' (Aktif)' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="telp">Nomor Telpon/HP</label>
                        <input type="text" id="telp" name="telp" onkeypress="return inputAngka(event)" class="form-control @error('telp') is-invalid @enderror">
                    </div>
                    <div class="form-group">
                        <label for="tgl_lahir">Tanggal Lahir</label>
                        <input type="date" id="tgl_lahir" name="tgl_lahir" class="form-control @error('tgl_lahir') is-invalid @enderror">
                    </div>
                    <div class="form-group">
                        <label for="nama_ibu">Nama Ibu</label>
                        <input type="text" id="nama_ibu" name="nama_ibu" class="form-control @error('nama_ibu') is-invalid @enderror">
                    </div>
                    <div class="form-group">
                        <label for="pekerjaan_ibu">Pekerjaan Ibu</label>
                        <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" class="form-control @error('pekerjaan_ibu') is-invalid @enderror">
                    </div>
                    <div class="form-group">
                        <label for="no_telp_ortu">No. Telp Orang Tua</label>
                        <input type="text" id="no_telp_ortu" name="no_telp_ortu" onkeypress="return inputAngka(event)" class="form-control @error('no_telp_ortu') is-invalid @enderror">
                    </div>
                    <div class="form-group">
                        <label for="password">Password Login User (Opsional)</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan untuk menggunakan No Induk">
                    </div>
                </div>
            </div>
          </div>
          <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal"><i class='nav-icon fas fa-arrow-left'></i> &nbsp; Kembali</button>
              <button type="submit" class="btn btn-primary"><i class="nav-icon fas fa-save"></i> &nbsp; Simpan Data & Akun Siswa</button>
          </form>
          </form>
      </div>
      </div>
    </div>
  </div>
@endsection
@section('script')
    <script>
        function setupSignaturePad(canvasId, inputId, clearId, formSelector) {
            var canvas = document.getElementById(canvasId);
            var input = document.getElementById(inputId);
            var context = canvas.getContext('2d');
            var drawing = false;
            context.lineWidth = 2;
            context.lineCap = 'round';
            context.strokeStyle = '#111';

            function point(event) {
                var rect = canvas.getBoundingClientRect();
                var source = event.touches ? event.touches[0] : event;
                return {x: (source.clientX - rect.left) * canvas.width / rect.width, y: (source.clientY - rect.top) * canvas.height / rect.height};
            }
            canvas.addEventListener('pointerdown', function(event) { drawing = true; context.beginPath(); context.moveTo(point(event).x, point(event).y); });
            canvas.addEventListener('pointermove', function(event) { if (!drawing) return; var position = point(event); context.lineTo(position.x, position.y); context.stroke(); });
            canvas.addEventListener('pointerup', function() { drawing = false; input.value = canvas.toDataURL('image/png'); });
            canvas.addEventListener('pointerleave', function() { drawing = false; });
            document.getElementById(clearId).addEventListener('click', function() { context.clearRect(0, 0, canvas.width, canvas.height); input.value = ''; });
            document.querySelector(formSelector).addEventListener('submit', function() { if (input.value === '') input.value = canvas.toDataURL('image/png'); });
        }
        setupSignaturePad('signaturePadCreate', 'ttdCreate', 'clearSignatureCreate', 'form[action="{{ route('siswa.store') }}"]');
    </script>
    <script>
        $("#MasterData").addClass("active");
        $("#liMasterData").addClass("menu-open");
        $("#DataSiswa").addClass("active");
    </script>
@endsection