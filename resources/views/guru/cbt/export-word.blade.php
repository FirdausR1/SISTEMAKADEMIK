<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Naskah Soal Ujian - {{ $ujian->judul }}</title>
<style>
    body { font-family: 'Times New Roman', serif; font-size: 12pt; line-height: 1.5; color: #000; margin: 20px; }
    h2, h3, h4 { text-align: center; margin-bottom: 5px; }
    .header-table { width: 100%; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
    .header-table td { padding: 4px; font-size: 11pt; }
    .soal-item { margin-bottom: 15px; page-break-inside: avoid; }
    .soal-pertanyaan { font-weight: bold; margin-bottom: 5px; }
    .opsi-table { margin-left: 20px; width: 100%; }
    .opsi-table td { padding: 3px 5px; vertical-align: top; }
    .kisi-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .kisi-table th, .kisi-table td { border: 1px solid #000; padding: 6px; text-align: center; font-size: 10pt; }
    .kisi-table th { background-color: #f2f2f2; }
</style>
</head>
<body>

    <h2>NASKAH SOAL UJIAN ONLINE / CBT</h2>
    <h3>MATA PELAJARAN: {{ strtoupper($ujian->mapel->nama_mapel) }}</h3>
    <h4>SATUAN PENDIDIKAN: SMK NEGERI 1 JENANGAN PONOROGO</h4>
    <hr>

    <table class="header-table">
        <tr>
            <td width="15%"><strong>Judul Ujian</strong></td>
            <td width="35%">: {{ $ujian->judul }}</td>
            <td width="15%"><strong>Kelas / Tingkat</strong></td>
            <td width="35%">: {{ $ujian->kelas->nama_kelas }}</td>
        </tr>
        <tr>
            <td><strong>Guru Pengampu</strong></td>
            <td>: {{ $ujian->guru ? $ujian->guru->nama_guru : 'Admin' }}</td>
            <td><strong>Durasi Waktu</strong></td>
            <td>: {{ $ujian->durasi ? $ujian->durasi . ' Menit' : 'Tanpa Batas' }}</td>
        </tr>
    </table>

    <h3>BAGIAN I: NASKAH SOAL</h3>
    <br>

    @foreach($ujian->soal as $s)
        <div class="soal-item">
            <div class="soal-pertanyaan">
                {{ $loop->iteration }}. {!! strip_tags($s->pertanyaan, '<strong><b><i><em><u><span><br>') !!}
            </div>
            
            @if($s->tipe == 'pilihan_ganda' && $s->pilihan)
                <table class="opsi-table">
                    @foreach($s->pilihan as $p)
                        <tr>
                            <td width="5%"><strong>{{ $p->kode }}.</strong></td>
                            <td>{{ $p->teks }}</td>
                        </tr>
                    @endforeach
                </table>
            @elseif($s->tipe == 'isian')
                <div style="margin-left: 20px; margin-top: 10px; color: #555;">
                    <em>[ Jawaban Isian / Uraian ]</em>
                    <br>_________________________________________________________________________________
                </div>
            @endif
        </div>
    @endforeach

    <br><br>
    <h3 style="page-break-before: always;">BAGIAN II: SOAL, KUNCI JAWABAN & PEMBAHASAN</h3>
    <br>

    @foreach($ujian->soal as $s)
        <div class="soal-item" style="border: 1px solid #ccc; padding: 10px; margin-bottom: 10px;">
            <div class="soal-pertanyaan">
                Soal No. {{ $loop->iteration }} (Bobot: {{ $s->bobot }} Poin)
            </div>
            <div>{!! strip_tags($s->pertanyaan, '<strong><b><i><em><u><span><br>') !!}</div>
            
            @if($s->tipe == 'pilihan_ganda' && $s->pilihan)
                @php $kunci = $s->pilihan->where('is_correct', true)->first(); @endphp
                <p><strong>Kunci Jawaban:</strong> {{ $kunci ? $kunci->kode . '. ' . $kunci->teks : '-' }}</p>
            @endif

            @if($s->pembahasan)
                <p style="color: #0056b3;"><strong>Kunci / Pembahasan AI:</strong> {{ $s->pembahasan }}</p>
            @endif
        </div>
    @endforeach

    <br><br>
    <h3 style="page-break-before: always;">BAGIAN III: KISI-KISI & MATRIKS KOGNITIF (BLOOM)</h3>
    <br>

    <table class="kisi-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Bentuk Soal</th>
                <th>Materi / Indikator</th>
                <th>Level Kognitif</th>
                <th>Tingkat Kesulitan</th>
                <th>Bobot</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ujian->soal as $s)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ strtoupper(str_replace('_', ' ', $s->tipe)) }}</td>
                    <td style="text-align: left;">Materi Ujian {{ $ujian->mapel->nama_mapel }}</td>
                    <td>C3 / C4 (Menganalisis)</td>
                    <td>{{ $s->bobot > 1 ? 'Sulit (HOTS)' : 'Sedang' }}</td>
                    <td>{{ $s->bobot }} Poin</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
