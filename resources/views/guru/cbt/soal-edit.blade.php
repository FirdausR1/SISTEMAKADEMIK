@extends('template_backend.home')
@section('heading', 'Edit Soal')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('cbt.index') }}">Ujian Online</a></li>
  <li class="breadcrumb-item"><a href="{{ route('cbt.show', Crypt::encrypt($ujian->id)) }}">Kelola Soal</a></li>
  <li class="breadcrumb-item active">Edit Soal</li>
@endsection
@section('content')
<div class="col-md-12">
  <div class="card card-warning">
    <div class="card-header"><h3 class="card-title">Edit Soal No. {{ $soal->nomor_urut }}</h3></div>
    <form action="{{ route('cbt.soal.update', $soal->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="card-body">
        <div class="form-group">
          <label>Tipe Soal:</label>
          <input type="text" class="form-control font-weight-bold" value="{{ strtoupper(str_replace('_', ' ', $soal->tipe)) }}" disabled style="width: 250px;">
        </div>

        <div class="form-group">
          <label for="pertanyaan">Isi Pertanyaan / Soal <span class="text-danger">*</span></label>
          <textarea id="pertanyaan" name="pertanyaan" class="form-control" rows="4" required>{{ $soal->pertanyaan }}</textarea>
        </div>

        {{-- Section Attachments Multimedia --}}
        <div class="card card-outline card-info p-3 mb-3 bg-light">
          <h6 class="font-weight-bold mb-3"><i class="fas fa-paperclip mr-1"></i> Lampiran Multimedia (Gambar, MP3, Video)</h6>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-0">
                <label for="gambar"><i class="fas fa-image mr-1 text-primary"></i> Foto / Gambar</label>
                @if($soal->gambar)
                  <div class="mb-2"><img src="{{ asset($soal->gambar) }}" class="img-fluid rounded border" style="max-height: 120px;"></div>
                @endif
                <input type="file" id="gambar" name="gambar" class="form-control-file" accept="image/*">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-0">
                <label for="audio"><i class="fas fa-music mr-1 text-success"></i> Audio (MP3)</label>
                @if($soal->audio)
                  <div class="mb-2"><audio controls src="{{ asset($soal->audio) }}" style="width: 100%; height: 35px;"></audio></div>
                @endif
                <input type="file" id="audio" name="audio" class="form-control-file" accept="audio/*">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-0">
                <label for="video_file"><i class="fas fa-video mr-1 text-danger"></i> Video</label>
                @if($soal->video)
                  <div class="mb-2"><small class="text-muted">Video terpasang: {{ $soal->video }}</small></div>
                @endif
                <input type="file" id="video_file" name="video_file" class="form-control-file mb-1" accept="video/*">
                <input type="text" name="video_url" value="{{ $soal->video }}" class="form-control form-control-sm" placeholder="Atau paste URL YouTube / Video">
              </div>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="pembahasan">Pembahasan / Penjelasan Kunci (Opsional)</label>
          <textarea id="pembahasan" name="pembahasan" class="form-control" rows="2">{{ $soal->pembahasan }}</textarea>
        </div>

        <div class="form-group">
          <label for="bobot">Bobot Poin Soal <span class="text-danger">*</span></label>
          <input type="number" id="bobot" name="bobot" class="form-control" value="{{ $soal->bobot }}" min="1" required style="width: 120px;">
        </div>

        @if(in_array($soal->tipe, ['pilihan_ganda', 'pg_kompleks']))
          @php
            $pilihanMap = $soal->pilihan->keyBy('kode');
            $kunciKey = optional($soal->kunciJawaban)->kode ?? 'A';
            $kunciMultiArray = $soal->kunciJawabanKompleks->pluck('kode')->toArray();
          @endphp
          @php
            $pilihanCodes = ['A', 'B', 'C', 'D'];
            if(isset($pilihanMap['E']) || $soal->pilihan->count() >= 5) {
              $pilihanCodes[] = 'E';
            }
          @endphp
          <div id="section-pg" class="mt-4 border-top pt-3">
            <h5 class="font-weight-bold mb-3">Pilihan Jawaban & Kunci</h5>
            
            @foreach($pilihanCodes as $kode)
              <div class="form-group row align-items-center mb-2">
                <label class="col-sm-1 col-form-label text-center font-weight-bold">{{ $kode }}.</label>
                <div class="col-sm-9">
                  <input type="text" name="pilihan[{{ $kode }}]" value="{{ isset($pilihanMap[$kode]) ? $pilihanMap[$kode]->teks : '' }}" class="form-control" placeholder="Isi Pilihan {{ $kode }}">
                </div>
                @if($soal->tipe == 'pg_kompleks')
                  <div class="col-sm-2">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" name="kunci_jawaban_multi[]" value="{{ $kode }}" id="chk_{{ $kode }}" class="custom-control-input" @if(in_array($kode, $kunciMultiArray)) checked @endif>
                      <label class="custom-control-label font-weight-bold text-success" for="chk_{{ $kode }}">Kunci Benar</label>
                    </div>
                  </div>
                @endif
              </div>
            @endforeach

            @if($soal->tipe == 'pilihan_ganda')
              <div class="form-group mt-3">
                <label for="kunci_jawaban" class="font-weight-bold">Pilih Kunci Jawaban Yang Benar <span class="text-danger">*</span></label>
                <select id="kunci_jawaban" name="kunci_jawaban" class="form-control" style="width: 150px;">
                  @foreach($pilihanCodes as $kode)
                    <option value="{{ $kode }}" @if($kunciKey == $kode) selected @endif>Jawaban {{ $kode }}</option>
                  @endforeach
                </select>
              </div>
            @endif
          </div>
        @endif
      </div>

      <div class="card-footer d-flex justify-content-between">
        <a href="{{ route('cbt.show', Crypt::encrypt($ujian->id)) }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        <button type="submit" class="btn btn-warning"><i class="fas fa-save mr-1"></i> Update Soal</button>
      </div>
    </form>
  </div>
</div>
@endsection
