@extends('template_backend.home')
@section('heading', 'Pengerjaan Ujian Online (CBT)')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('ujian.index') }}">Ujian Online</a></li>
  <li class="breadcrumb-item active">Lembar Ujian</li>
@endsection
@section('content')
<div class="col-md-12 position-relative">

  {{-- Modal Lock Screen Overlay jika device terkunci --}}
  @if($sesi->is_terkunci)
    <div id="locked-overlay" style="position: fixed; top:0; left:0; width:100vw; height:100vh; background: rgba(0,0,0,0.85); z-index: 99999; display: flex; align-items: center; justify-content: center;">
      <div class="card p-4 text-center border-danger shadow-lg" style="max-width: 450px; border-radius: 16px;">
        <div class="mb-3">
          <i class="fas fa-user-lock text-danger" style="font-size: 64px;"></i>
        </div>
        <h3 class="font-weight-bold text-danger mb-2">Ujian Terkunci!</h3>
        <p class="text-muted">Anda terdeteksi melakukan pelanggaran (berpindah tab / keluar dari ujian) sebanyak <strong>{{ $sesi->jumlah_pelanggaran }}x</strong>.</p>
        <div class="alert alert-warning text-left small mb-3">
          <i class="fas fa-exclamation-triangle mr-1"></i> Silakan hubungi pengawas / guru mata pelajaran Anda untuk membuka kunci perangkat ini.
        </div>
        <a href="{{ route('ujian.index') }}" class="btn btn-secondary font-weight-bold">Kembali Ke Daftar Ujian</a>
      </div>
    </div>
  @endif

  {{-- Header Info & Timer --}}
  <div class="card bg-primary text-white shadow-sm mb-3" style="border-radius: 12px;">
    <div class="card-body py-3 d-flex justify-content-between align-items-center">
      <div>
        <h4 class="font-weight-bold mb-0">{{ $ujian->judul }}</h4>
        <small>{{ $ujian->mapel->nama_mapel }} &nbsp;|&nbsp; Jumlah Soal: {{ $soalList->count() }}</small>
      </div>
      @if($sisaDetik !== null)
        <div class="text-right">
          <small>Sisa Waktu Pengerjaan:</small>
          <div id="timer-box" class="font-weight-bold" style="font-size: 24px; letter-spacing: 1px;">00:00:00</div>
        </div>
      @endif
    </div>
  </div>

  <div class="row">
    {{-- Lembar Soal --}}
    <div class="col-md-8 mb-4">
      <!-- Mobile Toggle for Navigasi -->
      <button type="button" class="btn btn-info btn-block d-md-none mb-3 font-weight-bold shadow-sm" onclick="$('html, body').animate({scrollTop: $('#navigasi-grid').offset().top - 70}, 400);">
        <i class="fas fa-th mr-1"></i> Buka Daftar Nomor Soal
      </button>
      @foreach($soalList as $index => $s)
        @php
          $j = $jawabanMap->get($s->id);
          $multiChecked = ($s->tipe == 'pg_kompleks' && $j && $j->jawaban_teks) ? explode(',', $j->jawaban_teks) : [];
        @endphp
        <div class="card mb-4 soal-card shadow-sm" id="soal-card-{{ $s->id }}" data-index="{{ $loop->iteration }}" style="border-radius: 14px; border: 1px solid #dee2e6; overflow: hidden; display: {{ $loop->first ? 'block' : 'none' }};">
          {{-- Card Header --}}
          <div class="card-header d-flex justify-content-between align-items-center py-2 px-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-bottom: 1px solid #dee2e6;">
            <span class="font-weight-bold text-dark" style="font-size: 14.5px;">
              <i class="fas fa-question-circle text-primary mr-1"></i>
              Soal No. <strong>{{ $loop->iteration }}</strong> dari {{ $soalList->count() }}
            </span>
            <span class="badge py-1 px-2
              @if($s->tipe == 'pilihan_ganda') badge-primary
              @elseif($s->tipe == 'pg_kompleks') badge-warning text-dark
              @elseif($s->tipe == 'isian') badge-success
              @else badge-secondary @endif"
              style="font-size: 11px; border-radius: 6px;">
              @if($s->tipe == 'pilihan_ganda') <i class="fas fa-dot-circle mr-1"></i>Pilihan Ganda
              @elseif($s->tipe == 'pg_kompleks') <i class="fas fa-check-square mr-1"></i>PG Kompleks
              @elseif($s->tipe == 'isian') <i class="fas fa-pen mr-1"></i>Isian / Essay
              @else <i class="fas fa-paperclip mr-1"></i>Penugasan @endif
            </span>
          </div>

          {{-- Card Body --}}
          <div class="card-body px-4 pt-4 pb-3">

            {{-- Teks Pertanyaan --}}
            <div class="mb-3 text-dark" style="font-size: 15.5px; line-height: 1.8; font-weight: 500;">
              {!! $s->pertanyaan !!}
            </div>

            {{-- Lampiran Gambar --}}
            @if($s->gambar)
              <div class="text-center mb-3">
                <img src="{{ asset($s->gambar) }}" class="img-fluid rounded border shadow-sm" style="max-height: 260px; object-fit: contain;">
              </div>
            @endif

            {{-- Lampiran Audio MP3 --}}
            @if($s->audio)
              <div class="d-flex align-items-center p-3 mb-3 border rounded" style="background: #f0fdf4; border-color: #86efac !important; border-radius: 10px !important;">
                <i class="fas fa-volume-up text-success mr-3" style="font-size: 20px;"></i>
                <div class="flex-grow-1">
                  <div class="font-weight-bold text-success mb-1" style="font-size: 13px;">Putar Audio Soal (Listening):</div>
                  <audio controls src="{{ asset($s->audio) }}" style="width: 100%; height: 36px;"></audio>
                </div>
              </div>
            @endif

            {{-- Lampiran Video --}}
            @if($s->video)
              <div class="mb-3 border rounded p-2" style="background: #fff5f5; border-color: #fca5a5 !important; border-radius: 10px !important;">
                <div class="font-weight-bold text-danger mb-2" style="font-size: 13px;"><i class="fas fa-video mr-1"></i> Pemutar Video Soal:</div>
                @if(strpos($s->video, 'youtube.com') !== false || strpos($s->video, 'youtu.be') !== false)
                  @php $ytUrl = str_replace('watch?v=', 'embed/', $s->video); @endphp
                  <iframe width="100%" height="280" src="{{ $ytUrl }}" frameborder="0" allowfullscreen class="rounded" style="border-radius: 8px;"></iframe>
                @else
                  <video controls src="{{ asset($s->video) }}" style="width: 100%; max-height: 300px; border-radius: 8px;"></video>
                @endif
              </div>
            @endif

            <hr class="my-3">

            {{-- Label Pilih Jawaban --}}
            <div class="mb-2 text-muted" style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
              @if($s->tipe == 'pilihan_ganda') <i class="fas fa-dot-circle mr-1"></i>Pilih Satu Jawaban
              @elseif($s->tipe == 'pg_kompleks') <i class="fas fa-check-square mr-1"></i>Pilih Satu atau Lebih Jawaban Benar
              @elseif($s->tipe == 'isian') <i class="fas fa-pen mr-1"></i>Tulis Jawaban Anda
              @else <i class="fas fa-upload mr-1"></i>Upload File Jawaban @endif
            </div>

            {{-- Form Jawaban PG Biasa --}}
            @if($s->tipe == 'pilihan_ganda')
              <div class="pilihan-wrapper">
                @foreach($s->pilihan as $p)
                  @php $isSelected = $j && $j->pilihan_jawaban_id == $p->id; @endphp
                  <div class="d-flex align-items-start mb-2 p-3 border rounded pilihan-item {{ $isSelected ? 'border-primary' : '' }}"
                    style="cursor: pointer; border-radius: 10px !important; background: {{ $isSelected ? '#eff6ff' : '#fafafa' }}; transition: all 0.15s ease;"
                    onclick="$(this).find('input').prop('checked', true).trigger('change');">
                    <div class="mr-3 mt-1">
                      <input type="radio" id="pilihan_{{ $s->id }}_{{ $p->id }}" name="jawaban_{{ $s->id }}" value="{{ $p->id }}"
                        class="custom-control-input radio-jawaban" data-soal="{{ $s->id }}" {{ $isSelected ? 'checked' : '' }}
                        style="display: none;">
                      <div class="pilihan-circle d-flex align-items-center justify-content-center font-weight-bold"
                        style="width: 32px; height: 32px; border-radius: 50%; border: 2px solid {{ $isSelected ? '#2563eb' : '#adb5bd' }}; background: {{ $isSelected ? '#2563eb' : 'white' }}; color: {{ $isSelected ? 'white' : '#6c757d' }}; font-size: 13px; flex-shrink: 0;">
                        {{ chr(65 + $loop->index) }}
                      </div>
                    </div>
                    <label class="mb-0 w-100" for="pilihan_{{ $s->id }}_{{ $p->id }}" style="cursor: pointer; font-size: 15px; line-height: 1.6;">
                      {{ $p->teks }}
                    </label>
                  </div>
                @endforeach
              </div>

            {{-- Form Jawaban PG Kompleks --}}
            @elseif($s->tipe == 'pg_kompleks')
              <div class="pilihan-wrapper">
                @foreach($s->pilihan as $p)
                  @php $isChecked = in_array($p->id, $multiChecked); @endphp
                  <div class="d-flex align-items-start mb-2 p-3 border rounded {{ $isChecked ? 'border-success' : '' }}"
                    style="cursor: pointer; border-radius: 10px !important; background: {{ $isChecked ? '#f0fdf4' : '#fafafa' }};">
                    <div class="custom-control custom-checkbox mr-2 mt-1">
                      <input type="checkbox" id="chk_pilihan_{{ $s->id }}_{{ $p->id }}"
                        name="jawaban_multi_{{ $s->id }}[]" value="{{ $p->id }}"
                        class="custom-control-input chk-jawaban" data-soal="{{ $s->id }}"
                        {{ $isChecked ? 'checked' : '' }}>
                      <label class="custom-control-label" for="chk_pilihan_{{ $s->id }}_{{ $p->id }}"></label>
                    </div>
                    <label class="mb-0 w-100" for="chk_pilihan_{{ $s->id }}_{{ $p->id }}" style="cursor: pointer; font-size: 15px; line-height: 1.6;">
                      <strong class="mr-1">{{ chr(65 + $loop->index) }}.</strong> {{ $p->teks }}
                    </label>
                  </div>
                @endforeach
              </div>

            {{-- Form Jawaban Essay --}}
            @elseif($s->tipe == 'isian')
              <div class="form-group mb-0">
                <textarea id="essay_{{ $s->id }}" class="form-control essay-jawaban" data-soal="{{ $s->id }}" rows="5"
                  placeholder="Ketik jawaban lengkap di sini..."
                  style="border-radius: 10px; font-size: 15px; line-height: 1.7; border-color: #ced4da; resize: vertical;">{{ $j ? $j->jawaban_teks : '' }}</textarea>
              </div>

            {{-- Form Jawaban Penugasan --}}
            @else
              <div class="form-group mb-2">
                <label class="font-weight-bold text-muted mb-1" style="font-size: 13px;">Catatan / Keterangan:</label>
                <textarea id="essay_{{ $s->id }}" class="form-control essay-jawaban mb-3" data-soal="{{ $s->id }}" rows="3"
                  placeholder="Ketik catatan tambahan di sini..."
                  style="border-radius: 10px; font-size: 14px;">{{ $j ? $j->jawaban_teks : '' }}</textarea>
                <label class="font-weight-bold text-muted mb-1" style="font-size: 13px;">Upload File Jawaban (PDF / Doc / Gambar):</label>
                @if($j && $j->file_jawaban)
                  <div class="mb-2">
                    <a href="{{ asset($j->file_jawaban) }}" target="_blank" class="btn btn-sm btn-outline-info">
                      <i class="fas fa-file-alt mr-1"></i> Lihat File Terunggah
                    </a>
                  </div>
                @endif
                <input type="file" id="file_{{ $s->id }}" class="form-control-file file-jawaban" data-soal="{{ $s->id }}">
              </div>
            @endif

          </div>

          {{-- Card Footer: Status & Navigasi --}}
          <div class="card-footer px-4 py-3" style="background: #f8f9fa; border-top: 1px solid #e9ecef;">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span id="saved-status-{{ $s->id }}" class="small @if($j) text-success font-weight-bold @else text-muted @endif">
                @if($j)
                  <i class="fas fa-check-circle mr-1"></i> Jawaban Tersimpan
                @else
                  <i class="fas fa-circle mr-1" style="font-size: 9px; color: #adb5bd;"></i> Belum Dijawab
                @endif
              </span>
            </div>
            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary font-weight-bold" onclick="navigasiSoal('prev')" {{ $loop->first ? 'disabled' : '' }}>
                    <i class="fas fa-chevron-left mr-1"></i> <span class="d-none d-sm-inline">Sebelumnya</span>
                </button>
                <button type="button" class="btn btn-warning font-weight-bold text-dark" onclick="toggleRagu({{ $s->id }})">
                    <i class="fas fa-question-circle mr-1"></i> Ragu-ragu
                </button>
                <button type="button" class="btn btn-primary font-weight-bold" onclick="navigasiSoal('next')" {{ $loop->last ? 'disabled' : '' }}>
                    <span class="d-none d-sm-inline">Selanjutnya</span> <i class="fas fa-chevron-right ml-1"></i>
                </button>
            </div>
          </div>
        </div>
      @endforeach
    </div>


    {{-- Navigasi Soal & Submit Sidebar --}}
    <div class="col-md-4" id="navigasi-grid">
      <div class="card sticky-top" style="top: 80px; border-radius: 12px; z-index: 10;">
        <div class="card-header bg-light"><h3 class="card-title font-weight-bold"><i class="fas fa-th mr-2"></i>Navigasi Soal</h3></div>
        <div class="card-body">
          <div class="d-flex flex-wrap gap-2 mb-4">
            @foreach($soalList as $s)
              @php $hasAns = $jawabanMap->has($s->id); @endphp
              <button type="button" id="nav-btn-{{ $s->id }}" data-answered="{{ $hasAns ? 'true' : 'false' }}" onclick="showSoal({{ $loop->iteration }})" class="btn btn-sm m-1 @if($hasAns) btn-success @else btn-outline-secondary @endif" style="width: 45px; height: 45px; font-weight: bold;">
                {{ $loop->iteration }}
              </button>
            @endforeach
          </div>

          <hr>

          <form action="{{ route('ujian.selesai', Crypt::encrypt($sesi->id)) }}" method="POST" id="form-selesai">
            @csrf
            <button type="button" class="btn btn-danger btn-block btn-lg font-weight-bold" onclick="konfirmasiSelesai()">
              <i class="fas fa-check-double mr-1"></i> Selesaikan Ujian
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@section('script')
<script>
var totalSoal = {{ $soalList->count() }};
var currentSoalIndex = 1;

