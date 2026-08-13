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
            grid-template-columns: 94mm 94mm;
            gap: 5mm 6mm;
            justify-content: center;
        }
        .student-card {
            width: 94mm;
            height: 60mm;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            border: 0.3mm solid #b9c9d8;
            border-radius: 8px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .student-card-header {
            padding: 1.5mm 3mm;
            color: #fff !important;
            background: #135d83 !important;
            border-bottom: 1.2mm solid #f0b429;
            height: 11mm;
            display: flex;
            align-items: center;
            gap: 2.5mm;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .student-card-header h2 { margin: 0; font-size: 8.5pt; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; line-height: 1.2; color: #fff !important; }
        .student-card-header p { margin: 0; font-size: 6pt; opacity: .9; line-height: 1.2; color: #fff !important; }
        
        .student-card-body { 
            display: flex; 
            align-items: center; 
            gap: 3mm; 
            padding: 2.5mm 4mm; 
            height: 42.5mm;
            box-sizing: border-box;
        }
        .student-photo { 
            width: 22mm; 
            height: 29mm; 
            flex: 0 0 22mm; 
            object-fit: cover; 
            border: 0.4mm solid #e6edf2; 
            border-radius: 4px; 
        }
        .student-data { 
            flex: 1; 
            min-width: 0; 
        }
        .student-data h3 { 
            margin: 0 0 1.5mm; 
            color: #135d83; 
            font-size: 8.5pt; 
            text-transform: uppercase; 
            font-weight: bold; 
            white-space: nowrap; 
            overflow: hidden; 
            text-overflow: ellipsis; 
            line-height: 1.2;
        }
        .student-data table { width: 100%; font-size: 6.5pt; line-height: 1.3; }
        .student-data td { padding: 0.4mm 0; vertical-align: top; }
        .student-data td:first-child { width: 22mm; color: #637789; }
        .student-data td:nth-child(2) { width: 2mm; }
        
        .student-qr { 
            flex: 0 0 20mm; 
            text-align: center; 
            color: #637789; 
            font-size: 5.5pt; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
        }
        .student-qr .qr-canvas { 
            width: 19mm; 
            height: 19mm; 
            padding: 0.3mm; 
            border: 0.2mm solid #d8e2e9; 
            border-radius: 4px; 
            background: #fff; 
            margin-bottom: 0.8mm; 
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .student-qr .qr-canvas img, .student-qr .qr-canvas canvas {
            width: 18mm !important;
            height: 18mm !important;
        }
        .student-card-footer { 
            padding: 1.5mm 4mm; 
            color: #637789; 
            border-top: 0.2mm solid #e4ebf0; 
            font-size: 5.5pt; 
            background: #fafbfc !important; 
            height: 6.5mm;
            display: flex;
            align-items: center;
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
                grid-template-columns: 94mm 94mm !important;
                gap: 5mm 6mm !important;
                justify-content: center !important;
                margin: 0 auto !important;
                width: 100% !important;
            }
            .student-card {
                border: 0.2mm solid #555;
            }
        }
    </style>

    <div class="card card-actions mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 font-weight-bold"><i class="fas fa-print mr-2 text-primary"></i>Cetak Kartu Siswa Kelas {{ $kelas->nama_kelas }}</h5>
                <p class="text-muted small mb-0">Tampilan di bawah adalah simulasi lembar cetak A4 (94mm x 60mm per kartu, 8 kartu per halaman).</p>
            </div>
            <div>
                <button type="button" class="btn btn-primary font-weight-bold px-4" onclick="window.print()">
                    <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
                </button>
                <a href="{{ route('siswa.kelas', Crypt::encrypt($kelas->id)) }}" class="btn btn-default">
                    Kembali Ke Kelas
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
                                        <h2 style="font-size: 7.5pt; font-weight: 700; margin: 0; line-height: 1.1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-transform: uppercase; color: #fff !important;">
                                            {{ $sekolah->nama_sekolah ?? 'Sistem Informasi Akademik' }}
                                        </h2>
                                        <p style="font-size: 5.5pt; margin: 0; line-height: 1.1; color: #fff !important; opacity: 0.9;">KARTU IDENTITAS SISWA</p>
                                    </div>
                                </div>
                                <div class="student-card-body">
                                    <img src="{{ asset($card['siswa']->foto) }}" alt="Foto {{ $card['siswa']->nama_siswa }}" class="student-photo">
                                    <div class="student-data">
                                        <h3>{{ $card['siswa']->nama_siswa }}</h3>
                                        <table>
                                            <tr><td>NIS / NISN</td><td>:</td><td>{{ $card['siswa']->no_induk }} / {{ $card['siswa']->nis ?? '-' }}</td></tr>
                                            <tr><td>Kelas</td><td>:</td><td>{{ $card['siswa']->kelas->nama_kelas }}</td></tr>
                                            <tr><td>Tahun Pelajaran</td><td>:</td><td>{{ $card['siswa']->tapel->tahun_pelajaran ?: '-' }}</td></tr>
                                            <tr><td>Semester</td><td>:</td><td>{{ $card['siswa']->tapel->semester ?: '-' }}</td></tr>
                                            <tr><td>Tempat, Tgl Lahir</td><td>:</td><td>{{ $card['siswa']->tmp_lahir ?: '-' }}, {{ $card['siswa']->tgl_lahir ? date('d-m-Y', strtotime($card['siswa']->tgl_lahir)) : '-' }}</td></tr>
                                            <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $card['siswa']->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                                        </table>
                                    </div>
                                    <div class="student-qr">
                                        <div id="studentQr-{{ $globalIndex }}" class="qr-canvas"></div>
                                        <strong>SCAN ABSENSI</strong>
                                    </div>
                                </div>
                                <div class="student-card-footer">Kartu ini digunakan untuk keperluan identitas dan absensi siswa.</div>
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
