@extends('template_backend.home')
@section('heading', 'Analisa Jawaban Siswa')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('cbt.index') }}">Ujian Online</a></li>
  <li class="breadcrumb-item active">Analisa Jawaban</li>
@endsection
@section('content')
<div class="col-md-12">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h3 class="font-weight-bold mb-1">Analisa Jawaban Siswa</h3>
      <p class="text-muted mb-0">Distribusi jawaban per siswa per soal — identifikasi pola kesalahan dan tingkat kesulitan soal secara cepat.</p>
    </div>
    <div>
      <button onclick="window.print()" class="btn btn-purple text-white font-weight-bold" style="background-color: #6f42c1;">
        <i class="fas fa-file-excel mr-1"></i> Cetak / Export Rekap
      </button>
    </div>
  </div>

  {{-- Summary Cards --}}
  <div class="card card-body mb-4 border-0 shadow-sm" style="border-radius: 12px;">
    <div class="row align-items-center">
      <div class="col-md-3">
        <span class="badge badge-purple p-2 text-white font-weight-bold mb-1" style="background-color: #7048e8; font-size: 13px;">{{ $cntSelesai }} Siswa Selesai</span>
      </div>
      <div class="col-md-3">
        <span class="badge badge-info p-2 font-weight-bold mb-1" style="font-size: 13px;">{{ $soalList->count() }} Soal</span>
      </div>
      <div class="col-md-3">
        <span class="badge badge-success p-2 font-weight-bold mb-1" style="font-size: 13px;">{{ $avgNilai }}% Rata-rata Nilai</span>
      </div>
      <div class="col-md-3">
        <span class="badge badge-warning p-2 font-weight-bold mb-1" style="font-size: 13px;">{{ $cntLulus }} Siswa Lulus (≥70%)</span>
      </div>
    </div>
  </div>

  {{-- Matrix Table Card --}}
  <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
    <div class="card-header bg-light d-flex justify-content-between align-items-center py-3">
      <div class="font-weight-bold">
        <span class="badge bg-success text-white mr-2">A Benar</span>
        <span class="badge bg-danger text-white mr-2">B Salah</span>
        <span class="badge bg-secondary text-white">- Tidak Dijawab</span>
      </div>
      <a href="{{ route('cbt.show', Crypt::encrypt($ujian->id)) }}" class="btn btn-default btn-sm"><i class="fas fa-arrow-left mr-1"></i> Kembali Ke Ujian</a>
    </div>

    <div class="card-body p-0 table-responsive">
      <table class="table table-bordered text-center align-middle mb-0" style="font-size: 13px;">
        {{-- Row Kunci Jawaban Header --}}
        <thead>
          <tr style="background-color: #e6f4ea; border-bottom: 2px solid #28a745;">
            <th colspan="4" class="text-right font-weight-bold text-success py-2">Kunci Jawaban</th>
            @foreach($soalList as $s)
              @php
                $kunciStr = optional($s->kunciJawaban)->kode ?? ($s->tipe == 'isian' ? 'Ess' : '-');
              @endphp
              <th class="text-center font-weight-bold text-success" style="width: 45px;">{{ $kunciStr }}</th>
            @endforeach
            <th colspan="2" class="bg-light"></th>
          </tr>
          <tr style="background-color: #6f42c1; color: white;">
            <th style="width: 40px;">No</th>
            <th class="text-left" style="min-width: 180px;">Nama Siswa</th>
            <th style="width: 90px;">Kelas</th>
            <th style="width: 90px;">NISN</th>
            @foreach($soalList as $s)
              <th style="width: 45px;">S{{ $s->nomor_urut }}</th>
            @endforeach
            <th style="width: 70px;">Benar</th>
            <th style="width: 60px;">%</th>
          </tr>
        </thead>
        <tbody>
          @foreach($siswaList as $s)
            @php
              $sesi = $sesiList->get($s->id);
              $cntBenarSiswa = 0;
            @endphp
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="text-left font-weight-bold">{{ $s->nama_siswa }}</td>
              <td>{{ $ujian->kelas->nama_kelas }}</td>
              <td>{{ $s->no_induk }}</td>

              @foreach($soalList as $soal)
                @php
                  $ans = $matrix[$s->id][$soal->id] ?? ['kode' => '-', 'is_correct' => false, 'answered' => false];
                  if ($ans['is_correct']) {
                    $cntBenarSiswa++;
                  }
                @endphp
                <td class="font-weight-bold" style="
                  @if($ans['answered'] && $ans['is_correct']) background-color: #d4edda; color: #155724;
                  @elseif($ans['answered'] && !$ans['is_correct']) background-color: #f8d7da; color: #721c24;
                  @else background-color: #e2e3e5; color: #383d41; @endif
                ">
                  {{ $ans['kode'] }}
                </td>
              @endforeach

              <td class="font-weight-bold text-success">{{ $cntBenarSiswa }}/{{ $soalList->count() }}</td>
              <td class="font-weight-bold">
                @php $pct = ($soalList->count() > 0) ? round(($cntBenarSiswa / $soalList->count()) * 100) : 0; @endphp
                {{ $pct }}%
              </td>
            </tr>
          @endforeach
        </tbody>
        {{-- Footer % Benar per Soal --}}
        <tfoot>
          <tr style="background-color: #6f42c1; color: white;" class="font-weight-bold">
            <td colspan="4" class="text-right py-2">% Benar per Soal</td>
            @foreach($soalList as $soal)
              @php
                $cntBenarSoal = $soalCorrectCount[$soal->id] ?? 0;
                $pctSoal = ($cntSelesai > 0) ? round(($cntBenarSoal / $cntSelesai) * 100) : 0;
              @endphp
              <td class="text-center" style="
                @if($pctSoal >= 75) background-color: #28a745; color: white;
                @elseif($pctSoal >= 40) background-color: #ffc107; color: black;
                @else background-color: #dc3545; color: white; @endif
              ">
                {{ $pctSoal }}%
              </td>
            @endforeach
            <td colspan="2" class="bg-light"></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
@endsection
