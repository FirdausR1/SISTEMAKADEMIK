<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Izin - {{ $izin->siswa->nama_siswa }}</title>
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
            Cetak Surat Izin (PDF)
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

    <div class="surat-title">
        <h3>SURAT KETERANGAN IZIN BELAJAR</h3>
        <p>Nomor: SKU/{{ $izin->id }}/{{ date('m/Y', strtotime($izin->created_at)) }}</p>
    </div>

    <div class="content-body">
        <p>Yang bertanda tangan di bawah ini menerangkan bahwa siswa dengan identitas di bawah ini:</p>
    </div>

    <table class="table-data">
        <tr>
            <td>Nama Siswa</td>
            <td>:</td>
            <td><strong>{{ $izin->siswa->nama_siswa }}</strong></td>
        </tr>
        <tr>
            <td>No. Induk / NIS</td>
            <td>:</td>
            <td>{{ $izin->siswa->no_induk }}</td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td>{{ $izin->siswa->kelas->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jenis Izin</td>
            <td>:</td>
            <td><strong>{{ $izin->jenis_izin }}</strong></td>
        </tr>
        <tr>
            <td>Tanggal Izin</td>
            <td>:</td>
            <td>
                @if($izin->tanggal_mulai == $izin->tanggal_selesai)
                    {{ date('d F Y', strtotime($izin->tanggal_mulai)) }}
                </td>
                @else
                    {{ date('d F Y', strtotime($izin->tanggal_mulai)) }} s/d {{ date('d F Y', strtotime($izin->tanggal_selesai)) }}
                @endif
            </td>
        </tr>
        <tr>
            <td>Alasan / Keterangan</td>
            <td>:</td>
            <td>{{ $izin->keterangan }}</td>
        </tr>
    </table>

    <div class="content-body">
        <p>Siswa yang bersangkutan diberikan izin untuk tidak mengikuti kegiatan belajar mengajar pada tanggal tersebut di atas dikarenakan alasan yang telah disebutkan. Demikian surat keterangan izin ini dibuat agar dapat digunakan sebagaimana mestinya.</p>
    </div>

    <div class="tanda-tangan">
        <div class="ttd-box">
            <p>Orang Tua / Wali Siswa</p>
            <div class="ttd-space"></div>
            <p>_____________________</p>
        </div>
        <div class="ttd-box">
            <p>Mengetahui,</p>
            <p>Wali Kelas</p>
            <div class="ttd-space"></div>
            <p><strong>{{ $izin->siswa->kelas->guru->nama_guru ?? '......................' }}</strong></p>
            @if($izin->siswa->kelas->guru && $izin->siswa->kelas->guru->nip)
                <p style="font-size: 10pt; margin-top: 2px;">NIP. {{ $izin->siswa->kelas->guru->nip }}</p>
            @endif
        </div>
    </div>

    <script>
        // Auto open print dialog
        window.addEventListener('DOMContentLoaded', () => {
            // Optional: window.print();
        });
    </script>
</body>
</html>
