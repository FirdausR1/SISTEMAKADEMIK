@extends('template_backend.home')
@section('heading', 'Pemantauan Ujian Live')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('cbt.index') }}">Ujian Online</a></li>
  <li class="breadcrumb-item active">Pemantauan Live</li>
@endsection
@section('content')
<div class="col-md-12">
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>
  @endif

  {{-- Top Header Banner --}}
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h3 class="font-weight-bold mb-1">Pemantauan Ujian Live</h3>
      <p class="text-muted mb-0">Pantau progres pengerjaan, sisa waktu, dan kecurangan siswa secara real-time.</p>
    </div>
    <div>
      <a href="{{ route('cbt.analisa', Crypt::encrypt($ujian->id)) }}" class="btn btn-purple text-white btn-sm mr-1" style="background-color: #6f42c1;"><i class="fas fa-table mr-1"></i> Analisa Jawaban Siswa</a>
      <span class="badge badge-success p-2 font-weight-bold"><i class="fas fa-broadcast-tower fa-spin mr-1"></i> Live Auto-Refresh</span>
    </div>
  </div>

  {{-- Stat Cards Header --}}
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card border-0 shadow-sm text-center p-3" style="border-radius: 12px; background: #eef2ff;">
        <h2 class="font-weight-bold text-primary mb-0">{{ $cntSedang }}</h2>
        <span class="text-muted font-weight-bold small text-uppercase">Sedang Ujian</span>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm text-center p-3" style="border-radius: 12px; background: #e6f4ea;">
        <h2 class="font-weight-bold text-success mb-0">{{ $cntSelesai }}</h2>
        <span class="text-muted font-weight-bold small text-uppercase">Selesai</span>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm text-center p-3" style="border-radius: 12px; background: #fef3c7;">
        <h2 class="font-weight-bold text-warning mb-0">{{ $cntPelanggaran }}</h2>
        <span class="text-muted font-weight-bold small text-uppercase">Pelanggaran</span>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm text-center p-3" style="border-radius: 12px; background: #fee2e2;">
        <h2 class="font-weight-bold text-danger mb-0">{{ $cntTerkunci }}</h2>
        <span class="text-muted font-weight-bold small text-uppercase">Device Terkunci</span>
      </div>
    </div>
  </div>

  {{-- Filters --}}
  <div class="card card-body mb-4 border-0 shadow-sm" style="border-radius: 12px;">
    <div class="row">
      <div class="col-md-4">
        <input type="text" id="searchSiswa" onkeyup="filterCards()" class="form-control" placeholder="🔍 Cari Nama / NISN Siswa...">
      </div>
      <div class="col-md-4">
        <select id="filterStatus" onchange="filterCards()" class="form-control">
          <option value="">Semua Status</option>
          <option value="sedang">Sedang Ujian</option>
          <option value="selesai">Selesai</option>
          <option value="melanggar">Ada Pelanggaran</option>
          <option value="terkunci">Device Terkunci</option>
        </select>
      </div>
      <div class="col-md-4 text-right">
        <a href="{{ route('cbt.show', Crypt::encrypt($ujian->id)) }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Kembali Ke Ujian</a>
      </div>
    </div>
  </div>

  {{-- Student Cards Grid --}}
  <div class="row" id="siswa-grid">
    @foreach($siswaList as $s)
      @php
        $sesi = $sesiList->get($s->id);
        $answeredCount = 0;
        $statusTag = 'belum';
        $statusText = 'Belum Mulai';
        $statusClass = 'badge-secondary';

        if ($sesi) {
          $answeredCount = \App\JawabanSiswa::where('sesi_ujian_id', $sesi->id)->count();
          if ($sesi->is_terkunci) {
            $statusTag = 'terkunci';
            $statusText = 'Device Terkunci';
            $statusClass = 'badge-danger';
          } elseif ($sesi->status == 'selesai') {
            $statusTag = 'selesai';
            $statusText = 'Selesai';
            $statusClass = 'badge-success';
          } else {
            $statusTag = 'sedang';
            $statusText = 'Sedang Ujian';
            $statusClass = 'badge-primary';
          }
          if ($sesi->jumlah_pelanggaran > 0 && !$sesi->is_terkunci) {
            $statusTag = 'melanggar';
            $statusText = 'Melanggar (' . $sesi->jumlah_pelanggaran . ')';
            $statusClass = 'badge-warning';
          }
        }

        $pctProgress = ($totalSoal > 0) ? round(($answeredCount / $totalSoal) * 100) : 0;

        // Hitung sisa waktu
        $sisaMenitStr = '00:00';
        if ($sesi && $sesi->status == 'sedang' && $ujian->durasi) {
          $waktuSelesaiTarget = \Carbon\Carbon::parse($sesi->waktu_mulai)->addMinutes($ujian->durasi);
          $sisaSec = \Carbon\Carbon::now()->diffInSeconds($waktuSelesaiTarget, false);
          if ($sisaSec > 0) {
            $m = floor($sisaSec / 60);
            $s = $sisaSec % 60;
            $sisaMenitStr = sprintf("%02d:%02d", $m, $s);
          }
        }
      @endphp

      <div class="col-md-4 mb-4 siswa-card-item" data-nama="{{ strtolower($s->nama_siswa) }}" data-nisn="{{ $s->no_induk }}" data-status="{{ $statusTag }}">
        <div class="card h-100 border-0 shadow-sm @if($sesi && $sesi->is_terkunci) border-left-danger @endif" style="border-radius: 12px; border-top: 4px solid @if($statusTag == 'selesai') #28a745 @elseif($statusTag == 'terkunci') #dc3545 @elseif($statusTag == 'melanggar') #ffc107 @else #007bff @endif;">
          <div class="card-body">
            {{-- Header Card --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div class="d-flex align-items-center">
                <div class="avatar-box mr-2 bg-light rounded-circle text-center pt-2" style="width: 40px; height: 40px;">
                  <i class="fas fa-user-graduate text-primary"></i>
                </div>
                <div>
                  <h6 class="font-weight-bold mb-0 text-truncate" style="max-width: 170px;">{{ $s->nama_siswa }}</h6>
                  <small class="text-muted">{{ $s->no_induk }}</small>
                </div>
              </div>
              <span class="badge {{ $statusClass }} p-2">{{ $statusText }}</span>
            </div>

            {{-- Progress Bar --}}
            <div class="mb-3">
              <div class="d-flex justify-content-between small text-muted font-weight-bold mb-1">
                <span>PROGRES</span>
                <span>{{ $answeredCount }}/{{ $totalSoal }} Soal ({{ $pctProgress }}%)</span>
              </div>
              <div class="progress" style="height: 8px; border-radius: 4px;">
                <div class="progress-bar @if($pctProgress == 100) bg-success @else bg-primary @endif" role="progressbar" style="width: {{ $pctProgress }}%;"></div>
              </div>
            </div>

            {{-- Sisa Waktu & Pelanggaran --}}
            <div class="row text-center bg-light rounded p-2 mb-3 mx-0">
              <div class="col-6 border-right">
                <small class="text-muted font-weight-bold d-block">SISA WAKTU</small>
                <span class="font-weight-bold" style="font-size: 16px;">{{ $sisaMenitStr }}</span>
              </div>
              <div class="col-6">
                <small class="text-muted font-weight-bold d-block">PELANGGARAN</small>
                <span class="font-weight-bold @if($sesi && $sesi->jumlah_pelanggaran > 0) text-danger @endif" style="font-size: 16px;">
                  {{ $sesi ? $sesi->jumlah_pelanggaran : 0 }}
                </span>
              </div>
            </div>

            {{-- Action Buttons --}}
            @if($sesi)
              <div class="d-grid gap-1">
                @if($sesi->is_terkunci)
                  <form action="{{ route('cbt.sesi.unlock', $sesi->id) }}" method="POST" class="mb-1">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-warning btn-block font-weight-bold text-white"><i class="fas fa-lock-open mr-1"></i> Buka Kunci Device</button>
                  </form>
                @endif

                <div class="btn-group w-100" role="group">
                  <button type="button" class="btn btn-outline-info btn-xs font-weight-bold" data-toggle="modal" data-target="#modalTambahWaktu-{{ $sesi->id }}">+ Waktu</button>
                  
                  <form action="{{ route('cbt.sesi.reset', $sesi->id) }}" method="POST" class="d-inline w-100" onsubmit="return confirm('Reset pengerjaan siswa ini? Seluruh jawaban akan dihapus.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-warning btn-xs font-weight-bold w-100">Reset</button>
                  </form>

                  @if($sesi->status != 'selesai')
                    <form action="{{ route('cbt.sesi.finish', $sesi->id) }}" method="POST" class="d-inline w-100" onsubmit="return confirm('Hentikan ujian siswa ini sekarang?')">
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="btn btn-outline-danger btn-xs font-weight-bold w-100">Finish</button>
                    </form>
                  @endif
                </div>
              </div>

              {{-- Modal Tambah Waktu --}}
              <div class="modal fade" id="modalTambahWaktu-{{ $sesi->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title font-weight-bold">+ Tambah Waktu Ujian</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <form action="{{ route('cbt.sesi.tambahWaktu', $sesi->id) }}" method="POST">
                      @csrf
                      <div class="modal-body">
                        <p class="small text-muted mb-2">Pilih berapa menit tambahan waktu pengerjaan untuk <strong>{{ $s->nama_siswa }}</strong>:</p>
                        <select name="menit" class="form-control font-weight-bold">
                          <option value="5">+5 Menit</option>
                          <option value="10" selected>+10 Menit</option>
                          <option value="15">+15 Menit</option>
                          <option value="30">+30 Menit</option>
                        </select>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-block font-weight-bold">Simpan Waktu</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            @else
              <button class="btn btn-light btn-block btn-sm border text-muted" disabled>Belum Ada Sesi</button>
            @endif
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
@section('script')
<script>
function filterCards() {
  var search = $('#searchSiswa').val().toLowerCase();
  var status = $('#filterStatus').val();

  $('.siswa-card-item').each(function () {
    var nama = $(this).data('nama');
    var nisn = String($(this).data('nisn')).toLowerCase();
    var st = $(this).data('status');

    var matchSearch = (nama.indexOf(search) > -1 || nisn.indexOf(search) > -1);
    var matchStatus = (status === '' || st === status);

    if (matchSearch && matchStatus) {
      $(this).show();
    } else {
      $(this).hide();
    }
  });
}

// Auto-Refresh Live Monitoring setiap 8 detik
setTimeout(function () {
  location.reload();
}, 8000);
</script>
@endsection
