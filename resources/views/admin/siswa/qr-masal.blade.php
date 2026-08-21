@extends('template_backend.home')
@section('heading', 'Cetak Kartu Siswa Masal - ' . $kelas->nama_kelas)
@section('page')
  <li class="breadcrumb-item active"><a href="{{ route('siswa.index') }}">Siswa</a></li>
  <li class="breadcrumb-item active">Cetak Masal {{ $kelas->nama_kelas }}</li>
@endsection
@section('content')
<div class="col-md-12">
    <style>
        /* Screen Styles for Page Preview */
        .preview-wrapper {
            background: #e4e7eb;
            padding: 20px;
            border-radius: 8px;
            overflow-x: auto;
        }
        .a4-page {
            width: 210mm;
            height: 297mm;
            padding: 8mm 6mm;
            margin: 0 auto 30px auto;
            background: #fff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            box-sizing: border-box;
            position: relative;
            border: 1px solid #c8ced3;
        }
        .a4-page::after {
            content: "Halaman " attr(data-page);
            position: absolute;
            bottom: 4mm;
            right: 8mm;
            font-size: 8pt;
            color: #888;
        }
        .cards-container {
            display: grid;
            grid-template-columns: 96mm 96mm;
            gap: 6mm 6mm;
            justify-content: center;
        }
        .student-card {
            width: 96mm;
            height: 62mm;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            border: 0.3mm solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .student-card-header {
            padding: 1.8mm 3mm;
            color: #fff !important;
            background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%) !important;
            border-bottom: 1.2mm solid #f59e0b;
            height: 11.5mm;
            display: flex;
            align-items: center;
            gap: 2.5mm;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .student-card-header h2 { 
            margin: 0; 
            font-size: 7.5pt; 
            font-weight: 800; 
            letter-spacing: .3px; 
            text-transform: uppercase; 
            line-height: 1.15; 
            color: #fff !important; 
            white-space: nowrap; 
            overflow: hidden; 
            text-overflow: ellipsis;
        }
        .student-card-header p { 
            margin: 0.5mm 0 0; 
            font-size: 5.5pt; 
            opacity: .95; 
            line-height: 1; 
            color: #e0f2fe !important; 
            letter-spacing: 0.5px;
        }
        
        .student-card-body { 
            display: flex; 
            align-items: center; 
            gap: 2.5mm; 
            padding: 2mm 3mm; 
            height: 44.5mm;
            box-sizing: border-box;
            background: #ffffff;
        }
        .student-photo { 
            width: 20mm; 
            height: 26mm; 
            flex: 0 0 20mm; 
            object-fit: cover; 
            border: 0.4mm solid #cbd5e1; 
            border-radius: 4px; 
            background: #f1f5f9;
        }
        .student-data { 
            flex: 1; 
            min-width: 0; 
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .student-data h3 { 
            margin: 0 0 1.2mm; 
            color: #0369a1; 
            font-size: 7.8pt; 
            text-transform: uppercase; 
            font-weight: 800; 
            white-space: normal; 
            line-height: 1.15;
            word-break: break-word;
        }
        .student-data table { 
            width: 100%; 
            font-size: 6pt; 
            line-height: 1.25; 
            border-collapse: collapse;
        }
        .student-data td { 
            padding: 0.35mm 0; 
            vertical-align: top; 
        }
        .student-data td:first-child { 
            width: 16mm; 
            color: #64748b; 
            font-weight: 600;
        }
        .student-data td:nth-child(2) { 
            width: 2mm; 
            color: #94a3b8;
            text-align: center;
        }
        .student-data td:last-child {
            color: #0f172a;
            font-weight: 600;
            word-break: break-word;
        }
        
        .student-qr { 
            flex: 0 0 19mm; 
            text-align: center; 
            color: #0284c7; 
            font-size: 5pt; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
        }
        .student-qr .qr-canvas { 
            width: 18mm; 
            height: 18mm; 
            padding: 0.3mm; 
            border: 0.2mm solid #cbd5e1; 
            border-radius: 4px; 
            background: #fff; 
            margin-bottom: 0.8mm; 
            display: flex;
            align-items: center;
            justify-content: center; 
        }
        .student-qr .qr-canvas img, .student-qr .qr-canvas canvas {
            width: 17mm !important;
            height: 17mm !important;
        }
        .student-qr strong {
            background: #e0f2fe;
            color: #0284c7;
            padding: 1px 3px;
            border-radius: 2px;
            font-size: 4.8pt;
            letter-spacing: 0.2px;
            display: inline-block;
        }
        .student-card-footer { 
            padding: 1mm 3.5mm; 
            color: #64748b; 
            border-top: 0.2mm solid #e2e8f0; 
            font-size: 5pt; 
            background: #f8fafc !important; 
            height: 5.5mm;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Print Settings */
        @media print {
            @page { 
                size: A4 portrait; 
                margin: 5mm 6mm; 
            }
            body, .wrapper, .content-wrapper, .content, .container-fluid, .row, .col-md-12, .card, .card-body {
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                float: none !important;
                left: 0 !important;
                position: relative !important;
            }
            .content-header, .main-sidebar, .main-footer, .main-header, .card-actions, .breadcrumb, .a4-page::after { 
                display: none !important; 
            }
            .a4-page {
                width: 100% !important;
                height: auto !important;
                padding: 0 !important;
                margin: 0 0 10mm 0 !important;
                box-shadow: none !important;
                border: none !important;
                page-break-after: always;
                break-after: always;
                box-sizing: border-box;
            }
            .a4-page:last-child {
                page-break-after: avoid;
                break-after: avoid;
                margin-bottom: 0 !important;
            }
            .cards-container {
                display: grid !important;
                grid-template-columns: 96mm 96mm !important;
                gap: 5mm 6mm !important;
                justify-content: center !important;
                margin: 0 auto !important;
                width: 100% !important;
            }
            .student-card {
                border: 0.2mm solid #334155;
            }
        }
    </style>

    <div class="card card-actions mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 font-weight-bold"><i class="fas fa-print mr-2 text-primary"></i>Cetak Kartu Siswa Kelas {{ $kelas->nama_kelas }}</h5>
                <p class="text-muted small mb-0">Tampilan di bawah adalah simulasi lembar cetak A4 (96mm x 62mm per kartu, 8 kartu per halaman).</p>
            </div>
            <div>
                <button type="button" class="btn btn-primary font-weight-bold mr-2" onclick="window.print()">
                    <i class="fas fa-print mr-1"></i> Cetak Dokumen PDF
                </button>
                <a href="{{ route('siswa.kelas', Crypt::encrypt($kelas->id)) }}" class="btn btn-outline-secondary font-weight-bold">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    @if(count($cards) > 0)
        @php
            $chunks = array_chunk($cards, 8);
        @endphp
        <div class="preview-wrapper">
            @foreach($chunks as $pageIndex => $pageCards)
                <div class="a4-page" data-page="{{ $pageIndex + 1 }}">
                    <div class="cards-container">
                        @foreach($pageCards as $index => $card)
                            @php
                                $globalIndex = ($pageIndex * 8) + $index;
                            @endphp
                            <div class="student-card">
                                <div class="student-card-header">
                                    @php
                                        $sekolah = \App\Sekolah::first();
                                    @endphp
                                    @if($sekolah && $sekolah->logo)
                                        <img src="{{ asset($sekolah->logo) }}" style="width: 7mm; height: 7mm; object-fit: contain; background: #fff; border-radius: 50%; padding: 0.2mm;">
                                    @else
                                        <img src="{{ asset('img/favicon.png') }}" style="width: 7mm; height: 7mm; object-fit: contain;">
                                    @endif
                                    <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: center;">
                                        <h2>{{ $sekolah->nama_sekolah ?? 'Sistem Informasi Akademik' }}</h2>
                                        <p>KARTU IDENTITAS SISWA</p>
                                    </div>
                                </div>
                                <div class="student-card-body">
                                    <img src="{{ asset($card['siswa']->foto) }}" alt="Foto {{ $card['siswa']->nama_siswa }}" class="student-photo">
                                    <div class="student-data">
                                        <h3>{{ $card['siswa']->nama_siswa }}</h3>
                                        <table>
                                            <tr><td>NIS / NISN</td><td>:</td><td>{{ $card['siswa']->no_induk }} / {{ $card['siswa']->nisn ?? $card['siswa']->nis ?? '-' }}</td></tr>
                                            <tr><td>Kelas</td><td>:</td><td>{{ $card['siswa']->kelas->nama_kelas }}</td></tr>
                                            <tr><td>TTL</td><td>:</td><td>{{ $card['siswa']->tmp_lahir ?: '-' }}, {{ $card['siswa']->tgl_lahir ? date('d/m/Y', strtotime($card['siswa']->tgl_lahir)) : '-' }}</td></tr>
                                            <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $card['siswa']->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                                        </table>
                                    </div>
                                    <div class="student-qr">
                                        <div id="studentQr-{{ $globalIndex }}" class="qr-canvas"></div>
                                        <strong>SCAN ABSENSI</strong>
                                    </div>
                                </div>
                                <div class="student-card-footer">
                                    <span>T.A. {{ $card['siswa']->tapel->tahun_pelajaran ?? '-' }} ({{ $card['siswa']->tapel->semester ?? '-' }})</span>
                                    <span>Kartu Identitas Resmi Siswa</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning text-center py-4">
            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
            <h5>Belum ada data siswa di kelas ini.</h5>
        </div>
    @endif
</div>
@endsection
@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        @foreach($cards as $index => $card)
            new QRCode(document.getElementById('studentQr-{{ $index }}'), {
                text: @json($card['token']),
                width: 90,
                height: 90,
                correctLevel: QRCode.CorrectLevel.H
            });
        @endforeach
    });
</script>
@endsection
