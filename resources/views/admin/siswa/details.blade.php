@extends('template_backend.home')
@section('heading', 'Details Siswa')
@section('page')
  <li class="breadcrumb-item active"><a href="{{ route('siswa.index') }}">Siswa</a></li>
  <li class="breadcrumb-item active">Details Siswa</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <a href="{{ route('siswa.kelas', Crypt::encrypt($siswa->kelas_id)) }}" class="btn btn-default btn-sm"><i class='nav-icon fas fa-arrow-left'></i> &nbsp; Kembali</a>
            <a href="{{ route('siswa.qr', Crypt::encrypt($siswa->id)) }}" class="btn btn-warning btn-sm"><i class="fas fa-qrcode"></i> &nbsp; Tampilkan QR</a>
        </div>
        <div class="card-body">
            <div class="row no-gutters ml-2 mb-2 mr-2">
                <div class="col-md-4">
                    <img src="{{ asset($siswa->foto) }}" class="card-img img-details" alt="...">
                </div>
                <div class="col-md-1 mb-4"></div>
                <div class="col-md-7">
                    <div class="row">
                        <div class="col-md-8">
                            <h5 class="card-title card-text mb-2">Nama : {{ $siswa->nama_siswa }}</h5>
                            <h5 class="card-title card-text mb-2">No. Induk : {{ $siswa->no_induk }}</h5>
                            <h5 class="card-title card-text mb-2">NIS : {{ $siswa->nis }}</h5>
                            <h5 class="card-title card-text mb-2">Kelas : {{ $siswa->kelas->nama_kelas }}</h5>
                            <h5 class="card-title card-text mb-2">Tahun Pelajaran : {{ $siswa->tapel->tahun_pelajaran ?: '-' }}</h5>
                            <h5 class="card-title card-text mb-2">Semester : {{ $siswa->tapel->semester ?: '-' }}</h5>
                            @if ($siswa->jk == 'L')
                                <h5 class="card-title card-text mb-2">Jenis Kelamin : Laki-laki</h5>
                            @else
                                <h5 class="card-title card-text mb-2">Jenis Kelamin : Perempuan</h5>
                            @endif
                            <h5 class="card-title card-text mb-2">Tempat Lahir : {{ $siswa->tmp_lahir }}</h5>
                            <h5 class="card-title card-text mb-2">Tanggal Lahir : {{ date('l, d F Y', strtotime($siswa->tgl_lahir)) }}</h5>
                            <h5 class="card-title card-text mb-2">No. Telepon : {{ $siswa->telp }}</h5>
                            <h5 class="card-title card-text mb-2">NISN : {{ $siswa->nisn ?: '-' }}</h5>
                            <h5 class="card-title card-text mb-2">Agama : {{ $siswa->agama ?: '-' }}</h5>
                            <h5 class="card-title card-text mb-2">Alamat : {{ $siswa->alamat ?: '-' }}</h5>
                            <h5 class="card-title card-text mb-2">Nama Ayah : {{ $siswa->nama_ayah ?: '-' }}</h5>
                            <h5 class="card-title card-text mb-2">Nama Ibu : {{ $siswa->nama_ibu ?: '-' }}</h5>
                            <h5 class="card-title card-text mb-2">Pekerjaan Ayah : {{ $siswa->pekerjaan_ayah ?: '-' }}</h5>
                            <h5 class="card-title card-text mb-2">Pekerjaan Ibu : {{ $siswa->pekerjaan_ibu ?: '-' }}</h5>
                            <h5 class="card-title card-text mb-2">No. Telp Ortu : {{ $siswa->no_telp_ortu ?: '-' }}</h5>
                        </div>
                        <div class="col-md-4 text-center mt-3 mt-md-0">
                            <strong>Tanda Tangan:</strong><br>
                            @if ($siswa->ttd)
                                <img src="{{ asset($siswa->ttd) }}" alt="Tanda tangan {{ $siswa->nama_siswa }}" style="max-width: 100%; max-height: 120px; object-fit: contain; border: 1px dashed #ccc; padding: 5px; border-radius: 5px;" class="mt-2">
                            @else
                                <span class="text-muted d-block mt-2">Belum diunggah</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
    <script>
        $("#MasterData").addClass("active");
        $("#liMasterData").addClass("menu-open");
        $("#DataSiswa").addClass("active");
    </script>
@endsection