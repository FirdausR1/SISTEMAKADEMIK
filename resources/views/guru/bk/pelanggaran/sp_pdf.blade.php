<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Panggilan Orang Tua - {{ $pelanggaran->siswa->nama_siswa }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 20mm 15mm;
            color: #000;
            line-height: 1.5;
        }
        /* Kop Surat Styles */
        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 3px double #000;
            padding-bottom: 5px;
            margin-bottom: 25px;
        }
        .kop-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-right: 20px;
        }
        .kop-text {
            flex: 1;
            text-align: center;
        }
        .kop-text h1 {
            font-size: 16pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        .kop-text h2 {
            font-size: 14pt;
            font-weight: bold;
            margin: 2px 0;
            text-transform: uppercase;
        }
        .kop-text p {
            font-size: 10pt;
            margin: 0;
            font-style: italic;
        }
        
        /* Content Styles */
        .surat-title {
            text-align: center;
            margin-bottom: 30px;
        }
        .surat-title h3 {
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 0;
            text-transform: uppercase;
        }
        .surat-title p {
            font-size: 11pt;
            margin: 5px 0 0 0;
        }
        .table-data {
            width: 100%;
            margin-bottom: 25px;
        }
        .table-data td {
            padding: 5px 0;
            vertical-align: top;
            font-size: 12pt;
        }
        .table-data td:first-child {
            width: 180px;
        }
        .table-data td:nth-child(2) {
            width: 15px;
        }
        .content-body {
            font-size: 12pt;
            text-align: justify;
            margin-bottom: 30px;
        }
        .content-body p {
            text-indent: 30px;
            margin: 0 0 15px 0;
        }

        /* Signatures */
        .tanda-tangan {
            width: 100%;
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .ttd-box {
            text-align: center;
            width: 200px;
            font-size: 12pt;
        }
        .ttd-space {
            height: 70px;
        }

        @media print {
            body {
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; font-weight: bold; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
            Cetak Surat Panggilan (PDF)
        </button>
    </div>

    <div class="kop-surat">
        @if($sekolah && $sekolah->logo)
            <img class="kop-logo" src="{{ asset($sekolah->logo) }}" alt="Logo Sekolah">
        @else
            <img class="kop-logo" src="{{ asset('img/favicon.png') }}" alt="Logo Default">
        @endif
        <div class="kop-text">
            <h2>KEMENTERIAN PENDIDIKAN DAN KEBUDAYAAN</h2>
            <h1>{{ $sekolah->nama_sekolah ?? 'NAMA SEKOLAH' }}</h1>
            <p>{{ $sekolah->alamat ?? 'Alamat Sekolah Belum Diatur' }}</p>
        </div>
    </div>

    <div style="text-align: right; margin-bottom: 20px; font-size: 12pt;">
        Tanggal: {{ date('d F Y') }}
    </div>

    <table style="width: 100%; margin-bottom: 20px; font-size: 12pt;">
        <tr>
            <td width="15%">Nomor</td>
            <td width="5%">:</td>
            <td width="80%">421.3/&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/SMA.1/{{ date('Y') }}</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>-</td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>:</td>
            <td><b>Panggilan Orang Tua / Wali Murid</b></td>
        </tr>
    </table>

    <div class="content-body" style="margin-bottom: 15px;">
        <p style="text-indent: 0; margin-bottom: 5px;">Kepada Yth.</p>
        <p style="text-indent: 0;">Orang Tua / Wali Murid dari:</p>
    </div>

    <table class="table-data" style="margin-left: 30px; width: calc(100% - 30px);">
        <tr>
            <td style="width: 150px;">Nama Siswa</td>
            <td>:</td>
            <td><strong>{{ $pelanggaran->siswa->nama_siswa }}</strong></td>
        </tr>
        <tr>
            <td>No. Induk / NIS</td>
            <td>:</td>
            <td>{{ $pelanggaran->siswa->no_induk }}</td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td>{{ $pelanggaran->siswa->kelas->nama_kelas ?? '-' }}</td>
        </tr>
    </table>

    <div class="content-body">
        <p>Dengan hormat,</p>
        <p>Sehubungan dengan pelanggaran tata tertib sekolah yang dilakukan oleh putra/putri Bapak/Ibu, yaitu <b>{{ $pelanggaran->jenis_pelanggaran }}</b> pada tanggal {{ date('d F Y', strtotime($pelanggaran->tanggal)) }} dengan total poin pelanggaran sebesar <b>{{ $pelanggaran->poin }}</b> poin, maka dengan ini kami mengharap kehadiran Bapak/Ibu pada:</p>
    </div>

    <table class="table-data" style="margin-left: 30px; width: calc(100% - 30px);">
        <tr>
            <td style="width: 150px;">Hari, Tanggal</td>
            <td>:</td>
            <td>_______________________</td>
        </tr>
        <tr>
            <td>Waktu</td>
            <td>:</td>
            <td>08.00 WIB - Selesai</td>
        </tr>
        <tr>
            <td>Tempat</td>
            <td>:</td>
            <td>Ruang Bimbingan Konseling (BK)</td>
        </tr>
        <tr>
            <td>Keperluan</td>
            <td>:</td>
            <td>Membicarakan perkembangan putra/putri Bapak/Ibu</td>
        </tr>
    </table>

    <div class="content-body">
        <p>Mengingat pentingnya acara tersebut, kami sangat mengharapkan kehadiran Bapak/Ibu tepat pada waktunya. Atas perhatian dan kerjasamanya, kami sampaikan terima kasih.</p>
    </div>

    <div class="tanda-tangan">
        <div class="ttd-box">
            <p>Mengetahui,</p>
            <p>Kepala Sekolah</p>
            <div class="ttd-space"></div>
            <p><strong>_____________________</strong></p>
            <p style="font-size: 10pt; margin-top: 2px;">NIP. </p>
        </div>
        <div class="ttd-box">
            <p>&nbsp;</p>
            <p>Guru BK</p>
            <div class="ttd-space"></div>
            <p><strong>{{ $pelanggaran->guru->nama_guru ?? '......................' }}</strong></p>
            @if($pelanggaran->guru && $pelanggaran->guru->nip)
                <p style="font-size: 10pt; margin-top: 2px;">NIP. {{ $pelanggaran->guru->nip }}</p>
            @else
                <p style="font-size: 10pt; margin-top: 2px;">NIP. -</p>
            @endif
        </div>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // window.print();
        });
    </script>
</body>
</html>
