<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-light-primary elevation-2">
    <!-- Brand Logo -->
    <a href="{{ url('/') }}" class="brand-link" style="background: #ffffff; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; padding: 10px 14px; text-decoration: none; min-height: 56px;">
        <img src="{{ isset($sekolah_setting) && $sekolah_setting->logo ? asset($sekolah_setting->logo) : asset('img/favicon.png') }}" alt="Logo" class="brand-image img-circle elevation-1" style="max-height: 38px; width: 38px; object-fit: contain; margin-left: 0; margin-right: 10px; flex-shrink: 0;">
        <span class="brand-text font-weight-bold" style="color: #0f172a; font-size: 12.5px; line-height: 1.25; white-space: normal; word-break: break-word; overflow: visible;">
            {{ isset($sekolah_setting) && $sekolah_setting->nama_sekolah ? $sekolah_setting->nama_sekolah : 'SIAKAD' }}
        </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                @if (Auth::user()->role == 'Admin' || Auth::user()->role == 'Operator')
                    <li class="nav-item">
                        <a href="{{ route('admin.home') }}" class="nav-link" id="AdminHome">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item has-treeview" id="liMasterData">
                        <a href="#" class="nav-link" id="MasterData">
                            <i class="nav-icon fas fa-edit"></i>
                            <p>
                                Master Data
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview ml-4">
                            <li class="nav-item">
                                <a href="{{ route('jadwal.index') }}" class="nav-link" id="DataJadwal">
                                    <i class="fas fa-calendar-alt nav-icon"></i>
                                    <p>Data Jadwal</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('guru.index') }}" class="nav-link" id="DataGuru">
                                    <i class="fas fa-users nav-icon"></i>
                                    <p>Data Guru</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('kelas.index') }}" class="nav-link" id="DataKelas">
                                    <i class="fas fa-home nav-icon"></i>
                                    <p>Data Kelas</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('siswa.index') }}" class="nav-link" id="DataSiswa">
                                    <i class="fas fa-users nav-icon"></i>
                                    <p>Data Siswa</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('prestasi.index') }}" class="nav-link" id="DataPrestasi">
                                    <i class="fas fa-trophy nav-icon"></i>
                                    <p>Prestasi Siswa</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('mapel.index') }}" class="nav-link" id="DataMapel">
                                    <i class="fas fa-book nav-icon"></i>
                                    <p>Struktur & Mata Pelajaran</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('tapel.index') }}" class="nav-link" id="DataTapel">
                                    <i class="fas fa-calendar-check nav-icon"></i>
                                    <p>Tahun Akademik</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('ekstrakurikuler.index') }}" class="nav-link" id="DataEkskul">
                                    <i class="fas fa-futbol nav-icon"></i>
                                    <p>Data Ekstrakurikuler</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('user.index') }}" class="nav-link" id="DataUser">
                                    <i class="fas fa-user-plus nav-icon"></i>
                                    <p>Data User</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @if (Auth::user()->role == "Admin")
                        <li class="nav-item has-treeview" id="liViewTrash">
                            <a href="#" class="nav-link" id="ViewTrash">
                                <i class="nav-icon fas fa-recycle"></i>
                                <p>
                                    View Trash
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview ml-4">
                                <li class="nav-item">
                                    <a href="{{ route('jadwal.trash') }}" class="nav-link" id="TrashJadwal">
                                        <i class="fas fa-calendar-alt nav-icon"></i>
                                        <p>Trash Jadwal</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('guru.trash') }}" class="nav-link" id="TrashGuru">
                                        <i class="fas fa-users nav-icon"></i>
                                        <p>Trash Guru</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('kelas.trash') }}" class="nav-link" id="TrashKelas">
                                        <i class="fas fa-home nav-icon"></i>
                                        <p>Trash Kelas</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('siswa.trash') }}" class="nav-link" id="TrashSiswa">
                                        <i class="fas fa-users nav-icon"></i>
                                        <p>Trash Siswa</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mapel.trash') }}" class="nav-link" id="TrashMapel">
                                        <i class="fas fa-book nav-icon"></i>
                                        <p>Trash Mapel</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('tapel.trash') }}" class="nav-link" id="TrashTapel">
                                        <i class="fas fa-calendar-check nav-icon"></i>
                                        <p>Trash Tahun Akademik</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('user.trash') }}" class="nav-link" id="TrashUser">
                                        <i class="fas fa-user nav-icon"></i>
                                        <p>Trash User</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @else
                    @endif
                    <li class="nav-item">
                        <a href="{{ route('guru.absensi') }}" class="nav-link" id="AbsensiGuru">
                            <i class="fas fa-calendar-check nav-icon"></i>
                            <p>Absensi Guru</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('absensi.siswa.scan') }}" class="nav-link" id="AbsensiSiswa">
                            <i class="fas fa-camera nav-icon text-primary"></i>
                            <p>Presensi Wajah & QR</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('absensi.siswa.rekap') }}" class="nav-link" id="RekapAbsensiSiswa">
                            <i class="fas fa-calendar-alt nav-icon"></i>
                            <p>Rekap Absen Siswa</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('izin.index') }}" class="nav-link" id="IzinSiswaMenu">
                            <i class="fas fa-envelope-open-text nav-icon"></i>
                            <p>Izin Siswa</p>
                        </a>
                    </li>
                    <li class="nav-item has-treeview" id="liNilai">
                        <a href="#" class="nav-link" id="Nilai">
                            <i class="nav-icon fas fa-file-signature"></i>
                            <p>
                                Asesmen & Rapor
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview ml-4">
                            <li class="nav-item">
                                <a href="{{ route('ulangan-kelas') }}" class="nav-link" id="Ulangan">
                                    <i class="fas fa-file-alt nav-icon"></i>
                                    <p>Hasil Asesmen</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('rapot-kelas') }}" class="nav-link" id="Rapot">
                                    <i class="fas fa-file-alt nav-icon"></i>
                                    <p>Capaian Rapor</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('cbt.index') }}" class="nav-link" id="CbtAdmin">
                                    <i class="fas fa-laptop-code nav-icon"></i>
                                    <p>Ujian Online (CBT)</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item has-treeview" id="liRppAdmin">
                        <a href="#" class="nav-link" id="RppAdmin">
                            <i class="nav-icon fas fa-file-invoice text-primary"></i>
                            <p>
                                Perangkat Ajar (RPP)
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview ml-4">
                            <li class="nav-item">
                                <a href="{{ route('rpp.index') }}" class="nav-link" id="RppAdminList">
                                    <i class="fas fa-list-alt nav-icon"></i>
                                    <p>Data RPP Guru</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('rpp.generator') }}" class="nav-link" id="RppAdminGenerator">
                                    <i class="fas fa-magic nav-icon"></i>
                                    <p>Generator RPP (AI)</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('sekolah.index') }}" class="nav-link" id="Pengaturan">
                            <i class="nav-icon fas fa-school"></i>
                            <p>Pengaturan Sekolah</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.pengumuman') }}" class="nav-link" id="Pengumuman">
                            <i class="nav-icon fas fa-clipboard"></i>
                            <p>Pengumuman</p>
                        </a>
                    </li>
                @elseif (Auth::user()->role == 'Guru' && Auth::user()->guru(Auth::user()->id_card))
                    <li class="nav-item has-treeview">
                        <a href="{{ url('/') }}" class="nav-link" id="Home">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('absen.harian') }}" class="nav-link" id="AbsenGuru">
                            <i class="fas fa-calendar-check nav-icon"></i>
                            <p>Absen</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('absensi.siswa.scan') }}" class="nav-link" id="AbsensiSiswa">
                            <i class="fas fa-camera nav-icon text-primary"></i>
                            <p>Presensi Wajah & QR</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('jadwal.guru') }}" class="nav-link" id="JadwalGuru">
                            <i class="fas fa-calendar-alt nav-icon"></i>
                            <p>Jadwal</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('absen-ekskul.index') }}" class="nav-link" id="Ekskul">
                            <i class="fas fa-futbol nav-icon"></i>
                            <p>Absensi Ekskul</p>
                        </a>
                    </li>
                    <li class="nav-item has-treeview" id="liNilaiGuru">
                        <a href="#" class="nav-link" id="NilaiGuru">
                            <i class="nav-icon fas fa-file-signature"></i>
                            <p>
                                Asesmen & Rapor
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview ml-4">
                            <li class="nav-item">
                                <a href="{{ route('ulangan.index') }}" class="nav-link" id="UlanganGuru">
                                    <i class="fas fa-file-alt nav-icon"></i>
                                    <p>Entry Hasil Asesmen</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('rapot.index') }}" class="nav-link" id="RapotGuru">
                                    <i class="fas fa-file-alt nav-icon"></i>
                                    <p>Entry Capaian Rapor</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('nilai.ekskul.index') }}" class="nav-link" id="EkskulGuru">
                                    <i class="fas fa-futbol nav-icon"></i>
                                    <p>Entry Nilai Ekstrakurikuler</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('cbt.index') }}" class="nav-link" id="CbtGuru">
                                    <i class="fas fa-laptop-code nav-icon"></i>
                                    <p>Ujian Online (CBT)</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @if(Auth::user()->guru(Auth::user()->id_card) && Auth::user()->guru(Auth::user()->id_card)->is_bk == 1)
                    <li class="nav-item has-treeview" id="liModulBk">
                        <a href="#" class="nav-link" id="ModulBk">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>
                                Modul BK
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview ml-4">
                            <li class="nav-item">
                                <a href="{{ route('pelanggaran.index') }}" class="nav-link" id="BukuKasus">
                                    <i class="fas fa-book-dead nav-icon"></i>
                                    <p>Pelanggaran Siswa</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('konseling.index') }}" class="nav-link" id="BukuKonseling">
                                    <i class="fas fa-hands-helping nav-icon"></i>
                                    <p>Catatan Konseling</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endif
                    <li class="nav-item has-treeview" id="liRppGuru">
                        <a href="#" class="nav-link" id="RppGuru">
                            <i class="nav-icon fas fa-file-invoice text-primary"></i>
                            <p>
                                Perangkat Ajar (RPP)
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview ml-4">
                            <li class="nav-item">
                                <a href="{{ route('rpp.index') }}" class="nav-link" id="RppList">
                                    <i class="fas fa-list-alt nav-icon"></i>
                                    <p>Daftar RPP / Modul</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('rpp.generator') }}" class="nav-link" id="RppGenerator">
                                    <i class="fas fa-magic nav-icon"></i>
                                    <p>Generator RPP (AI)</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item has-treeview" id="liElearning">
                        <a href="#" class="nav-link" id="ElearningMenu">
                            <i class="nav-icon fas fa-graduation-cap"></i>
                            <p>
                                E-Learning
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview ml-4">
                            <li class="nav-item">
                                <a href="{{ route('elearning.materi.index') }}" class="nav-link" id="MateriMenu">
                                    <i class="fas fa-book nav-icon"></i>
                                    <p>Materi Pembelajaran</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('elearning.tugas.index') }}" class="nav-link" id="TugasMenu">
                                    <i class="fas fa-tasks nav-icon"></i>
                                    <p>Tugas & Penilaian</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @elseif (Auth::user()->role == 'Siswa' && Auth::user()->siswa(Auth::user()->no_induk))
                    <li class="nav-item has-treeview">
                        <a href="{{ url('/') }}" class="nav-link" id="Home">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('siswa.kartu') }}" class="nav-link" id="KartuPelajar">
                            <i class="fas fa-id-card nav-icon"></i>
                            <p>Kartu Pelajar & QR</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('jadwal.siswa') }}" class="nav-link" id="JadwalSiswa">
                            <i class="fas fa-calendar-alt nav-icon"></i>
                            <p>Jadwal</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('ujian.index') }}" class="nav-link" id="CbtSiswa">
                            <i class="fas fa-edit nav-icon"></i>
                            <p>Ujian Online (CBT)</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('ulangan.siswa') }}" class="nav-link" id="UlanganSiswa">
                            <i class="fas fa-file-alt nav-icon"></i>
                            <p>Hasil Asesmen</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('rapot.siswa') }}" class="nav-link" id="RapotSiswa">
                            <i class="fas fa-file-alt nav-icon"></i>
                            <p>Rapor</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('izin.index') }}" class="nav-link" id="IzinSiswaMenu">
                            <i class="fas fa-envelope-open-text nav-icon"></i>
                            <p>Izin Mandiri</p>
                        </a>
                    </li>
                    <li class="nav-item has-treeview" id="liElearning">
                        <a href="#" class="nav-link" id="ElearningMenu">
                            <i class="nav-icon fas fa-graduation-cap"></i>
                            <p>
                                E-Learning
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview ml-4">
                            <li class="nav-item">
                                <a href="{{ route('siswa.materi') }}" class="nav-link" id="MateriMenu">
                                    <i class="fas fa-book nav-icon"></i>
                                    <p>Materi Pembelajaran</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('siswa.tugas') }}" class="nav-link" id="TugasMenu">
                                    <i class="fas fa-tasks nav-icon"></i>
                                    <p>Tugas & PR</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item has-treeview">
                        <a href="{{ url('/') }}" class="nav-link" id="Home">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
