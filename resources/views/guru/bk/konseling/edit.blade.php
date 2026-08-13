@extends('template_backend.home')
@section('heading', 'Edit Catatan Konseling')
@section('page')
  <li class="breadcrumb-item active"><a href="{{ route('konseling.index') }}">Konseling</a></li>
  <li class="breadcrumb-item active">Edit Data</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Edit Konseling: {{ $konseling->siswa->nama_siswa }}</h3>
        </div>
        <form action="{{ route('konseling.update', $konseling->id) }}" method="post">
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
                                    <option value="{{ $s->id }}" {{ $konseling->siswa_id == $s->id ? 'selected' : '' }}>{{ $s->nama_siswa }} ({{ $s->kelas->nama_kelas ?? '' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tanggal">Tanggal Konseling</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ $konseling->tanggal }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="topik">Topik / Permasalahan</label>
                            <textarea name="topik" id="topik" class="form-control" rows="3" required>{{ $konseling->topik }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="hasil_konseling">Hasil Konseling / Solusi</label>
                            <textarea name="hasil_konseling" id="hasil_konseling" class="form-control" rows="3" required>{{ $konseling->hasil_konseling }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('konseling.index') }}" class="btn btn-default"><i class='nav-icon fas fa-arrow-left'></i> Kembali</a>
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
    $("#BukuKonseling").addClass("active");
</script>
@endsection
