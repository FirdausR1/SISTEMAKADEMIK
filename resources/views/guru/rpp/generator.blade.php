@extends('template_backend.home')
@section('heading', 'Generator RPP Kurikulum Nasional')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('rpp.index') }}">Perangkat Ajar (RPP)</a></li>
  <li class="breadcrumb-item active">Generator AI</li>
@endsection

@section('content')
<div class="col-md-12">
    <!-- Custom Modern Styling for RPP Generator -->
    <style>
        :root {
            --rpp-primary: #0284c7;
            --rpp-primary-hover: #0369a1;
            --rpp-primary-light: #e0f2fe;
            --rpp-accent: #06b6d4;
            --rpp-success: #10b981;
            --rpp-border: #e2e8f0;
            --rpp-bg-subtle: #f8fafc;
        }

        .rpp-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid var(--rpp-border);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .rpp-header-gradient {
            background: linear-gradient(135deg, #0284c7 0%, #2563eb 50%, #06b6d4 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(2, 132, 199, 0.3);
        }

        .rpp-header-gradient::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .form-section-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 2px solid #f1f5f9;
        }

        .form-section-title i {
            color: var(--rpp-primary);
        }

        .rpp-input-group {
            margin-bottom: 16px;
        }

        .rpp-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .rpp-label .req {
            color: #ef4444;
            margin-left: 2px;
        }

        .rpp-label .sub {
            font-size: 0.75rem;
            font-weight: 400;
            color: #64748b;
        }

        .rpp-control {
            width: 100%;
            padding: 10px 14px;
            font-size: 0.875rem;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            background-color: #ffffff;
            color: #1e293b;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        }

        .rpp-control:focus {
            border-color: var(--rpp-primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
            background-color: #ffffff;
        }

        .rpp-control:disabled, .rpp-control[readonly] {
            background-color: #f1f5f9;
            color: #64748b;
            cursor: not-allowed;
            border-color: #e2e8f0;
        }

        /* Profil Lulusan Pills */
        .profil-pills-container {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 6px;
        }

        .profil-pill {
            cursor: pointer;
            padding: 7px 14px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 500;
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            color: #475569;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            user-select: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .profil-pill:hover {
            border-color: #38bdf8;
            background: #f0f9ff;
            color: var(--rpp-primary);
        }

        .profil-pill.active {
            background: linear-gradient(135deg, #0284c7, #2563eb);
            color: #ffffff;
            border-color: #0284c7;
            box-shadow: 0 2px 8px rgba(2, 132, 199, 0.35);
        }

        /* Assessment Cards */
        .assessment-box {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            transition: all 0.2s ease;
        }

        .assessment-box:hover {
            border-color: #cbd5e1;
            background: #ffffff;
        }

        .assessment-main-check {
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 0.88rem;
        }

        .sub-check-group {
            margin-left: 24px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #cbd5e1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sub-check-label {
            font-size: 0.8rem;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        .sub-check-label:hover {
            color: #1e293b;
        }

        /* Action Button */
        .btn-generate-rpp {
            background: linear-gradient(135deg, #0284c7 0%, #2563eb 50%, #0ea5e9 100%);
            color: #ffffff;
            font-size: 1rem;
            font-weight: 700;
            padding: 14px 24px;
            border-radius: 12px;
            border: none;
            width: 100%;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.35);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-generate-rpp:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(2, 132, 199, 0.45);
            background: linear-gradient(135deg, #0369a1 0%, #1d4ed8 50%, #0284c7 100%);
            color: #ffffff;
        }

        .btn-generate-rpp:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }

        /* Panel 2 Output Styling */
        .output-header-bar {
            background: #f0fdf4;
            border-bottom: 1px solid #bbf7d0;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .status-badge-live {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #dcfce7;
            color: #166534;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: pulseGreen 1.8s infinite;
        }

        @keyframes pulseGreen {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .btn-output-action {
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-action-save {
            background: #0284c7;
            color: #ffffff;
        }
        .btn-action-save:hover { background: #0369a1; color: #ffffff; }

        .btn-action-copy {
            background: #059669;
            color: #ffffff;
        }
        .btn-action-copy:hover { background: #047857; color: #ffffff; }

        .btn-action-word {
            background: #2563eb;
            color: #ffffff;
        }
        .btn-action-word:hover { background: #1d4ed8; color: #ffffff; }

        .btn-action-print {
            background: #dc2626;
            color: #ffffff;
        }
        .btn-action-print:hover { background: #b91c1c; color: #ffffff; }

        .rpp-document-paper {
            background: #ffffff;
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.82rem;
            line-height: 1.45;
            color: #1e293b;
            padding: 24px;
            border-radius: 12px;
            white-space: pre-wrap;
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            background: #fafaf9;
            max-height: 750px;
            overflow-y: auto;
        }

        /* Empty state guide card */
        .empty-state-guide {
            padding: 40px 24px;
            text-align: center;
            background: #ffffff;
        }

        .step-item {
            text-align: left;
            padding: 14px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .step-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--rpp-primary-light);
            color: var(--rpp-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        /* Responsive Dual-Panel Grid */
        .split-dashboard-wrapper {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        @media (min-width: 992px) {
            .split-dashboard-wrapper {
                display: grid;
                grid-template-columns: 46% 54%;
                gap: 24px;
                align-items: start;
            }
        }

        /* Print Media Style */
        @media print {
            body * {
                visibility: hidden;
            }
            #printable-rpp-area, #printable-rpp-area * {
                visibility: visible;
            }
            #printable-rpp-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                font-family: Arial, sans-serif !important;
                font-size: 10pt !important;
                line-height: 1.4 !important;
                white-space: pre-wrap !important;
                padding: 15mm !important;
                background: #ffffff !important;
                color: #000000 !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>

    <!-- Header Banner -->
    <div class="rpp-header-gradient">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge badge-light px-3 py-1 text-primary font-weight-bold" style="border-radius: 50px; font-size: 0.75rem;">
                        <i class="fas fa-magic mr-1"></i> Smart Assistant Guru
                    </span>
                    <span class="badge badge-warning px-3 py-1 font-weight-bold" style="border-radius: 50px; font-size: 0.75rem;">
                        Kurikulum Nasional / Deep Learning
                    </span>
                </div>
                <h2 class="font-weight-bold mb-1" style="font-size: 1.6rem; letter-spacing: -0.5px;">Generator RPP & Modul Ajar AI</h2>
                <p class="mb-0 text-white-50" style="font-size: 0.88rem; max-width: 650px;">
                    Rancang RPP terintegrasi pendekatan <em>Deep Learning</em> (Mindful, Meaningful, Joyful), LKPD interaktif dengan tabel & prompt visual, serta lampiran asesmen siap pakai.
                </p>
            </div>
            <div class="text-md-right mt-3 mt-md-0 d-flex gap-2 justify-content-md-end flex-wrap">
                <a href="{{ route('rpp.index') }}" class="btn btn-outline-light btn-sm font-weight-bold" style="border-radius: 10px;">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar RPP
                </a>
                <a href="https://kurikulum.kemendikdasmen.go.id/panduan-mapel" target="_blank" class="btn btn-light btn-sm shadow-sm font-weight-bold" style="border-radius: 10px; color: var(--rpp-primary);">
                    <i class="fas fa-external-link-alt mr-1"></i> Panduan Kurikulum
                </a>
            </div>
        </div>
    </div>

    <!-- Dual Panel Split Screen Dashboard -->
    <div class="split-dashboard-wrapper">
        
        <!-- PANEL 1: FORMULIR INPUT DATA (SISI KIRI) -->
        <div class="rpp-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="font-weight-bold text-dark mb-0">
                    <i class="fas fa-sliders-h mr-2 text-primary"></i> Konfigurasi Pembelajaran
                </h5>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="btnResetForm" style="border-radius: 8px; font-size: 0.75rem;">
                    <i class="fas fa-undo mr-1"></i> Reset Form
                </button>
            </div>
            <p class="text-muted mb-4" style="font-size: 0.8rem;">
                Lengkapi rincian pembelajaran di bawah ini. Sistem secara otomatis menyesuaikan fase, sintaks, LKPD, dan kisi-kisi asesmen.
            </p>

            <form id="rppForm" autocomplete="off">
                <!-- 1. Jenjang Pendidikan -->
                <div class="rpp-input-group">
                    <label class="rpp-label">
                        1. Jenjang Pendidikan <span class="req">*</span>
                    </label>
                    <select id="inputJenjang" class="rpp-control" required>
                        <option value="" selected disabled>-- Pilih Jenjang Pendidikan --</option>
                        <option value="TK">TK</option>
                        <option value="SD/MI">SD/MI</option>
                        <option value="SMP/MTs">SMP/MTs</option>
                        <option value="SMA/MA" selected>SMA/MA</option>
                        <option value="SMK">SMK</option>
                    </select>
                </div>

                <!-- 2. Kelas & 3. Fase -->
                <div class="row">
                    <div class="col-md-7">
                        <div class="rpp-input-group">
                            <label class="rpp-label">
                                2. Kelas <span class="req">*</span>
                            </label>
                            <select id="inputKelas" class="rpp-control" required>
                                <option value="" disabled>-- Pilih Kelas --</option>
                                <option value="Kelas 10" selected>Kelas 10</option>
                                <option value="Kelas 11">Kelas 11</option>
                                <option value="Kelas 12">Kelas 12</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="rpp-input-group">
                            <label class="rpp-label">
                                3. Fase <span class="sub">(Otomatis)</span>
                            </label>
                            <input type="text" id="inputFase" class="rpp-control" value="Fase E" readonly>
                        </div>
                    </div>
                </div>

                <!-- 4. Semester & 5. Mata Pelajaran -->
                <div class="row">
                    <div class="col-md-5">
                        <div class="rpp-input-group">
                            <label class="rpp-label">
                                4. Semester <span class="req">*</span>
                            </label>
                            <select id="inputSemester" class="rpp-control" required>
                                <option value="" selected disabled>-- Pilih Semester --</option>
                                <option value="Semester 1" selected>Semester 1</option>
                                <option value="Semester 2">Semester 2</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="rpp-input-group">
                            <label class="rpp-label">
                                5. Mata Pelajaran <span class="req">*</span>
                            </label>
                            <input type="text" id="inputMapel" class="rpp-control" placeholder="Contoh: IPA, Matematika, Bahasa Indonesia..." value="{{ isset($guru) && $guru->mapel ? $guru->mapel->nama_mapel : '' }}" required>
                        </div>
                    </div>
                </div>

                <!-- 6. Capaian Pembelajaran (CP) -->
                <div class="rpp-input-group">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="rpp-label mb-0">
                            6. Capaian Pembelajaran (CP) <span class="req">*</span>
                        </label>
                        <a href="https://kurikulum.kemendikdasmen.go.id/panduan-mapel" target="_blank" class="text-primary font-weight-bold" style="font-size: 0.75rem;">
                            (lihat referensi CP) <i class="fas fa-external-link-alt ml-1"></i>
                        </a>
                    </div>
                    <textarea id="inputCp" class="rpp-control" rows="3" placeholder="Salin atau ketik teks Capaian Pembelajaran (CP) di sini..." required></textarea>
                </div>

                <!-- 7. Topik / Materi Pokok -->
                <div class="rpp-input-group">
                    <label class="rpp-label">
                        7. Topik / Materi Pokok <span class="req">*</span>
                    </label>
                    <input type="text" id="inputTopik" class="rpp-control" placeholder="Contoh: Sistem Pencernaan Manusia, Teorema Pythagoras, Teks Narasi..." required>
                </div>

                <!-- 8. Karakteristik Peserta Didik -->
                <div class="rpp-input-group">
                    <label class="rpp-label">
                        8. Karakteristik Peserta Didik <span class="req">*</span>
                    </label>
                    <textarea id="inputKarakteristik" class="rpp-control" rows="2" placeholder="Contoh: Gaya belajar visual, aktif bergerak, membutuhkan media konkrit, minat tinggi pada teknologi..." required>Peserta didik memiliki gaya belajar bervariasi (visual, auditori, kinestetik) dan antusias terhadap pembelajaran kontekstual berbasis masalah.</textarea>
                </div>

                <!-- 9. Dimensi Profil Lulusan (Max 3) -->
                <div class="rpp-input-group">
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="rpp-label mb-0">
                            9. Dimensi Profil Lulusan <span class="req">*</span>
                            <span class="sub">(Pilih maksimal 3)</span>
                        </label>
                        <span id="profilCounter" class="badge badge-light border text-primary font-weight-bold" style="font-size: 0.75rem;">
                            Dipilih: 0/3
                        </span>
                    </div>
                    <div class="profil-pills-container" id="profilPillsGroup">
                        <span class="profil-pill" data-val="Keimanan dan ketakwaan kepada Tuhan YME"><i class="fas fa-praying-hands"></i> Keimanan dan ketakwaan kepada Tuhan YME</span>
                        <span class="profil-pill" data-val="Kewargaan"><i class="fas fa-flag"></i> Kewargaan</span>
                        <span class="profil-pill active" data-val="Penalaran kritis"><i class="fas fa-brain"></i> Penalaran kritis</span>
                        <span class="profil-pill active" data-val="Kreativitas"><i class="fas fa-lightbulb"></i> Kreativitas</span>
                        <span class="profil-pill active" data-val="Kolaborasi"><i class="fas fa-users"></i> Kolaborasi</span>
                        <span class="profil-pill" data-val="Kemandirian"><i class="fas fa-user-check"></i> Kemandirian</span>
                        <span class="profil-pill" data-val="Kesehatan"><i class="fas fa-heartbeat"></i> Kesehatan</span>
                        <span class="profil-pill" data-val="Komunikasi"><i class="fas fa-comments"></i> Komunikasi</span>
                    </div>
                    <div id="profilAlert" class="text-danger mt-1 font-weight-bold d-none" style="font-size: 0.75rem;">
                        <i class="fas fa-exclamation-circle mr-1"></i> Maksimal 3 Dimensi Profil Lulusan yang dapat dipilih!
                    </div>
                </div>

                <!-- 10. Pengaturan Waktu -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="rpp-input-group">
                            <label class="rpp-label">
                                10a. Jumlah Pertemuan <span class="req">*</span>
                            </label>
                            <input type="number" id="inputJmlPertemuan" class="rpp-control" value="2" min="1" max="10" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="rpp-input-group">
                            <label class="rpp-label">
                                10b. Jam per Pertemuan <span class="req">*</span>
                            </label>
                            <input type="text" id="inputJamPertemuan" class="rpp-control" value="2 JP (2 x 45 menit)" required>
                        </div>
                    </div>
                </div>

                <!-- 11. Model Pembelajaran -->
                <div class="rpp-input-group">
                    <label class="rpp-label">
                        11. Model Pembelajaran <span class="req">*</span>
                    </label>
                    <select id="inputModel" class="rpp-control" required>
                        <option value="" disabled>-- Pilih Model Pembelajaran --</option>
                        <option value="Problem Based Learning" selected>Problem Based Learning (PBL)</option>
                        <option value="Project Based Learning">Project Based Learning (PjBL)</option>
                        <option value="Inquiry Learning">Inquiry Learning</option>
                        <option value="Discovery Learning">Discovery Learning</option>
                        <option value="Lainnya">Lainnya (Tentukan Sendiri)</option>
                    </select>
                    <!-- Input Kondisional jika Lainnya -->
                    <div id="modelLainnyaContainer" class="mt-2 d-none">
                        <input type="text" id="inputModelLainnya" class="rpp-control" placeholder="Tuliskan nama dan deskripsi model pembelajaran yang diinginkan...">
                    </div>
                </div>

                <!-- 12. Jenis Asesmen -->
                <div class="rpp-input-group">
                    <label class="rpp-label mb-2">
                        12. Jenis Asesmen Pembelajaran
                    </label>
                    <div class="row">
                        <!-- Formatif -->
                        <div class="col-md-6 mb-2">
                            <div class="assessment-box">
                                <label class="assessment-main-check">
                                    <input type="checkbox" id="checkFormatif" checked>
                                    <span>Asesmen Formatif</span>
                                </label>
                                <div class="sub-check-group" id="subFormatifContainer">
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="fmt_pretest" checked> Pertanyaan Awal / Pretest
                                    </label>
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="fmt_kuis" checked> Kuis Singkat Pilihan Ganda
                                    </label>
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="fmt_observasi" checked> Observasi Sikap & Profil
                                    </label>
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="fmt_unjuk_kerja" checked> Unjuk Kerja & Diskusi LKPD
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Sumatif -->
                        <div class="col-md-6 mb-2">
                            <div class="assessment-box">
                                <label class="assessment-main-check">
                                    <input type="checkbox" id="checkSumatif" checked>
                                    <span>Asesmen Sumatif</span>
                                </label>
                                <div class="sub-check-group" id="subSumatifContainer">
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="smt_proyek" checked> Tugas Proyek / Produk
                                    </label>
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="smt_unjuk_kinerja" checked> Unjuk Kinerja Portofolio
                                    </label>
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="smt_tes_tertulis" checked> Tes Tertulis Akhir Bab
                                    </label>
                                    <div id="subTesTertulisDetail" class="ml-3 pl-2 border-left">
                                        <label class="sub-check-label">
                                            <input type="checkbox" id="smt_pg" checked> Pilihan Ganda:
                                            <select id="smt_pg_opsi" class="ml-1 py-0 px-1 border rounded" style="font-size: 0.75rem;">
                                                <option value="4 Opsi (A,B,C,D)" selected>4 Opsi (A-D)</option>
                                                <option value="5 Opsi (A,B,C,D,E)">5 Opsi (A-E)</option>
                                            </select>
                                        </label>
                                        <label class="sub-check-label mt-1">
                                            <input type="checkbox" id="smt_uraian" checked> Uraian HOTS (Esai)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 13. Tombol Utama -->
                <div class="mt-4">
                    <button type="button" id="btnSubmitGenerate" class="btn-generate-rpp">
                        <span id="spinnerIcon" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        <i id="btnNormalIcon" class="fas fa-bolt"></i>
                        <span id="btnText">BUAT RPP SEKARANG</span>
                    </button>
                    <p class="text-center text-muted mt-2 mb-0" style="font-size: 0.75rem;">
                        <i class="fas fa-shield-alt text-success mr-1"></i> RPP disusun lengkap mencakup LKPD, sintaks pembelajaran, dan lampiran instrumen asesmen.
                    </p>
                </div>
            </form>
        </div>

        <!-- PANEL 2: AREA HASIL GENERATE & EKSPOR (SISI KANAN) -->
        <div class="rpp-card overflow-hidden">
            
            <!-- Output Header Bar (Visible when generated) -->
            <div id="outputHeaderBar" class="output-header-bar d-none">
                <div class="d-flex align-items-center gap-2">
                    <span class="status-badge-live">
                        <span class="pulse-dot"></span> RPP berhasil dibuat
                    </span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn-output-action btn-action-save" id="btnSaveToMyRpp" title="Simpan dokumen ke Daftar RPP Saya">
                        <i class="fas fa-save"></i> Simpan ke RPP Saya
                    </button>
                    <button type="button" class="btn-output-action btn-action-copy" id="btnCopyText" title="Salin seluruh isi dokumen RPP">
                        <i class="fas fa-copy"></i> Salin
                    </button>
                    <button type="button" class="btn-output-action btn-action-word" id="btnDownloadWord" title="Unduh format dokumen Word (.doc)">
                        <i class="fas fa-file-word"></i> Download Word
                    </button>
                    <button type="button" class="btn-output-action btn-action-print" id="btnPrintPdf" title="Cetak langsung atau simpan sebagai PDF A4">
                        <i class="fas fa-print"></i> Cetak PDF
                    </button>
                </div>
            </div>

            <!-- Tab Switcher (Visible when generated) -->
            <div id="outputTabsContainer" class="px-3 pt-2 bg-light border-bottom d-none">
                <ul class="nav nav-pills" id="rppOutputTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active font-weight-bold" id="tabFormatted-tab" data-toggle="pill" href="#tabFormatted" role="tab" style="font-size: 0.82rem; border-radius: 8px;">
                            <i class="fas fa-file-alt mr-1"></i> Dokumen Resmi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" id="tabRaw-tab" data-toggle="pill" href="#tabRaw" role="tab" style="font-size: 0.82rem; border-radius: 8px;">
                            <i class="fas fa-code mr-1"></i> Teks Mentah (Editor)
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Panel Content Area -->
            <div class="p-3">
                
                <!-- EMPTY STATE (Default Guide Card) -->
                <div id="emptyStateContainer" class="empty-state-guide">
                    <div style="width: 70px; height: 70px; margin: 0 auto 16px; background: var(--rpp-primary-light); color: var(--rpp-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h4 class="font-weight-bold text-dark mb-2">Panduan Penggunaan Generator RPP</h4>
                    <p class="text-muted mx-auto mb-4" style="max-width: 480px; font-size: 0.86rem;">
                        Ikuti 3 langkah mudah berikut untuk menghasilkan dokumen RPP / Modul Ajar Kurikulum Nasional berstandar resmi:
                    </p>

                    <div class="d-flex flex-column gap-3 text-left mb-4" style="max-width: 520px; margin: 0 auto;">
                        <div class="step-item">
                            <div class="step-num">1</div>
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark" style="font-size: 0.88rem;">Pilih Jenjang, Kelas & Semester</h6>
                                <p class="text-muted mb-0" style="font-size: 0.78rem;">
                                    Sistem akan otomatis menentukan Fase pembelajaran (Fondasi, A, B, C, D, E, atau F).
                                </p>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-num">2</div>
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark" style="font-size: 0.88rem;">Isi Topik & Dimensi Profil Lulusan</h6>
                                <p class="text-muted mb-0" style="font-size: 0.78rem;">
                                    Tentukan materi pokok, karakteristik siswa, dan pilih hingga 3 dimensi profil lulusan utama.
                                </p>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-num">3</div>
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark" style="font-size: 0.88rem;">Klik "BUAT RPP" & Simpan ke Database</h6>
                                <p class="text-muted mb-0" style="font-size: 0.78rem;">
                                    Dokumen RPP komprehensif langsung dirender, siap disimpan ke RPP Saya, dicetak ke PDF, atau diunduh Word.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info border-0 shadow-sm text-left d-inline-block" style="border-radius: 12px; font-size: 0.8rem;">
                        <i class="fas fa-info-circle mr-1 text-info"></i> <strong>Tips Kurikulum Deep Learning:</strong> RPP ini dirancang dengan integrasi tahapan <em>Memahami</em> (Mindful), <em>Mengaplikasi</em> (Meaningful), dan <em>Merefleksi</em> (Joyful).
                    </div>
                </div>

                <!-- GENERATED RESULT CONTENT -->
                <div id="resultContentContainer" class="d-none">
                    <div class="tab-content" id="rppTabContent">
                        
                        <!-- Tab 1: Formatted Document -->
                        <div class="tab-pane fade show active" id="tabFormatted" role="tabpanel">
                            <div id="printable-rpp-area" class="rpp-document-paper"></div>
                        </div>

                        <!-- Tab 2: Raw Text Editor -->
                        <div class="tab-pane fade" id="tabRaw" role="tabpanel">
                            <textarea id="rawTextarea" class="rpp-control font-monospace" rows="28" style="font-size: 0.82rem; line-height: 1.4; resize: vertical;"></textarea>
                            <div class="d-flex justify-content-end mt-2">
                                <button type="button" class="btn btn-primary btn-sm font-weight-bold" id="btnSyncRawToFormatted" style="border-radius: 8px;">
                                    <i class="fas fa-sync-alt mr-1"></i> Terapkan Perubahan Teks
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- Hidden Form for Backend PDF & Word Export Fallback -->
<form id="exportWordForm" action="{{ route('rpp.export-word') }}" method="POST" class="d-none">
    @csrf
    <input type="hidden" name="title" id="wordExportTitle">
    <input type="hidden" name="content" id="wordExportContent">
</form>

<form id="exportPdfForm" action="{{ route('rpp.export-pdf') }}" method="POST" target="_blank" class="d-none">
    @csrf
    <input type="hidden" name="title" id="pdfExportTitle">
    <input type="hidden" name="content" id="pdfExportContent">
</form>
@endsection

@section('script')
<script>
$(document).ready(function() {
    // Highlight sidebar
    $("#RppGenerator, #RppAdminGenerator").addClass("active");
    $("#liRppGuru, #liRppAdmin").addClass("menu-open");

    // Kelas Mapping Definition
    const kelasMap = {
        'TK': ['TK A', 'TK B'],
        'SD/MI': ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'],
        'SMP/MTs': ['Kelas 7', 'Kelas 8', 'Kelas 9'],
        'SMA/MA': ['Kelas 10', 'Kelas 11', 'Kelas 12'],
        'SMK': ['Kelas 10', 'Kelas 11', 'Kelas 12']
    };

    // Selected Profil Lulusan state
    let selectedProfil = ['Penalaran kritis', 'Kreativitas', 'Kolaborasi'];
    let currentRppText = '';
    let currentMeta = {};

    function updateProfilCounter() {
        $('#profilCounter').text(`Dipilih: ${selectedProfil.length}/3`);
        if (selectedProfil.length > 3) {
            $('#profilAlert').removeClass('d-none');
        } else {
            $('#profilAlert').addClass('d-none');
        }
    }
    updateProfilCounter();

    // 1. Event: Jenjang Changed -> Populate Kelas Options
    $('#inputJenjang').on('change', function() {
        const jenjang = $(this).val();
        const $kelasSelect = $('#inputKelas');
        
        $kelasSelect.empty().append('<option value="" selected disabled>-- Pilih Kelas --</option>');
        $('#inputFase').val('');

        if (jenjang && kelasMap[jenjang]) {
            kelasMap[jenjang].forEach(function(k) {
                $kelasSelect.append(`<option value="${k}">${k}</option>`);
            });
            $kelasSelect.prop('disabled', false);
        } else {
            $kelasSelect.prop('disabled', true);
        }
    });

    // 2. Event: Kelas Changed -> Auto Calculate Fase
    $('#inputKelas').on('change', function() {
        const k = $(this).val() || '';
        let fase = '';

        if (k.includes('TK')) {
            fase = 'Fase Fondasi';
        } else if (k === 'Kelas 1' || k === 'Kelas 2') {
            fase = 'Fase A';
        } else if (k === 'Kelas 3' || k === 'Kelas 4') {
            fase = 'Fase B';
        } else if (k === 'Kelas 5' || k === 'Kelas 6') {
            fase = 'Fase C';
        } else if (k === 'Kelas 7' || k === 'Kelas 8' || k === 'Kelas 9') {
            fase = 'Fase D';
        } else if (k === 'Kelas 10') {
            fase = 'Fase E';
        } else if (k === 'Kelas 11' || k === 'Kelas 12') {
            fase = 'Fase F';
        }

        $('#inputFase').val(fase);
    });

    // 3. Event: Model Pembelajaran Changed -> Toggle Lainnya
    $('#inputModel').on('change', function() {
        if ($(this).val() === 'Lainnya') {
            $('#modelLainnyaContainer').removeClass('d-none');
            $('#inputModelLainnya').attr('required', true).focus();
        } else {
            $('#modelLainnyaContainer').addClass('d-none');
            $('#inputModelLainnya').removeAttr('required');
        }
    });

    // 4. Event: Profil Lulusan Pill Click
    $('.profil-pill').on('click', function() {
        const val = $(this).data('val');
        const index = selectedProfil.indexOf(val);

        if (index > -1) {
            selectedProfil.splice(index, 1);
            $(this).removeClass('active');
        } else {
            if (selectedProfil.length >= 3) {
                toastr.warning('Maksimal 3 Dimensi Profil Lulusan yang dapat dipilih.');
                $('#profilAlert').removeClass('d-none');
                return;
            }
            selectedProfil.push(val);
            $(this).addClass('active');
        }
        updateProfilCounter();
    });

    // 5. Event: Master Checkbox Formatif & Sumatif
    $('#checkFormatif').on('change', function() {
        $('#subFormatifContainer input[type="checkbox"]').prop('checked', $(this).is(':checked'));
    });

    $('#checkSumatif').on('change', function() {
        $('#subSumatifContainer input[type="checkbox"]').prop('checked', $(this).is(':checked'));
    });

    $('#smt_tes_tertulis').on('change', function() {
        if ($(this).is(':checked')) {
            $('#subTesTertulisDetail').removeClass('d-none');
        } else {
            $('#subTesTertulisDetail').addClass('d-none');
        }
    });

    // 6. Reset Form
    $('#btnResetForm').on('click', function() {
        if (confirm('Apakah Anda yakin ingin mengosongkan seluruh formulir?')) {
            $('#rppForm')[0].reset();
            selectedProfil = [];
            $('.profil-pill').removeClass('active');
            updateProfilCounter();
            $('#inputKelas').prop('disabled', true).empty().append('<option value="" selected disabled>-- Pilih Jenjang Dahulu --</option>');
            $('#inputFase').val('');
            $('#modelLainnyaContainer').addClass('d-none');
            $('#emptyStateContainer').removeClass('d-none');
            $('#resultContentContainer').addClass('d-none');
            $('#outputHeaderBar').addClass('d-none');
            $('#outputTabsContainer').addClass('d-none');
        }
    });

    // 7. SUBMIT GENERATE ACTION (AJAX to backend)
    $('#btnSubmitGenerate').on('click', function(e) {
        e.preventDefault();

        // Validasi Form
        const jenjang = $('#inputJenjang').val();
        const kelas = $('#inputKelas').val();
        const fase = $('#inputFase').val();
        const semester = $('#inputSemester').val();
        const mapel = $.trim($('#inputMapel').val());
        const cp = $.trim($('#inputCp').val());
        const topik = $.trim($('#inputTopik').val());
        const karakteristik = $.trim($('#inputKarakteristik').val());
        const jmlPertemuan = $('#inputJmlPertemuan').val();
        const jamPertemuan = $.trim($('#inputJamPertemuan').val());
        const model = $('#inputModel').val();
        const modelLainnya = $.trim($('#inputModelLainnya').val());

        if (!jenjang || !kelas || !fase || !semester || !mapel || !cp || !topik || !karakteristik || !jmlPertemuan || !jamPertemuan || !model) {
            toastr.error('Harap lengkapi semua kolom bertanda bintang (*) sebelum melanjutkan.');
            return;
        }

        if (model === 'Lainnya' && !modelLainnya) {
            toastr.error('Harap tuliskan nama model pembelajaran yang diinginkan.');
            $('#inputModelLainnya').focus();
            return;
        }

        if (selectedProfil.length === 0) {
            toastr.error('Pilih minimal 1 Dimensi Profil Lulusan.');
            return;
        }

        // Set Loading State
        const $btn = $('#btnSubmitGenerate');
        $btn.prop('disabled', true);
        $('#spinnerIcon').removeClass('d-none');
        $('#btnNormalIcon').addClass('d-none');
        $('#btnText').text('Sedang Menyusun RPP & Modul Ajar...');

        currentMeta = {
            jenjang: jenjang,
            kelas: kelas,
            fase: fase,
            semester: semester,
            mapel: mapel,
            topik: topik,
            model: model === 'Lainnya' ? modelLainnya : model,
            jml_pertemuan: jmlPertemuan,
            jam_pertemuan: jamPertemuan
        };

        const payload = {
            _token: '{{ csrf_token() }}',
            jenjang: jenjang,
            kelas: kelas,
            fase: fase,
            semester: semester,
            mapel: mapel,
            cp: cp,
            topik: topik,
            karakteristik: karakteristik,
            profil: selectedProfil,
            jml_pertemuan: jmlPertemuan,
            jam_pertemuan: jamPertemuan,
            model: model,
            model_lainnya: modelLainnya,
            fmt_pretest: $('#fmt_pretest').is(':checked') ? 1 : 0,
            fmt_kuis: $('#fmt_kuis').is(':checked') ? 1 : 0,
            fmt_observasi: $('#fmt_observasi').is(':checked') ? 1 : 0,
            fmt_unjuk_kerja: $('#fmt_unjuk_kerja').is(':checked') ? 1 : 0,
            smt_proyek: $('#smt_proyek').is(':checked') ? 1 : 0,
            smt_unjuk_kinerja: $('#smt_unjuk_kinerja').is(':checked') ? 1 : 0,
            smt_tes_tertulis: $('#smt_tes_tertulis').is(':checked') ? 1 : 0,
            smt_pg: $('#smt_pg').is(':checked') ? 1 : 0,
            pg_count: $('#smt_pg_opsi').val(),
            smt_uraian: $('#smt_uraian').is(':checked') ? 1 : 0,
        };

        $.ajax({
            url: "{{ route('rpp.generate') }}",
            type: "POST",
            data: payload,
            dataType: "json",
            timeout: 120000, // 2 menit timeout
            success: function(res) {
                if (res.status === 'success' && res.data && res.data.content) {
                    renderRppResult(res.data.content, topik, mapel);
                    toastr.success('RPP & Modul Ajar berhasil disusun secara lengkap!');
                } else {
                    fallbackClientGenerate(payload);
                }
            },
            error: function(xhr, status, error) {
                console.warn('Backend generate fallback to local engine:', error);
                fallbackClientGenerate(payload);
            },
            complete: function() {
                $btn.prop('disabled', false);
                $('#spinnerIcon').addClass('d-none');
                $('#btnNormalIcon').removeClass('d-none');
                $('#btnText').text('BUAT RPP SEKARANG');
            }
        });
    });

    // 8. Render Function to Output Paper
    function renderRppResult(content, topik, mapel) {
        currentRppText = content;

        $('#emptyStateContainer').addClass('d-none');
        $('#resultContentContainer').removeClass('d-none');
        $('#outputHeaderBar').removeClass('d-none');
        $('#outputTabsContainer').removeClass('d-none');

        $('#printable-rpp-area').text(content);
        $('#rawTextarea').val(content);

        // Switch to tab 1
        $('#tabFormatted-tab').tab('show');

        // Scroll to result on mobile
        if ($(window).width() < 992) {
            $('html, body').animate({
                scrollTop: $("#outputHeaderBar").offset().top - 20
            }, 500);
        }
    }

    // 9. Sync Raw Editor to Formatted Output
    $('#btnSyncRawToFormatted').on('click', function() {
        const editedText = $('#rawTextarea').val();
        currentRppText = editedText;
        $('#printable-rpp-area').text(editedText);
        toastr.info('Perubahan teks berhasil disinkronkan ke Dokumen Resmi.');
        $('#tabFormatted-tab').tab('show');
    });

    // 10. Copy Text to Clipboard
    $('#btnCopyText').on('click', function() {
        if (!currentRppText) return;
        navigator.clipboard.writeText(currentRppText).then(function() {
            toastr.success('Seluruh isi RPP berhasil disalin ke Clipboard!');
        }).catch(function() {
            // Fallback copy
            const $temp = $('<textarea>');
            $('body').append($temp);
            $temp.val(currentRppText).select();
            document.execCommand('copy');
            $temp.remove();
            toastr.success('Seluruh isi RPP berhasil disalin ke Clipboard!');
        });
    });

    // 11. Save to Database (RPP Saya)
    $('#btnSaveToMyRpp').on('click', function() {
        if (!currentRppText) return;
        
        const $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');

        const savePayload = {
            _token: '{{ csrf_token() }}',
            judul: `RPP ${currentMeta.topik || 'Modul Ajar'} - ${currentMeta.mapel || ''} (${currentMeta.kelas || ''})`,
            topik: currentMeta.topik || 'Materi Pokok',
            jenjang: currentMeta.jenjang || 'SMA/MA',
            kelas: currentMeta.kelas || 'Kelas 10',
            fase: currentMeta.fase || 'Fase E',
            semester: currentMeta.semester || 'Semester 1',
            alokasi_waktu: currentMeta.alokasi_waktu || '2 Pertemuan x 2 JP',
            model_pembelajaran: currentMeta.model || 'Problem Based Learning',
            tipe: 'ai_generated',
            konten: currentRppText
        };

        $.ajax({
            url: "{{ route('rpp.store') }}",
            type: "POST",
            data: savePayload,
            dataType: "json",
            success: function(res) {
                if (res.status === 'success') {
                    Swal.fire({
                        title: 'Berhasil Disimpan!',
                        text: 'Dokumen RPP telah disimpan ke akun Anda dan dapat diakses kapan saja.',
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonColor: '#0284c7',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Lihat Daftar RPP',
                        cancelButtonText: 'Tetap di Sini'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('rpp.index') }}";
                        }
                    });
                } else {
                    toastr.error('Gagal menyimpan RPP ke database.');
                }
            },
            error: function(xhr) {
                toastr.error('Terjadi kesalahan saat menyimpan RPP.');
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Simpan ke RPP Saya');
            }
        });
    });

    // 12. Export to Word
    $('#btnDownloadWord').on('click', function() {
        if (!currentRppText) return;
        const title = `RPP_Modul_Ajar_${(currentMeta.topik || 'Pelajaran').replace(/[^a-zA-Z0-9]/g, '_')}`;
        $('#wordExportTitle').val(title);
        $('#wordExportContent').val(currentRppText);
        $('#exportWordForm').submit();
    });

    // 13. Export / Print PDF
    $('#btnPrintPdf').on('click', function() {
        if (!currentRppText) return;
        const title = `RPP_Modul_Ajar_${(currentMeta.topik || 'Pelajaran').replace(/[^a-zA-Z0-9]/g, '_')}`;
        $('#pdfExportTitle').val(title);
        $('#pdfExportContent').val(currentRppText);
        $('#exportPdfForm').submit();
    });

    // 14. Intelligent Client-Side Fallback Engine
    function fallbackClientGenerate(p) {
        const jenjang = p.jenjang;
        const kelas = p.kelas;
        const fase = p.fase;
        const semester = p.semester;
        const mapel = p.mapel;
        const cp = p.cp;
        const topik = p.topik;
        const karakteristik = p.karakteristik;
        const jmlPertemuan = parseInt(p.jml_pertemuan) || 2;
        const jamPertemuan = p.jam_pertemuan;
        const model = p.model === 'Lainnya' ? p.model_lainnya : p.model;
        const profilStr = p.profil.join(', ');
        const is5Opsi = p.pg_count && p.pg_count.includes('5 Opsi');

        const namaSekolah = "{{ isset($sekolah) && $sekolah->nama_sekolah ? $sekolah->nama_sekolah : 'Satuan Pendidikan' }}";
        const namaGuru = "{{ isset($guru) ? $guru->nama_guru : Auth::user()->name }}";
        const nipGuru = "{{ isset($guru) && $guru->nip ? 'NIP. ' . $guru->nip : 'NIP. -' }}";
        const namaKepsek = "{{ isset($sekolah) && $sekolah->kepala_sekolah ? $sekolah->kepala_sekolah : 'Kepala Sekolah' }}";
        const nipKepsek = "{{ isset($sekolah) && $sekolah->npsn ? 'NIP. ' . $sekolah->npsn : 'NIP. -' }}";

        const bulanIndo = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const d = new Date();
        const tglStr = `${d.getDate()} ${bulanIndo[d.getMonth()]} ${d.getFullYear()}`;

        let doc = "================================================================================\n";
        doc += "             RENCANA PELAKSANAAN PEMBELAJARAN (RPP) / MODUL AJAR                \n";
        doc += "                        KURIKULUM NASIONAL - DEEP LEARNING                     \n";
        doc += "================================================================================\n\n";

        doc += "IDENTITAS MODUL:\n";
        doc += `Satuan Pendidikan   : ${namaSekolah}\n`;
        doc += `Jenjang / Fase      : ${jenjang} / ${fase} (${kelas})\n`;
        doc += `Mata Pelajaran      : ${mapel}\n`;
        doc += `Semester / TP       : ${semester} / ${d.getFullYear()}/${d.getFullYear() + 1}\n`;
        doc += `Materi Pokok / Topik: ${topik}\n`;
        doc += `Alokasi Waktu       : ${jmlPertemuan} Pertemuan x ${jamPertemuan}\n`;
        doc += `Model Pembelajaran  : ${model}\n`;
        doc += `Penyusun / Guru     : ${namaGuru}\n\n`;

        // A. IDENTIFIKASI
        doc += "--------------------------------------------------------------------------------\n";
        doc += "A. IDENTIFIKASI KEBUTUHAN & PROFIL BELAJAR\n";
        doc += "--------------------------------------------------------------------------------\n";
        doc += "1. Karakteristik Peserta Didik:\n";
        doc += `   ${karakteristik}\n\n`;
        doc += "2. Analisis Struktur Keilmuan Mata Pelajaran:\n";
        doc += `   a. Pengetahuan Esensial : Prinsip dasar dan konsep kunci ${topik} yang relevan.\n`;
        doc += `   b. Pengetahuan Aplikatif: Kemampuan memecahkan masalah kontekstual berbasis ${topik}.\n`;
        doc += "   c. Nilai & Karakter     : Mengembangkan etika berpikir saintifik, kejujuran, dan kemandirian.\n\n";
        doc += "3. Dimensi Profil Lulusan yang Dikembangkan:\n";
        doc += `   ${profilStr}\n\n`;

        // B. DESAIN PEMBELAJARAN
        doc += "--------------------------------------------------------------------------------\n";
        doc += "B. DESAIN PEMBELAJARAN (DEEP LEARNING)\n";
        doc += "--------------------------------------------------------------------------------\n";
        doc += "1. Capaian Pembelajaran (CP):\n";
        doc += `   "${cp}"\n\n`;
        doc += "2. Tujuan Pembelajaran (ABCD Criteria):\n";
        doc += `   a. Melalui eksplorasi materi dan diskusi (Condition), peserta didik (Audience) mampu\n`;
        doc += `      menganalisis prinsip utama ${topik} (Behavior) dengan tepat dan mendalam (Degree) [C4].\n`;
        doc += `   b. Melalui kegiatan penyelidikan berbasis ${model} (Condition), peserta didik (Audience)\n`;
        doc += `      dapat merancang solusi inovatif terhadap permasalahan nyata (Behavior) secara terstruktur (Degree) [C6].\n`;
        doc += `   c. Melalui presentasi dan refleksi terbimbing (Condition), peserta didik (Audience)\n`;
        doc += `      mampu merefleksikan proses belajar serta menginternalisasi dimensi ${profilStr} (Behavior) dengan baik [Afektif].\n\n`;
        doc += "3. Praktik Pedagogis (Sintaks " + model + "):\n";
        doc += "   - Fase 1: Orientasi masalah kontekstual & pembentukan pertanyaan pemantik.\n";
        doc += "   - Fase 2: Pengorganisasian kelompok belajar dan investigasi mandiri/kolaboratif.\n";
        doc += "   - Fase 3: Pengembangan karya / solusi dan penyajian hasil eksplorasi.\n";
        doc += "   - Fase 4: Analisis, evaluasi proses penyelesaian masalah, dan refleksi mendalam.\n\n";
        doc += "4. Lingkungan Belajar & Pemanfaatan Digital:\n";
        doc += "   - Ruang kelas interaktif dan kolaboratif dengan akses bahan ajar digital / LMS.\n";
        doc += "   - Pemanfaatan media multimedia interaktif, LKPD digital, dan perangkat asesmen real-time.\n\n";

        // C. PENGALAMAN BELAJAR
        doc += "--------------------------------------------------------------------------------\n";
        doc += "C. PENGALAMAN BELAJAR (SKENARIO PEMBELAJARAN)\n";
        doc += "--------------------------------------------------------------------------------\n";

        for (let pIdx = 1; pIdx <= jmlPertemuan; pIdx++) {
            doc += `### PERTEMUAN KE-${pIdx} (${jamPertemuan})\n`;
            doc += "1. Kegiatan Pendahuluan (15 Menit):\n";
            doc += "   - Guru membuka pembelajaran dengan salam, doa bersama, dan presensi.\n";
            doc += `   - Apersepsi: Guru mengaitkan materi sebelumnya dengan tantangan nyata seputar ${topik}.\n`;
            doc += `   - Pertanyaan Pemantik: "Bagaimana konsep ${topik} dapat membantu kita memecahkan masalah di sekitar kita?"\n`;
            doc += "   - Penyampaian tujuan pembelajaran, alur kegiatan, dan aspek asesmen.\n\n";
            doc += `2. Kegiatan Inti (${model} + Tahapan Deep Learning) (60 Menit):\n`;
            doc += "   - Tahap Memahami (Meaningful Learning):\n";
            doc += `     * Peserta didik mengamati fenomena / studi kasus kontekstual terkait ${topik}.\n`;
            doc += "     * Guru memfasilitasi tanya jawab interaktif untuk menstimulasi nalar kritis.\n";
            doc += "   - Tahap Mengaplikasi (Mindful Learning):\n";
            doc += `     * Peserta didik berkolaborasi dalam kelompok kecil menyelesaikan tugas pada LKPD Pertemuan ${pIdx}.\n`;
            doc += "     * Guru melakukan scaffolding dan observasi formatif berkelanjutan.\n";
            doc += "   - Tahap Merefleksi & Menyajikan (Joyful Learning):\n";
            doc += "     * Perwakilan kelompok mempresentasikan hasil investigasi atau solusi yang dibuat.\n";
            doc += "     * Kelompok lain memberikan tanggapan, apresiasi, dan umpan balik konstruktif.\n\n";
            doc += "3. Kegiatan Penutup (15 Menit):\n";
            doc += "   - Guru bersama peserta didik merangkum poin-poin esensial pembelajaran hari ini.\n";
            doc += "   - Refleksi 3-2-1: (3 Hal yang dipahami, 2 Hal yang menarik, 1 Pertanyaan lanjutan).\n";
            doc += "   - Guru memberikan umpan balik penguatan dan menyampaikan topik pertemuan berikutnya.\n";
            doc += "   - Pembelajaran ditutup dengan doa dan salam.\n\n";
        }

        // D. ASESMEN
        doc += "--------------------------------------------------------------------------------\n";
        doc += "D. RANCANGAN ASESMEN PEMBELAJARAN\n";
        doc += "--------------------------------------------------------------------------------\n";
        doc += "1. Asesmen Formatif (Untuk Peningkatan Proses Belajar):\n";
        doc += "   - Awal Pembelajaran : Pertanyaan pemantik dan tes diagnostik singkat pengetahuan prasyarat.\n";
        doc += "   - Proses Pembelajaran: Observasi keterlibatan diskusi, lembar kerja kelompok (LKPD), kuis berkala.\n\n";
        doc += "2. Asesmen Sumatif (Untuk Mengukur Ketercapaian Kompetensi):\n";
        doc += `   - Tes Tertulis : Soal pilihan ganda (${p.pg_count}) dan soal uraian berbasis HOTS.\n`;
        doc += "   - Penilaian Unjuk Kinerja / Proyek: Portofolio laporan hasil penyelidikan kelompok.\n\n";

        // TANDA TANGAN
        doc += "--------------------------------------------------------------------------------\n";
        doc += "PENGESAHAN DOKUMEN PERANGKAT AJAR\n";
        doc += "--------------------------------------------------------------------------------\n";
        doc += `Mengetahui,                                       Dibuat di  : Sekolah\n`;
        doc += `Kepala ${namaSekolah}                        Pada Tanggal: ${tglStr}\n`;
        doc += `                                                  Guru Mata Pelajaran,\n\n\n\n`;
        doc += `( ${namaKepsek} )                             ( ${namaGuru} )\n`;
        doc += `${nipKepsek}                                      ${nipGuru}\n\n`;

        // LAMPIRAN 1: LKPD
        doc += "================================================================================\n";
        doc += "LAMPIRAN 1: LEMBAR KERJA PESERTA DIDIK (LKPD)\n";
        doc += "================================================================================\n";
        for (let pIdx = 1; pIdx <= Math.min(jmlPertemuan, 3); pIdx++) {
            doc += `### LKPD PERTEMUAN ${pIdx}: Eksplorasi Konsep ${topik}\n`;
            doc += "Nama Kelompok : ...................................\n";
            doc += "Anggota       : 1. ....................  2. ....................\n";
            doc += "                3. ....................  4. ....................\n";
            doc += `Kelas / Fase  : ${kelas} / ${fase}\n\n`;
            doc += "A. Stimulus & Kasus Kontekstual:\n";
            doc += `   Cermati skenario permasalahan di bawah ini mengenai penerapan ${topik}:\n`;
            doc += `   [Studi Kasus: Dalam situasi nyata, sering dijumpai tantangan implementasi sistem yang tidak efisien.\n`;
            doc += `    Dibutuhkan pendekatan berbasis saintifik untuk menganalisis variabel penyebab serta merumuskan strategi inovatif.]\n\n`;
            doc += "B. Langkah Kerja & Penyelidikan:\n";
            doc += "   1. Identifikasikan minimal 3 akar masalah dari kasus di atas!\n";
            doc += `   2. Hubungkan fenomena tersebut dengan konsep utama ${topik}!\n`;
            doc += `   3. Rancanglah alternatif solusi menggunakan pendekatan ${model}!\n\n`;
            doc += "C. Tabel Lembar Kerja Analisis:\n";
            doc += "+-------------------+--------------------------------+------------------------------------------+\n";
            doc += "| No | Aspek Analisis | Temuan / Fakta Data           | Gagasan Solusi Rekomendasi               |\n";
            doc += "+----+----------------+--------------------------------+------------------------------------------+\n";
            doc += "| 1. | Identifikasi   |                                |                                          |\n";
            doc += "| 2. | Analisis Sebab |                                |                                          |\n";
            doc += "| 3. | Rekomendasi    |                                |                                          |\n";
            doc += "+----+----------------+--------------------------------+------------------------------------------+\n";
            doc += `[PROMPT GAMBAR: Diagram alur kerja investigasi peserta didik menyelesaikan tugas LKPD ${topik}]\n\n`;
        }

        // LAMPIRAN 2: FORMATIF
        doc += "================================================================================\n";
        doc += "LAMPIRAN 2: INSTRUMEN ASESMEN FORMATIF\n";
        doc += "================================================================================\n";
        doc += `A. Lembar Observasi Sikap & Profil Lulusan (${profilStr}):\n`;
        doc += "+----+-------------------------+--------------------+---------------+---------------------------+\n";
        doc += "| No | Nama Peserta Didik      | Bernalar Kritis    | Gotong Royong | Kemandirian Belajar       |\n";
        doc += "+----+-------------------------+--------------------+---------------+---------------------------+\n";
        doc += "| 1. |                         | [  ] SB [  ] B [  ] C| [ ] SB [ ] B  | [  ] SB [  ] B [  ] C     |\n";
        doc += "| 2. |                         | [  ] SB [  ] B [  ] C| [ ] SB [ ] B  | [  ] SB [  ] B [  ] C     |\n";
        doc += "+----+-------------------------+--------------------+---------------+---------------------------+\n\n";

        // LAMPIRAN 3: SUMATIF
        doc += "================================================================================\n";
        doc += "LAMPIRAN 3: INSTRUMEN ASESMEN SUMATIF (KISI-KISI, SOAL & RUBRIK)\n";
        doc += "================================================================================\n";
        doc += "A. Rubrik Penilaian Proyek / Kinerja Kelompok:\n";
        doc += "+---------------------+-------------------------------------------------------------------------+\n";
        doc += "| Kriteria Penilaian  | Deskripsi Capaian Kinerja (Skor 1 - 4)                                  |\n";
        doc += "+---------------------+-------------------------------------------------------------------------+\n";
        doc += "| 1. Pemahaman Konsep | Skor 4: Penguasaan sangat mendalam, akurat, dan tanpa miskonsepsi.     |\n";
        doc += "|                     | Skor 3: Penguasaan konsep baik dengan sedikit kekeliruan minor.         |\n";
        doc += "|                     | Skor 2: Penguasaan konsep cukup, terdapat beberapa miskonsepsi dasar.   |\n";
        doc += "|                     | Skor 1: Belum menunjukkan pemahaman konsep yang memadai.               |\n";
        doc += "+---------------------+-------------------------------------------------------------------------+\n";
        doc += "| 2. Kreativitas &    | Skor 4: Solusi sangat orisinal, aplikatif, dan berdampak nyata.        |\n";
        doc += "|    Inovasi Solusi   | Skor 3: Solusi inovatif dan dapat diterapkan secara logis.             |\n";
        doc += "|                     | Skor 2: Solusi standar dan meniru contoh yang sudah ada.              |\n";
        doc += "|                     | Skor 1: Gagasan solusi belum terstruktur atau tidak relevan.           |\n";
        doc += "+---------------------+-------------------------------------------------------------------------+\n";
        doc += "| 3. Kolaborasi &     | Skor 4: Sangat aktif, komunikatif, dan memimpin kerja kelompok.         |\n";
        doc += "|    Komunikasi       | Skor 3: Berpartisipasi aktif dalam pembagian tugas kelompok.            |\n";
        doc += "|                     | Skor 2: Berpartisipasi hanya jika diminta atau diarahkan guru.          |\n";
        doc += "|                     | Skor 1: Pasif dan kurang bekerja sama dalam kelompok.                   |\n";
        doc += "+---------------------+-------------------------------------------------------------------------+\n";
        doc += "Pedoman Nilai Akhir = (Total Skor Diperoleh / 12) x 100\n\n";

        doc += "B. Naskah Soal Tes Tertulis Pilihan Ganda:\n";
        doc += `1. Berdasarkan prinsip ${topik}, faktor utama yang menentukan keberhasilan solusi dalam konteks nyata adalah...\n`;
        doc += "   A. Sintesis antara konsep teoritis dan kemampuan eksekusi pemecahan masalah\n";
        doc += "   B. Kecepatan tanpa memedulikan akurasi data\n";
        doc += "   C. Penggunaan satu sudut pandang tanpa uji silang fakta\n";
        doc += "   D. Pembatasan ruang kreasi dan penyelidikan mandiri\n";
        if (is5Opsi) doc += "   E. Eliminasi tahap verifikasi dan evaluasi\n";
        doc += "   Kunci: A | Pembahasan: Integrasi teori dan praktik merupakan esensi pembelajaran mendalam.\n\n";

        doc += `2. Pada proses investigasi masalah ${topik}, langkah paling kritis yang harus dilakukan saat menemukan anomali data adalah...\n`;
        doc += "   A. Mengubah data agar sesuai dengan hipotesis awal\n";
        doc += "   B. Menguji ulang hipotesis dengan pengumpulan bukti tambahan dan triangulasi fakta\n";
        doc += "   C. Menghentikan investigasi dan menyimpulkan secara sepihak\n";
        doc += "   D. Mengabaikan anomali data yang tidak sesuai dengan teori\n";
        if (is5Opsi) doc += "   E. Menyerahkan seluruh analisis kepada kelompok lain tanpa verifikasi\n";
        doc += "   Kunci: B | Pembahasan: Pendekatan saintifik menuntut verifikasi data empiris berkelanjutan.\n\n";

        doc += "C. Soal Uraian Berpikir Tingkat Tinggi (HOTS):\n";
        doc += `Soal 1: Analisislah sebuah studi kasus nyata di lingkungan sekitarmu yang berkaitan dengan ${topik}!\n`;
        doc += `        Jelaskan tantangan yang dihadapi serta rancanglah solusi inovatif berbasis pendekatan ${model}!\n`;
        doc += "Pedoman Penskoran Uraian (Skor Maksimal 10):\n";
        doc += "- Ketepatan identifikasi kasus & relevansi data: Skor 1 - 3\n";
        doc += "- Kedalaman analisis sebab-akibat & nalar kritis: Skor 1 - 4\n";
        doc += "- Orisinalitas & kelayakan solusi yang dirancang: Skor 1 - 3\n\n";

        // LAMPIRAN 4: ILUSTRASI
        doc += "--------------------------------------------------------------------------------\n";
        doc += "LAMPIRAN 4: ILUSTRASI & MEDIA VISUAL PEMBELAJARAN\n";
        doc += "--------------------------------------------------------------------------------\n";
        doc += `[ILUSTRASI: Peta Konsep Visual Materi ${topik} - Menghubungkan Capaian Pembelajaran, Aktivitas Eksplorasi LKPD, dan Penerapan Solusi Nyata di Masyarakat]\n`;
        doc += "================================================================================\n";
        doc += "                              -- AKHIR DOKUMEN MODUL AJAR --                    \n";
        doc += "================================================================================\n";

        renderRppResult(doc, topik, mapel);
        toastr.success('RPP & Modul Ajar berhasil disusun!');
    }
});
</script>
@endsection
