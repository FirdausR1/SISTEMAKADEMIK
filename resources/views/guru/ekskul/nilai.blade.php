@extends('template_backend.home')
@section('heading', 'Entry Nilai Ekstrakurikuler')
@section('page')
  <li class="breadcrumb-item active">Nilai Ekstrakurikuler</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Daftar Nilai Ekstrakurikuler - Kelas {{ $kelas->nama_kelas }}</h3>
        </div>
        <div class="card-body">
          <table id="example1" class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Siswa</th>
                    <th>Ekstrakurikuler</th>
                    <th>Predikat</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($siswaEkskul as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data->siswa->nama_siswa }}</td>
                    <td>{{ $data->ekstrakurikuler->nama_ekskul ?? '-' }}</td>
                    <form action="{{ route('nilai.ekskul.update', $data->id) }}" method="post">
                        @csrf
                        @method('patch')
                        <td>
                            <select name="predikat" class="form-control" required>
                                <option value="A" {{ $data->predikat == 'A' ? 'selected' : '' }}>A (Sangat Baik)</option>
                                <option value="B" {{ $data->predikat == 'B' ? 'selected' : '' }}>B (Baik)</option>
                                <option value="C" {{ $data->predikat == 'C' ? 'selected' : '' }}>C (Cukup)</option>
                                <option value="D" {{ $data->predikat == 'D' ? 'selected' : '' }}>D (Kurang)</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="keterangan" class="form-control" value="{{ $data->keterangan }}">
                        </td>
                        <td>
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Simpan</button>
                        </td>
                    </form>
                </tr>
                @endforeach
            </tbody>
          </table>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    $("#NilaiGuru").addClass("active");
    $("#liNilaiGuru").addClass("menu-open");
    $("#EkskulGuru").addClass("active");
</script>
@endsection
