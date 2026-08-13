@extends('template_backend.home')
@section('heading', 'Dashboard')
@section('page')
  <li class="breadcrumb-item active">Admin</li>
  <li class="breadcrumb-item active">Dashboard</li>
@endsection

@php
    $chartColors = [
        1 => '#d4c148',
        2 => '#ba6906',
        3 => '#ff990a',
        4 => '#00a352',
        5 => '#0b2e75',
        6 => '#2cabe6',
        7 => '#999999',
        8 => '#7980f7',
    ];
@endphp

@section('content')
    <div class="col-lg-4 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $jadwal }}</h3>
                <p>Jadwal</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-alt nav-icon"></i>
            </div>
            <a href="{{ route('jadwal.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-4 col-6">
        <div class="small-box bg-warning">
            <div class="inner" style="color: #FFFFFF;">
                <h3>{{ $guru }}</h3>
                <p>Guru</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-tie nav-icon"></i>
            </div>
            <a href="{{ route('guru.index') }}" style="color: #FFFFFF !important;" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-4 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $siswa }}</h3>
                <p>Siswa</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate nav-icon"></i>
            </div>
            <a href="{{ route('siswa.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-4 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $kelas }}</h3>
                <p>Kelas</p>
            </div>
            <div class="icon">
                <i class="fas fa-home nav-icon"></i>
            </div>
            <a href="{{ route('kelas.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-4 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $mapel }}</h3>
                <p>Mata Pelajaran</p>
            </div>
            <div class="icon">
                <i class="fas fa-book nav-icon"></i>
            </div>
            <a href="{{ route('mapel.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-4 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ $user }}</h3>
                <p>User</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-plus nav-icon"></i>
            </div>
            <a href="{{ route('user.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-tie mr-1"></i>
                    Data Guru
                </h3>
                <div class="card-tools">
                    <span class="badge badge-success">{{ $guru }} Guru</span>
                </div>
            </div>
            <div class="card-body">
                <div class="position-relative mb-4">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="chart-responsive">
                                <canvas id="pieChartGuru" height="200"></canvas>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <ul class="chart-legend clearfix">
                                <li><i class="far fa-circle text-primary"></i> Laki-laki ({{ $gurulk }})</li>
                                <li><i class="far fa-circle text-danger"></i> Perempuan ({{ $gurupr }})</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-graduate mr-1"></i>
                    Data Siswa
                </h3>
                <div class="card-tools">
                    <span class="badge badge-success">{{ $siswa }} Siswa</span>
                </div>
            </div>
            <div class="card-body">
                <div class="position-relative mb-4">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="chart-responsive">
                                <canvas id="pieChartSiswa" height="200"></canvas>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <ul class="chart-legend clearfix">
                                <li><i class="far fa-circle text-primary"></i> Laki-laki ({{ $siswalk }})</li>
                                <li><i class="far fa-circle text-danger"></i> Perempuan ({{ $siswapr }})</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-home mr-1"></i>
                    Kelas / Paket Keahlian
                </h3>
                <div class="card-tools">
                    <span class="badge badge-success">{{ $kelas }} Kelas</span>
                </div>
            </div>
            <div class="card-body">
                <div class="position-relative mb-4">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="chart-responsive">
                                <canvas id="pieChartPaket" height="150"></canvas>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <ul class="chart-legend clearfix">
                                @foreach ($paket as $p)
                                    <li><i class="far fa-circle" style="color: {{ $chartColors[$p->id] ?? '#6c757d' }}"></i> {{ $p->ket }} ({{ $paketCounts[$p->id] ?? 0 }})</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        $(document).ready(function () {
            'use strict'

            var pieOptions = {
                legend: {
                    display: false
                }
            }

            new Chart($('#pieChartGuru').get(0).getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Laki-laki', 'Perempuan'],
                    datasets: [{
                        data: [{{ $gurulk }}, {{ $gurupr }}],
                        backgroundColor: ['#007BFF', '#DC3545']
                    }]
                },
                options: pieOptions
            })

            new Chart($('#pieChartSiswa').get(0).getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Laki-laki', 'Perempuan'],
                    datasets: [{
                        data: [{{ $siswalk }}, {{ $siswapr }}],
                        backgroundColor: ['#007BFF', '#DC3545']
                    }]
                },
                options: pieOptions
            })

            var paketLabels = @json($paket->pluck('ket')->values());
            var paketData   = @json($paket->map(function ($p) use ($paketCounts) {
                return $paketCounts[$p->id] ?? 0;
            })->values());
            var paketColors = @json($paket->map(function ($p) use ($chartColors) {
                return $chartColors[$p->id] ?? '#6c757d';
            })->values());

            new Chart($('#pieChartPaket').get(0).getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: paketLabels,
                    datasets: [{
                        data: paketData,
                        backgroundColor: paketColors
                    }]
                },
                options: pieOptions
            })
        })

        $("#Dashboard").addClass("active");
        $("#liDashboard").addClass("menu-open");
        $("#AdminHome").addClass("active");
    </script>
@endsection
