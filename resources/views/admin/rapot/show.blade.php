@extends('template_backend.home')
@section('heading', 'Show Rapor')
@section('page')
  <li class="breadcrumb-item active">Show Rapor</li>
@endsection
@section('content')
<div class="col-md-12">
  <div class="card card-primary">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h3 class="card-title">Rapor Siswa</h3>
      <a href="{{ route('rapot.cetak', Crypt::encrypt($siswa->id)) }}" target="_blank" class="btn btn-success btn-sm"><i class="fas fa-print"></i> Cetak Rapor</a>
    </div>
    <div class="card-body">
      {{-- Info Siswa --}}
      <table class="table table-sm" style="width: auto; margin-bottom: 12px;">
        <tr><td style="width:160px">Nama</td><td style="width:8px">:</td><td><strong>{{ $siswa->nama_siswa }}</strong></td></tr>
        <tr><td>NIS / NISN</td><td>:</td><td>{{ $siswa->no_induk }} / {{ $siswa->nis ?? '-' }}</td></tr>
        <tr><td>Kelas</td><td>:</td><td>{{ $kelas->nama_kelas }}</td></tr>
        @php
          $bulan = date('m');
          $tahun = date('Y');
          $semester = ($bulan > 6) ? 'Ganjil' : 'Genap';
          $tp = ($bulan > 6) ? "$tahun/".($tahun+1) : ($tahun-1)."/$tahun";
        @endphp
        <tr><td>Semester/Tahun Pelajaran</td><td>:</td><td>{{ $semester }} / {{ $tp }}</td></tr>
        <tr><td>Wali Kelas</td><td>:</td><td>{{ $kelas->guru->nama_guru ?? '-' }}</td></tr>
      </table>

      <h5 class="font-weight-bold text-center mb-3">PENCAPAIAN KOMPETENSI PESERTA DIDIK</h5>

      {{-- A. Nilai Akademik --}}
      <h6 class="font-weight-bold">A. &nbsp; NILAI AKADEMIK</h6>
      <table class="table table-bordered table-sm" style="font-size: 13px;">
        <thead class="thead-light">
          <tr>
            <th class="text-center" style="width: 40px;">No</th>
            <th>Mata Pelajaran</th>
            <th class="text-center" style="width: 110px;">Pengetahuan</th>
            <th class="text-center" style="width: 110px;">Keterampilan</th>
            <th class="text-center" style="width: 95px;">Nilai Akhir</th>
            <th class="text-center" style="width: 75px;">Predikat</th>
          </tr>
        </thead>
        <tbody>
          @php
            $kelompokLabel = [
              'A' => 'Muatan Nasional',
              'B' => 'Muatan Kewilayahan',
              'C1' => 'C1. Dasar Bidang Keahlian',
              'C2' => 'C2. Dasar Program Keahlian',
              'C3' => 'C3. Paket Keahlian',
            ];
            $mapelByKelompok = [];

            foreach ($mapel as $mapel_id => $dataList) {
              $jadwal = $dataList[0];
              $m = $jadwal->mapel;
              if ($m) {
                $mapelByKelompok[$m->kelompok][] = [
                  'jadwal' => $jadwal,
                  'mapel' => $m,
                  'mapel_id' => $mapel_id,
                ];
              }
            }

            $kelompokOrder = ['A', 'B', 'C1', 'C2', 'C3'];
          @endphp

          @foreach ($kelompokOrder as $kel)
            @if (!empty($mapelByKelompok[$kel]))
              <tr class="table-secondary">
                @if (in_array($kel, ['A', 'B']))
                  <td class="text-center font-weight-bold">{{ $kel }}</td>
                  <td colspan="5" class="font-weight-bold">{{ $kelompokLabel[$kel] ?? $kel }}</td>
                @else
                  <td class="text-center font-weight-bold"></td>
                  <td colspan="5" class="font-weight-bold">{{ $kelompokLabel[$kel] ?? $kel }}</td>
                @endif
              </tr>
              @php $noSub = 1; @endphp
              @foreach ($mapelByKelompok[$kel] as $item)
                @php
                  $array = json_encode(['mapel' => $item['mapel_id'], 'siswa' => $siswa->id]);
                  $rapor = $item['jadwal']->cekRapot($array);
                  $p = $rapor ? $rapor->p_nilai : null;
                  $k = $rapor ? $rapor->k_nilai : null;
                  $na = \App\Rapot::hitungNilaiAkhir($p, $k);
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

      {{-- B. Catatan Akademik --}}
      <h6 class="font-weight-bold mt-4">B. &nbsp; CATATAN AKADEMIK</h6>
      <div class="border p-3" style="font-size: 13px; min-height: 60px; background:#fafafa; border-radius: 4px;">
        {{ \App\Rapot::generateCatatanAkademik($siswa->id, $kelas->id) }}
      </div>

      {{-- C. Ekstrakurikuler --}}
      <h6 class="font-weight-bold mt-4">C. &nbsp; EKSTRAKURIKULER</h6>
      <table class="table table-bordered table-sm" style="font-size: 13px;">
        <thead class="thead-light">
          <tr>
            <th class="text-center" style="width: 40px;">No</th>
            <th>Kegiatan Ekstrakurikuler</th>
            <th class="text-center" style="width: 100px;">Predikat</th>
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

      {{-- D. Ketidakhadiran --}}
      <h6 class="font-weight-bold mt-4">D. &nbsp; KETIDAKHADIRAN</h6>
      <table class="table table-bordered table-sm" style="font-size: 13px; width: 400px;">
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

      {{-- E. Keputusan Kenaikan Kelas --}}
      @if($semester == 'Genap')
      <h6 class="font-weight-bold mt-4">E. &nbsp; KEPUTUSAN KENAIKAN KELAS</h6>
      <div class="border p-3" style="font-size: 13px; min-height: 50px; border-radius: 4px;">
        Berdasarkan pencapaian kompetensi pada semester ganjil dan genap, peserta didik ditetapkan:<br>
        <strong>Naik ke kelas ............................... (...............................)</strong><br>
        <small><em>*Coret yang tidak perlu</em></small>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection
@section('script')
  <script>
    $("#Nilai").addClass("active");
    $("#liNilai").addClass("menu-open");
    $("#Rapot").addClass("active");
  </script>
@endsection
