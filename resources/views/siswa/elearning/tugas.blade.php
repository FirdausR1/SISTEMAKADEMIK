@extends('template_backend.home')
@section('heading', 'Tugas & Pekerjaan Rumah')
@section('page')
  <li class="breadcrumb-item active">E-Learning</li>
  <li class="breadcrumb-item active">Tugas</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-tasks mr-1"></i> Daftar Tugas Pembelajaran</h3>
        </div>
        <div class="card-body">
            <table id="example1" class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul & Petunjuk</th>
                        <th>Mata Pelajaran</th>
                        <th>Batas Waktu (Deadline)</th>
                        <th>Status</th>
                        <th>Nilai Guru</th>
                        <th>Aksi Pengumpulan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tugas as $data)
                        @php
                            $isOverdue = \Carbon\Carbon::parse($data->due_date)->isPast();
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $data->judul }}</strong>
                                <br><small class="text-muted">{{ $data->deskripsi }}</small>
                                @if($data->file_path)
                                    <br>
                                    <a href="{{ asset($data->file_path) }}" target="_blank" class="btn btn-link btn-xs text-primary p-0 mt-1">
                                        <i class="fas fa-paperclip"></i> Unduh File Soal
                                    </a>
                                @elseif($data->link)
                                    <br>
                                    <a href="{{ $data->link }}" target="_blank" class="btn btn-link btn-xs text-info p-0 mt-1">
                                        <i class="fas fa-link"></i> Buka Link Referensi
                                    </a>
                                @endif
                            </td>
                            <td>{{ $data->mapel->nama_mapel ?? '-' }}<br><small class="text-muted">Oleh: {{ $data->guru->nama_guru ?? '-' }}</small></td>
                            <td><span class="text-danger font-weight-bold">{{ date('d-m-Y H:i', strtotime($data->due_date)) }}</span></td>
                            <td>
                                @if($data->submission)
                                    <span class="badge badge-success py-1 px-2">Sudah Mengumpulkan</span>
                                    <br><small class="text-muted">Kirim: {{ $data->submission->created_at->format('d-m-Y H:i') }}</small>
                                @else
                                    @if($isOverdue)
                                        <span class="badge badge-danger py-1 px-2">Terlewat</span>
                                    @else
                                        <span class="badge badge-warning py-1 px-2">Belum Mengumpulkan</span>
                                    @endif
                                @endif
                            </td>
                            <td class="text-center">
                                @if($data->submission && $data->submission->nilai !== null)
                                    <div class="badge badge-success py-2 px-3 font-weight-bold" style="font-size: 14px;">
                                        {{ $data->submission->nilai }}
                                    </div>
                                    @if($data->submission->catatan_guru)
                                        <br><small class="text-muted">"{{ $data->submission->catatan_guru }}"</small>
                                    @endif
                                @elseif($data->submission)
                                    <span class="badge badge-info py-1 px-2">Proses Koreksi</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if(!$isOverdue || $data->submission)
                                    <button type="button" class="btn btn-primary btn-sm font-weight-bold" data-toggle="modal" data-target="#submitModal-{{ $data->id }}">
                                        <i class="fas fa-upload mr-1"></i> {{ $data->submission ? 'Kirim Ulang' : 'Kumpulkan Tugas' }}
                                    </button>

                                    <!-- Submit Modal -->
                                    <div class="modal fade" id="submitModal-{{ $data->id }}" tabindex="-1" role="dialog" aria-labelledby="submitModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content text-left">
                                                <form method="POST" action="{{ route('siswa.tugas.submit', $data->id) }}" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title font-weight-bold" id="submitModalLabel">Upload Hasil Pekerjaan</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        @if($data->submission)
                                                            <div class="alert alert-warning py-2 mb-3" style="font-size: 12px;">
                                                                <i class="fas fa-exclamation-triangle mr-1"></i> Anda sudah mengumpulkan tugas ini. Mengunggah file baru akan menimpa file lama.
                                                            </div>
                                                        @endif
                                                        <div class="form-group">
                                                            <label for="file_submission">Pilih File Jawaban (Max 10MB) <span class="text-danger">*</span></label>
                                                            <input type="file" id="file_submission" name="file_submission" class="form-control" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="catatan_siswa">Catatan Pengiriman (Opsional)</label>
                                                            <textarea id="catatan_siswa" name="catatan_siswa" class="form-control" rows="2" placeholder="Tulis catatan jika ada...">{{ $data->submission->catatan_siswa ?? '' }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary font-weight-bold">Kirim Tugas</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled><i class="fas fa-lock mr-1"></i> Ditutup</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada tugas pembelajaran untuk kelas Anda.</td>
                        </tr>
                    @endforelse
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
