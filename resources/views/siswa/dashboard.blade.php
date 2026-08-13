@extends('template_backend.home')
@section('heading', 'Dashboard Siswa')
@section('page')
  <li class="breadcrumb-item active">Dashboard</li>
@endsection
@section('content')

<!-- Welcome Info -->
<div class="col-md-12 mb-4">
    <div class="card bg-gradient-primary shadow border-0">
        <div class="card-body p-4 text-white d-flex align-items-center">
            <div class="mr-4">
                <img src="{{ isset($sekolah_setting) && $sekolah_setting->logo ? asset($sekolah_setting->logo) : asset('img/favicon.png') }}" alt="School Logo" class="img-circle elevation-2" style="width: 80px; height: 80px; background: white; padding: 5px;">
            </div>
            <div>
                <h3 class="font-weight-bold mb-1">Selamat Datang, {{ $siswa->nama_siswa }}!</h3>
                <p class="mb-0" style="font-size: 1.1rem; opacity: 0.9;"><i class="fas fa-home"></i> Kelas: {{ $siswa->kelas->nama_kelas ?? '-' }} | <i class="fas fa-id-card"></i> NISN: {{ $siswa->nisn ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Stats Row -->
<div class="col-lg-3 col-6">
    <div class="small-box bg-success shadow-sm">
        <div class="inner">
            <h3>{{ $absenStats['Hadir'] }}</h3>
            <p>Total Hadir</p>
        </div>
        <div class="icon">
            <i class="fas fa-user-check"></i>
        </div>
    </div>
</div>
<div class="col-lg-3 col-6">
    <div class="small-box bg-info shadow-sm">
        <div class="inner">
            <h3>{{ $absenStats['IzinSakit'] }}</h3>
            <p>Izin / Sakit</p>
        </div>
        <div class="icon">
            <i class="fas fa-envelope-open-text"></i>
        </div>
    </div>
</div>
<div class="col-lg-3 col-6">
    <div class="small-box bg-warning shadow-sm">
        <div class="inner">
            <h3>{{ $absenStats['Terlambat'] }}</h3>
            <p>Terlambat</p>
        </div>
        <div class="icon">
            <i class="fas fa-clock"></i>
        </div>
    </div>
</div>
<div class="col-lg-3 col-6">
    <div class="small-box bg-danger shadow-sm">
        <div class="inner">
            <h3>{{ $absenStats['Alpa'] }}</h3>
            <p>Alpa (Tanpa Keterangan)</p>
        </div>
        <div class="icon">
            <i class="fas fa-user-times"></i>
        </div>
    </div>
</div>

<div class="col-md-7">
    <!-- Jadwal Pelajaran Hari Ini -->
    <div class="card card-outline card-primary shadow-sm h-100">
        <div class="card-header border-0 pb-0">
            <h3 class="card-title font-weight-bold"><i class="fas fa-calendar-alt text-primary mr-1"></i> Jadwal Pelajaran Hari Ini</h3>
        </div>
        <div class="card-body">
            <table class="table table-hover table-striped">
                <thead class="bg-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th>Ruang</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $hariIni = date('w');
                        $jamIni = date('H:i');
                    @endphp
                    
                    @if ( $jadwal->count() > 0 )
                        @foreach ($jadwal as $data)
                            @php
                                $isActive = ($jamIni >= $data->jam_mulai && $jamIni <= $data->jam_selesai);
                            @endphp
                            <tr class="{{ $isActive ? 'bg-primary text-white font-weight-bold' : '' }}">
                                <td>{{ $data->jam_mulai }} - {{ $data->jam_selesai }}
                                    @if($isActive) <br><small class="badge badge-warning">Sedang Berlangsung</small> @endif
                                </td>
                                <td>{{ $data->mapel->nama_mapel }}</td>
                                <td>{{ $data->guru->nama_guru }}</td>
                                <td>{{ $data->ruang->nama_ruang }}</td>
                            </tr>
                        @endforeach
                    @elseif ($hariIni == '0' || $hariIni == '6')
                        <tr>
                            <td colspan='4' class="text-center py-4 text-muted"><i class="fas fa-mug-hot fa-2x mb-2"></i><br>Sekolah Libur! Selamat berakhir pekan.</td>
                        </tr>
                    @else
                        <tr>
                            <td colspan='4' class="text-center py-4 text-muted">Tidak ada jadwal pelajaran hari ini.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="col-md-5">
    <!-- Pengumuman -->
    <div class="card card-outline card-warning shadow-sm h-100">
        <div class="card-header border-0 pb-0">
            <h3 class="card-title font-weight-bold"><i class="fas fa-bullhorn text-warning mr-1"></i> Pengumuman Sekolah</h3>
        </div>
        <div class="card-body">
            <div class="alert alert-warning border-0" style="background-color: #fff9e6;">
                {!! $pengumuman->isi ?? 'Belum ada pengumuman saat ini.' !!}
            </div>
        </div>
    </div>
</div>

<div class="col-md-6 mt-4">
    <!-- Grafik Capaian Nilai -->
    <div class="card card-outline card-info shadow-sm">
        <div class="card-header border-0 pb-0">
            <h3 class="card-title font-weight-bold"><i class="fas fa-chart-bar text-info mr-1"></i> Grafik Rata-Rata Nilai</h3>
        </div>
        <div class="card-body">
            @if(count($chartLabels) > 0)
                <canvas id="barChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
            @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-chart-bar fa-2x mb-2"></i><br>Belum ada data nilai ulangan.
                </div>
            @endif
        </div>
    </div>
</div>

<div class="col-md-6 mt-4">
    <!-- Grafik Progres E-Learning -->
    <div class="card card-outline card-success shadow-sm">
        <div class="card-header border-0 pb-0">
            <h3 class="card-title font-weight-bold"><i class="fas fa-chart-pie text-success mr-1"></i> Progres Materi E-Learning</h3>
        </div>
        <div class="card-body">
            @if($progressStats['Total'] > 0)
                <canvas id="pieChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
            @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-book fa-2x mb-2"></i><br>Belum ada materi e-learning untuk kelas ini.
                </div>
            @endif
        </div>
    </div>
</div>

<div class="col-md-12 mt-4">
    <!-- Ekstrakurikuler -->
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header border-0 pb-0">
            <h3 class="card-title font-weight-bold"><i class="fas fa-futbol text-primary mr-1"></i> Pilihan Ekstrakurikuler</h3>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="row">
                <div class="col-md-6">
                    <h5 class="font-weight-bold mb-3">Ekskul yang Diikuti:</h5>
                    @if($siswaEkskul->count() > 0)
                        <ul class="list-group mb-3">
                            @foreach($siswaEkskul as $se)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0 font-weight-bold">{{ $se->ekstrakurikuler->nama_ekskul }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-day"></i> {{ $se->ekstrakurikuler->hari ?? '-' }} | 
                                        <i class="fas fa-clock"></i> {{ $se->ekstrakurikuler->jam_mulai ? date('H:i', strtotime($se->ekstrakurikuler->jam_mulai)) : '-' }} - {{ $se->ekstrakurikuler->jam_selesai ? date('H:i', strtotime($se->ekstrakurikuler->jam_selesai)) : '-' }} | 
                                        <i class="fas fa-map-marker-alt"></i> {{ $se->ekstrakurikuler->tempat ?? '-' }}
                                    </small>
                                </div>
                                <form action="{{ route('siswa.ekskul.destroy', $se->id) }}" method="post" class="form-keluar-ekskul">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-times"></i> Keluar</button>
                                </form>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="alert alert-info">Anda belum bergabung ke ekstrakurikuler manapun.</div>
                    @endif
                </div>
                <div class="col-md-6">
                    <h5 class="font-weight-bold mb-3">Daftar Ekstrakurikuler Baru:</h5>
                    <form action="{{ route('siswa.ekskul.store') }}" method="post">
                        @csrf
                        <div class="input-group">
                            <select name="ekstrakurikuler_id" class="form-control" required>
                                <option value="">-- Pilih Ekstrakurikuler --</option>
                                @foreach($ekstrakurikuler as $eks)
                                    @php
                                        $joined = $siswaEkskul->where('ekstrakurikuler_id', $eks->id)->first();
                                    @endphp
                                    @if(!$joined)
                                        <option value="{{ $eks->id }}">
                                            {{ $eks->nama_ekskul }} 
                                            (Hari: {{ $eks->hari ?? '-' }} | Jam: {{ $eks->jam_mulai ? date('H:i', strtotime($eks->jam_mulai)) : '-' }} | Pembina: {{ $eks->pembina->nama_guru ?? '-' }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            <span class="input-group-append">
                                <button type="submit" class="btn btn-primary">Gabung</button>
                            </span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<!-- ChartJS -->
<script src="{{ asset('plugins/chart.js/Chart.min.js') }}"></script>
<script>
    $(function () {
        $("#Dashboard").addClass("active");
        $("#liDashboard").addClass("menu-open");
        $("#Home").addClass("active");

        @if(count($chartLabels) > 0)
        // Bar Chart (Nilai)
        var barChartCanvas = $('#barChart').get(0).getContext('2d')
        var barChartData = {
            labels  : {!! json_encode($chartLabels) !!},
            datasets: [
                {
                    label               : 'Rata-Rata Nilai (PTS+PAS)',
                    backgroundColor     : 'rgba(60,141,188,0.9)',
                    borderColor         : 'rgba(60,141,188,0.8)',
                    pointRadius          : false,
                    pointColor          : '#3b8bba',
                    pointStrokeColor    : 'rgba(60,141,188,1)',
                    pointHighlightFill  : '#fff',
                    pointHighlightStroke: 'rgba(60,141,188,1)',
                    data                : {!! json_encode($chartData) !!}
                }
            ]
        }
        var barChartOptions = {
            responsive              : true,
            maintainAspectRatio     : false,
            datasetFill             : false,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        max: 100
                    }
                }]
            }
        }
        new Chart(barChartCanvas, {
            type: 'bar',
            data: barChartData,
            options: barChartOptions
        })
        @endif

        @if($progressStats['Total'] > 0)
        // Pie Chart (Progres Materi)
        var pieChartCanvas = $('#pieChart').get(0).getContext('2d')
        var pieData        = {
            labels: [
                'Materi Selesai Dibaca',
                'Materi Belum Dibaca'
            ],
            datasets: [
                {
                    data: [{{ $progressStats['Read'] }}, {{ $progressStats['Unread'] }}],
                    backgroundColor : ['#28a745', '#ffc107'],
                }
            ]
        }
        var pieOptions     = {
            maintainAspectRatio : false,
            responsive : true,
        }
        new Chart(pieChartCanvas, {
            type: 'pie',
            data: pieData,
            options: pieOptions
        })
        @endif

        // SweetAlert for Keluar Ekskul
        $('.form-keluar-ekskul').on('submit', function(e){
            e.preventDefault();
            var form = this;
            Swal.fire({
                title: 'Keluar Ekstrakurikuler?',
                text: "Apakah Anda yakin ingin keluar dari ekstrakurikuler ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    form.submit();
                }
            })
        });
    })
</script>
@endsection
