<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Naskah Soal Ujian PDF - {{ $ujian->judul }}</title>
<style>
    body { font-family: sans-serif; font-size: 11pt; line-height: 1.4; color: #111; }
    h2, h3 { text-align: center; margin: 3px 0; }
    .header-box { border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
    .table-info { width: 100%; margin-bottom: 15px; font-size: 10pt; }
    .table-info td { padding: 3px; }
    .soal-box { margin-bottom: 12px; }
    .soal-text { font-weight: bold; margin-bottom: 4px; }
    .opsi-list { margin-left: 15px; }
    .opsi-item { margin-bottom: 3px; }
</style>
</head>
<body>

    <div class="header-box">
        <h2>NASKAH SOAL UJIAN ONLINE (CBT)</h2>
        <h3>SMK NEGERI 1 JENANGAN PONOROGO</h3>
    </div>

    <table class="table-info">
        <tr>
            <td width="18%"><strong>Mata Pelajaran</strong></td>
            <td width="32%">: {{ $ujian->mapel->nama_mapel }}</td>
            <td width="18%"><strong>Kelas</strong></td>
            <td width="32%">: {{ $ujian->kelas->nama_kelas }}</td>
        </tr>
        <tr>
            <td><strong>Judul Ujian</strong></td>
            <td>: {{ $ujian->judul }}</td>
            <td><strong>Durasi</strong></td>
            <td>: {{ $ujian->durasi ? $ujian->durasi . ' Menit' : 'Tanpa Batas' }}</td>
        </tr>
    </table>

    <hr style="margin-bottom: 15px;">

    @foreach($ujian->soal as $s)
        <div class="soal-box">
            <div class="soal-text">
                {{ $loop->iteration }}. {!! strip_tags($s->pertanyaan, '<strong><b><i><em><u><span><br>') !!}
            </div>
            
            @if($s->tipe == 'pilihan_ganda' && $s->pilihan)
                <div class="opsi-list">
                    @foreach($s->pilihan as $p)
                        <div class="opsi-item">
                            <strong>{{ $p->kode }}.</strong> {{ $p->teks }}
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endforeach

</body>
</html>
