@extends('template_backend.home')
@section('heading', 'Koreksi Lembar Jawaban Siswa')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('cbt.index') }}">Ujian Online</a></li>
  <li class="breadcrumb-item"><a href="{{ route('cbt.hasil', Crypt::encrypt($ujian->id)) }}">Hasil Ujian</a></li>
  <li class="breadcrumb-item active">Koreksi Jawaban</li>
@endsection
@section('content')
<div class="col-md-12">
  <div class="card card-primary card-outline mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title"><i class="fas fa-user-check mr-2"></i>Jawaban Siswa: {{ $siswa->nama_siswa }}</h3>
      <a href="{{ route('cbt.hasil', Crypt::encrypt($ujian->id)) }}" class="btn btn-default btn-sm"><i class="fas fa-arrow-left mr-1"></i> Kembali Ke Rekap</a>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-4"><strong>Ujian:</strong> {{ $ujian->judul }}</div>
        <div class="col-md-4"><strong>Kelas:</strong> {{ $ujian->kelas->nama_kelas }}</div>
        <div class="col-md-4">
          <strong>Nilai Akhir Saat Ini:</strong> 
          <span class="badge badge-success p-2" style="font-size: 14px;">{{ $sesi && $sesi->total_nilai !== null ? $sesi->total_nilai : 'Belum Ditentukan' }}</span>
        </div>
      </div>
    </div>
  </div>

  @if(!$sesi)
    <div class="alert alert-warning">Siswa ini belum memulai/menyelesaikan sesi ujian.</div>
  @else
    <form action="{{ route('cbt.grade.essay') }}" method="POST">
      @csrf
      <input type="hidden" name="sesi_id" value="{{ $sesi->id }}">

      @foreach($soalList as $s)
        @php
          $j = $jawabanMap->get($s->id);
        @endphp
        <div class="card mb-3">
          <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <span class="font-weight-bold">
              Soal No. {{ $s->nomor_urut }} 
              <span class="badge badge-info ml-2">
                @if($s->tipe == 'pilihan_ganda') Pilihan Ganda
                @elseif($s->tipe == 'isian') Isian / Essay
                @else Penugasan / Upload File @endif
              </span>
            </span>
            <span class="badge badge-secondary">Bobot Soal: {{ $s->bobot }} Poin</span>
          </div>
          <div class="card-body">
            <div class="font-weight-bold mb-2" style="font-size: 15px;">{!! $s->pertanyaan !!}</div>
            @if($s->gambar)
              <div class="mb-3"><img src="{{ asset($s->gambar) }}" class="img-fluid rounded border" style="max-height: 180px;"></div>
            @endif

            <hr>

            <div class="form-group mb-2">
              <label class="text-muted">Jawaban Siswa:</label>
              @if($s->tipe == 'pilihan_ganda')
                @if($j && $j->pilihan)
                  <div class="p-2 rounded border @if($j->pilihan->is_correct) bg-success text-white @else bg-danger text-white @endif">
                    <strong>Pilihan Siswa: {{ $j->pilihan->kode }}.</strong> {{ $j->pilihan->teks }}
                    @if($j->pilihan->is_correct) (Benar) @else (Salah - Kunci: {{ optional($s->kunciJawaban)->kode }}) @endif
                  </div>
                @else
                  <div class="text-muted font-italic">Tidak Menjawab</div>
                @endif
              @elseif($s->tipe == 'isian')
                <div class="p-3 bg-light border rounded">
                  {!! nl2br(e($j->jawaban_teks ?? 'Tidak ada jawaban tertulis.')) !!}
                </div>
              @else
                <div class="p-3 bg-light border rounded">
                  <p>{!! nl2br(e($j->jawaban_teks ?? 'Tidak ada catatan.')) !!}</p>
                  @if($j && $j->file_jawaban)
                    <a href="{{ asset($j->file_jawaban) }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="fas fa-download mr-1"></i> Unduh File Lampiran Jawaban Siswa</a>
                  @else
                    <span class="text-muted font-italic">Tidak ada file yang diunggah.</span>
                  @endif
                </div>
              @endif
            </div>

            @if($s->tipe != 'pilihan_ganda')
              <div class="form-group mt-3 row align-items-center">
                <label class="col-sm-3 col-form-label font-weight-bold">Beri Poin Soal Ini (0 - {{ $s->bobot }}):</label>
                <div class="col-sm-3">
                  <input type="number" step="0.5" min="0" max="{{ $s->bobot }}" name="nilai_soal[{{ $s->id }}]" value="{{ $j ? $j->nilai : 0 }}" class="form-control font-weight-bold text-center" required>
                </div>
              </div>
            @endif
          </div>
        </div>
      @endforeach

      <div class="card card-body text-right">
        <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-check-circle mr-1"></i> Simpan Poin & Hitung Nilai Akhir Siswa</button>
      </div>
    </form>
  @endif
</div>
@endsection
