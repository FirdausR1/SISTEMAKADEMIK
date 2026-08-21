@extends('template_backend.home')
@section('heading', $rpp->judul)
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('rpp.index') }}">Perangkat Ajar (RPP)</a></li>
  <li class="breadcrumb-item active">Pratinjau Dokumen</li>
@endsection

@section('content')
<div class="col-md-12">
    <!-- Action Toolbar (Hidden during print) -->
    <div class="card shadow-sm border-0 mb-3 no-print" style="border-radius: 12px;">
        <div class="card-body p-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('rpp.index') }}" class="btn btn-outline-secondary btn-sm font-weight-bold" style="border-radius: 8px;">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
                </a>
                <span class="badge badge-light border px-2 py-1">
                    Tipe: <strong>{{ $rpp->tipe == 'ai_generated' ? 'AI Generator' : ($rpp->tipe == 'file_upload' ? 'File Dokumen' : 'Manual') }}</strong>
                </span>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <button type="button" class="btn btn-secondary btn-sm font-weight-bold" onclick="window.print()" style="border-radius: 8px;">
                    <i class="fas fa-print mr-1"></i> Cetak Dokumen
                </button>
                <a href="{{ route('rpp.download-pdf', $rpp->id) }}" class="btn btn-danger btn-sm font-weight-bold" target="_blank" style="border-radius: 8px;">
                    <i class="fas fa-file-pdf mr-1"></i> Download PDF
                </a>
                <a href="{{ route('rpp.download-word', $rpp->id) }}" class="btn btn-primary btn-sm font-weight-bold" style="border-radius: 8px;">
                    <i class="fas fa-file-word mr-1"></i> Download Word
                </a>
                @if(Auth::user()->role != 'Guru' || (isset($guru) && $rpp->guru_id == $guru->id))
                    @if($rpp->tipe != 'file_upload')
                        <a href="{{ route('rpp.edit', $rpp->id) }}" class="btn btn-warning btn-sm font-weight-bold" style="border-radius: 8px;">
                            <i class="fas fa-edit mr-1"></i> Edit Dokumen
                        </a>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <!-- Printable Paper View -->
    <div class="card shadow-sm border-0 mb-4" id="printable-rpp-card" style="border-radius: 16px;">
        <div class="card-body p-4 p-md-5">
            
            @if($rpp->tipe == 'file_upload')
                <!-- File Upload Preview Card -->
                <div class="text-center py-5">
                    <div style="width: 80px; height: 80px; margin: 0 auto 20px; background: #e0f2fe; color: #0284c7; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.2rem;">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <h4 class="font-weight-bold text-dark mb-2">{{ $rpp->judul }}</h4>
                    <p class="text-muted mb-3">
                        File Dokumen: <strong>{{ $rpp->file_name ?? basename($rpp->file_path) }}</strong>
                    </p>
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge badge-primary px-3 py-1">Mapel: {{ $rpp->mapel->nama_mapel ?? '-' }}</span>
                        <span class="badge badge-info px-3 py-1">Kelas: {{ $rpp->kelas ?? '-' }}</span>
                        <span class="badge badge-secondary px-3 py-1">{{ $rpp->semester }}</span>
                    </div>
                    <div>
                        <a href="{{ asset($rpp->file_path) }}" target="_blank" class="btn btn-primary font-weight-bold px-4 py-2 mr-2" style="border-radius: 10px;">
                            <i class="fas fa-external-link-alt mr-1"></i> Buka / Lihat File
                        </a>
                        <a href="{{ route('rpp.download-pdf', $rpp->id) }}" class="btn btn-success font-weight-bold px-4 py-2" style="border-radius: 10px;">
                            <i class="fas fa-download mr-1"></i> Unduh File
                        </a>
                    </div>
                </div>
            @else
                <!-- Document Content Reader -->
                <div class="rpp-paper-container">
                    <pre class="rpp-text-content" id="rppDocumentText">{{ $rpp->konten }}</pre>
                </div>
            @endif

        </div>
    </div>
</div>

<style>
.rpp-paper-container {
    background: #ffffff;
    padding: 10px;
}

.rpp-text-content {
    font-family: 'Courier New', Courier, monospace;
    font-size: 0.88rem;
    line-height: 1.5;
    color: #1e293b;
    white-space: pre-wrap;
    word-break: break-word;
    margin-bottom: 0;
}

@media print {
    body * {
        visibility: hidden;
    }
    #printable-rpp-card, #printable-rpp-card * {
        visibility: visible;
    }
    #printable-rpp-card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
    }
    .no-print {
        display: none !important;
    }
    .rpp-text-content {
        font-family: Arial, sans-serif !important;
        font-size: 10.5pt !important;
        line-height: 1.4 !important;
    }
}
</style>
@endsection

@section('script')
<script>
$(document).ready(function() {
    $("#RppList, #RppAdminList").addClass("active");
    $("#liRppGuru, #liRppAdmin").addClass("menu-open");
});
</script>
@endsection
