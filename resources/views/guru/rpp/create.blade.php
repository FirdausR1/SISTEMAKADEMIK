@extends('template_backend.home')
@section('heading', 'Tulis RPP Manual')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('rpp.index') }}">Perangkat Ajar (RPP)</a></li>
  <li class="breadcrumb-item active">Tulis Manual</li>
@endsection

@section('content')
<div class="col-md-12">
    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="font-weight-bold mb-0 text-dark">
                    <i class="fas fa-edit mr-2 text-primary"></i> Form Penyusunan RPP Manual
                </h5>
                <a href="{{ route('rpp.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
                    <i class="fas fa-arrow-left mr-1"></i> Batal
                </a>
            </div>
            <p class="text-muted small mb-0 mt-1">
                Tulis dan simpan dokumen RPP / Modul Ajar secara mandiri atau gunakan template kerangka di bawah ini.
            </p>
        </div>

        <form action="{{ route('rpp.store') }}" method="POST">
            @csrf
            <input type="hidden" name="tipe" value="manual">

            <div class="card-body px-4 py-3">
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">
                            Judul RPP / Dokumen <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: RPP Modul Ajar Matematika - Logaritma" required style="border-radius: 8px;">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Topik / Materi Pokok</label>
                        <input type="text" name="topik" class="form-control" placeholder="Contoh: Logaritma & Sifat-Sifatnya" style="border-radius: 8px;">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Mata Pelajaran</label>
                        <select name="mapel_id" class="form-control" style="border-radius: 8px;">
                            <option value="">-- Pilih Mapel --</option>
                            @foreach($mapels as $m)
                                <option value="{{ $m->id }}" {{ (isset($guru) && $guru->mapel_id == $m->id) ? 'selected' : '' }}>
                                    {{ $m->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Kelas</label>
                        <input type="text" name="kelas" class="form-control" placeholder="Contoh: Kelas 10" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-3 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Fase</label>
                        <input type="text" name="fase" class="form-control" placeholder="Contoh: Fase E" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-3 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Semester</label>
                        <select name="semester" class="form-control" style="border-radius: 8px;">
                            <option value="Semester 1">Semester 1 (Ganjil)</option>
                            <option value="Semester 2">Semester 2 (Genap)</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Alokasi Waktu</label>
                        <input type="text" name="alokasi_waktu" class="form-control" placeholder="Contoh: 2 Pertemuan x 2 JP (2 x 45 Menit)" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Model Pembelajaran</label>
                        <input type="text" name="model_pembelajaran" class="form-control" placeholder="Contoh: Problem Based Learning" style="border-radius: 8px;">
                    </div>
                </div>

                <div class="form-group mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="font-weight-bold text-dark small mb-0">
                            Isi Dokumen RPP / Modul Ajar <span class="text-danger">*</span>
                        </label>
                        <button type="button" class="btn btn-xs btn-outline-primary" id="btnLoadStarterTemplate" style="border-radius: 6px;">
                            <i class="fas fa-magic mr-1"></i> Muat Template Kerangka
                        </button>
                    </div>
                    <textarea name="konten" id="kontenTextarea" class="form-control font-monospace" rows="18" required style="border-radius: 8px; font-size: 0.85rem; line-height: 1.45;" placeholder="Ketik atau salin dokumen RPP lengkap di sini..."></textarea>
                </div>
            </div>

            <div class="card-footer bg-light px-4 py-3 d-flex justify-content-end gap-2 border-top-0" style="border-radius: 0 0 16px 16px;">
                <a href="{{ route('rpp.index') }}" class="btn btn-secondary btn-sm font-weight-bold mr-2" style="border-radius: 8px;">Batal</a>
                <button type="submit" class="btn btn-primary btn-sm font-weight-bold shadow-sm" style="border-radius: 8px;">
                    <i class="fas fa-save mr-1"></i> Simpan RPP
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    $("#RppList, #RppAdminList").addClass("active");
    $("#liRppGuru, #liRppAdmin").addClass("menu-open");

    $('#btnLoadStarterTemplate').on('click', function() {
        const tpl = `================================================================================
             RENCANA PELAKSANAAN PEMBELAJARAN (RPP) / MODUL AJAR                
                        KURIKULUM NASIONAL - DEEP LEARNING                     
================================================================================

IDENTITAS MODUL:
Satuan Pendidikan   : {{ isset($sekolah) ? $sekolah->nama_sekolah : 'Satuan Pendidikan' }}
Mata Pelajaran      : Mata Pelajaran
Kelas / Semester    : Kelas 10 / Semester 1
Materi Pokok / Topik: [Tuliskan Topik / Materi]
Alokasi Waktu       : 2 Pertemuan x 2 JP (2 x 45 Menit)
Model Pembelajaran  : Problem Based Learning

A. IDENTIFIKASI
1. Karakteristik Siswa  :
2. Dimensi Profil Lulusan: Penalaran kritis, Kreativitas, Kolaborasi

B. DESAIN PEMBELAJARAN
1. Capaian Pembelajaran (CP):
2. Tujuan Pembelajaran (ABCD):

C. KEGIATAN PEMBELAJARAN
1. Pertemuan 1:
   - Pendahuluan (15 Menit): Salam, Doa, Apersepsi, Pertanyaan Pemantik.
   - Kegiatan Inti (60 Menit): Orientasi Masalah, Investigasi Kelompok, Diskusi LKPD.
   - Penutup (15 Menit): Refleksi dan Penguatan.

D. ASESMEN PEMBELAJARAN
1. Formatif: Observasi Keaktifan & Kuis
2. Sumatif: Tes Tertulis & Rubrik Portofolio LKPD
`;
        $('#kontenTextarea').val(tpl);
        toastr.info('Template kerangka RPP berhasil dimuat.');
    });
});
</script>
@endsection
