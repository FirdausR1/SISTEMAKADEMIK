@extends('template_backend.home')
@section('heading', 'Perangkat Ajar & RPP')
@section('page')
  <li class="breadcrumb-item active">Daftar RPP & Modul Ajar</li>
@endsection

@section('content')
<div class="col-md-12">
    <!-- Header Banner -->
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px; background: linear-gradient(135deg, #0284c7 0%, #2563eb 50%, #06b6d4 100%); color: #ffffff; overflow: hidden; position: relative;">
        <div class="card-body p-4 position-relative" style="z-index: 2;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge badge-light text-primary px-3 py-1 font-weight-bold" style="border-radius: 50px; font-size: 0.75rem;">
                            <i class="fas fa-folder-open mr-1"></i> Manajemen Perangkat Ajar
                        </span>
                        @if(Auth::user()->role == 'Guru')
                            <span class="badge badge-warning px-3 py-1 font-weight-bold" style="border-radius: 50px; font-size: 0.75rem;">
                                {{ isset($guru) ? $guru->nama_guru : Auth::user()->name }}
                            </span>
                        @else
                            <span class="badge badge-warning px-3 py-1 font-weight-bold" style="border-radius: 50px; font-size: 0.75rem;">
                                Supervisi Pengelola / Admin
                            </span>
                        @endif
                    </div>
                    <h3 class="font-weight-bold mb-1" style="font-size: 1.6rem; letter-spacing: -0.5px;">Daftar RPP & Modul Ajar</h3>
                    <p class="text-white-50 mb-0" style="font-size: 0.88rem;">
                        Kelola, buat, unggah dokumen perangkat ajar Kurikulum Nasional, dan ekspor instrumen asesmen lengkap dengan mudah.
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap mt-3 mt-md-0">
                    <a href="{{ route('rpp.generator') }}" class="btn btn-light font-weight-bold shadow-sm" style="border-radius: 10px; color: #0284c7; border: none;">
                        <i class="fas fa-magic mr-1"></i> Generator RPP (AI)
                    </a>
                    <button type="button" class="btn btn-success font-weight-bold shadow-sm" data-toggle="modal" data-target="#modalUploadRpp" style="border-radius: 10px; background: linear-gradient(135deg, #10b981, #059669); border: none;">
                        <i class="fas fa-file-upload mr-1"></i> Upload Dokumen
                    </button>
                    <a href="{{ route('rpp.create') }}" class="btn btn-outline-light font-weight-bold shadow-sm" style="border-radius: 10px;">
                        <i class="fas fa-pen-fancy mr-1"></i> Tulis Manual
                    </a>
                </div>
            </div>
        </div>
        <div style="position: absolute; top: -20px; right: -20px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 70%); border-radius: 50%; pointer-events: none;"></div>
    </div>

    <!-- Stats Overview Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-primary shadow-sm" style="border-radius: 14px;">
                <div class="inner">
                    <h3>{{ $totalRpp }}</h3>
                    <p class="font-weight-bold mb-0">Total Perangkat Ajar</p>
                </div>
                <div class="icon">
                    <i class="fas fa-book-open"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-info shadow-sm" style="border-radius: 14px;">
                <div class="inner">
                    <h3>{{ $aiCount }}</h3>
                    <p class="font-weight-bold mb-0">Hasil AI Generator</p>
                </div>
                <div class="icon">
                    <i class="fas fa-robot"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-success shadow-sm" style="border-radius: 14px;">
                <div class="inner">
                    <h3>{{ $uploadCount }}</h3>
                    <p class="font-weight-bold mb-0">Dokumen Terupload</p>
                </div>
                <div class="icon">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-warning shadow-sm" style="border-radius: 14px;">
                <div class="inner">
                    <h3>{{ $manualCount }}</h3>
                    <p class="font-weight-bold mb-0">Disusun Manual</p>
                </div>
                <div class="icon">
                    <i class="fas fa-edit"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Table Card -->
    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <h5 class="font-weight-bold mb-0 text-dark">
                    <i class="fas fa-list mr-2 text-primary"></i> Data RPP & Modul Pembelajaran
                </h5>
                <!-- Filter form -->
                <form action="{{ route('rpp.index') }}" method="GET" class="form-inline d-flex flex-wrap gap-2">
                    <select name="mapel_id" class="form-control form-control-sm" style="border-radius: 8px;">
                        <option value="">-- Semua Mata Pelajaran --</option>
                        @foreach($mapels as $m)
                            <option value="{{ $m->id }}" {{ request('mapel_id') == $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                        @endforeach
                    </select>
                    <select name="semester" class="form-control form-control-sm" style="border-radius: 8px;">
                        <option value="">-- Semua Semester --</option>
                        <option value="Semester 1" {{ request('semester') == 'Semester 1' ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                        <option value="Semester 2" {{ request('semester') == 'Semester 2' ? 'selected' : '' }}>Semester 2 (Genap)</option>
                    </select>
                    <select name="tipe" class="form-control form-control-sm" style="border-radius: 8px;">
                        <option value="">-- Semua Tipe --</option>
                        <option value="ai_generated" {{ request('tipe') == 'ai_generated' ? 'selected' : '' }}>AI Generator</option>
                        <option value="file_upload" {{ request('tipe') == 'file_upload' ? 'selected' : '' }}>Upload Dokumen</option>
                        <option value="manual" {{ request('tipe') == 'manual' ? 'selected' : '' }}>Manual</option>
                    </select>
                    <button type="submit" class="btn btn-secondary btn-sm" style="border-radius: 8px;">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['mapel_id', 'semester', 'tipe', 'kelas']))
                        <a href="{{ route('rpp.index') }}" class="btn btn-outline-danger btn-sm" style="border-radius: 8px;" title="Reset Filter">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <div class="card-body px-4 pb-4 pt-1 table-responsive">
            <table id="rppTable" class="table table-hover table-striped border" style="border-radius: 10px; overflow: hidden; width: 100%;">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th>Judul & Topik Pembelajaran</th>
                        @if(Auth::user()->role != 'Guru')
                            <th>Guru Pengampu</th>
                        @endif
                        <th>Mata Pelajaran</th>
                        <th>Kelas & Fase</th>
                        <th>Semester</th>
                        <th>Tipe Perangkat</th>
                        <th>Tanggal</th>
                        <th style="width: 140px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rpps as $rpp)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="align-middle">
                                <a href="{{ route('rpp.show', $rpp->id) }}" class="font-weight-bold text-primary" style="font-size: 0.95rem;">
                                    {{ $rpp->judul }}
                                </a>
                                @if($rpp->topik && $rpp->topik != $rpp->judul)
                                    <div class="text-muted small">Topik: {{ $rpp->topik }}</div>
                                @endif
                                @if($rpp->model_pembelajaran)
                                    <div class="badge badge-light border text-secondary font-weight-normal mt-1" style="font-size: 0.72rem;">
                                        <i class="fas fa-chalkboard mr-1"></i> {{ $rpp->model_pembelajaran }}
                                    </div>
                                @endif
                            </td>
                            @if(Auth::user()->role != 'Guru')
                                <td class="align-middle">
                                    <span class="font-weight-bold text-dark">{{ $rpp->guru->nama_guru ?? 'Pengelola' }}</span>
                                </td>
                            @endif
                            <td class="align-middle">
                                <span class="badge badge-secondary px-2 py-1" style="font-size: 0.8rem;">
                                    {{ $rpp->mapel->nama_mapel ?? '-' }}
                                </span>
                            </td>
                            <td class="align-middle">
                                <span class="font-weight-bold text-dark">{{ $rpp->kelas ?? '-' }}</span>
                                @if($rpp->fase)
                                    <div class="small text-muted">{{ $rpp->fase }}</div>
                                @endif
                            </td>
                            <td class="align-middle">
                                <span class="badge badge-light border">{{ $rpp->semester }}</span>
                            </td>
                            <td class="align-middle">
                                @if($rpp->tipe == 'ai_generated')
                                    <span class="badge badge-info px-2 py-1" style="border-radius: 6px;">
                                        <i class="fas fa-magic mr-1"></i> AI Generator
                                    </span>
                                @elseif($rpp->tipe == 'file_upload')
                                    <span class="badge badge-success px-2 py-1" style="border-radius: 6px;">
                                        <i class="fas fa-file-upload mr-1"></i> Dokumen File
                                    </span>
                                    @if($rpp->file_name)
                                        <div class="small text-muted text-truncate" style="max-width: 140px;" title="{{ $rpp->file_name }}">
                                            {{ $rpp->file_name }}
                                        </div>
                                    @endif
                                @else
                                    <span class="badge badge-warning px-2 py-1" style="border-radius: 6px;">
                                        <i class="fas fa-pen mr-1"></i> Manual
                                    </span>
                                @endif
                            </td>
                            <td class="align-middle small text-muted">
                                {{ $rpp->created_at ? $rpp->created_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="text-center align-middle">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('rpp.show', $rpp->id) }}" class="btn btn-info" title="Lihat Detail RPP">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('rpp.download-pdf', $rpp->id) }}" class="btn btn-danger" title="Download PDF" target="_blank">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                    <a href="{{ route('rpp.download-word', $rpp->id) }}" class="btn btn-primary" title="Download Word">
                                        <i class="fas fa-file-word"></i>
                                    </a>
                                    @if(Auth::user()->role != 'Guru' || (isset($guru) && $rpp->guru_id == $guru->id))
                                        @if($rpp->tipe != 'file_upload')
                                            <a href="{{ route('rpp.edit', $rpp->id) }}" class="btn btn-warning" title="Edit RPP">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                        <button type="button" class="btn btn-danger" title="Hapus RPP" onclick="confirmDeleteRpp('{{ $rpp->id }}', '{{ addslashes($rpp->judul) }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <form id="delete-form-{{ $rpp->id }}" action="{{ route('rpp.destroy', $rpp->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role != 'Guru' ? '9' : '8' }}" class="text-center py-5">
                                <div style="max-width: 320px; margin: 0 auto;">
                                    <i class="fas fa-folder-open text-muted mb-3" style="font-size: 3rem;"></i>
                                    <h6 class="font-weight-bold text-dark">Belum Ada RPP yang Tersimpan</h6>
                                    <p class="text-muted small mb-3">
                                        Mulai susun RPP menggunakan AI Generator dalam hitungan detik atau unggah file dokumen yang Anda miliki.
                                    </p>
                                    <a href="{{ route('rpp.generator') }}" class="btn btn-primary btn-sm font-weight-bold shadow-sm" style="border-radius: 8px;">
                                        <i class="fas fa-magic mr-1"></i> Buat RPP Sekarang
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Upload Dokumen File RPP -->
<div class="modal fade" id="modalUploadRpp" tabindex="-1" role="dialog" aria-labelledby="modalUploadRppTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
            <div class="modal-header bg-gradient-success text-white py-3 px-4">
                <h5 class="modal-title font-weight-bold" id="modalUploadRppTitle">
                    <i class="fas fa-file-upload mr-2"></i> Upload Dokumen RPP / Modul Ajar
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('rpp.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">
                            Judul Dokumen / Topik Pembelajaran <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: RPP Bab 1 Eksponen & Logaritma" required style="border-radius: 8px;">
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label class="font-weight-bold text-dark small mb-1">Mata Pelajaran</label>
                            <select name="mapel_id" class="form-control" style="border-radius: 8px;">
                                <option value="">-- Pilih Mapel --</option>
                                @foreach($mapels as $m)
                                    <option value="{{ $m->id }}" {{ (isset($guru) && $guru->mapel_id == $m->id) ? 'selected' : '' }}>
                                        {{ $m->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label class="font-weight-bold text-dark small mb-1">Kelas Target</label>
                            <select name="kelas" class="form-control" style="border-radius: 8px;">
                                <option value="Semua Kelas">Semua Kelas</option>
                                <option value="Kelas 10">Kelas 10</option>
                                <option value="Kelas 11">Kelas 11</option>
                                <option value="Kelas 12">Kelas 12</option>
                                <option value="Kelas 7">Kelas 7</option>
                                <option value="Kelas 8">Kelas 8</option>
                                <option value="Kelas 9">Kelas 9</option>
                                <option value="Kelas 1 - 6 SD">Kelas 1 - 6 SD</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Semester</label>
                        <select name="semester" class="form-control" style="border-radius: 8px;">
                            <option value="Semester 1 (Ganjil)">Semester 1 (Ganjil)</option>
                            <option value="Semester 2 (Genap)">Semester 2 (Genap)</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">
                            Pilih File Dokumen <span class="text-danger">*</span>
                        </label>
                        <div class="custom-file">
                            <input type="file" name="file_rpp" class="custom-file-input" id="customFileRpp" accept=".pdf,.doc,.docx,.odt" required>
                            <label class="custom-file-label" for="customFileRpp" style="border-radius: 8px;">Pilih file PDF / Word...</label>
                        </div>
                        <small class="form-text text-muted mt-1">
                            Format yang didukung: <strong>.PDF, .DOC, .DOCX</strong> (Ukuran maksimal 20 MB).
                        </small>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 border-top-0">
                    <button type="button" class="btn btn-secondary font-weight-bold btn-sm" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button type="submit" class="btn btn-success font-weight-bold btn-sm shadow-sm" style="border-radius: 8px;">
                        <i class="fas fa-upload mr-1"></i> Unggah Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    // Highlight sidebar
    $("#RppList, #RppAdminList").addClass("active");
    $("#liRppGuru, #liRppAdmin").addClass("menu-open");

    // Initialize DataTable
    if ($('#rppTable tbody tr td').length > 1) {
        $('#rppTable').DataTable({
            "responsive": true,
            "autoWidth": false,
            "pageLength": 10,
            "language": {
                "search": "Cari RPP:",
                "lengthMenu": "Tampilkan _MENU_ data",
                "zeroRecords": "Tidak ada data yang cocok",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ RPP",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                "paginate": {
                    "first": "Awal",
                    "last": "Akhir",
                    "next": "Lanjut",
                    "previous": "Sebelum"
                }
            }
        });
    }

    // Custom File Input label update
    $('#customFileRpp').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName || 'Pilih file PDF / Word...');
    });
});

function confirmDeleteRpp(id, judul) {
    Swal.fire({
        title: 'Hapus RPP ini?',
        text: `Dokumen "${judul}" akan dihapus.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>
@endsection
