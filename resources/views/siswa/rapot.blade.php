@extends('template_backend.home')
@section('heading', 'Rapor')
@section('page')
  <li class="breadcrumb-item active">Rapor</li>
@endsection
@section('content')
<div class="col-md-12">
  <div class="card card-primary">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h3 class="card-title">Rapor Siswa</h3>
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
            $kelompokPrinted = [];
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
            $noGlobal = 0;
          @endphp

          @foreach ($kelompokOrder as $kel)
            @if (!empty($mapelByKelompok[$kel]))
              @php
                // Determine header label
                $label = $kelompokLabel[$kel] ?? $kel;
                $prefix = in_array($kel, ['A', 'B']) ? $kel . '.' : '';
              @endphp
              <tr class="table-secondary">
                @if (in_array($kel, ['A', 'B']))
                  <td class="text-center font-weight-bold">{{ $kel }}</td>
                  <td colspan="5" class="font-weight-bold">{{ $kelompokLabel[$kel] }}</td>
                @else
                  <td class="text-center font-weight-bold"></td>
                  <td colspan="5" class="font-weight-bold">{{ $kelompokLabel[$kel] }}</td>
                @endif
              </tr>
              @php $noSub = 1; @endphp
              @foreach ($mapelByKelompok[$kel] as $item)
                @php
                  $jadwal = $item['jadwal'];
                  $rapor = \App\Rapot::where('siswa_id', $siswa->id)->where('mapel_id', $item['mapel_id'])->first();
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
    </div>
  </div>
</div>
@endsection
@section('script')
<script>$('#RapotSiswa').addClass('active');</script>
@endsection
