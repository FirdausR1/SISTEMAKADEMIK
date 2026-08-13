@extends('template_backend.home')
@section('heading', 'Absen: ' . $ekstrakurikuler->nama_ekskul)
@section('page')
  <li class="breadcrumb-item active"><a href="{{ route('absen-ekskul.index') }}">Ekstrakurikuler</a></li>
  <li class="breadcrumb-item active">Absen Siswa</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Daftar Anggota Ekstrakurikuler ({{ date('d M Y', strtotime($tanggal)) }})</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Status Hadir</th>
                        <th>Tanda Tangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswaEkskul as $se)
                    @php
                        $absenHariIni = $absen->get($se->siswa_id);
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $se->siswa->nama_siswa }}</td>
                        <td>{{ $se->siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td>
                            @if($absenHariIni)
                                @if($absenHariIni->status == 'Hadir')
                                    <span class="badge badge-success">Hadir</span>
                                @elseif($absenHariIni->status == 'Izin')
                                    <span class="badge badge-info">Izin</span>
                                @elseif($absenHariIni->status == 'Sakit')
                                    <span class="badge badge-warning">Sakit</span>
                                @else
                                    <span class="badge badge-danger">Alpa</span>
                                @endif
                            @else
                                <span class="badge badge-secondary">Belum Diabsen</span>
                            @endif
                        </td>
                        <td>
                            @if($absenHariIni && $absenHariIni->tanda_tangan)
                                <img src="{{ asset($absenHariIni->tanda_tangan) }}" style="max-height: 50px;">
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-primary btn-sm btn-absen" 
                                data-siswa="{{ $se->siswa_id }}" 
                                data-nama="{{ $se->siswa->nama_siswa }}"
                                data-status="{{ $absenHariIni->status ?? 'Hadir' }}">
                                <i class="fas fa-edit"></i> Absen
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Absen -->
<div class="modal fade" id="modalAbsen" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Absen Siswa: <span id="namaSiswaAbsen"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formAbsen">
                    <input type="hidden" id="ekstrakurikuler_id" value="{{ $ekstrakurikuler->id }}">
                    <input type="hidden" id="siswa_id">
                    <input type="hidden" id="tanggal" value="{{ $tanggal }}">
                    
                    <div class="form-group">
                        <label>Status Kehadiran</label>
                        <select id="status_hadir" class="form-control" onchange="toggleSignature()">
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Alpa">Alpa</option>
                        </select>
                    </div>

                    <div class="form-group" id="signature-container">
                        <label>Tanda Tangan Siswa (Khusus Hadir)</label>
                        <div style="border: 1px solid #ccc; background: #fff; width: 100%; height: 200px;">
                            <canvas id="signature-pad" style="width: 100%; height: 100%; touch-action: none;"></canvas>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger mt-2" onclick="signaturePad.clear()"><i class="fas fa-eraser"></i> Bersihkan TTD</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="simpanAbsen()">Simpan Absen</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    $("#Ekskul").addClass("active");
    
    var canvas = document.getElementById('signature-pad');
    var signaturePad = new SignaturePad(canvas, {
        backgroundColor: 'rgba(255, 255, 255, 0)',
        penColor: 'rgb(0, 0, 0)'
    });

    function resizeCanvas() {
        var ratio =  Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        signaturePad.clear();
    }
    
    // We bind resize only after modal is shown to get correct offsetWidth
    $('#modalAbsen').on('shown.bs.modal', function () {
        resizeCanvas();
    });

    $('.btn-absen').click(function(){
        $('#siswa_id').val($(this).data('siswa'));
        $('#namaSiswaAbsen').text($(this).data('nama'));
        $('#status_hadir').val($(this).data('status'));
        toggleSignature();
        $('#modalAbsen').modal('show');
    });

    function toggleSignature() {
        if ($('#status_hadir').val() == 'Hadir') {
            $('#signature-container').show();
        } else {
            $('#signature-container').hide();
        }
    }

    function simpanAbsen() {
        var status = $('#status_hadir').val();
        var dataTtd = '';
        if (status == 'Hadir') {
            if (signaturePad.isEmpty()) {
                Swal.fire('Oops', 'Silakan tanda tangan terlebih dahulu untuk status Hadir.', 'warning');
                return;
            }
            dataTtd = signaturePad.toDataURL();
        }

        $.ajax({
            url: "{{ route('absen-ekskul.simpan') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                ekstrakurikuler_id: $('#ekstrakurikuler_id').val(),
                siswa_id: $('#siswa_id').val(),
                tanggal: $('#tanggal').val(),
                status: status,
                ttd: dataTtd
            },
            success: function(response){
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.success,
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr){
                Swal.fire('Error', 'Gagal menyimpan absensi.', 'error');
            }
        });
    }
</script>
@endsection
