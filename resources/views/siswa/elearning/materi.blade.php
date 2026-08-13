@extends('template_backend.home')
@section('heading', 'Materi Pembelajaran Kelas Anda')
@section('page')
  <li class="breadcrumb-item active">E-Learning</li>
  <li class="breadcrumb-item active">Materi</li>
@endsection
@section('content')
<div class="col-md-12">
    <!-- AI Tutor & Progress Card -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card h-100 mb-0 shadow-sm border-0">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h5 class="font-weight-bold text-primary mb-2">Progres Belajarmu</h5>
                    <div class="progress mb-2" style="height: 25px; border-radius: 20px;">
                        <div class="progress-bar bg-success progress-bar-striped progress-bar-animated font-weight-bold" role="progressbar" style="width: {{ $progress }}%" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                            {{ $progress }}%
                        </div>
                    </div>
                    @if($progress == 100)
                        <small class="text-success font-weight-bold"><i class="fas fa-star"></i> Hebat! Kamu sudah membaca semua materi.</small>
                    @elseif($progress > 0)
                        <small class="text-muted">Terus semangat! Tinggal sedikit lagi untuk menguasai semua materi.</small>
                    @else
                        <small class="text-muted">Belum ada materi yang dibaca. Ayo mulai belajar sekarang!</small>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 bg-primary mb-0 shadow-sm border-0 text-white text-center">
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <i class="fas fa-robot fa-3x mb-2 text-warning"></i>
                    <h5 class="font-weight-bold">Tanya AI Tutor</h5>
                    <p class="small mb-2">Punya pertanyaan soal materi? Diskusikan dengan asisten pintar kami!</p>
                    <a href="{{ route('ai.tutor') }}" class="btn btn-warning btn-sm font-weight-bold shadow-sm rounded-pill px-4 text-dark"><i class="fas fa-comment-dots"></i> Mulai Diskusi</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-book mr-1"></i> Daftar Materi Pembelajaran</h3>
        </div>
        <div class="card-body">
            <table id="example1" class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Materi</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengajar</th>
                        <th>Tanggal Rilis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($materi as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $data->judul }}</strong>
                                @if($data->deskripsi)
                                    <br><small class="text-muted">{{ $data->deskripsi }}</small>
                                @endif
                                @if($data->is_read)
                                    <br><span class="badge badge-success mt-1"><i class="fas fa-check-circle"></i> Selesai Dibaca</span>
                                @else
                                    <br><span class="badge badge-warning mt-1"><i class="fas fa-clock"></i> Belum Dibaca</span>
                                @endif
                            </td>
                            <td>{{ $data->mapel->nama_mapel ?? '-' }}</td>
                            <td>{{ $data->guru->nama_guru ?? '-' }}</td>
                            <td>{{ $data->created_at->format('d-m-Y H:i') }}</td>
                            <td>
                                <a href="{{ asset($data->file_path) }}" target="_blank" class="btn btn-primary btn-sm font-weight-bold mb-1">
                                    <i class="fas fa-file-download mr-1"></i> Unduh
                                </a>
                                @if(!$data->is_read)
                                    <button class="btn btn-success btn-sm font-weight-bold mb-1 btn-tandai" data-id="{{ $data->id }}">
                                        <i class="fas fa-check mr-1"></i> Tandai Selesai
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada materi pembelajaran yang diupload untuk kelas Anda.</td>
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
        $("#MateriMenu").addClass("active");

        $('.btn-tandai').click(function() {
            var materi_id = $(this).data('id');
            var btn = $(this);
            $.ajax({
                url: '{{ url("siswa/materi") }}/' + materi_id + '/tandai-dibaca',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if(response.success) {
                        toastr.success('Materi ditandai sebagai selesai!');
                        setTimeout(function(){
                            location.reload();
                        }, 1000);
                    } else {
                        toastr.error('Terjadi kesalahan.');
                    }
                }
            });
        });
    </script>
@endsection
