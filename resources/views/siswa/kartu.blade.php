@extends('template_backend.home')
@section('heading', 'Kartu Pelajar & QR Absensi')
@section('page')
  <li class="breadcrumb-item active">Kartu Pelajar</li>
@endsection
@section('content')
<div class="col-md-12">
    <style>
        .student-card-wrap { max-width: 860px; margin: 0 auto; }
        .student-card {
            position: relative;
            overflow: hidden;
            min-height: 440px;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(2, 132, 199, .1);
        }
        .student-card-header {
            padding: 16px 28px;
            color: #fff;
            background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%) !important;
            border-bottom: 5px solid #f59e0b;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .student-card-header h2 { margin: 0; font-size: 22px; font-weight: 800; letter-spacing: .4px; text-transform: uppercase; color: #fff !important; }
        .student-card-header p { margin: 3px 0 0; font-size: 13px; opacity: .95; color: #e0f2fe !important; letter-spacing: 0.5px; }
        .student-card-body { display: flex; align-items: center; gap: 30px; padding: 26px 30px; }
        .student-photo { width: 160px; height: 210px; flex: 0 0 160px; object-fit: cover; border: 4px solid #f1f5f9; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.06); }
        .student-data { flex: 1; min-width: 0; }
        .student-data h3 { margin: 0 0 16px; color: #0284c7; font-size: 22px; text-transform: uppercase; font-weight: 800; word-break: break-word; }
        .student-data table { width: 100%; font-size: 15px; }
        .student-data td { padding: 5px 0; vertical-align: top; }
        .student-data td:first-child { width: 140px; color: #64748b; font-weight: 600; }
        .student-data td:nth-child(2) { width: 15px; color: #94a3b8; }
        .student-data td:last-child { color: #0f172a; font-weight: 600; }
        .student-qr { flex: 0 0 180px; text-align: center; color: #0284c7; font-size: 12px; }
        .student-qr canvas, .student-qr img { width: 160px !important; height: 160px !important; padding: 8px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; }
        .student-qr strong { display: inline-block; margin-top: 8px; background: #e0f2fe; color: #0284c7; padding: 4px 10px; border-radius: 6px; font-weight: 700; }
        .student-card-footer { padding: 12px 28px; color: #64748b; border-top: 1px solid #e2e8f0; font-size: 12px; background: #f8fafc; display: flex; justify-content: space-between; }
        
        /* Smartphone Fullscreen QR Card */
        .phone-qr-card {
            max-width: 420px;
            margin: 0 auto;
            background: linear-gradient(135deg, #0284c7 0%, #1d4ed8 100%);
            border-radius: 20px;
            padding: 24px 20px;
            color: #ffffff;
            text-align: center;
            box-shadow: 0 15px 35px rgba(2, 132, 199, 0.35);
        }
        .phone-qr-box {
            background: #ffffff;
            padding: 16px;
            border-radius: 16px;
            display: inline-block;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            margin: 15px 0;
        }
        .phone-qr-box img, .phone-qr-box canvas {
            display: block;
            margin: 0 auto;
            width: 260px !important;
            height: 260px !important;
        }

        @media print {
            @page { size: A4 landscape; margin: 12mm; }
            body { background: #fff !important; }
            .content-header, .main-sidebar, .main-footer, .main-header, .card-actions, .nav-pills, .phone-qr-view { display: none !important; }
            .content-wrapper { margin-left: 0 !important; }
            .content, .container-fluid, .student-card-wrap { width: 100% !important; max-width: none !important; padding: 0 !important; margin: 0 !important; }
            .student-card { min-height: 0; box-shadow: none; page-break-inside: avoid; }
        }
    </style>

    <div class="student-card-wrap">
        {{-- VIEW MODE TOGGLE --}}
        <div class="d-flex justify-content-center mb-4 card-actions">
            <div class="btn-group bg-white p-1 shadow-sm border" style="border-radius: 12px;">
                <button type="button" class="btn btn-sm btn-primary font-weight-bold px-3 py-2" id="btnShowCard" onclick="switchView('card')" style="border-radius: 8px;">
                    <i class="fas fa-id-card mr-1"></i> Kartu Pelajar
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold px-3 py-2" id="btnShowPhoneQr" onclick="switchView('phone')" style="border-radius: 8px;">
                    <i class="fas fa-mobile-alt mr-1"></i> Mode QR Layar HP (Scan Cepat)
                </button>
            </div>
        </div>

        {{-- MODE 1: KARTU IDENTITAS LENGKAP --}}
        <div id="viewCard">
            <div class="student-card">
                <div class="student-card-header">
                    @php
                        $sekolah = \App\Sekolah::first();
                    @endphp
                    @if($sekolah && $sekolah->logo)
                        <img src="{{ asset($sekolah->logo) }}" style="width: 45px; height: 45px; object-fit: contain; background: #fff; border-radius: 50%; padding: 2px;">
                    @else
                        <img src="{{ asset('img/favicon.png') }}" style="width: 45px; height: 45px; object-fit: contain;">
                    @endif
                    <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: center;">
                        <h2 style="font-size: 20px; font-weight: 700; margin: 0; line-height: 1.1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-transform: uppercase;">
                            {{ $sekolah->nama_sekolah ?? 'Sistem Informasi Akademik' }}
                        </h2>
                        <p style="font-size: 12px; margin: 3px 0 0; line-height: 1.1; opacity: 0.9;">KARTU IDENTITAS SISWA</p>
                    </div>
                </div>
                <div class="student-card-body">
                    <img src="{{ asset($siswa->foto) }}" alt="Foto {{ $siswa->nama_siswa }}" class="student-photo">
                    <div class="student-data">
                        <h3>{{ $siswa->nama_siswa }}</h3>
                        <table>
                            <tr><td>NIS / NISN</td><td>:</td><td>{{ $siswa->no_induk }} / {{ $siswa->nis ?? '-' }}</td></tr>
                            <tr><td>Kelas</td><td>:</td><td>{{ $siswa->kelas->nama_kelas }}</td></tr>
                            <tr><td>Tahun Pelajaran</td><td>:</td><td>{{ $siswa->tapel->tahun_pelajaran ?: '-' }}</td></tr>
                            <tr><td>Semester</td><td>:</td><td>{{ $siswa->tapel->semester ?: '-' }}</td></tr>
                            <tr><td>Tempat, Tgl Lahir</td><td>:</td><td>{{ $siswa->tmp_lahir ?: '-' }}, {{ $siswa->tgl_lahir ? date('d-m-Y', strtotime($siswa->tgl_lahir)) : '-' }}</td></tr>
                            <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $siswa->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                        </table>
                    </div>
                    <div class="student-qr">
                        <div id="studentQr" class="d-flex justify-content-center mb-2"></div>
                        <strong>SCAN UNTUK ABSENSI</strong>
                    </div>
                </div>
                <div class="student-card-footer">
                    <span>T.A. {{ $siswa->tapel->tahun_pelajaran ?? '-' }} ({{ $siswa->tapel->semester ?? '-' }})</span>
                    <span>Kartu Identitas Resmi Siswa</span>
                </div>
            </div>
            
            <div class="card-actions text-center mt-3">
                <button type="button" class="btn btn-primary font-weight-bold shadow-sm" onclick="window.print()" style="border-radius: 8px;">
                    <i class="fas fa-print mr-1"></i> Cetak Kartu PDF
                </button>
                <button type="button" class="btn btn-success font-weight-bold shadow-sm ml-2" onclick="switchView('phone')" style="border-radius: 8px;">
                    <i class="fas fa-qrcode mr-1"></i> Tampilkan QR Layar Penuh
                </button>
            </div>
        </div>

        {{-- MODE 2: QR FULLSCREEN LAYAR SMARTPHONE --}}
        <div id="viewPhoneQr" class="phone-qr-view d-none">
            <div class="phone-qr-card">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <img src="{{ asset($siswa->foto) }}" alt="{{ $siswa->nama_siswa }}" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; border: 2px solid #ffffff; margin-right: 10px;">
                    <div class="text-left">
                        <h5 class="font-weight-bold mb-0 text-white" style="font-size: 16px;">{{ $siswa->nama_siswa }}</h5>
                        <span class="badge badge-light text-primary font-weight-bold" style="font-size: 11px;">
                            {{ $siswa->kelas->nama_kelas }} &bull; NIS: {{ $siswa->no_induk }}
                        </span>
                    </div>
                </div>

                <div class="phone-qr-box">
                    <div id="studentQrPhone"></div>
                </div>

                <div class="badge badge-light px-3 py-2 text-dark font-weight-bold mb-3" style="font-size: 12px; border-radius: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    <i class="fas fa-camera text-primary mr-1"></i> Arahkan layar ini ke Scanner Presensi Sekolah
                </div>

                <div>
                    <button type="button" class="btn btn-light btn-sm font-weight-bold text-primary px-4 py-2" onclick="switchView('card')" style="border-radius: 8px;">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Tampilan Kartu
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    $("#KartuPelajar").addClass("active");
    
    // QR Code for Normal Card
    new QRCode(document.getElementById('studentQr'), {
        text: @json($token),
        width: 160,
        height: 160,
        correctLevel: QRCode.CorrectLevel.H
    });

    // Large High-Contrast QR Code for Smartphone Display
    new QRCode(document.getElementById('studentQrPhone'), {
        text: @json($token),
        width: 260,
        height: 260,
        correctLevel: QRCode.CorrectLevel.H
    });

    function switchView(mode) {
        if (mode === 'phone') {
            $('#viewCard').addClass('d-none');
            $('#viewPhoneQr').removeClass('d-none');
            $('#btnShowPhoneQr').removeClass('btn-outline-primary').addClass('btn-primary');
            $('#btnShowCard').removeClass('btn-primary').addClass('btn-outline-primary');
        } else {
            $('#viewPhoneQr').addClass('d-none');
            $('#viewCard').removeClass('d-none');
            $('#btnShowCard').removeClass('btn-outline-primary').addClass('btn-primary');
            $('#btnShowPhoneQr').removeClass('btn-primary').addClass('btn-outline-primary');
        }
    }
</script>
@endsection
