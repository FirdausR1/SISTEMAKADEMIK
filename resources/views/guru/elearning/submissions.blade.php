@extends('template_backend.home')
@section('heading', 'Pengumpulan Tugas & Penilaian')
@section('page')
  <li class="breadcrumb-item active">E-Learning</li>
  <li class="breadcrumb-item active"><a href="{{ route('elearning.tugas.index') }}">Tugas</a></li>
  <li class="breadcrumb-item active">Submissions</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-outline card-primary mb-4">
        <div class="card-body">
            <h5 class="font-weight-bold mb-1 text-primary">{{ $tugas->judul }}</h5>
            <p class="text-muted small mb-2">Kelas: <strong>{{ $tugas->kelas->nama_kelas }}</strong> | Mata Pelajaran: <strong>{{ $tugas->mapel->nama_mapel }}</strong></p>
            <div class="alert alert-info py-2 mb-0" style="font-size: 13px;">
                <i class="fas fa-info-circle mr-1"></i> Deadline: <strong class="text-danger">{{ date('d-m-Y H:i', strtotime($tugas->due_date)) }}</strong>
            </div>
        </div>
    </div>

    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-users mr-1"></i> Daftar Hasil Pengumpulan Siswa</h3>
        </div>
        <div class="card-body">
            <table id="example1" class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>No Induk (NIS)</th>
                        <th>Tanggal Kirim</th>
                        <th>Catatan Siswa</th>
                        <th>File Tugas</th>
                        <th>Nilai Manual</th>
                        <th>Aksi / Catatan Guru</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $student->nama_siswa }}</strong></td>
                            <td>{{ $student->no_induk }}</td>
                            <td>
                                @if($student->submission)
                                    @php
                                        $submittedAt = \Carbon\Carbon::parse($student->submission->created_at);
                                        $dueDate = \Carbon\Carbon::parse($tugas->due_date);
                                    @endphp
                                    <span class="{{ $submittedAt->gt($dueDate) ? 'text-danger font-weight-bold' : 'text-success' }}">
                                        {{ $student->submission->created_at->format('d-m-Y H:i') }}
                                        @if($submittedAt->gt($dueDate))
                                            <br><small>(Terlambat)</small>
                                        @endif
                                    </span>
                                @else
                                    <span class="badge badge-secondary py-1 px-2">Belum Mengumpulkan</span>
                                @endif
                            </td>
                            <td>
                                @if($student->submission && $student->submission->catatan_siswa)
                                    <small class="text-muted">"{{ $student->submission->catatan_siswa }}"</small>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($student->submission)
                                    <a href="{{ asset($student->submission->file_path) }}" target="_blank" class="btn btn-outline-primary btn-xs font-weight-bold">
                                        <i class="fas fa-file-download mr-1"></i> Buka File
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                @if($student->submission)
                                    @if($student->submission->nilai !== null)
                                        <span class="badge badge-success py-2 px-3 font-weight-bold" style="font-size: 14px;">
                                            {{ $student->submission->nilai }}
                                        </span>
                                    @else
                                        <span class="badge badge-warning py-1 px-2">Belum Dinilai</span>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($student->submission)
                                    <button type="button" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#gradeModal-{{ $student->submission->id }}">
                                        <i class="fas fa-star mr-1"></i> Beri Nilai / Edit
                                    </button>

                                    <!-- Grade Modal -->
                                    <div class="modal fade" id="gradeModal-{{ $student->submission->id }}" tabindex="-1" role="dialog" aria-labelledby="gradeModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('elearning.submission.grade', $student->submission->id) }}">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title font-weight-bold" id="gradeModalLabel">Penilaian Tugas - {{ $student->nama_siswa }}</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body text-left">
                                                        <div class="form-group">
                                                            <label for="nilai">Masukkan Nilai (0 - 100) <span class="text-danger">*</span></label>
                                                            <input type="number" id="nilai" name="nilai" min="0" max="100" class="form-control" value="{{ $student->submission->nilai }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="catatan_guru">Catatan / Koreksi Guru</label>
                                                            <textarea id="catatan_guru" name="catatan_guru" class="form-control" rows="3" placeholder="Contoh: Jawaban sudah tepat, pertahankan!">{{ $student->submission->catatan_guru }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary font-weight-bold">Simpan Nilai</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @if($student->submission->catatan_guru)
                                        <br><small class="text-muted">Koreksi: "{{ $student->submission->catatan_guru }}"</small>
                                    @endif
                                @else
                                    -
                                @endif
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
    </script>
@endsection
