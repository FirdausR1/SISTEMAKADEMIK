@extends('template_backend.home')
@section('heading', 'Buat Ujian Online')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('cbt.index') }}">Ujian Online</a></li>
  <li class="breadcrumb-item active">Buat Ujian</li>
@endsection
@section('content')
<div class="col-md-12">
  <div class="card card-primary">
    <div class="card-header"><h3 class="card-title">Form Buat Ujian Baru</h3></div>
    <form action="{{ route('cbt.store') }}" method="POST">
      @csrf
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="judul">Judul Ujian <span class="text-danger">*</span></label>
              <input type="text" id="judul" name="judul" class="form-control" placeholder="Contoh: Penilaian Akhir Semester Ganjil" required>
            </div>
            <div class="form-group">
              <label for="mapel_id">Mata Pelajaran <span class="text-danger">*</span></label>
              <select id="mapel_id" name="mapel_id" class="form-control select2bs4" required>
                <option value="">-- Pilih Mata Pelajaran --</option>
                @foreach ($mapel as $m)
                  <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label for="kelas_id">Kelas <span class="text-danger">*</span></label>
              <select id="kelas_id" name="kelas_id" class="form-control select2bs4" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach ($kelas as $k)
                  <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label for="tipe">Tipe Soal Ujian <span class="text-danger">*</span></label>
              <select id="tipe" name="tipe" class="form-control" required>
                <option value="campuran">Campuran (Pilihan Ganda & Isian/Penugasan)</option>
                <option value="pg">Pilihan Ganda Saja</option>
                <option value="isian">Isian / Essay Saja</option>
                <option value="penugasan">Penugasan / Upload File Saja</option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="durasi">Durasi Ujian (Menit)</label>
              <input type="number" id="durasi" name="durasi" class="form-control" placeholder="Contoh: 60 (Kosongkan jika tanpa batas)">
            </div>
            <div class="form-group">
              <label for="tanggal_mulai">Waktu Mulai Buka Ujian</label>
              <input type="datetime-local" id="tanggal_mulai" name="tanggal_mulai" class="form-control">
            </div>
            <div class="form-group">
              <label for="tanggal_selesai">Waktu Selesai / Tutup Ujian</label>
              <input type="datetime-local" id="tanggal_selesai" name="tanggal_selesai" class="form-control">
            </div>
            <div class="form-group">
              <label for="instruksi">Instruksi / Petunjuk Pengerjaan</label>
              <textarea id="instruksi" name="instruksi" class="form-control" rows="3" placeholder="Petunjuk khusus untuk siswa saat mengerjakan..."></textarea>
            </div>
            <div class="card bg-light p-3 mt-2">
              <label class="font-weight-bold mb-2"><i class="fas fa-sliders-h mr-1"></i> Pengaturan Ujian</label>
              <div class="custom-control custom-switch mb-2">
                <input type="checkbox" class="custom-control-input" id="acak_soal" name="acak_soal" checked>
                <label class="custom-control-label" for="acak_soal">Acak Urutan Soal</label>
              </div>
              <div class="custom-control custom-switch mb-2">
                <input type="checkbox" class="custom-control-input" id="acak_opsi" name="acak_opsi" checked>
                <label class="custom-control-label" for="acak_opsi">Acak Pilihan Jawaban</label>
              </div>
              <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="tampil_nilai" name="tampil_nilai" checked>
                <label class="custom-control-label" for="tampil_nilai">Tampilkan Nilai ke Siswa Setelah Selesai</label>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer d-flex justify-content-between">
        <a href="{{ route('cbt.index') }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan & Lanjut Tambah Soal</button>
      </div>
    </form>
  </div>
</div>
@endsection