function showSoal(index) {
  $('.soal-card').hide();
  $('.soal-card[data-index="' + index + '"]').fadeIn(300);
  currentSoalIndex = index;
  
  // Auto scroll up gently
  $('html, body').animate({scrollTop: $(".card.bg-primary").offset().top - 20}, 300);
}

function navigasiSoal(direction) {
    if (direction === 'next' && currentSoalIndex < totalSoal) {
        showSoal(currentSoalIndex + 1);
    } else if (direction === 'prev' && currentSoalIndex > 1) {
        showSoal(currentSoalIndex - 1);
    }
}

function toggleRagu(soalId) {
    var btn = $('#nav-btn-' + soalId);
    if (btn.hasClass('btn-warning')) {
        // Hapus ragu-ragu
        btn.removeClass('btn-warning text-dark').addClass(btn.data('answered') ? 'btn-success' : 'btn-outline-secondary');
    } else {
        // Set ragu-ragu
        btn.removeClass('btn-success btn-outline-secondary').addClass('btn-warning text-dark');
    }
}

// Auto Save Pilihan Ganda Biasa
$('.radio-jawaban').change(function () {
  var soal_id = $(this).data('soal');
  var pilihan_id = $(this).val();

  // Update visual for all options in this question
  $('#soal-card-' + soal_id + ' .pilihan-item').each(function () {
    var radio = $(this).find('input[type="radio"]');
    var circle = $(this).find('.pilihan-circle');
    var isSelected = radio.prop('checked');

    // Reset all items
    $(this).css('background', '#fafafa').removeClass('border-primary');
    circle.css({
      'border-color': '#adb5bd',
      'background': 'white',
      'color': '#6c757d'
    });
  });

  // Highlight selected
  var selectedItem = $(this).closest('.pilihan-item');
  selectedItem.css('background', '#eff6ff').addClass('border-primary');
  selectedItem.find('.pilihan-circle').css({
    'border-color': '#2563eb',
    'background': '#2563eb',
    'color': 'white'
  });

  saveJawaban(soal_id, pilihan_id, null, null, null);
});

