@extends('template_backend.home')
@section('heading', 'Kelola Tugas Pembelajaran')
@section('page')
  <li class="breadcrumb-item active">E-Learning</li>
  <li class="breadcrumb-item active">Tugas</li>
@endsection
@section('content')
<div class="col-md-4">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-plus-circle mr-1"></i> Buat Tugas Baru</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('elearning.tugas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="judul">Judul Tugas <span class="text-danger">*</span></label>
                    <input type="text" id="judul" name="judul" class="form-control" placeholder="Contoh: Latihan Soal Algoritma" required>
                </div>
                <div class="form-group">
                    <label for="kelas_id">Pilih Kelas <span class="text-danger">*</span></label>
                    <select id="kelas_id" name="kelas_id" class="form-control" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="mapel_id">Mata Pelajaran</label>
                    <input type="text" class="form-control" value="{{ $guru->mapel->nama_mapel ?? 'Tidak diketahui' }}" disabled>
                    <!-- Mapel ID is automatically assigned in the backend based on the teacher -->
                </div>
                <div class="form-group">
                    <label for="due_date">Batas Waktu Pengumpulan (Deadline) <span class="text-danger">*</span></label>
                    <input type="datetime-local" id="due_date" name="due_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Petunjuk Pengerjaan / Deskripsi <span class="text-danger">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" placeholder="Tuliskan instruksi tugas disini..." required></textarea>
                </div>
                <div class="form-group">
                    <label>Tipe Lampiran <span class="text-danger">*</span></label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="tipe_lampiran" id="tipeFile" value="file" checked onchange="toggleLampiran()">
                        <label class="form-check-label" for="tipeFile">Upload File</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="tipe_lampiran" id="tipeLink" value="link" onchange="toggleLampiran()">
                        <label class="form-check-label" for="tipeLink">Kirim Link/URL</label>
                    </div>
                </div>
                <div class="form-group" id="fileGroup">
                    <label for="file_tugas">File Soal/Pendukung (Opsional - Max 10MB)</label>
                    <input type="file" id="file_tugas" name="file_tugas" class="form-control">
                </div>
                <div class="form-group" id="linkGroup" style="display:none;">
                    <label for="link">Link/URL Referensi (Opsional)</label>
                    <input type="url" id="link" name="link" class="form-control" placeholder="https://youtube.com/...">
                </div>
                <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                    <i class="fas fa-bullhorn mr-1"></i> Rilis Tugas Sekarang
                </button>
            </form>
        </div>
    </div>
</div>

<div class="col-md-8">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-list mr-1"></i> Daftar Tugas Yang Dirilis</h3>
        </div>
        <div class="card-body">
            <table id="example1" class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul / Petunjuk</th>
                        <th>Kelas</th>
                        <th>Batas Pengumpulan</th>
                        <th>Pengumpul</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tugas as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $data->judul }}</strong>
                                <br><small class="text-muted">{{ Str::limit($data->deskripsi, 80) }}</small>
                            </td>
                            <td>{{ $data->kelas->nama_kelas ?? '-' }}<br><small class="text-primary font-weight-bold">{{ $data->mapel->nama_mapel ?? '-' }}</small></td>
                            <td><span class="text-danger font-weight-bold">{{ date('d-m-Y H:i', strtotime($data->due_date)) }}</span></td>
                            <td>
                                <a href="{{ route('elearning.tugas.submissions', $data->id) }}" class="btn btn-warning btn-xs font-weight-bold">
                                    <i class="fas fa-users mr-1"></i> Submissions ({{ $data->submissions_count }})
                                </a>
                            </td>
                            <td>
                                <form action="{{ route('elearning.tugas.destroy', $data->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    @if($data->file_path)
                                        <a href="{{ asset($data->file_path) }}" target="_blank" class="btn btn-info btn-xs" title="Download File Soal">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    @elseif($data->link)
                                        <a href="{{ $data->link }}" target="_blank" class="btn btn-info btn-xs" title="Buka Link">
                                            <i class="fas fa-link"></i>
                                        </a>
                                    @endif
                                    <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Hapus tugas ini beserta seluruh hasil pengumpulannya?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@section('script')
    <script>
        $("#ElearningMenu").addClass("active");
        $("#liElearning").addClass("menu-open");
        $("#TugasMenu").addClass("active");

        function toggleLampiran() {
            var tipe = $("input[name='tipe_lampiran']:checked").val();
            if (tipe === 'file') {
                $("#fileGroup").show();
                $("#linkGroup").hide();
                $("#link").val('');
            } else {
                $("#fileGroup").hide();
                $("#linkGroup").show();
                $("#file_tugas").val('');
            }
        }
    </script>
@endsection
