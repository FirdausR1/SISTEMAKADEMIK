@extends('template_backend.home')
@section('heading', 'Tambah Soal Manual')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('cbt.index') }}">Ujian Online</a></li>
  <li class="breadcrumb-item"><a href="{{ route('cbt.show', Crypt::encrypt($ujian->id)) }}">Kelola Soal</a></li>
  <li class="breadcrumb-item active">Tambah Soal</li>
@endsection
@section('content')
<div class="col-md-12">
  <div class="card card-primary">
    <div class="card-header"><h3 class="card-title">Tambah Soal Manual — {{ $ujian->judul }}</h3></div>
    <form action="{{ route('cbt.soal.store', Crypt::encrypt($ujian->id)) }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="card-body">
        <div class="form-group">
          <label for="tipe">Tipe Soal <span class="text-danger">*</span></label>
          <select id="tipe" name="tipe" class="form-control font-weight-bold" required onchange="toggleTipeSoal(this.value)">
            <option value="pilihan_ganda">Pilihan Ganda (1 Jawaban Benar)</option>
            <option value="pg_kompleks">Pilihan Ganda Kompleks (Bisa >1 Jawaban Benar / Centang AKM)</option>
            <option value="isian">Isian / Essay</option>
            <option value="penugasan">Penugasan / Upload File</option>
          </select>
        </div>

        <div class="form-group">
          <label for="pertanyaan">Isi Pertanyaan / Soal <span class="text-danger">*</span></label>
          <textarea id="pertanyaan" name="pertanyaan" class="form-control" rows="4" placeholder="Tuliskan pertanyaan soal di sini..." required></textarea>
        </div>

        {{-- Section Attachments Multimedia --}}
        <div class="card card-outline card-info p-3 mb-3 bg-light">
          <h6 class="font-weight-bold mb-3"><i class="fas fa-paperclip mr-1"></i> Lampiran Multimedia (Gambar, MP3, Video)</h6>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-0">
                <label for="gambar"><i class="fas fa-image mr-1 text-primary"></i> File Foto / Gambar</label>
                <input type="file" id="gambar" name="gambar" class="form-control-file" accept="image/*">
                <small class="form-text text-muted">JPG, PNG, GIF</small>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-0">
                <label for="audio"><i class="fas fa-music mr-1 text-success"></i> File Audio (MP3)</label>
                <input type="file" id="audio" name="audio" class="form-control-file" accept="audio/*">
                <small class="form-text text-muted">MP3, WAV, OGG (Listening)</small>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-0">
                <label for="video_file"><i class="fas fa-video mr-1 text-danger"></i> File / Link Video</label>
                <input type="file" id="video_file" name="video_file" class="form-control-file mb-1" accept="video/*">
                <input type="text" name="video_url" class="form-control form-control-sm" placeholder="Atau paste URL YouTube / Video">
              </div>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="pembahasan">Pembahasan / Penjelasan Kunci (Opsional)</label>
          <textarea id="pembahasan" name="pembahasan" class="form-control" rows="2" placeholder="Penjelasan rinci mengapa jawaban ini benar (untuk evaluasi siswa)..."></textarea>
        </div>

        <div class="form-group">
          <label for="bobot">Bobot Poin Soal <span class="text-danger">*</span></label>
          <input type="number" id="bobot" name="bobot" class="form-control" value="1" min="1" required style="width: 120px;">
        </div>

        {{-- Opsi Pilihan Ganda --}}
        <div id="section-pg" class="mt-4 border-top pt-3">
          <h5 class="font-weight-bold mb-3">Pilihan Jawaban & Kunci</h5>
          
          @foreach(['A', 'B', 'C', 'D'] as $kode)
            <div class="form-group row align-items-center mb-2">
              <label class="col-sm-1 col-form-label text-center font-weight-bold">{{ $kode }}.</label>
              <div class="col-sm-9">
                <input type="text" name="pilihan[{{ $kode }}]" class="form-control" placeholder="Isi Pilihan {{ $kode }}">
              </div>
              <div class="col-sm-2 section-multi-check" style="display: none;">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" name="kunci_jawaban_multi[]" value="{{ $kode }}" id="chk_{{ $kode }}" class="custom-control-input">
                  <label class="custom-control-label font-weight-bold text-success" for="chk_{{ $kode }}">Kunci Benar</label>
                </div>
              </div>
            </div>
          @endforeach

          <div class="form-group mt-3 section-single-kunci">
            <label for="kunci_jawaban" class="font-weight-bold">Pilih Kunci Jawaban Yang Benar <span class="text-danger">*</span></label>
            <select id="kunci_jawaban" name="kunci_jawaban" class="form-control" style="width: 150px;">
              <option value="A">Jawaban A</option>
              <option value="B">Jawaban B</option>
              <option value="C">Jawaban C</option>
              <option value="D">Jawaban D</option>
            </select>
          </div>
        </div>
      </div>

      <div class="card-footer d-flex justify-content-between">
        <a href="{{ route('cbt.show', Crypt::encrypt($ujian->id)) }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Soal</button>
      </div>
    </form>
  </div>
</div>
@endsection
@section('script')
<script>
function toggleTipeSoal(val) {
  if (val === 'pilihan_ganda' || val === 'pg_kompleks') {
    $('#section-pg').show();
    if (val === 'pg_kompleks') {
      $('.section-single-kunci').hide();
      $('.section-multi-check').show();
    } else {
      $('.section-single-kunci').show();
      $('.section-multi-check').hide();
    }
  } else {
    $('#section-pg').hide();
  }
}
</script>
@endsection
