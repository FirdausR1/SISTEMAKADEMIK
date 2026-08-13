@extends('template_backend.home')
@section('heading', 'Scan QR Absensi Siswa')
@section('page')
  <li class="breadcrumb-item active">Scan QR Siswa</li>
@endsection
@section('content')
<div class="col-md-5">
    <div class="card card-primary">
        <div class="card-header"><h3 class="card-title">Scan QR Siswa</h3></div>
        <div class="card-body">
            <div id="reader" style="width: 100%;"></div>
            <div id="scanResult" class="alert d-none mt-3 mb-0"></div>
            <p class="text-muted small mt-3 mb-0">Izinkan akses kamera, lalu arahkan kamera ke QR siswa.</p>
        </div>
    </div>
</div>
<div class="col-md-7">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Absensi Hari Ini</h3></div>
        <div class="card-body">
            <table class="table table-bordered table-striped table-hover">
                <thead><tr><th>No.</th><th>Nama Siswa</th><th>Kelas</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th></tr></thead>
                <tbody id="attendanceRows">
                @forelse ($absensi as $data)
                    <tr data-siswa-id="{{ $data->siswa->id }}"><td>{{ $loop->iteration }}</td><td>{{ $data->siswa->nama_siswa }}</td><td>{{ $data->siswa->kelas->nama_kelas }}</td><td class="jam-masuk">{{ $data->jam_masuk ?: '-' }}</td><td class="jam-pulang">{{ $data->jam_pulang ?: '-' }}</td><td>{{ $data->kehadiran->ket }}</td></tr>
                @empty
                    <tr id="emptyAttendance"><td colspan="5" class="text-center">Belum ada absensi hari ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    const resultBox = document.getElementById('scanResult');
    let scanning = true;

    function showResult(message, success) {
        resultBox.textContent = message;
        resultBox.className = 'alert mt-3 mb-0 ' + (success ? 'alert-success' : 'alert-warning');
    }

    function onScanSuccess(decodedText) {
        if (!scanning) return;
        scanning = false;
        fetch('{{ route('absensi.siswa.simpan') }}', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'},
            body: JSON.stringify({token: decodedText})
        }).then(response => response.json().then(data => ({ok: response.ok, data: data})))
          .then(result => {
              showResult(result.data.message, result.ok);
              if (result.ok) {
                  document.getElementById('emptyAttendance')?.remove();
                  
                  let existingRow = document.querySelector(`tr[data-siswa-id="${result.data.siswa_id}"]`);
                  if (existingRow) {
                      existingRow.querySelector('.jam-masuk').textContent = result.data.jam_masuk;
                      existingRow.querySelector('.jam-pulang').textContent = result.data.jam_pulang;
                  } else {
                      const row = document.createElement('tr');
                      row.setAttribute('data-siswa-id', result.data.siswa_id);
                      row.innerHTML = '<td>-</td><td>' + result.data.nama + '</td><td>' + result.data.kelas + '</td><td class="jam-masuk">' + result.data.jam_masuk + '</td><td class="jam-pulang">' + result.data.jam_pulang + '</td><td>Hadir</td>';
                      document.getElementById('attendanceRows').prepend(row);
                  }
              }
              setTimeout(() => scanning = true, 2500);
          }).catch(() => {
              showResult('Gagal menghubungi server.', false);
              setTimeout(() => scanning = true, 2500);
          });
    }

    const config = {
        fps: 15,
        qrbox: {width: 300, height: 300},
        aspectRatio: 1.0,
        videoConstraints: {
            facingMode: "environment",
            advanced: [{ focusMode: "continuous" }]
        }
    };
    new Html5QrcodeScanner('reader', config, false).render(onScanSuccess);
</script>
@endsection