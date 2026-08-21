@extends('template_backend.home')
@section('heading', 'Kelola Soal Ujian')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('cbt.index') }}">Ujian Online</a></li>
  <li class="breadcrumb-item active">Kelola Soal</li>
@endsection
@section('content')
<style>
  .cbt-ai-box {
    max-width: 100%;
    overflow: hidden;
  }

  @media (max-width: 768px) {
    .prompt-btn-wrap {
      flex-direction: column !important;
    }
  }
</style>
<div class="col-12">
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
          aria-hidden="true">&times;</span></button>
    </div>
  @endif

  {{-- Card Details --}}
  <div class="card card-primary card-outline mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title"><i class="fas fa-file-alt mr-2"></i>{{ $ujian->judul }}</h3>
      <div>
        @if($ujian->status == 'draft')
          <form action="{{ route('cbt.publish', Crypt::encrypt($ujian->id)) }}" method="POST" class="d-inline">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-paper-plane mr-1"></i> Publikasikan Ke
              Siswa</button>
          </form>
        @elseif($ujian->status == 'published')
          <form action="{{ route('cbt.close', Crypt::encrypt($ujian->id)) }}" method="POST" class="d-inline">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-lock mr-1"></i> Tutup Ujian</button>
          </form>
        @else
          <span class="badge badge-danger p-2"><i class="fas fa-lock mr-1"></i> Ujian Ditutup</span>
        @endif
        <a href="{{ route('cbt.pantau', Crypt::encrypt($ujian->id)) }}"
          class="btn btn-warning btn-sm ml-1 text-white font-weight-bold"><i class="fas fa-broadcast-tower mr-1"></i>
          Pemantauan Live</a>
        <a href="{{ route('cbt.analisa', Crypt::encrypt($ujian->id)) }}"
          class="btn btn-purple btn-sm ml-1 text-white font-weight-bold" style="background-color: #6f42c1;"><i
            class="fas fa-table mr-1"></i> Analisa Jawaban</a>
        <a href="{{ route('cbt.hasil', Crypt::encrypt($ujian->id)) }}" class="btn btn-info btn-sm ml-1"><i
            class="fas fa-poll mr-1"></i> Lihat Hasil</a>
      </div>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-4 mb-1"><strong>Mata Pelajaran:</strong> {{ $ujian->mapel->nama_mapel }}</div>
        <div class="col-md-3 mb-1"><strong>Kelas:</strong> {{ $ujian->kelas->nama_kelas }}</div>
        <div class="col-md-3 mb-1"><strong>Durasi:</strong>
          {{ $ujian->durasi ? $ujian->durasi . ' Menit' : 'Tanpa Batas' }}
        </div>
        <div class="col-md-2 mb-1">
          <strong>Status:</strong>
          @if($ujian->status == 'published')
            <span class="badge badge-success">Published</span>
          @elseif($ujian->status == 'closed')
            <span class="badge badge-danger">Closed</span>
          @else
            <span class="badge badge-secondary">Draft</span>
          @endif
        </div>
      </div>
      @if($ujian->instruksi)
        <div class="alert alert-light border mt-3 mb-0"><strong>Petunjuk Ujian:</strong> {{ $ujian->instruksi }}</div>
      @endif
    </div>
  </div>

  {{-- Card Soal --}}
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title font-weight-bold"><i class="fas fa-layer-group text-primary mr-2"></i>Naskah Soal (Total:
        {{ $ujian->soal->count() }} Soal)
      </h3>
      <div>
        @if(!$ujian->soal->isEmpty())
          <a href="{{ route('cbt.export_word', Crypt::encrypt($ujian->id)) }}"
            class="btn btn-outline-primary btn-sm font-weight-bold mr-1" title="Download Naskah Soal ke Microsoft Word">
            <i class="fas fa-file-word mr-1"></i> Simpan ke Word (.doc)
          </a>
          <a href="{{ route('cbt.export_pdf', Crypt::encrypt($ujian->id)) }}" target="_blank"
            class="btn btn-outline-danger btn-sm font-weight-bold mr-1">
            <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
          </a>
        @endif
        <button type="button" class="btn btn-magic btn-sm btn-gradient-ai mr-1" data-toggle="modal"
          data-target="#aiModal"
          style="background: linear-gradient(135deg, #4338ca 0%, #3b82f6 100%); color: white; border: none; font-size: 13.5px; padding: 6px 14px; border-radius: 8px;">
          <i class="fas fa-sparkles mr-1"></i> Generate Soal Otomatis (AI)
        </button>
        <button type="button" class="btn btn-success btn-sm mr-1" data-toggle="modal" data-target="#importSoalModal" style="border-radius: 8px;">
          <i class="fas fa-file-excel mr-1"></i> Import Excel
        </button>
        <a href="{{ route('cbt.soal.create', Crypt::encrypt($ujian->id)) }}" class="btn btn-primary btn-sm"
          style="border-radius: 8px;"><i class="fas fa-plus mr-1"></i> Tambah Soal Manual</a>
      </div>
    </div>
    <div class="card-body">
      @if($ujian->soal->isEmpty())
        <div class="text-center py-5">
          <i class="fas fa-question-circle text-muted mb-3" style="font-size: 48px;"></i>
          <p class="text-muted">Belum ada soal pada ujian ini. Silakan buat soal secara manual atau gunakan <strong>AI
              Generator</strong>.</p>
        </div>
      @else
        {{-- Navigation Tabs --}}
        <ul class="nav nav-tabs mb-4" id="soalTab" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="pembahasan-tab" data-toggle="tab" href="#tab-pembahasan"
              role="tab"><i class="fas fa-key text-warning mr-1"></i> Soal, Kunci & Pembahasan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="naskah-tab" data-toggle="tab" href="#tab-naskah" role="tab"><i
                class="fas fa-print text-info mr-1"></i> Naskah Soal (Versi Cetak Siswa)</a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="kisikisi-tab" data-toggle="tab" href="#tab-kisikisi" role="tab"><i
                class="fas fa-table text-success mr-1"></i> Kisi-kisi & Matriks Kognitif (Bloom)</a>
          </li>
        </ul>

        <div class="tab-content" id="soalTabContent">
          {{-- Tab 1: Soal, Kunci & Pembahasan --}}
          <div class="tab-pane fade show active" id="tab-pembahasan" role="tabpanel">
            @foreach($ujian->soal as $index => $s)
              <div class="card card-outline card-secondary mb-3" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header d-flex justify-content-between align-items-center py-2 bg-light">
                  <span class="font-weight-bold">
                    Soal No. {{ $s->nomor_urut }}
                    <span class="badge badge-info ml-2">
                      @if($s->tipe == 'pilihan_ganda') Pilihan Ganda
                      @elseif($s->tipe == 'isian') Isian / Essay
                      @else Penugasan / Upload File
                      @endif
                    </span>
                    <span class="badge badge-light border ml-1">Bobot: {{ $s->bobot }} Poin</span>
                  </span>
                  <div>
                    <a href="{{ route('cbt.soal.edit', ['ujian' => Crypt::encrypt($ujian->id), 'soal' => Crypt::encrypt($s->id)]) }}"
                      class="btn btn-warning btn-xs"><i class="fas fa-edit"></i> Edit</a>
                    <form action="{{ route('cbt.soal.destroy', $s->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus soal no. {{ $s->nomor_urut }}?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-xs"><i class="fas fa-trash"></i> Hapus</button>
                    </form>
                  </div>
                </div>
                <div class="card-body">
                  <div class="mb-3 font-weight-bold text-dark" style="font-size: 15px; line-height: 1.6;">
                    {!! $s->pertanyaan !!}
                  </div>

                  @php
                    $hasGambarAiBox = !empty($s->gambar) || preg_match('/data-gen-gambar="1"/', $s->pertanyaan);
                  @endphp

                  @if($hasGambarAiBox)
                    {{-- AI Image Generator Box (Only displayed if Gambar Ilustrasi AI is enabled) --}}
                    <div class="card border mb-3 p-3 shadow-sm cbt-ai-box"
                      style="border-radius: 12px; background-color: #ffffff; max-width: 100%; overflow: hidden;">
                      <div class="text-center p-3 mb-3 border rounded"
                        style="border-style: dashed !important; border-color: #cbd5e1; background-color: #f8fafc; border-radius: 10px;"
                        id="ai-img-box-{{ $s->id }}">
                        @if($s->gambar)
                          <img src="{{ asset($s->gambar) }}" class="img-fluid rounded border shadow-sm"
                            style="max-height: 260px;" id="img-preview-{{ $s->id }}">
                        @else
                          <div id="placeholder-box-{{ $s->id }}" class="py-3">
                            <i class="far fa-image mb-2 text-muted" style="font-size: 38px; color: #94a3b8;"></i>
                            <p class="mb-0 text-secondary" style="font-size: 13.5px; color: #64748b;">
                              Gambar akan digenerate oleh AI. Silakan klik tombol <strong>Buat Gambar AI</strong> di bawah ini
                              untuk menggenerate gambar AI
                            </p>
                          </div>
                          <img src="" class="img-fluid rounded border shadow-sm d-none" style="max-height: 260px;"
                            id="img-preview-{{ $s->id }}">
                        @endif
                      </div>

                      @php
                        $defaultPrompt = "perkebunan teh dataran tinggi terasering";
                        if (preg_match('/data-prompt="([^"]+)"/', $s->pertanyaan, $mP)) {
                          $defaultPrompt = html_entity_decode($mP[1]);
                        }
                        $defaultRef = "National Geographic Indonesia";
                        if (preg_match('/data-ref="([^"]+)"/', $s->pertanyaan, $mR)) {
                          $defaultRef = html_entity_decode($mR[1]);
                        }
                      @endphp

                      <div class="mb-2" style="font-size: 12.5px; color: #64748b; font-style: italic;">
                        Referensi Materi: {{ $defaultRef }}
                      </div>

                      <div
                        class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center mb-2 prompt-btn-wrap"
                        style="gap: 8px;">
                        <div class="flex-grow-1">
                          <input type="text" class="form-control font-italic" id="prompt-input-{{ $s->id }}"
                            value="{{ $defaultPrompt }}" style="border-radius: 8px; font-size: 13.5px; border-color: #cbd5e1;"
                            placeholder="Prompt deskripsi gambar AI...">
                        </div>
                        <div>
                          <button type="button" class="btn btn-primary font-weight-bold text-nowrap px-4 py-2"
                            onclick="generateAiImage({{ $s->id }})" id="btn-gen-ai-{{ $s->id }}"
                            style="background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%); border: none; border-radius: 8px; font-size: 13px; min-width: 160px;">
                            <i class="fas fa-sparkles mr-1"></i> Buat Gambar AI
                          </button>
                        </div>
                      </div>

                      <div class="d-flex flex-wrap mt-1" style="gap: 8px;">
                        <button type="button" class="btn text-white font-weight-bold btn-sm"
                          onclick="searchGoogleImages({{ $s->id }})"
                          style="background-color: #059669; border: none; border-radius: 8px; font-size: 12px; padding: 6px 14px;">
                          <i class="far fa-image mr-1"></i> Gunakan Gambar Google Jika AI Kurang Akurat
                        </button>
                        <button type="button" class="btn text-dark font-weight-bold btn-sm"
                          onclick="copyAndOpenGemini({{ $s->id }})"
                          style="background-color: #e2e8f0; border: none; border-radius: 8px; font-size: 12px; padding: 6px 14px; color: #334155;">
                          <i class="far fa-copy mr-1"></i> Salin Prompt dan Buat Gambar di Gemini
                        </button>
                      </div>
                    </div>
                  @endif

                  @if($s->tipe == 'pilihan_ganda')
                    <div class="row mb-3">
                      @foreach($s->pilihan as $p)
                        <div class="col-md-6 mb-2">
                          <div
                            class="p-2 border rounded @if($p->is_correct) bg-success text-white font-weight-bold @else bg-light @endif">
                            <strong>{{ chr(65 + $loop->index) }}.</strong> {{ $p->teks }}
                            @if($p->is_correct) <i class="fas fa-check-circle float-right mt-1"></i> @endif
                          </div>
                        </div>
                      @endforeach
                    </div>
                  @endif

                  @if($s->pembahasan)
                    <div class="alert alert-light border border-info mb-0" style="border-radius: 10px;">
                      <strong class="text-info"><i class="fas fa-lightbulb mr-1"></i> Kunci & Pembahasan AI:</strong>
                      <p class="mb-0 small text-dark mt-1">{{ $s->pembahasan }}</p>
                    </div>
                  @endif
                </div>
              </div>
            @endforeach
          </div>

          {{-- Tab 2: Naskah Soal (Versi Cetak Siswa) --}}
          <div class="tab-pane fade" id="tab-naskah" role="tabpanel">
            <div class="p-4 bg-white border rounded">
              <div class="text-center mb-4 pb-3 border-bottom">
                <h4 class="font-weight-bold text-uppercase mb-1">NASKAH UJIAN SELEKSI / EVALUASI SISWA</h4>
                <h5 class="text-primary font-weight-bold mb-1">{{ strtoupper($ujian->mapel->nama_mapel) }} —
                  {{ strtoupper($ujian->kelas->nama_kelas) }}
                </h5>
                <span class="text-muted small">Waktu Pengerjaan:
                  {{ $ujian->durasi ? $ujian->durasi . ' Menit' : 'Tanpa Batas Waktu' }}</span>
              </div>

              @foreach($ujian->soal as $index => $s)
                <div class="mb-4 pb-2 border-bottom">
                  <div class="font-weight-bold text-dark mb-2" style="font-size: 15px;">
                    {{ $loop->iteration }}. {!! $s->pertanyaan !!}
                  </div>

                  @if($s->gambar)
                    <div class="mb-3"><img src="{{ asset($s->gambar) }}" class="img-fluid rounded border"
                        style="max-height: 200px;"></div>
                  @endif

                  @if($s->tipe == 'pilihan_ganda')
                    <div class="row pl-3">
                      @foreach($s->pilihan as $p)
                        <div class="col-md-6 mb-2">
                          <span class="font-weight-bold mr-1">{{ $p->kode }}.</span> {{ $p->teks }}
                        </div>
                      @endforeach
                    </div>
                  @elseif($s->tipe == 'isian')
                    <div class="p-3 border rounded bg-light text-muted small">
                      <em>[ Lembar Jawaban Isian Siswa ]</em>
                    </div>
                  @endif
                </div>
              @endforeach
            </div>
          </div>

          {{-- Tab 3: Kisi-kisi & Matriks Kognitif --}}
          <div class="tab-pane fade" id="tab-kisikisi" role="tabpanel">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover">
                <thead class="bg-primary text-white text-center">
                  <tr>
                    <th>No.</th>
                    <th>Bentuk Soal</th>
                    <th>Cakupan Indikator Materi</th>
                    <th>Level Kognitif (Bloom)</th>
                    <th>Tingkat Kesulitan</th>
                    <th>Bobot Poin</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($ujian->soal as $s)
                    <tr>
                      <td class="text-center">{{ $loop->iteration }}</td>
                      <td class="text-center font-weight-bold text-uppercase">{{ str_replace('_', ' ', $s->tipe) }}</td>
                      <td>Indikator Pembelajaran {{ $ujian->mapel->nama_mapel }}</td>
                      <td class="text-center">
                        <span class="badge badge-primary px-2 py-1"><i class="fas fa-brain mr-1"></i> C3 / C4
                          (Menganalisis)</span>
                      </td>
                      <td class="text-center">
                        @if($s->bobot > 1)
                          <span class="badge badge-danger">Sulit (HOTS)</span>
                        @else
                          <span class="badge badge-warning">Sedang</span>
                        @endif
                      </td>
                      <td class="text-center font-weight-bold">{{ $s->bobot }} Poin</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
