@extends('template_backend.home')
@section('heading', 'Edit Data Pelanggaran Siswa')
@section('page')
  <li class="breadcrumb-item active"><a href="{{ route('pelanggaran.index') }}">Pelanggaran</a></li>
  <li class="breadcrumb-item active">Edit Data</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Edit Pelanggaran: {{ $pelanggaran->siswa->nama_siswa }}</h3>
        </div>
        <form action="{{ route('pelanggaran.update', $pelanggaran->id) }}" method="post">
            @csrf
            @method('patch')
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="siswa_id">Siswa</label>
                            <select name="siswa_id" id="siswa_id" class="form-control select2bs4" required>
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($siswa as $s)
                                    <option value="{{ $s->id }}" {{ $pelanggaran->siswa_id == $s->id ? 'selected' : '' }}>{{ $s->nama_siswa }} ({{ $s->kelas->nama_kelas ?? '' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tanggal">Tanggal Pelanggaran</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ $pelanggaran->tanggal }}" required>
                        </div>
                        <div class="form-group">
                            <label for="poin">Poin Pelanggaran</label>
                            <input type="number" name="poin" id="poin" class="form-control" value="{{ $pelanggaran->poin }}" min="1" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="jenis_pelanggaran">Jenis Pelanggaran</label>
                            <textarea name="jenis_pelanggaran" id="jenis_pelanggaran" class="form-control" rows="3" required>{{ $pelanggaran->jenis_pelanggaran }}</textarea>
                        </div>
                            <div class="form-group">
                                <label for="tindak_lanjut">Tindakan / Sanksi</label>
                                <textarea name="tindak_lanjut" id="tindak_lanjut" class="form-control" rows="3">{{ $pelanggaran->tindak_lanjut }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="kategori">Kategori Pelanggaran</label>
                                <select name="kategori" id="kategori" class="form-control" required>
                                    <option value="Ringan" {{ $pelanggaran->kategori == 'Ringan' ? 'selected' : '' }}>Ringan</option>
                                    <option value="Sedang" {{ $pelanggaran->kategori == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="Berat" {{ $pelanggaran->kategori == 'Berat' ? 'selected' : '' }}>Berat</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="status_penyelesaian">Status Sanksi</label>
                                <select name="status_penyelesaian" id="status_penyelesaian" class="form-control" required>
                                    <option value="Belum Selesai" {{ $pelanggaran->status_penyelesaian == 'Belum Selesai' ? 'selected' : '' }}>Belum Selesai</option>
                                    <option value="Selesai" {{ $pelanggaran->status_penyelesaian == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                        </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('pelanggaran.index') }}" class="btn btn-default"><i class='nav-icon fas fa-arrow-left'></i> Kembali</a>
                <button type="submit" class="btn btn-primary"><i class="nav-icon fas fa-save"></i> Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
@section('script')
<script>
    $("#ModulBk").addClass("active");
    $("#liModulBk").addClass("menu-open");
    $("#BukuKasus").addClass("active");
</script>
@endsection