// Auto Save Pilihan Ganda Kompleks
$('.chk-jawaban').change(function () {
  var soal_id = $(this).data('soal');
  var isChecked = $(this).prop('checked');
  var row = $(this).closest('.d-flex.border');

  // Update visual for checkbox row
  if (isChecked) {
    row.css('background', '#f0fdf4').addClass('border-success');
  } else {
    row.css('background', '#fafafa').removeClass('border-success');
  }

  var selected = [];
  $('input[name="jawaban_multi_' + soal_id + '[]"]:checked').each(function () {
    selected.push($(this).val());
  });

  saveJawaban(soal_id, null, selected, null, null);
});

// Auto Save Essay
$('.essay-jawaban').change(function () {
  var soal_id = $(this).data('soal');
  var teks = $(this).val();

  saveJawaban(soal_id, null, null, teks, null);
});

// File Upload Penugasan
$('.file-jawaban').change(function () {
  var soal_id = $(this).data('soal');
  var fileInput = this.files[0];

  if (fileInput) {
    var formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('sesi_id', '{{ $sesi->id }}');
    formData.append('soal_id', soal_id);
    formData.append('file_jawaban', fileInput);

    $.ajax({
      url: "{{ route('ujian.jawaban') }}",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function (data) {
        toastr.success('File jawaban berhasil diunggah!');
        $('#nav-btn-' + soal_id).removeClass('btn-outline-secondary').addClass('btn-success');
        $('#saved-status-' + soal_id).removeClass('text-muted').addClass('text-success font-weight-bold').html('<i class="fas fa-check-circle mr-1"></i> File Tersimpan');
      },
      error: function () {
        toastr.error('Gagal mengunggah file.');
      }
    });
  }
});

