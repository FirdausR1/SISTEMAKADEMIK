<!DOCTYPE html>
<html>
<head>
    <title>Laporan Konseling Siswa (Masal)</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; line-height: 1.5; margin: 1.5cm; }
        .kop-surat { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2, .kop-surat h3, .kop-surat p { margin: 0; }
        .kop-surat h2 { font-size: 16pt; text-transform: uppercase; font-weight: bold; }
        .kop-surat h3 { font-size: 14pt; text-transform: uppercase; }
        .kop-surat p { font-size: 10pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; vertical-align: top; }
        th { background-color: #f2f2f2; text-align: center; }
        .signature { margin-top: 40px; text-align: right; }
        .signature div { display: inline-block; text-align: center; width: 250px; }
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

    <h3 style="text-align: center; margin-bottom: 20px;">LAPORAN CATATAN KONSELING SISWA</h3>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="20%">Nama Siswa</th>
                <th width="10%">Kelas</th>
                <th width="25%">Topik / Permasalahan</th>
                <th width="25%">Hasil Konseling</th>
            </tr>
        </thead>
        <tbody>
            @forelse($konseling as $data)
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td>{{ date('d M Y', strtotime($data->tanggal)) }}</td>
                <td>{{ $data->siswa->nama_siswa }}</td>
                <td style="text-align: center;">{{ $data->siswa->kelas->nama_kelas ?? '-' }}</td>
                <td>{!! nl2br(e($data->topik)) !!}</td>
                <td>{!! nl2br(e($data->hasil_konseling)) !!}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">Tidak ada data konseling.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <div>
            Mengetahui,<br>
            Guru BK<br><br><br><br>
            <b>{{ $guru->nama_guru ?? 'Guru BK' }}</b><br>
            NIP. {{ $guru->nip ?? '-' }}
        </div>
    </div>

</body>
</html>
