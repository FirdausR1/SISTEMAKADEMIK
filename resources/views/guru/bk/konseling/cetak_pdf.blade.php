<!DOCTYPE html>
<html>
<head>
    <title>Catatan Konseling Siswa</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; margin: 2cm; }
        .kop-surat { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2, .kop-surat h3, .kop-surat p { margin: 0; }
        .kop-surat h2 { font-size: 18pt; text-transform: uppercase; font-weight: bold; }
        .kop-surat h3 { font-size: 16pt; text-transform: uppercase; }
        .kop-surat p { font-size: 11pt; }
        .content { margin-top: 20px; text-align: justify; }
        .signature { margin-top: 50px; text-align: right; }
        .signature div { display: inline-block; text-align: center; width: 250px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; margin-bottom: 10px; }
        table td { padding: 5px; vertical-align: top; }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h2>Pemerintah Provinsi Jawa Timur</h2>
        <h3>Dinas Pendidikan</h3>
        <h2>SMA NEGERI 1 CONTOH</h2>
        <p>Jl. Pendidikan No. 123, Kota Contoh, Provinsi Jawa Timur</p>
        <p>Telp: (031) 1234567, Email: info@sman1contoh.sch.id</p>
    </div>

    <h3 style="text-align: center; text-decoration: underline; margin-bottom: 20px;">CATATAN KONSELING SISWA</h3>

    <table>
        <tr>
            <td width="25%">Nama Siswa</td>
            <td width="5%">:</td>
            <td width="70%"><b>{{ $konseling->siswa->nama_siswa }}</b></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td>{{ $konseling->siswa->kelas->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Konseling</td>
            <td>:</td>
            <td>{{ date('d F Y', strtotime($konseling->tanggal)) }}</td>
        </tr>
    </table>

    <div class="content">
        <h4>Topik / Permasalahan:</h4>
        <div style="border: 1px solid #000; padding: 10px; min-height: 100px;">
            {!! nl2br(e($konseling->topik)) !!}
        </div>

        <h4>Hasil Konseling / Solusi:</h4>
        <div style="border: 1px solid #000; padding: 10px; min-height: 100px;">
            {!! nl2br(e($konseling->hasil_konseling)) !!}
        </div>
    </div>

    <div class="signature">
        <div style="float: left; margin-left: 20px;">
            <br>
            Siswa<br><br><br><br>
            <b>{{ $konseling->siswa->nama_siswa }}</b>
        </div>
        <div>
            Mengetahui,<br>
            Guru BK<br><br><br><br>
            <b>{{ $konseling->guru->nama_guru ?? 'Guru BK' }}</b><br>
            NIP. {{ $konseling->guru->nip ?? '-' }}
        </div>
    </div>

</body>
</html>