function saveJawaban(soal_id, pilihan_id, pilihan_multi, teks, file) {
  $.post("{{ route('ujian.jawaban') }}", {
    _token: '{{ csrf_token() }}',
    sesi_id: '{{ $sesi->id }}',
    soal_id: soal_id,
    pilihan_jawaban_id: pilihan_id,
    pilihan_multi: pilihan_multi,
    jawaban_teks: teks
  }).done(function (data) {
    toastr.success('Jawaban tersimpan.');
    var navBtn = $('#nav-btn-' + soal_id);
    navBtn.data('answered', true);
    
    // Jangan overwrite warna jika sedang mode ragu-ragu
    if (!navBtn.hasClass('btn-warning')) {
        navBtn.removeClass('btn-outline-secondary').addClass('btn-success');
    }

    $('#saved-status-' + soal_id).removeClass('text-muted').addClass('text-success font-weight-bold').html('<i class="fas fa-check-circle mr-1"></i> Jawaban Tersimpan');
  }).fail(function () {
    toastr.error('Gagal menyimpan jawaban.');
  });
}

/* ─── ANTI-CHEAT & TAB SWITCH DETECTION ─── */
var isLocked = {{ $sesi->is_terkunci ? 'true' : 'false' }};
var antiCheatPaused = false; // Flag untuk pause sementara saat dialog konfirmasi

