@extends('template_backend.home')
@section('heading', 'Pengaturan Sekolah')
@section('page')
  <li class="breadcrumb-item active">Pengaturan Sekolah</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Identitas Sekolah</h3>
        </div>
        <div class="card-body">
            <form action="{{ $sekolah ? route('sekolah.update', $sekolah->id) : route('sekolah.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if($sekolah)
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Sekolah</label>
                            <input type="text" name="nama_sekolah" class="form-control" value="{{ old('nama_sekolah', $sekolah->nama_sekolah ?? '') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kepala Sekolah</label>
                            <input type="text" name="kepala_sekolah" class="form-control" value="{{ old('kepala_sekolah', $sekolah->kepala_sekolah ?? '') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>NPSN</label>
                            <input type="text" name="npsn" class="form-control" value="{{ old('npsn', $sekolah->npsn ?? '') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Logo Sekolah</label>
                            <input type="file" name="logo" class="form-control">
                            @if($sekolah && $sekolah->logo)
                                <img src="{{ asset($sekolah->logo) }}" style="max-width: 120px; margin-top: 10px;">
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Background Login</label>
                            <input type="file" name="background_login" class="form-control">
                            @if($sekolah && $sekolah->background_login)
                                <img src="{{ asset($sekolah->background_login) }}" style="max-width: 120px; margin-top: 10px;">
                            @endif
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Alamat Sekolah</label>
                            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $sekolah->alamat ?? '') }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Batas Jam Hadir (Tepat Waktu)</label>
                            <input type="time" name="batas_jam_masuk" class="form-control" value="{{ old('batas_jam_masuk', $sekolah->batas_jam_masuk ?? '07:00:00') }}" required>
                            <small class="text-muted">Jika siswa scan lewat dari jam ini, statusnya menjadi "Terlambat".</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Batas Jam Pulang (Awal)</label>
                            <input type="time" name="batas_jam_pulang" class="form-control" value="{{ old('batas_jam_pulang', $sekolah->batas_jam_pulang ?? '16:00:00') }}" required>
                            <small class="text-muted">Jika siswa scan sebelum jam ini, statusnya menjadi "Cepat/Peringatan".</small>
                        </div>
                    </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Tipe Tanda Tangan Cetak Rapor</label>
                            <select name="tipe_ttd_rapor" class="form-control" required>
                                <option value="qr" {{ (old('tipe_ttd_rapor', $sekolah->tipe_ttd_rapor ?? 'qr') == 'qr') ? 'selected' : '' }}>Tanda Tangan Digital (QR Code dengan Logo)</option>
                                <option value="basah" {{ (old('tipe_ttd_rapor', $sekolah->tipe_ttd_rapor ?? 'qr') == 'basah') ? 'selected' : '' }}>Tanda Tangan Basah (Tinta Pena Manual)</option>
                            </select>
                            <small class="text-muted">Jika memilih "QR Code", pastikan Anda sudah mengunggah Logo Sekolah karena logo akan disisipkan di tengah QR.</small>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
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
