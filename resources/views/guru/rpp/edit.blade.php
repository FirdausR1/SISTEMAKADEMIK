@extends('template_backend.home')
@section('heading', 'Edit RPP / Modul Ajar')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('rpp.index') }}">Perangkat Ajar (RPP)</a></li>
  <li class="breadcrumb-item active">Edit Dokumen</li>
@endsection

@section('content')
<div class="col-md-12">
    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="font-weight-bold mb-0 text-dark">
                    <i class="fas fa-edit mr-2 text-warning"></i> Edit Dokumen RPP / Modul Ajar
                </h5>
                <a href="{{ route('rpp.show', $rpp->id) }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
                    <i class="fas fa-arrow-left mr-1"></i> Batal
                </a>
            </div>
            <p class="text-muted small mb-0 mt-1">
                Perbarui isi dokumen, materi pokok, atau atribut RPP di bawah ini.
            </p>
        </div>

        <form action="{{ route('rpp.update', $rpp->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body px-4 py-3">
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">
                            Judul RPP / Dokumen <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="judul" class="form-control" value="{{ $rpp->judul }}" required style="border-radius: 8px;">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Topik / Materi Pokok</label>
                        <input type="text" name="topik" class="form-control" value="{{ $rpp->topik }}" style="border-radius: 8px;">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Mata Pelajaran</label>
                        <select name="mapel_id" class="form-control" style="border-radius: 8px;">
                            <option value="">-- Pilih Mapel --</option>
                            @foreach($mapels as $m)
                                <option value="{{ $m->id }}" {{ $rpp->mapel_id == $m->id ? 'selected' : '' }}>
                                    {{ $m->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Kelas</label>
                        <input type="text" name="kelas" class="form-control" value="{{ $rpp->kelas }}" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-3 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Fase</label>
                        <input type="text" name="fase" class="form-control" value="{{ $rpp->fase }}" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-3 form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Semester</label>
                        <select name="semester" class="form-control" style="border-radius: 8px;">
                            <option value="Semester 1" {{ $rpp->semester == 'Semester 1' ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                            <option value="Semester 2" {{ $rpp->semester == 'Semester 2' ? 'selected' : '' }}>Semester 2 (Genap)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark small mb-1">
                        Isi Dokumen RPP / Modul Ajar <span class="text-danger">*</span>
                    </label>
                    <textarea name="konten" class="form-control font-monospace" rows="22" required style="border-radius: 8px; font-size: 0.85rem; line-height: 1.45;">{{ $rpp->konten }}</textarea>
                </div>
            </div>

            <div class="card-footer bg-light px-4 py-3 d-flex justify-content-end gap-2 border-top-0" style="border-radius: 0 0 16px 16px;">
                <a href="{{ route('rpp.show', $rpp->id) }}" class="btn btn-secondary btn-sm font-weight-bold mr-2" style="border-radius: 8px;">Batal</a>
                <button type="submit" class="btn btn-warning btn-sm font-weight-bold shadow-sm" style="border-radius: 8px;">
                    <i class="fas fa-save mr-1"></i> Perbarui Dokumen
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
});
</script>
@endsection