if (!isLocked) {
  document.addEventListener("visibilitychange", function() {
    if (document.hidden && !antiCheatPaused) {
      catatPelanggaran();
    }
  });

  window.addEventListener("blur", function() {
    if (!antiCheatPaused) {
      catatPelanggaran();
    }
  });
}

var lastViolationTime = 0;
function catatPelanggaran() {
  var now = new Date().getTime();
  if (now - lastViolationTime < 3000) return; // debounce 3s
  lastViolationTime = now;

  $.post("{{ route('ujian.pelanggaran') }}", {
    _token: '{{ csrf_token() }}',
    sesi_id: '{{ $sesi->id }}'
  }).done(function (data) {
    if (data.is_terkunci) {
      alert('Peringatan! Anda terdeteksi keluar dari layar ujian berulang kali. Perangkat Anda telah TERKUNCI!');
      location.reload();
    } else {
      toastr.warning('PERINGATAN! Jangan berpindah tab atau keluar dari browser selama ujian. Pelanggaran ke-' + data.jumlah_pelanggaran);
    }
  });
}

// Konfirmasi selesai ujian — pause anti-cheat sebelum dialog confirm
function konfirmasiSelesai() {
  antiCheatPaused = true; // Nonaktifkan anti-cheat sementara
  var yakin = confirm('Apakah Anda yakin telah selesai mengerjakan seluruh soal ujian ini?\n\nJawaban yang belum dijawab tidak akan dinilai.');
  antiCheatPaused = false; // Aktifkan kembali setelah dialog ditutup
  if (yakin) {
    antiCheatPaused = true; // Tetap paused saat submit (halaman akan redirect)
    $('#form-selesai').submit();
  }
}

// Timer Countdown Script
@if($sisaDetik !== null)
var sisaDetik = {{ max(0, $sisaDetik) }};
var timerInterval = setInterval(function () {
  if (sisaDetik <= 0) {
    clearInterval(timerInterval);
    alert('Waktu ujian telah habis! Sistem akan mengirim jawaban secara otomatis.');
    window.location.href = "{{ route('ujian.hasil', Crypt::encrypt($sesi->id)) }}";
    return;
  }
  
  sisaDetik--;
  var hours = Math.floor(sisaDetik / 3600);
  var minutes = Math.floor((sisaDetik % 3600) / 60);
  var seconds = sisaDetik % 60;

  var hStr = (hours < 10 ? '0' : '') + hours;
  var mStr = (minutes < 10 ? '0' : '') + minutes;
  var sStr = (seconds < 10 ? '0' : '') + seconds;

  $('#timer-box').text(hStr + ':' + mStr + ':' + sStr);
}, 1000);
@endif
</script>
@endsection
