@extends('template_backend.home')
@section('heading', 'Absensi Mengajar')
@section('page')
  <li class="breadcrumb-item active">Absensi Mengajar</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Jadwal Mengajar Anda Hari Ini</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jam Mengajar</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Ruang</th>
                        <th>Status Absensi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwalHariIni as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $data->jam_mulai }} - {{ $data->jam_selesai }}</td>
                            <td>{{ $data->mapel->nama_mapel }}</td>
                            <td>{{ $data->kelas->nama_kelas }}</td>
                            <td>{{ $data->ruang->nama_ruang ?? '-' }}</td>
                            <td>
                                @if(isset($absenMengajar[$data->id]))
                                    <span class="badge badge-success"><i class="fas fa-check"></i> Sudah TTD ({{ $absenMengajar[$data->id]->jam_masuk }})</span>
                                @else
                                    <span class="badge badge-warning"><i class="fas fa-clock"></i> Belum Absen</span>
                                @endif
                            </td>
                            <td>
                                @if(!isset($absenMengajar[$data->id]))
                                    <button type="button" class="btn btn-primary btn-sm btn-ttd" 
                                        data-jadwal="{{ $data->id }}" 
                                        data-mapel="{{ $data->mapel->nama_mapel }}" 
                                        data-kelas="{{ $data->kelas->nama_kelas }}">
                                        <i class="fas fa-signature"></i> Tanda Tangan
                                    </button>
                                @else
                                    <button type="button" class="btn btn-secondary btn-sm" disabled>
                                        Selesai
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Anda tidak memiliki jadwal mengajar hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal TTD -->
<div class="modal fade" id="modalTTD" tabindex="-1" role="dialog" aria-labelledby="modalTTDLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTTDLabel">Form Kehadiran Mengajar</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('absen.simpan') }}" method="POST" id="formAbsen">
          @csrf
          <div class="modal-body">
              <input type="hidden" name="jadwal_id" id="jadwal_id_input">
              <input type="hidden" name="tanda_tangan" id="tanda_tangan_input">
              
              <div class="form-group">
                  <label>Mata Pelajaran / Kelas</label>
                  <input type="text" class="form-control" id="info_jadwal" readonly>
              </div>
              <div class="form-group">
                  <label>Materi / Kegiatan Hari Ini (Opsional)</label>
                  <input type="text" class="form-control" name="materi" placeholder="Misal: Bab 2 - Sistem Pencernaan">
              </div>
              <div class="form-group text-center">
                  <label>Tanda Tangan Kehadiran</label><br>
                  <div style="border: 2px dashed #ccc; padding: 5px; border-radius: 5px; background: #fff; display: inline-block;">
                      <canvas id="signature-pad" width="400" height="200" style="touch-action: none; cursor: crosshair;"></canvas>
                  </div>
                  <div class="mt-2">
                      <button type="button" class="btn btn-sm btn-danger" id="clear-btn"><i class="fas fa-eraser"></i> Hapus & Ulangi</button>
                  </div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary" id="save-btn"><i class="fas fa-save"></i> Simpan Kehadiran</button>
          </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('script')
<!-- Memuat library signature_pad (bisa via CDN jika tidak ada lokal) -->
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    $("#AbsenGuru").addClass("active");
    
    var canvas = document.getElementById('signature-pad');
    var signaturePad = new SignaturePad(canvas, {
        backgroundColor: 'rgba(255, 255, 255, 0)',
        penColor: 'rgb(0, 0, 0)'
    });

    $('.btn-ttd').click(function() {
        var id = $(this).data('jadwal');
        var mapel = $(this).data('mapel');
        var kelas = $(this).data('kelas');
        
        $('#jadwal_id_input').val(id);
        $('#info_jadwal').val(mapel + ' - ' + kelas);
        signaturePad.clear();
        $('#modalTTD').modal('show');
    });

    $('#clear-btn').click(function() {
        signaturePad.clear();
    });

    $('#formAbsen').submit(function(e) {
        if (signaturePad.isEmpty()) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Harap berikan tanda tangan Anda terlebih dahulu!',
            });
            return false;
        }
        var dataUrl = signaturePad.toDataURL();
        $('#tanda_tangan_input').val(dataUrl);
    });
</script>
@endsection