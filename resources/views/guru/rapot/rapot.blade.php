@extends('template_backend.home')
@section('heading', 'Entry Capaian Rapor')
@section('page')
  <li class="breadcrumb-item active">Entry Capaian Rapor</li>
@endsection
@section('content')
<div class="col-md-12">
  <div class="card card-primary">
    <div class="card-header"><h3 class="card-title">Entry Nilai Rapor</h3></div>
    <div class="card-body">
      <p class="mb-1"><strong>Kelas:</strong> {{ $kelas->nama_kelas }}</p>
      <p><strong>Mata Pelajaran:</strong> {{ $guru->mapel->nama_mapel }}</p>
      <div class="alert alert-info">Masukkan nilai Pengetahuan dan Keterampilan siswa. Nilai Akhir dan Predikat akan dihitung secara otomatis oleh sistem.</div>
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th style="width: 50px;" class="text-center">No.</th>
            <th>Nama Siswa</th>
            <th style="width: 180px;" class="text-center">Nilai Pengetahuan</th>
            <th style="width: 180px;" class="text-center">Nilai Keterampilan</th>
            <th style="width: 100px;" class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($siswa as $data)
            @php($rapor = $data->nilai($data->id))
            <tr>
              <td class="text-center">{{ $loop->iteration }}</td>
              <td>{{ $data->nama_siswa }}</td>
              <td><input type="number" min="0" max="100" class="form-control text-center p_nilai_{{ $data->id }}" value="{{ $rapor ? $rapor->p_nilai : '' }}" placeholder="0-100"></td>
              <td><input type="number" min="0" max="100" class="form-control text-center k_nilai_{{ $data->id }}" value="{{ $rapor ? $rapor->k_nilai : '' }}" placeholder="0-100"></td>
              <td class="text-center"><button type="button" class="btn btn-primary btn-simpan" data-id="{{ $data->id }}"><i class="fas fa-save"></i> Simpan</button></td>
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
$('.btn-simpan').click(function () {
  var id = $(this).data('id'), 
      p_nilai = $('.p_nilai_' + id).val(), 
      k_nilai = $('.k_nilai_' + id).val();
      
  if (p_nilai === '' || k_nilai === '') { 
    toastr.error('Nilai Pengetahuan dan Keterampilan wajib diisi.'); 
    return; 
  }
  
  $.post("{{ route('rapot.store') }}", {
    _token: '{{ csrf_token() }}', 
    siswa_id: id, 
    kelas_id: '{{ $kelas->id }}', 
    guru_id: '{{ $guru->id }}', 
    p_nilai: p_nilai, 
    k_nilai: k_nilai
  }).done(function (data) { 
    toastr.success(data.success); 
  }).fail(function () { 
    toastr.error('Data gagal disimpan.'); 
  });
});
$('#NilaiGuru').addClass('active'); $('#liNilaiGuru').addClass('menu-open'); $('#RapotGuru').addClass('active');
</script>
@endsection
