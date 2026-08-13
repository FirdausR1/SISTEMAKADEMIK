<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rapor Siswa - {{ $siswa->nama_siswa }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #000;
            margin: 20px 28px;
        }

        /* ── Header Sekolah ── */
        .school-header {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }
        .school-logo-cell {
            display: table-cell;
            width: 80px;
            vertical-align: middle;
            text-align: center;
        }
        .school-info-cell {
            display: table-cell;
            vertical-align: middle;
            padding-left: 8px;
        }
        .school-name {
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .school-sub {
            font-size: 11px;
        }
        hr.thick {
            border: none;
            border-top: 3px solid #000;
            margin-bottom: 2px;
        }
        hr.thin {
            border: none;
            border-top: 1px solid #000;
            margin-bottom: 10px;
        }

        /* ── Info Siswa ── */
        .info-table {
            width: 100%;
            margin-bottom: 14px;
        }
        .info-table td {
            padding: 1px 2px;
            vertical-align: top;
        }
        .info-label { width: 150px; }
        .info-colon { width: 12px; }

        /* ── Section Titles ── */
        .page-title {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .section-title {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 4px;
        }

        /* ── Nilai Table ── */
        .nilai-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 11px;
        }
        .nilai-table th,
        .nilai-table td {
            border: 1px solid #000;
            padding: 4px 5px;
            vertical-align: middle;
        }
        .nilai-table th {
            text-align: center;
            background-color: #f0f0f0;
        }
        .nilai-table .group-row td {
            font-weight: bold;
            background-color: #f8f8f8;
        }
        .text-center { text-align: center; }
        .col-no     { width: 34px; }
        .col-mapel  { }
        .col-nilai  { width: 90px; }
        .col-na     { width: 78px; }
        .col-pred   { width: 62px; }

        /* ── Catatan Akademik ── */
        .catatan-box {
            border: 1px solid #000;
            padding: 8px;
            min-height: 80px;
            font-size: 11px;
            line-height: 1.6;
        }

        /* ── Print & No-print ── */
        .no-print { margin-bottom: 14px; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

    {{-- ── Print Button ── --}}
    <div class="no-print" style="text-align:right; margin-bottom:12px;">
        <button onclick="window.print()" style="padding: 6px 18px; font-size:12px; background:#28a745; color:#fff; border:none; border-radius:4px; cursor:pointer;">
            🖨 Cetak Rapor
        </button>
    </div>

    @php
        $sekolahNama    = $sekolah && $sekolah->nama_sekolah  ? $sekolah->nama_sekolah  : 'Nama Sekolah';
        $kepalaSekolah  = $sekolah && $sekolah->kepala_sekolah ? $sekolah->kepala_sekolah : '-';
        $npsn           = $sekolah && $sekolah->npsn           ? $sekolah->npsn           : '-';
        $logoPath       = $sekolah && $sekolah->logo           ? public_path($sekolah->logo) : null;

        $bulan    = date('m');
        $tahun    = date('Y');
        $semester = ($bulan > 6) ? 'Ganjil' : 'Genap';
        $tp       = ($bulan > 6) ? "$tahun/".($tahun + 1) : ($tahun - 1)."/$tahun";
    @endphp

    {{-- ── Kop Sekolah ── --}}
    <div class="school-header">
        <div class="school-logo-cell">
            @if($logoPath && file_exists($logoPath))
                <img src="{{ asset($sekolah->logo) }}" style="max-width:65px; max-height:65px;">
            @else
                <div style="width:60px; height:60px; border:1px solid #ccc; display:inline-block;"></div>
            @endif
        </div>
        <div class="school-info-cell">
            <div class="school-name">{{ $sekolahNama }}</div>
            <div class="school-sub">NPSN: {{ $npsn }}</div>
            <div class="school-sub">Kepala Sekolah: {{ $kepalaSekolah }}</div>
        </div>
    </div>
    <hr class="thick">
    <hr class="thin">

    {{-- ── Info Siswa ── --}}
    <table class="info-table">
        <tr>
            <td class="info-label">Nama</td>
            <td class="info-colon">:</td>
            <td><strong>{{ $siswa->nama_siswa }}</strong></td>
        </tr>
        <tr>
            <td class="info-label">NIS / NISN</td>
            <td class="info-colon">:</td>
            <td>{{ $siswa->no_induk }} / {{ $siswa->nis ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Kelas</td>
            <td class="info-colon">:</td>
            <td>{{ $kelas->nama_kelas }}</td>
        </tr>
        <tr>
            <td class="info-label">Semester/Tahun Pelajaran</td>
            <td class="info-colon">:</td>
            <td>{{ $semester }} / {{ $tp }}</td>
        </tr>
    </table>

    {{-- ── Page Title ── --}}
    <div class="page-title">PENCAPAIAN KOMPETENSI PESERTA DIDIK</div>

    {{-- ── A. Nilai Akademik ── --}}
    <div class="section-title">A.&nbsp;&nbsp;NILAI AKADEMIK</div>

    @php
        $kelompokLabel = [
            'A'  => 'Muatan Nasional',
            'B'  => 'Muatan Kewilayahan',
            'C'  => 'Muatan Peminatan Kejuruan',
            'C1' => 'C1. Dasar Bidang Keahlian',
            'C2' => 'C2. Dasar Program Keahlian',
            'C3' => 'C3. Paket Keahlian',
        ];
        $kelompokOrder = ['A', 'B', 'C1', 'C2', 'C3'];

        $mapelByKelompok = [];
        foreach ($mapel as $mapel_id => $dataList) {
            $jadwal = $dataList[0];
            $m = $jadwal->mapel;
            if ($m) {
                $mapelByKelompok[$m->kelompok][] = [
                    'mapel'    => $m,
                    'mapel_id' => $mapel_id,
                ];
            }
        }

        // Check if we have any C1/C2/C3 to show parent "C" header
        $hasVocational = !empty($mapelByKelompok['C1'])
                      || !empty($mapelByKelompok['C2'])
                      || !empty($mapelByKelompok['C3']);
    @endphp

    <table class="nilai-table">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-mapel">Mata Pelajaran</th>
                <th class="col-nilai">Pengetahuan</th>
                <th class="col-nilai">Keterampilan</th>
                <th class="col-na">Nilai Akhir</th>
                <th class="col-pred">Predikat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kelompokOrder as $kel)
                @if (!empty($mapelByKelompok[$kel]))

                    {{-- Print parent "C" group row before C1 --}}
                    @if ($kel === 'C1' && $hasVocational)
                        <tr class="group-row">
                            <td class="text-center">C</td>
                            <td colspan="5">Muatan Peminatan Kejuruan</td>
                        </tr>
                    @endif

                    {{-- Group Header Row --}}
                    <tr class="group-row">
                        @if (in_array($kel, ['A', 'B']))
                            <td class="text-center">{{ $kel }}</td>
                        @else
                            <td class="text-center"></td>
                        @endif
                        <td colspan="5">{{ $kelompokLabel[$kel] ?? $kel }}</td>
                    </tr>

                    {{-- Subject Rows --}}
                    @php $noSub = 1; @endphp
                    @foreach ($mapelByKelompok[$kel] as $item)
                        @php
                            $rapor    = \App\Rapot::where('siswa_id', $siswa->id)
                                            ->where('mapel_id', $item['mapel_id'])
                                            ->first();
                            $p        = $rapor ? $rapor->p_nilai : null;
                            $k        = $rapor ? $rapor->k_nilai : null;
                            $na       = \App\Rapot::hitungNilaiAkhir($p, $k);
                            $predikat = \App\Rapot::hitungPredikat($na);
                        @endphp
                        <tr>
                            <td class="text-center">{{ $noSub }}</td>
                            <td>{{ $item['mapel']->nama_mapel }}</td>
                            <td class="text-center">{{ $p ?? '-' }}</td>
                            <td class="text-center">{{ $k ?? '-' }}</td>
                            <td class="text-center">{{ $na ?? '-' }}</td>
                            <td class="text-center">{{ $na !== null ? $predikat : '-' }}</td>
                        </tr>
                        @php $noSub++; @endphp
                    @endforeach
                @endif
            @endforeach
        </tbody>
    </table>

    {{-- ── B. Catatan Akademik ── --}}
    <div class="section-title">B.&nbsp;&nbsp;CATATAN AKADEMIK</div>
    <div class="catatan-box">
        {{ \App\Rapot::generateCatatanAkademik($siswa->id, $kelas->id) }}
    </div>

    {{-- ── C. Ekstrakurikuler ── --}}
    <div class="section-title" style="margin-top: 14px;">C.&nbsp;&nbsp;EKSTRAKURIKULER</div>
    <table class="nilai-table">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Kegiatan Ekstrakurikuler</th>
                <th style="width: 100px;">Predikat</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswaEkskul as $se)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $se->ekstrakurikuler->nama_ekskul }}</td>
                <td class="text-center">{{ $se->predikat ?? '-' }}</td>
                <td>{{ $se->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Belum ada ekstrakurikuler yang diikuti.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ── D. Ketidakhadiran ── --}}
    <div class="section-title" style="margin-top: 14px;">D.&nbsp;&nbsp;KETIDAKHADIRAN</div>
    <table class="nilai-table" style="width: 400px; margin-bottom: 0;">
        <tbody>
            <tr>
                <td style="width: 150px;">Sakit / Izin</td>
                <td class="text-center" style="width: 30px;">:</td>
                <td>{{ $absenIzinSakit }} hari</td>
            </tr>
            <tr>
                <td>Tanpa Keterangan</td>
                <td class="text-center">:</td>
                <td>{{ $absenAlpa }} hari</td>
            </tr>
        </tbody>
    </table>

    {{-- ── E. Keputusan Kenaikan Kelas ── --}}
    @if($semester == 'Genap')
    <div class="section-title" style="margin-top: 14px;">E.&nbsp;&nbsp;KEPUTUSAN KENAIKAN KELAS</div>
    <div class="catatan-box" style="min-height: 40px; padding: 10px;">
        Berdasarkan pencapaian kompetensi pada semester ganjil dan genap, peserta didik ditetapkan:<br>
        <strong>Naik ke kelas ............................... (...............................)</strong><br>
        <span style="font-size: 9px; font-style: italic;">*Coret yang tidak perlu</span>
    </div>
    @endif

    {{-- ── Tanda Tangan ── --}}
    <table style="width:100%; margin-top:30px; font-size:11px; table-layout: fixed;">
        <tr>
            <td style="width:33%; text-align:center; vertical-align:bottom;">
                Orang Tua / Wali Murid,<br><br><br><br><br>
                <div style="border-top: 1px solid #000; display:inline-block; width:160px; padding-top: 3px;">(__________________________)</div>
            </td>
            <td style="width:33%; text-align:center; vertical-align:bottom;">
                Wali Kelas,<br><br>
                @php
                    $waliKelasName = $kelas->guru->nama_guru ?? '__________________________';
                @endphp
                @if(($sekolah->tipe_ttd_rapor ?? 'qr') == 'qr')
                    @php
                        $qrWali = "Ditandatangani secara digital oleh Wali Kelas: " . $waliKelasName;
                        $qrCodeWali = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(70);
                        if ($sekolah && $sekolah->logo && file_exists(public_path($sekolah->logo))) {
                            try { $qrCodeWali = $qrCodeWali->merge(public_path($sekolah->logo), 0.25, true); } catch(\Exception $e) {}
                        }
                    @endphp
                    <div style="margin-bottom: 5px;">
                        <img src="data:image/svg+xml;base64,{{ base64_encode($qrCodeWali->generate($qrWali)) }}" alt="QR Wali Kelas">
                    </div>
                @else
                    <br><br><br>
                @endif
                <div style="border-top: 1px solid #000; display:inline-block; width:160px; padding-top: 3px;">
                    <strong>{{ $waliKelasName }}</strong>
                </div>
            </td>
            <td style="width:34%; text-align:center; vertical-align:bottom;">
                Kepala Sekolah,<br><br>
                @php
                    $kepsekName = $sekolah->kepala_sekolah ?? '__________________________';
                @endphp
                @if(($sekolah->tipe_ttd_rapor ?? 'qr') == 'qr')
                    @php
                        $qrKepsek = "Ditandatangani secara digital oleh Kepala Sekolah: " . $kepsekName;
                        $qrCodeKepsek = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(70);
                        if ($sekolah && $sekolah->logo && file_exists(public_path($sekolah->logo))) {
                            try { $qrCodeKepsek = $qrCodeKepsek->merge(public_path($sekolah->logo), 0.25, true); } catch(\Exception $e) {}
                        }
                    @endphp
                    <div style="margin-bottom: 5px;">
                        <img src="data:image/svg+xml;base64,{{ base64_encode($qrCodeKepsek->generate($qrKepsek)) }}" alt="QR Kepala Sekolah">
                    </div>
                @else
                    <br><br><br>
                @endif
                <div style="border-top: 1px solid #000; display:inline-block; width:160px; padding-top: 3px;">
                    <strong>{{ $kepsekName }}</strong>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
