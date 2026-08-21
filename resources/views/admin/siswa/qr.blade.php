@extends('template_backend.home')
@section('heading', 'QR Absensi Siswa')
@section('page')
  <li class="breadcrumb-item active"><a href="{{ route('siswa.index') }}">Siswa</a></li>
  <li class="breadcrumb-item active">QR Absensi</li>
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
                        @media print {
                            @page { size: A4 landscape; margin: 12mm; }
                            body { background: #fff !important; }
                            .content-header, .main-sidebar, .main-footer, .main-header, .card-actions { display: none !important; }
                            .content-wrapper { margin-left: 0 !important; }
                            .content, .container-fluid, .student-card-wrap { width: 100% !important; max-width: none !important; padding: 0 !important; margin: 0 !important; }
                            .student-card { min-height: 0; box-shadow: none; page-break-inside: avoid; }
                        }
    </style>
    <div class="student-card-wrap">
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
                            <div class="student-card-footer">Kartu ini digunakan untuk keperluan identitas dan absensi siswa.</div>
                        </div>
                        <div class="card-actions text-center mt-3">
                            <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fas fa-print mr-1"></i> Cetak Kartu</button>
                            <a href="{{ route('siswa.kelas', Crypt::encrypt($siswa->kelas_id)) }}" class="btn btn-default">Kembali</a>
                        </div>
    </div>
</div>
@endsection
@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById('studentQr'), {
        text: @json($token),
        width: 260,
        height: 260,
        correctLevel: QRCode.CorrectLevel.H
    });
</script>
@endsection