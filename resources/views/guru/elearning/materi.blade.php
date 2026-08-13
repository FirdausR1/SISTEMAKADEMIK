@extends('template_backend.home')
@section('heading', 'Upload & Kelola Materi Pembelajaran')
@section('page')
  <li class="breadcrumb-item active">E-Learning</li>
  <li class="breadcrumb-item active">Materi</li>
@endsection
@section('content')
<div class="col-md-4">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-upload mr-1"></i> Upload Materi Baru</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('elearning.materi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="judul">Judul Materi <span class="text-danger">*</span></label>
                    <input type="text" id="judul" name="judul" class="form-control" placeholder="Contoh: Bab 1 Pengenalan PHP" required>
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
                    <label for="deskripsi">Deskripsi / Catatan Tambahan</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi ringkas materi..."></textarea>
                </div>
                <div class="form-group">
                    <label for="file_materi">File Dokumen (PDF, PPTX, DOCX, ZIP - Max 10MB) <span class="text-danger">*</span></label>
                    <input type="file" id="file_materi" name="file_materi" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                    <i class="fas fa-save mr-1"></i> Upload Materi
                </button>
            </form>
        </div>
    </div>
</div>

<div class="col-md-8">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-list mr-1"></i> Daftar Materi Yang Diupload</h3>
        </div>
        <div class="card-body">
            <table id="example1" class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Materi</th>
                        <th>Kelas</th>
                        <th>Mapel</th>
                        <th>Tanggal Upload</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materi as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $data->judul }}</strong>
                                @if($data->deskripsi)
                                    <br><small class="text-muted">{{ $data->deskripsi }}</small>
                                @endif
                            </td>
                            <td>{{ $data->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $data->mapel->nama_mapel ?? '-' }}</td>
                            <td>{{ $data->created_at->format('d-m-Y H:i') }}</td>
                            <td>
                                <form action="{{ route('elearning.materi.destroy', $data->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ asset($data->file_path) }}" target="_blank" class="btn btn-info btn-xs">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                    <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Hapus materi ini?')">
                                        <i class="fas fa-trash"></i> Hapus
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
        $("#MateriMenu").addClass("active");
    </script>
@endsection