</div>

{{-- Modal AI Generator (Matching Screenshots 1, 3, & 4) --}}
<div class="modal fade" id="aiModal" tabindex="-1" role="dialog" aria-labelledby="aiModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
      <form action="{{ route('cbt.ai.generate', Crypt::encrypt($ujian->id)) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4" style="background-color: #ffffff;">

          @php
            $namaKelasStr = strtolower(optional($ujian->kelas)->nama_kelas ?? '');
            $defaultFase = 'Fase C';
            $defaultKelasNum = 5;

            if (preg_match('/10|x(?![ivx])/', $namaKelasStr)) {
              $defaultFase = 'Fase E';
              $defaultKelasNum = 10;
            } elseif (preg_match('/11|xi(?![v])/', $namaKelasStr)) {
              $defaultFase = 'Fase F';
              $defaultKelasNum = 11;
            } elseif (preg_match('/12|xii/', $namaKelasStr)) {
              $defaultFase = 'Fase F';
              $defaultKelasNum = 12;
            } elseif (preg_match('/7|vii/', $namaKelasStr)) {
              $defaultFase = 'Fase D';
              $defaultKelasNum = 7;
            } elseif (preg_match('/8|viii/', $namaKelasStr)) {
              $defaultFase = 'Fase D';
              $defaultKelasNum = 8;
            } elseif (preg_match('/9|ix/', $namaKelasStr)) {
              $defaultFase = 'Fase D';
              $defaultKelasNum = 9;
            } elseif (preg_match('/1|i(?![vx])/', $namaKelasStr)) {
              $defaultFase = 'Fase A';
              $defaultKelasNum = 1;
            } elseif (preg_match('/2|ii(?![i])/', $namaKelasStr)) {
              $defaultFase = 'Fase A';
              $defaultKelasNum = 2;
            } elseif (preg_match('/3|iii/', $namaKelasStr)) {
              $defaultFase = 'Fase B';
              $defaultKelasNum = 3;
            } elseif (preg_match('/4|iv/', $namaKelasStr)) {
              $defaultFase = 'Fase B';
              $defaultKelasNum = 4;
            } elseif (preg_match('/5|v(?![i])/', $namaKelasStr)) {
              $defaultFase = 'Fase C';
              $defaultKelasNum = 5;
            } elseif (preg_match('/6|vi(?![i])/', $namaKelasStr)) {
              $defaultFase = 'Fase C';
              $defaultKelasNum = 6;
            }
          @endphp

          {{-- INTEGRASI SINKRONISASI RPP / MODUL AJAR --}}
          <div class="alert alert-light border p-3 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between shadow-sm" style="border-radius: 12px; background: #f0f9ff !important; border-color: #bae6fd !important;">
            <div class="d-flex align-items-center mb-2 mb-md-0">
              <div style="width: 42px; height: 42px; background: linear-gradient(135deg, #0284c7, #2563eb); color: #fff; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-right: 12px; box-shadow: 0 4px 10px rgba(2, 132, 199, 0.3);">
                <i class="fas fa-link"></i>
              </div>
              <div>
                <strong class="text-dark d-block" style="font-size: 13.5px;"><i class="fas fa-magic text-primary mr-1"></i> Sinkronisasi Otomatis dengan RPP / Modul Ajar</strong>
                <span class="small text-muted" style="font-size: 11.5px;">Pilih dokumen RPP agar butir soal, CP, dan tingkat kognitif otomatis selaras dengan materi kelas.</span>
              </div>
            </div>
            <div class="col-md-5 px-0">
              <select name="rpp_id" id="rpp_sync_select" class="form-control bg-white" onchange="syncFromRpp(this)" style="border-radius: 8px; border-color: #0284c7; font-weight: 600; height: 42px !important; line-height: 1.5 !important; padding: 6px 12px !important; font-size: 13.5px !important;">
                <option value="">-- Pilih RPP untuk Sinkronisasi Otomatis --</option>
                @if(isset($rpps) && count($rpps) > 0)
                  @foreach($rpps as $r)
                    <option value="{{ $r->id }}" 
                      data-topik="{{ $r->topik ?: $r->judul }}" 
                      data-mapel="{{ $r->mapel->nama_mapel ?? '' }}"
                      data-fase="{{ $r->fase }}" 
                      data-kelas="{{ $r->kelas }}"
                      data-konten="{{ substr(strip_tags($r->konten ?? ''), 0, 1000) }}">
                      📄 {{ $r->judul }} ({{ $r->kelas ?? 'Semua' }})
                    </option>
                  @endforeach
                @else
                  <option value="" disabled>Belum ada RPP tersimpan (Bisa dibuat di Menu RPP)</option>
                @endif
              </select>
            </div>
          </div>

          {{-- SECTION 1: IDENTITAS & MATERI KONTEKS (Matching SS 1) --}}
          <div class="row border-bottom pb-4 mb-4">
            {{-- Left Column: IDENTITAS --}}
            <div class="col-md-6 border-right pr-md-4">
              <div class="d-flex align-items-center mb-3">
                <i class="fas fa-book-open text-primary mr-2" style="font-size: 16px;"></i>
                <h6 class="font-weight-bold text-uppercase text-primary mb-0" style="letter-spacing: 0.5px;">IDENTITAS
                </h6>
              </div>
              <div class="form-group mb-3">
                <label class="small text-muted font-weight-bold uppercase mb-1" style="font-size: 11px;">MATA PELAJARAN</label>
                <input type="text" name="nama_mapel_custom" class="form-control form-control-lg bg-white"
                  placeholder="Mata Pelajaran (Contoh: Bahasa Indonesia)" value="{{ $ujian->mapel->nama_mapel }}"
                  required style="border-radius: 10px; font-size: 14px; border-color: #e2e8f0;">
              </div>
              <div class="form-group mb-3">
                <label class="small text-muted font-weight-bold uppercase mb-1" style="font-size: 11px;">TOPIK / JUDUL MATERI SPESIFIK</label>
                <input type="text" name="topik" class="form-control form-control-lg bg-white"
                  placeholder="Topik Spesifik (Contoh: Teks Laporan Hasil Observasi / Majas / Teks Puisi)"
                  style="border-radius: 10px; font-size: 14px; border-color: #e2e8f0;">
              </div>
              <div class="form-group mb-3">
                <label class="small text-muted font-weight-bold uppercase mb-1" style="font-size: 11px;">FASE KURIKULUM
                  MERDEKA</label>
                <select id="fase_select" name="fase" class="form-control form-control-lg bg-white"
                  onchange="updateKelasByFase()" style="border-radius: 10px; font-size: 14px; border-color: #e2e8f0;">
                  <option value="Fase A" {{ $defaultFase == 'Fase A' ? 'selected' : '' }}>Fase A (Kelas 1 - 2 SD)</option>
                  <option value="Fase B" {{ $defaultFase == 'Fase B' ? 'selected' : '' }}>Fase B (Kelas 3 - 4 SD)</option>
                  <option value="Fase C" {{ $defaultFase == 'Fase C' ? 'selected' : '' }}>Fase C (Kelas 5 - 6 SD)</option>
                  <option value="Fase D" {{ $defaultFase == 'Fase D' ? 'selected' : '' }}>Fase D (Kelas 7 - 9 SMP)
                  </option>
                  <option value="Fase E" {{ $defaultFase == 'Fase E' ? 'selected' : '' }}>Fase E (Kelas 10 SMA/SMK)
                  </option>
                  <option value="Fase F" {{ $defaultFase == 'Fase F' ? 'selected' : '' }}>Fase F (Kelas 11 - 12 SMA/SMK)
                  </option>
                </select>
              </div>
              <div class="form-group mb-2">
                <label class="small text-muted font-weight-bold uppercase mb-1" style="font-size: 11px;">TINGKAT
                  KELAS</label>
                <select id="tingkat_kelas_select" name="tingkat_kelas" class="form-control form-control-lg bg-white"
                  style="border-radius: 10px; font-size: 14px; border-color: #e2e8f0;">
                  {{-- Filled automatically via JavaScript --}}
                </select>
              </div>
              <div class="p-2 bg-light border rounded" style="border-radius: 8px; font-size: 12px;" id="fase-info-box">
                <i class="fas fa-info-circle text-info mr-1"></i> <span id="fase-info-text">Fase Kurikulum
                  Merdeka</span>
              </div>
            </div>

            {{-- Right Column: MATERI & KONTEKS --}}
            <div class="col-md-6 pl-md-4 mt-3 mt-md-0">
              <div class="d-flex align-items-center mb-3">
                <i class="far fa-clipboard text-primary mr-2" style="font-size: 16px;"></i>
                <h6 class="font-weight-bold text-uppercase text-primary mb-0" style="letter-spacing: 0.5px;">MATERI &
                  KONTEKS</h6>
              </div>
              <div class="form-group mb-3">
                <textarea name="materi_detail" class="form-control bg-white" rows="3"
                  placeholder="Tuliskan topik utama atau cakupan materi secara detail."
                  style="border-radius: 10px; font-size: 14px; border-color: #e2e8f0; resize: none;"></textarea>
              </div>
              <div class="border rounded p-3 text-center bg-white"
                style="border: 2px dashed #cbd5e1 !important; border-radius: 12px; cursor: pointer;"
                onclick="document.getElementById('file_referensi_input').click();">
                <i class="far fa-file-alt text-secondary mb-1" style="font-size: 24px;"></i>
                <div class="font-weight-bold text-dark" style="font-size: 13px;">Unggah File Referensi (Opsional)</div>
                <span class="small text-muted font-italic d-block" style="font-size: 11px; color: #94a3b8;">* Format
                  paling didukung yaitu .txt</span>
                <input type="file" id="file_referensi_input" name="file_referensi" class="d-none"
                  onchange="updateFileName(this)">
                <span id="selected-file-name" class="badge badge-info mt-1 d-none"></span>
              </div>
            </div>
          </div>

          {{-- SECTION 2: KONFIGURASI TIPE SOAL & LEVEL KOGNITIF (Matching SS 3 & SS 4) --}}
          <div class="row">
            {{-- Left Column: KONFIGURASI TIPE SOAL --}}
            <div class="col-md-6 border-right pr-md-4">
              <div class="d-flex align-items-center mb-3">
                <i class="fas fa-sliders-h text-primary mr-2" style="font-size: 16px;"></i>
                <h6 class="font-weight-bold text-uppercase text-primary mb-0" style="letter-spacing: 0.5px;">KONFIGURASI
                  TIPE SOAL</h6>
              </div>

              <div class="form-group mb-3">
                <label class="small text-muted font-weight-bold text-uppercase mb-1" style="font-size: 11px;">JENIS
                  SOAL</label>
                <select id="tipe_soal" name="tipe_soal" class="form-control form-control-lg bg-white"
                  style="border-radius: 10px; font-size: 14px; border-color: #e2e8f0;">
                  <option value="pilihan_ganda" selected>Pilihan Ganda</option>
                  <option value="benar_salah">Benar Salah</option>
                  <option value="isian">Isian / Essay</option>
                  <option value="listening_en">Listening Comprehension (English)</option>
                  <option value="penugasan">Penugasan / Upload File</option>
                </select>
              </div>

              <div class="form-group mb-3">
                <label class="small text-muted font-weight-bold text-uppercase mb-1" style="font-size: 11px;">JUMLAH
                  OPSI / PERNYATAAN</label>
                <select id="jumlah_opsi" name="jumlah_opsi" class="form-control form-control-lg bg-white"
                  style="border-radius: 10px; font-size: 14px; border-color: #e2e8f0;">
                  <option value="4" selected>4 Opsi/Pernyataan</option>
                  <option value="5">5 Opsi/Pernyataan</option>
                </select>
              </div>

              <div class="form-group mb-0">
                <label class="small text-muted font-weight-bold text-uppercase mb-2" style="font-size: 11px;">DISTRIBUSI
                  KESULITAN</label>

                <div class="d-flex align-items-center justify-content-between border rounded p-2 mb-2 bg-white"
                  style="border-radius: 10px; border-color: #e2e8f0;">
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="dist_mudah" name="dist_mudah" value="1"
                      onchange="toggleDistInput('mudah')">
                    <label class="custom-control-label font-weight-bold text-dark" for="dist_mudah"
                      style="font-size: 13.5px;">Mudah</label>
                  </div>
                  <div class="d-flex align-items-center dist-input-wrap d-none" id="wrap-mudah">
                    <span class="small text-muted font-weight-bold mr-2" style="font-size: 11px;">JUMLAH SOAL:</span>
                    <input type="number" name="jumlah_mudah" class="form-control form-control-sm text-center" value="1"
                      min="1" max="20" style="width: 60px; border-radius: 6px;">
                  </div>
                </div>

                <div class="d-flex align-items-center justify-content-between border rounded p-2 mb-2 bg-white"
                  style="border-radius: 10px; border-color: #e2e8f0;">
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="dist_sedang" name="dist_sedang" value="1"
                      onchange="toggleDistInput('sedang')">
                    <label class="custom-control-label font-weight-bold text-dark" for="dist_sedang"
                      style="font-size: 13.5px;">Sedang</label>
                  </div>
                  <div class="d-flex align-items-center dist-input-wrap d-none" id="wrap-sedang">
                    <span class="small text-muted font-weight-bold mr-2" style="font-size: 11px;">JUMLAH SOAL:</span>
                    <input type="number" name="jumlah_sedang" class="form-control form-control-sm text-center" value="2"
                      min="1" max="20" style="width: 60px; border-radius: 6px;">
                  </div>
                </div>

                <div class="d-flex align-items-center justify-content-between border rounded p-2 bg-white"
                  style="border-radius: 10px; border-color: #e2e8f0;">
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="dist_sulit" name="dist_sulit" value="1"
                      onchange="toggleDistInput('sulit')">
                    <label class="custom-control-label font-weight-bold text-dark" for="dist_sulit"
                      style="font-size: 13.5px;">Sulit</label>
                  </div>
                  <div class="d-flex align-items-center dist-input-wrap d-none" id="wrap-sulit">
                    <span class="small text-muted font-weight-bold mr-2" style="font-size: 11px;">JUMLAH SOAL:</span>
                    <input type="number" name="jumlah_sulit" class="form-control form-control-sm text-center" value="2"
                      min="1" max="20" style="width: 60px; border-radius: 6px;">
                  </div>
                </div>
              </div>
            </div>

            {{-- Right Column: LEVEL KOGNITIF & FITUR TAMBAHAN --}}
            <div class="col-md-6 pl-md-4 mt-3 mt-md-0 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex align-items-center mb-3">
                  <i class="fas fa-sparkles text-primary mr-2" style="font-size: 16px;"></i>
                  <h6 class="font-weight-bold text-uppercase text-primary mb-0" style="letter-spacing: 0.5px;">LEVEL
                    KOGNITIF & FITUR TAMBAHAN</h6>
                </div>

                <label class="small text-muted font-weight-bold text-uppercase mb-2" style="font-size: 11px;">PILIH
                  LEVEL KOGNITIF</label>
                <div class="row row-cols-3 g-2 mb-3 text-center">
                  @php
                    $bloomLevels = [
                      'C1' => ['MENGINGAT', false],
                      'C2' => ['MEMAHAMI', false],
                      'C3' => ['MENERAPKAN', false],
                      'C4' => ['MENGANALISIS', false],
                      'C5' => ['MENGEVALUASI', false],
                      'C6' => ['MENCIPTA', false],
                    ];
                  @endphp
                  @foreach($bloomLevels as $code => $info)
                    <div class="col mb-2">
                      <div
                        class="cbt-bloom-card p-2 border rounded text-center {{ $info[1] ? 'bg-primary text-white font-weight-bold' : 'bg-white text-muted' }}"
                        style="border-radius: 10px; border-color: #e2e8f0; cursor: pointer; transition: all 0.2s;"
                        onclick="toggleBloomCard(this)">
                        <input type="checkbox" name="level_kognitif[]" value="{{ $code }}" {{ $info[1] ? 'checked' : '' }}
                          class="d-none">
                        <div class="font-weight-bold h6 mb-0">{{ $code }}</div>
                        <div style="font-size: 9px;" class="text-uppercase">{{ $info[0] }}</div>
                      </div>
                    </div>
                  @endforeach
                </div>

                <label class="small text-muted font-weight-bold text-uppercase mb-2" style="font-size: 11px;">FITUR
                  TAMBAHAN</label>

                <div class="border rounded p-3 mb-2 bg-white" style="border-radius: 10px; border-color: #e2e8f0;">
                  <div class="d-flex align-items-center justify-content-between">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" id="gen_gambar" name="gen_gambar" value="1"
                        onchange="toggleFeatureRow('gambar')">
                      <label class="custom-control-label font-weight-bold text-dark" for="gen_gambar"
                        style="font-size: 13.5px;">
                        <i class="far fa-image text-primary mr-1"></i> Gambar Ilustrasi AI
                      </label>
                    </div>
                  </div>
                  <div class="row align-items-center mt-2 pt-2 border-top d-none" id="row-gambar">
                    <div class="col-7">
                      <span class="small text-muted font-weight-bold" style="font-size: 10px;">GAYA VISUAL:</span>
                      <select name="gaya_visual" class="form-control form-control-sm mt-1" style="border-radius: 6px;">
                        <option value="Ilustrasi Edukasi">Ilustrasi Edukasi</option>
                        <option value="Diagram Minimalis">Diagram Minimalis</option>
                        <option value="Infografis Vektor">Infografis Vektor</option>
                      </select>
                    </div>
                    <div class="col-5">
                      <span class="small text-muted font-weight-bold" style="font-size: 10px;">JUMLAH:</span>
                      <input type="number" name="jumlah_gambar" class="form-control form-control-sm text-center mt-1"
                        value="2" min="1" max="10" style="border-radius: 6px;">
                    </div>
                  </div>
                </div>

                <div class="border rounded p-3 mb-3 bg-white" style="border-radius: 10px; border-color: #e2e8f0;">
                  <div class="d-flex align-items-center justify-content-between">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" id="gen_wacana" name="gen_wacana" value="1"
                        onchange="toggleFeatureRow('wacana')">
                      <label class="custom-control-label font-weight-bold text-dark" for="gen_wacana"
                        style="font-size: 13.5px;">
                        <i class="far fa-file-alt text-info mr-1"></i> Teks Wacana (Literasi)
                      </label>
                    </div>
                    <div class="d-flex align-items-center d-none" id="row-wacana">
                      <span class="small text-muted font-weight-bold mr-2" style="font-size: 10px;">JUMLAH
                        WACANA:</span>
                      <input type="number" name="jumlah_wacana" class="form-control form-control-sm text-center"
                        value="1" min="1" max="5" style="width: 50px; border-radius: 6px;">
                    </div>
                  </div>
                </div>
              </div>

              <button type="submit" class="btn btn-primary btn-block py-3 font-weight-bold shadow-sm mt-3"
                style="background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%); border: none; border-radius: 12px; font-size: 15px;">
                + Tambahkan ke Daftar Struktur
              </button>
            </div>
          </div>

        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="importSoalModal" tabindex="-1" role="dialog" aria-labelledby="importSoalModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="importSoalModalLabel"><i class="fas fa-file-excel mr-2"></i> Import Soal dari Excel</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('cbt.soal.import', Crypt::encrypt($ujian->id)) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="alert alert-info small">
            Silakan unduh template excel terlebih dahulu dan sesuaikan isian soal dengan format template sebelum melakukan import.
          </div>
          <div class="text-center mb-4">
            <a href="{{ route('cbt.soal.template', Crypt::encrypt($ujian->id)) }}" class="btn btn-outline-primary btn-sm">
              <i class="fas fa-download mr-1"></i> Download Template Excel
            </a>
          </div>
          <div class="form-group">
            <label for="file_excel" class="font-weight-bold">Pilih File Excel (.xlsx / .xls)</label>
            <input type="file" class="form-control" name="file_excel" id="file_excel" required accept=".xlsx, .xls">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success"><i class="fas fa-upload mr-1"></i> Import Data</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('script')
  <script>
    $('#CbtGuru').addClass('active');
    $('#CbtAdmin').addClass('active');
    $('#NilaiGuru').addClass('active');

    var faseKelasMapping = {
      'Fase A': [1, 2],
      'Fase B': [3, 4],
      'Fase C': [5, 6],
      'Fase D': [7, 8, 9],
      'Fase E': [10],
      'Fase F': [11, 12]
    };

    var faseDescription = {
      'Fase A': 'Fase A mencakup Kurikulum SD/MI Kelas 1 dan Kelas 2',
      'Fase B': 'Fase B mencakup Kurikulum SD/MI Kelas 3 dan Kelas 4',
      'Fase C': 'Fase C mencakup Kurikulum SD/MI Kelas 5 dan Kelas 6',
      'Fase D': 'Fase D mencakup Kurikulum SMP/MTs Kelas 7, 8, dan 9',
      'Fase E': 'Fase E mencakup Kurikulum SMA/SMK/MA Kelas 10',
      'Fase F': 'Fase F mencakup Kurikulum SMA/SMK/MA Kelas 11 dan 12'
    };

    function updateKelasByFase(initialClass) {
      var selectedFase = $('#fase_select').val();
      var kelasSelect = $('#tingkat_kelas_select');
      var allowedClasses = faseKelasMapping[selectedFase] || [5, 6];

      var currentVal = parseInt((kelasSelect.val() || '').replace('Kelas ', ''));
      var targetClass = initialClass || currentVal || allowedClasses[0];

      kelasSelect.empty();
      allowedClasses.forEach(function (k) {
        var isSelected = (k === targetClass || (allowedClasses.indexOf(targetClass) === -1 && k === allowedClasses[0]));
        kelasSelect.append('<option value="Kelas ' + k + '" ' + (isSelected ? 'selected' : '') + '>Kelas ' + k + '</option>');
      });

      $('#fase-info-text').text(faseDescription[selectedFase] || '');
    }

    $(document).ready(function () {
      updateKelasByFase({{ $defaultKelasNum }});
    });

    function updateFileName(input) {
      if (input.files && input.files[0]) {
        $('#selected-file-name').text('📁 ' + input.files[0].name).removeClass('d-none');
      }
    }

    function toggleDistInput(type) {
      var cb = document.getElementById('dist_' + type);
      var wrap = document.getElementById('wrap-' + type);
      if (cb && wrap) {
        if (cb.checked) {
          wrap.classList.remove('d-none');
        } else {
          wrap.classList.add('d-none');
        }
      }
    }

    function toggleBloomCard(card) {
      var checkbox = $(card).find('input[type="checkbox"]');
      var isChecked = !checkbox.prop('checked');
      checkbox.prop('checked', isChecked);
      if (isChecked) {
        $(card).removeClass('bg-white text-muted').addClass('bg-primary text-white font-weight-bold');
      } else {
        $(card).removeClass('bg-primary text-white font-weight-bold').addClass('bg-white text-muted');
      }
    }

    function toggleFeatureRow(type) {
      var cb = document.getElementById('gen_' + type);
      var row = document.getElementById('row-' + type);
      if (cb && row) {
        if (cb.checked) {
          row.classList.remove('d-none');
        } else {
          row.classList.add('d-none');
        }
      }
    }

    function generateAiImage(soalId) {
      var promptVal = $('#prompt-input-' + soalId).val();
      var btn = $('#btn-gen-ai-' + soalId);
      btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Generating...');

      $.ajax({
        url: '/cbt/soal/' + soalId + '/generate-image-ai',
        method: 'POST',
        data: {
          _token: '{{ csrf_token() }}',
          prompt: promptVal
        },
        success: function (res) {
          btn.prop('disabled', false).html('<i class="fas fa-sparkles mr-1"></i> Buat Gambar AI');
          if (res.status === 'success') {
            $('#placeholder-box-' + soalId).addClass('d-none');
            $('#img-preview-' + soalId).attr('src', res.image_url).removeClass('d-none');
          }
        },
        error: function () {
          btn.prop('disabled', false).html('<i class="fas fa-sparkles mr-1"></i> Buat Gambar AI');
          alert('Gagal menggenerate gambar AI.');
        }
      });
    }

    function searchGoogleImages(soalId) {
      var promptVal = $('#prompt-input-' + soalId).val();
      var url = 'https://www.google.com/search?tbm=isch&q=' + encodeURIComponent(promptVal);
      window.open(url, '_blank');
    }

    function copyAndOpenGemini(soalId) {
      var promptVal = $('#prompt-input-' + soalId).val();
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(promptVal);
      } else {
        var temp = $('<input>');
        $('body').append(temp);
        temp.val(promptVal).select();
        document.execCommand('copy');
        temp.remove();
      }
      alert('Prompt disalin: "' + promptVal + '"\n\nMengarahkan ke Gemini AI...');
      window.open('https://gemini.google.com', '_blank');
    }

    function syncFromRpp(selectEl) {
      var opt = selectEl.options[selectEl.selectedIndex];
      if (!opt || !opt.value) return;

      var topik = opt.getAttribute('data-topik') || '';
      var mapel = opt.getAttribute('data-mapel') || '';
      var fase = opt.getAttribute('data-fase') || '';
      var kelas = opt.getAttribute('data-kelas') || '';
      var konten = opt.getAttribute('data-konten') || '';

      if (topik) {
        $('input[name="topik"]').val(topik);
      }
      if (mapel && $('input[name="nama_mapel_custom"]').length) {
        $('input[name="nama_mapel_custom"]').val(mapel);
      }
      if (fase) {
        $('#fase_select').val(fase).trigger('change');
      }
      if (konten) {
        $('textarea[name="materi_detail"]').val("Rujukan RPP: " + opt.text.trim() + "\nRingkasan Capaian Pembelajaran & Materi:\n" + konten);
      }

      if (typeof toastr !== 'undefined') {
        toastr.success("Data berhasil disinkronkan dari " + opt.text.trim(), "⚡ RPP Terhubung");
      }
    }
  </script>
@endsection