@extends('template_backend.home')
@section('heading', 'Pengaturan Profil Sekolah')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
  <li class="breadcrumb-item active">Pengaturan Sekolah</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card shadow-sm" style="border-radius: 12px; border: 1px solid #e2e8f0;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="card-title font-weight-bold text-dark mb-0">
                <i class="fas fa-school text-primary mr-2"></i>Identitas & Konfigurasi Sekolah
            </h5>
            <span class="badge badge-primary px-3 py-1 font-weight-bold" style="font-size: 12px;">
                SIAKAD Modern
            </span>
        </div>
        <div class="card-body p-4">
            <form action="{{ $sekolah ? route('sekolah.update', $sekolah->id) : route('sekolah.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if($sekolah)
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark small mb-1">Nama Sekolah <span class="text-danger">*</span></label>
                            <input type="text" name="nama_sekolah" class="form-control" value="{{ old('nama_sekolah', $sekolah->nama_sekolah ?? '') }}" placeholder="Contoh: SMA Negeri 1 Unggulan Indonesia" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark small mb-1">Nama Kepala Sekolah <span class="text-danger">*</span></label>
                            <input type="text" name="kepala_sekolah" class="form-control" value="{{ old('kepala_sekolah', $sekolah->kepala_sekolah ?? '') }}" placeholder="Contoh: Dr. H. Bambang Suryono, M.Pd." required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark small mb-1">NPSN (Nomor Pokok Sekolah Nasional)</label>
                            <input type="text" name="npsn" class="form-control" value="{{ old('npsn', $sekolah->npsn ?? '') }}" placeholder="Contoh: 20108392">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark small mb-1">Tipe Tanda Tangan Cetak Rapor <span class="text-danger">*</span></label>
                            <select name="tipe_ttd_rapor" class="form-control" required>
                                <option value="qr" {{ (old('tipe_ttd_rapor', $sekolah->tipe_ttd_rapor ?? 'qr') == 'qr') ? 'selected' : '' }}>Tanda Tangan Digital (QR Code dengan Logo)</option>
                                <option value="basah" {{ (old('tipe_ttd_rapor', $sekolah->tipe_ttd_rapor ?? 'qr') == 'basah') ? 'selected' : '' }}>Tanda Tangan Basah (Tinta Pena Manual)</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark small mb-1">Logo Resmi Sekolah</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                            @if($sekolah && $sekolah->logo)
                                <div class="mt-2 p-2 border rounded bg-light d-inline-block">
                                    <img src="{{ asset($sekolah->logo) }}" alt="Logo Sekolah" style="max-height: 55px; width: auto; object-fit: contain;">
                                    <span class="small text-muted d-block mt-1">Logo Aktif</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark small mb-1">Gambar Background Halaman Login</label>
                            <input type="file" name="background_login" class="form-control" accept="image/*">
                            @if($sekolah && $sekolah->background_login)
                                <div class="mt-2 p-2 border rounded bg-light d-inline-block">
                                    <img src="{{ asset($sekolah->background_login) }}" alt="Background Login" style="max-height: 55px; width: auto; object-fit: contain;">
                                    <span class="small text-muted d-block mt-1">Background Aktif</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark small mb-1">Alamat Lengkap Sekolah</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat jalan, kelurahan, kecamatan, kota/kabupaten...">{{ old('alamat', $sekolah->alamat ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark small mb-1">Batas Jam Presensi Masuk (Tepat Waktu)</label>
                            <input type="time" name="batas_jam_masuk" class="form-control" value="{{ old('batas_jam_masuk', $sekolah->batas_jam_masuk ?? '07:00:00') }}" required>
                            <small class="form-text text-muted">Jika siswa scan lewat dari jam ini, status kehadiran otomatis "Terlambat".</small>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark small mb-1">Batas Jam Presensi Pulang (Sesuai)</label>
                            <input type="time" name="batas_jam_pulang" class="form-control" value="{{ old('batas_jam_pulang', $sekolah->batas_jam_pulang ?? '16:00:00') }}" required>
                            <small class="form-text text-muted">Jika siswa scan pulang sebelum jam ini, status kepulangan tercatat "Cepat".</small>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary font-weight-bold px-4 py-2 shadow-sm" style="border-radius: 8px;">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    $('#Pengaturan').addClass('active');
</script>
@endsection
