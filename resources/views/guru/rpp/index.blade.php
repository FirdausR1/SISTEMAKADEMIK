@extends('template_backend.home')
@section('heading', 'Generator RPP Kurikulum Nasional')
@section('page')
  <li class="breadcrumb-item active">Generator RPP (Deep Learning)</li>
@endsection

@section('content')
<div class="col-md-12">
    <!-- Custom Modern Styling for RPP Generator -->
    <style>
        :root {
            --rpp-primary: #4f46e5;
            --rpp-primary-hover: #4338ca;
            --rpp-primary-light: #eef2ff;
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
            background: linear-gradient(135deg, #3b82f6 0%, #4f46e5 50%, #7c3aed 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);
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
            border-color: #818cf8;
            background: #f5f7ff;
            color: var(--rpp-primary);
        }

        .profil-pill.active {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: #ffffff;
            border-color: #4338ca;
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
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
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 50%, #4338ca 100%);
            color: #ffffff;
            font-size: 1rem;
            font-weight: 700;
            padding: 14px 24px;
            border-radius: 12px;
            border: none;
            width: 100%;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.35);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-generate-rpp:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.45);
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 50%, #3730a3 100%);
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
                <h2 class="font-weight-bold mb-1" style="font-size: 1.6rem; letter-spacing: -0.5px;">Generator RPP & Modul Ajar Lengkap</h2>
                <p class="mb-0 text-white-50" style="font-size: 0.88rem; max-width: 650px;">
                    Rancang RPP terintegrasi pendekatan <em>Deep Learning</em> (Mindful, Meaningful, Joyful), LKPD interaktif dengan tabel & prompt visual, serta lampiran asesmen siap pakai.
                </p>
            </div>
            <div class="text-md-right mt-3 mt-md-0">
                <a href="https://kurikulum.kemendikdasmen.go.id/panduan-mapel" target="_blank" class="btn btn-light btn-sm shadow-sm font-weight-bold" style="border-radius: 10px; color: var(--rpp-primary);">
                    <i class="fas fa-external-link-alt mr-1"></i> Panduan Kurikulum Nasional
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
                        <option value="SMA/MA">SMA/MA</option>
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
                            <select id="inputKelas" class="rpp-control" disabled required>
                                <option value="" selected disabled>-- Pilih Jenjang Dahulu --</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="rpp-input-group">
                            <label class="rpp-label">
                                3. Fase <span class="sub">(Otomatis)</span>
                            </label>
                            <input type="text" id="inputFase" class="rpp-control" placeholder="Fase A/B/C/D/E/F" readonly>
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
                                <option value="Semester 1">Semester 1</option>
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
                    <textarea id="inputKarakteristik" class="rpp-control" rows="2" placeholder="Contoh: Gaya belajar visual, aktif bergerak, membutuhkan media konkrit, minat tinggi pada teknologi..." required></textarea>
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
                        <span class="profil-pill" data-val="Penalaran kritis"><i class="fas fa-brain"></i> Penalaran kritis</span>
                        <span class="profil-pill" data-val="Kreativitas"><i class="fas fa-lightbulb"></i> Kreativitas</span>
                        <span class="profil-pill" data-val="Kolaborasi"><i class="fas fa-users"></i> Kolaborasi</span>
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
                            <input type="number" id="inputJmlPertemuan" class="rpp-control" placeholder="Contoh: 2" min="1" max="10" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="rpp-input-group">
                            <label class="rpp-label">
                                10b. Jam per Pertemuan <span class="req">*</span>
                            </label>
                            <input type="text" id="inputJamPertemuan" class="rpp-control" placeholder="Contoh: 2 JP (2 x 45 menit)" required>
                        </div>
                    </div>
                </div>

                <!-- 11. Model Pembelajaran -->
                <div class="rpp-input-group">
                    <label class="rpp-label">
                        11. Model Pembelajaran <span class="req">*</span>
                    </label>
                    <select id="inputModel" class="rpp-control" required>
                        <option value="" selected disabled>-- Pilih Model Pembelajaran --</option>
                        <option value="Problem Based Learning">Problem Based Learning (PBL)</option>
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
                                    <input type="checkbox" id="checkFormatif" class="custom-control-input-styled" style="transform: scale(1.2);">
                                    <span><i class="fas fa-clipboard-check text-success mr-1"></i> Asesmen Formatif</span>
                                </label>
                                <div id="formatifSubGroup" class="sub-check-group d-none">
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="fmtPretest" value="Pretest"> Pretest Awal
                                    </label>
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="fmtKuis" value="Kuis"> Kuis Cepat
                                    </label>
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="fmtObservasi" value="Observasi" checked> Observasi Sikap
                                    </label>
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="fmtUnjukKerja" value="Unjuk Kerja"> Unjuk Kerja / Partisipasi
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Sumatif -->
                        <div class="col-md-6 mb-2">
                            <div class="assessment-box">
                                <label class="assessment-main-check">
                                    <input type="checkbox" id="checkSumatif" class="custom-control-input-styled" style="transform: scale(1.2);">
                                    <span><i class="fas fa-award text-primary mr-1"></i> Asesmen Sumatif</span>
                                </label>
                                <div id="sumatifSubGroup" class="sub-check-group d-none">
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="smtProyek" value="Proyek"> Tugas Proyek
                                    </label>
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="smtUnjukKinerja" value="Unjuk Kinerja"> Unjuk Kinerja
                                    </label>
                                    <label class="sub-check-label">
                                        <input type="checkbox" id="smtTesTertulis" value="Tes Tertulis"> Tes Tertulis
                                    </label>

                                    <!-- Sub Opsi Tes Tertulis -->
                                    <div id="tesTertulisSubGroup" class="ml-3 pl-2 border-left d-none" style="display: flex; flex-direction: column; gap: 6px;">
                                        <label class="sub-check-label font-weight-bold">
                                            <input type="checkbox" id="smtPg" value="Pilihan Ganda" checked> Pilihan Ganda (PG)
                                        </label>
                                        <div id="pgOptionRadios" class="d-flex gap-3 ml-3" style="font-size: 0.75rem;">
                                            <label class="mr-3 mb-0" style="cursor: pointer;">
                                                <input type="radio" name="pgCount" value="4 Opsi (A,B,C,D)" checked> 4 Opsi
                                            </label>
                                            <label class="mb-0" style="cursor: pointer;">
                                                <input type="radio" name="pgCount" value="5 Opsi (A,B,C,D,E)"> 5 Opsi
                                            </label>
                                        </div>
                                        <label class="sub-check-label font-weight-bold">
                                            <input type="checkbox" id="smtUraian" value="Uraian" checked> Soal Uraian (HOTS)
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
                                <h6 class="font-weight-bold mb-1 text-dark" style="font-size: 0.88rem;">Klik "BUAT RPP" & Ekspor Dokumen</h6>
                                <p class="text-muted mb-0" style="font-size: 0.78rem;">
                                    Dokumen RPP komprehensif langsung dirender, siap disalin, dicetak ke PDF, atau diunduh ke format Word.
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
    $("#RppGenerator").addClass("active");

    // Kelas Mapping Definition
    const kelasMap = {
        'TK': ['TK A', 'TK B'],
        'SD/MI': ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'],
        'SMP/MTs': ['Kelas 7', 'Kelas 8', 'Kelas 9'],
        'SMA/MA': ['Kelas 10', 'Kelas 11', 'Kelas 12'],
        'SMK': ['Kelas 10', 'Kelas 11', 'Kelas 12']
    };

    // Selected Profil Lulusan state
    let selectedProfil = [];
    let currentRppText = '';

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

    // 3. Event: Profil Lulusan Pill Toggle (Max 3)
    $('.profil-pill').on('click', function() {
        const val = $(this).data('val');
        const index = selectedProfil.indexOf(val);

        if (index > -1) {
            selectedProfil.splice(index, 1);
            $(this).removeClass('active');
            $('#profilAlert').addClass('d-none');
        } else {
            if (selectedProfil.length >= 3) {
                $('#profilAlert').removeClass('d-none');
                setTimeout(() => $('#profilAlert').addClass('d-none'), 3500);
                return;
            }
            selectedProfil.push(val);
            $(this).addClass('active');
            $('#profilAlert').addClass('d-none');
        }

        $('#profilCounter').text(`Dipilih: ${selectedProfil.length}/3`);
        if (selectedProfil.length === 3) {
            $('#profilCounter').removeClass('text-primary').addClass('badge-success text-white');
        } else {
            $('#profilCounter').removeClass('badge-success text-white').addClass('text-primary');
        }
    });

    // 4. Event: Model Pembelajaran Changed -> Toggle Lainnya Input
    $('#inputModel').on('change', function() {
        if ($(this).val() === 'Lainnya') {
            $('#modelLainnyaContainer').removeClass('d-none');
            $('#inputModelLainnya').prop('required', true);
        } else {
            $('#modelLainnyaContainer').addClass('d-none');
            $('#inputModelLainnya').prop('required', false).val('');
        }
    });

    // 5. Event: Assessment Checkboxes Toggle
    $('#checkFormatif').on('change', function() {
        if ($(this).is(':checked')) {
            $('#formatifSubGroup').removeClass('d-none');
        } else {
            $('#formatifSubGroup').addClass('d-none');
        }
    });

    $('#checkSumatif').on('change', function() {
        if ($(this).is(':checked')) {
            $('#sumatifSubGroup').removeClass('d-none');
        } else {
            $('#sumatifSubGroup').addClass('d-none');
        }
    });

    $('#smtTesTertulis').on('change', function() {
        if ($(this).is(':checked')) {
            $('#tesTertulisSubGroup').removeClass('d-none');
        } else {
            $('#tesTertulisSubGroup').addClass('d-none');
        }
    });

    // 6. Reset Form Handler
    $('#btnResetForm').on('click', function() {
        if (confirm('Apakah Anda yakin ingin mengosongkan seluruh isian formulir?')) {
            $('#rppForm')[0].reset();
            $('#inputKelas').empty().append('<option value="" selected disabled>-- Pilih Jenjang Dahulu --</option>').prop('disabled', true);
            $('#inputFase').val('');
            $('.profil-pill').removeClass('active');
            selectedProfil = [];
            $('#profilCounter').text('Dipilih: 0/3').removeClass('badge-success text-white').addClass('text-primary');
            $('#modelLainnyaContainer').addClass('d-none');
            $('#formatifSubGroup').addClass('d-none');
            $('#sumatifSubGroup').addClass('d-none');
            $('#tesTertulisSubGroup').addClass('d-none');
        }
    });

    // 7. Action: Generate RPP Handler
    $('#btnSubmitGenerate').on('click', function(e) {
        e.preventDefault();

        // Validations
        const jenjang = $('#inputJenjang').val();
        const kelas = $('#inputKelas').val();
        const fase = $('#inputFase').val();
        const semester = $('#inputSemester').val();
        const mapel = $('#inputMapel').val() ? $('#inputMapel').val().trim() : '';
        const cp = $('#inputCp').val() ? $('#inputCp').val().trim() : '';
        const topik = $('#inputTopik').val() ? $('#inputTopik').val().trim() : '';
        const karakteristik = $('#inputKarakteristik').val() ? $('#inputKarakteristik').val().trim() : '';
        const jmlPertemuan = $('#inputJmlPertemuan').val();
        const jamPertemuan = $('#inputJamPertemuan').val() ? $('#inputJamPertemuan').val().trim() : '';
        const model = $('#inputModel').val();
        const modelLainnya = $('#inputModelLainnya').val() ? $('#inputModelLainnya').val().trim() : '';

        if (!jenjang || !kelas || !semester || !mapel || !cp || !topik || !karakteristik || !jmlPertemuan || !jamPertemuan || !model) {
            toastr.warning('Mohon lengkapi semua kolom bertanda bintang (*) terlebih dahulu.');
            return;
        }

        if (selectedProfil.length === 0) {
            toastr.warning('Pilih minimal 1 Dimensi Profil Lulusan.');
            return;
        }

        if (model === 'Lainnya' && !modelLainnya) {
            toastr.warning('Deskripsikan model pembelajaran yang dipilih pada kolom isian.');
            return;
        }

        // Loading UI state
        setLoadingState(true);

        const formData = {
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
            asesmen_formatif: $('#checkFormatif').is(':checked'),
            fmt_pretest: $('#fmtPretest').is(':checked'),
            fmt_kuis: $('#fmtKuis').is(':checked'),
            fmt_observasi: $('#fmtObservasi').is(':checked'),
            fmt_unjuk_kerja: $('#fmtUnjukKerja').is(':checked'),
            asesmen_sumatif: $('#checkSumatif').is(':checked'),
            smt_proyek: $('#smtProyek').is(':checked'),
            smt_unjuk_kinerja: $('#smtUnjukKinerja').is(':checked'),
            smt_tes_tertulis: $('#smtTesTertulis').is(':checked'),
            smt_pg: $('#smtPg').is(':checked'),
            pg_count: $('input[name="pgCount"]:checked').val() || '4 Opsi (A,B,C,D)',
            smt_uraian: $('#smtUraian').is(':checked')
        };

        // Call Backend API
        $.ajax({
            url: "{{ route('rpp.generate') }}",
            type: "POST",
            data: formData,
            dataType: "json",
            timeout: 90000,
            success: function(response) {
                setLoadingState(false);
                if (response.status === 'success' && response.data && response.data.content) {
                    renderRppResult(response.data.content, topik, mapel);
                    toastr.success('RPP & Modul Ajar berhasil disusun!');
                } else {
                    fallbackClientSideGeneration(formData);
                }
            },
            error: function(xhr, status, error) {
                setLoadingState(false);
                // In case of network / server error, fallback to instant client-side generator engine
                console.log('API error, using robust client-side generator...', error);
                fallbackClientSideGeneration(formData);
            }
        });
    });

    // Helper: Set Button Loading State
    function setLoadingState(loading) {
        if (loading) {
            $('#btnSubmitGenerate').prop('disabled', true);
            $('#spinnerIcon').removeClass('d-none');
            $('#btnNormalIcon').addClass('d-none');
            $('#btnText').text('Sedang Menyusun RPP...');
        } else {
            $('#btnSubmitGenerate').prop('disabled', false);
            $('#spinnerIcon').addClass('d-none');
            $('#btnNormalIcon').removeClass('d-none');
            $('#btnText').text('BUAT RPP SEKARANG');
        }
    }

    // Helper: Render Result into UI
    function renderRppResult(content, topik, mapel) {
        currentRppText = content;
        $('#printable-rpp-area').text(content);
        $('#rawTextarea').val(content);

        $('#emptyStateContainer').addClass('d-none');
        $('#outputHeaderBar').removeClass('d-none');
        $('#outputTabsContainer').removeClass('d-none');
        $('#resultContentContainer').removeClass('d-none');

        // Scroll smoothly to output on mobile / small screen
        if ($(window).width() < 992) {
            $('html, body').animate({
                scrollTop: $("#outputHeaderBar").offset().top - 80
            }, 600);
        }
    }

    // Sync Raw Textarea edits back to Formatted View
    $('#btnSyncRawToFormatted').on('click', function() {
        currentRppText = $('#rawTextarea').val();
        $('#printable-rpp-area').text(currentRppText);
        toastr.info('Perubahan pada teks RPP berhasil diterapkan!');
    });

    // 8. Action: Copy to Clipboard
    $('#btnCopyText').on('click', function() {
        if (!currentRppText) return;
        navigator.clipboard.writeText(currentRppText).then(function() {
            toastr.success('Dokumen RPP berhasil disalin ke clipboard!');
        }).catch(function() {
            // Fallback copy
            const temp = $("<textarea>");
            $("body").append(temp);
            temp.val(currentRppText).select();
            document.execCommand("copy");
            temp.remove();
            toastr.success('Dokumen RPP berhasil disalin ke clipboard!');
        });
    });

    // 9. Action: Download Word (.doc)
    $('#btnDownloadWord').on('click', function() {
        if (!currentRppText) return;
        const topik = $('#inputTopik').val() || 'Materi';
        const mapel = $('#inputMapel').val() || 'Mapel';
        const docTitle = `RPP_${mapel}_${topik}`.replace(/[^A-Za-z0-9_]/g, '_');

        // Trigger Direct Blob Download for high speed
        const header = "<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'><head><meta charset='utf-8'><title>RPP</title><style>body{font-family:'Calibri',Arial,sans-serif;font-size:11pt;line-height:1.4;margin:25px;}pre{white-space:pre-wrap;font-family:'Calibri',sans-serif;font-size:11pt;}</style></head><body><pre>";
        const footer = "</pre></body></html>";
        const sourceHTML = header + escapeHtml(currentRppText) + footer;
        
        const blob = new Blob(['\ufeff', sourceHTML], { type: 'application/msword' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `${docTitle}_${Date.now()}.doc`;
        document.body.appendChild(a);
        a.click();
        setTimeout(function() {
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }, 100);

        toastr.success('File Word (.doc) berhasil diunduh!');
    });

    // 10. Action: Print / PDF
    $('#btnPrintPdf').on('click', function() {
        if (!currentRppText) return;
        
        // Open clean print window
        const topik = $('#inputTopik').val() || 'Materi';
        const mapel = $('#inputMapel').val() || 'Mapel';
        const printWindow = window.open('', '_blank', 'width=950,height=800');
        const printContent = escapeHtml(currentRppText);

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>RPP - ${mapel} - ${topik}</title>
                <style>
                    @page { size: A4 portrait; margin: 15mm; }
                    body {
                        font-family: Arial, Helvetica, sans-serif;
                        font-size: 10pt;
                        line-height: 1.45;
                        color: #111827;
                        margin: 0;
                        padding: 10px;
                    }
                    pre {
                        font-family: Arial, Helvetica, sans-serif;
                        white-space: pre-wrap;
                        word-wrap: break-word;
                        font-size: 10pt;
                        line-height: 1.45;
                    }
                </style>
            </head>
            <body>
                <pre>${printContent}</pre>
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        setTimeout(function() {
            printWindow.print();
        }, 500);
    });

    // Helper: Escape HTML
    function escapeHtml(text) {
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Client-side fallback generator in pure Javascript
    function fallbackClientSideGeneration(data) {
        const schoolName = "{{ isset($sekolah) && $sekolah->nama_sekolah ? $sekolah->nama_sekolah : 'Satuan Pendidikan' }}";
        const teacherName = "{{ isset($guru) && $guru->nama_guru ? $guru->nama_guru : Auth::user()->name }}";
        const teacherNip = "{{ isset($guru) && $guru->nip ? 'NIP. ' . $guru->nip : 'NIP. -' }}";
        const headmasterName = "{{ isset($sekolah) && $sekolah->kepala_sekolah ? $sekolah->kepala_sekolah : 'Kepala Sekolah' }}";
        const headmasterNip = "{{ isset($sekolah) && $sekolah->npsn ? 'NIP. ' . $sekolah->npsn : 'NIP. -' }}";

        const jenjang = data.jenjang;
        const kelas = data.kelas;
        const fase = data.fase;
        const semester = data.semester;
        const mapel = data.mapel;
        const cp = data.cp;
        const topik = data.topik;
        const karakteristik = data.karakteristik;
        const profil = data.profil;
        const jmlPertemuan = parseInt(data.jml_pertemuan) || 2;
        const jamPertemuan = data.jam_pertemuan;
        const model = data.model === 'Lainnya' ? data.model_lainnya : data.model;
        const pgCount = data.pg_count;
        const is5Opsi = pgCount.includes('5 Opsi');

        const bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const now = new Date();
        const tglStr = `${now.getDate()} ${bulanIndo[now.getMonth()]} ${now.getFullYear()}`;

        let doc = "";
        doc += "================================================================================\n";
        doc += "                    RENCANA PELAKSANAAN PEMBELAJARAN (RPP) / MODUL AJAR        \n";
        doc += "                          KURIKULUM NASIONAL - DEEP LEARNING                    \n";
        doc += "================================================================================\n\n";

        doc += "I. IDENTITAS MODUL\n";
        doc += "--------------------------------------------------------------------------------\n";
        doc += `Satuan Pendidikan   : ${schoolName}\n`;
        doc += `Jenjang Pendidikan  : ${jenjang}\n`;
        doc += `Fase / Kelas        : ${fase} / ${kelas}\n`;
        doc += `Mata Pelajaran      : ${mapel}\n`;
        doc += `Materi Pokok / Topik: ${topik}\n`;
        doc += `Semester / Tahun    : ${semester} / ${now.getFullYear()}/${now.getFullYear() + 1}\n`;
        doc += `Alokasi Waktu       : ${jmlPertemuan} Pertemuan (${jmlPertemuan} x ${jamPertemuan})\n`;
        doc += `Penyusun / Guru     : ${teacherName}\n`;
        doc += "--------------------------------------------------------------------------------\n\n";

        doc += "A. IDENTIFIKASI & ANALISIS AWAL\n";
        doc += "--------------------------------------------------------------------------------\n";
        doc += "1. Karakteristik Peserta Didik:\n";
        doc += `   - ${karakteristik}\n`;
        doc += "   - Kebutuhan Belajar: Penerapan diferensiasi konten & proses berbasis pengalaman kontekstual.\n\n";

        doc += "2. Analisis Struktur Mata Pelajaran:\n";
        doc += `   a. Pengetahuan Esensial (Faktual & Konseptual): Memahami prinsip fundamental ${topik}.\n`;
        doc += `   b. Pengetahuan Aplikatif & Prosedural: Mampu mengidentifikasi & menyelesaikan studi kasus ${topik}.\n`;
        doc += "   c. Nilai & Karakter: Menumbuhkan integritas, ketelitian, dan tanggung jawab ilmiah.\n\n";

        doc += "3. Dimensi Profil Lulusan yang Dikembangkan:\n";
        profil.forEach(p => {
            doc += `   - ${p}: Terintegrasi dalam diskusi kelompok, investigasi terarah, dan refleksi mandiri.\n`;
        });
        doc += "--------------------------------------------------------------------------------\n\n";

        doc += "B. DESAIN PEMBELAJARAN\n";
        doc += "--------------------------------------------------------------------------------\n";
        doc += "1. Capaian Pembelajaran (CP):\n";
        doc += `   "${cp}"\n\n";

        doc += "2. Tujuan Pembelajaran (TP) - Terintegrasi ABCD & Taksonomi Bloom:\n";
        doc += `   a. Melalui pengamatan kasus, peserta didik mampu mengidentifikasi konsep dasar ${topik} dengan tepat (C2/C3).\n`;
        doc += `   b. Melalui diskusi kelompok, peserta didik mampu menganalisis hubungan sebab-akibat terkait ${topik} secara kritis (C4).\n`;
        doc += `   c. Melalui LKPD proyek, peserta didik mampu merancang solusi inovatif terkait ${topik} serta mempresentasikannya (C5/C6).\n\n`;

        doc += "3. Praktik Pedagogis (Model & Pendekatan):\n";
        doc += `   - Model Pembelajaran : ${model}\n`;
        doc += "   - Pendekatan         : Deep Learning (Mindful, Meaningful, Joyful Learning) & Saintifik\n";
        doc += "   - Metode             : Tanya Jawab Interaktif, Diskusi Kelompok, Studi Kasus, Presentasi\n\n";

        doc += "4. Lingkungan Belajar & Pemanfaatan Media Digital:\n";
        doc += "   - Media & Alat : LCD Proyektor, Smartphone/Laptop, Lembar Kerja LKPD, Papan Tulis.\n";
        doc += "   - Sumber Belajar: Buku Pegangan Guru & Siswa, Portal Pembelajaran Nasional, Modul Interaktif.\n";
        doc += "--------------------------------------------------------------------------------\n\n";

        doc += "C. PENGALAMAN BELAJAR (SKENARIO PEMBELAJARAN PER PERTEMUAN)\n";
        doc += "================================================================================\n";

        for (let i = 1; i <= jmlPertemuan; i++) {
            doc += `--- PERTEMUAN KE-${i} (${jamPertemuan}) ---\n`;
            doc += `Topik Sesi: Eksplorasi & Pendalaman ${topik} (Bagian ${i})\n\n`;

            doc += "1. KEGIATAN PENDAHULUAN (15% Alokasi Waktu)\n";
            doc += "   a. Orientasi & Mindful Learning: Guru menyapa, berdoa bersama, dan melatih fokus siswa (1 menit mindfulness).\n";
            doc += `   b. Apersepsi & Meaningful Learning: Mengaitkan pengalaman nyata siswa dengan materi ${topik}.\n`;
            doc += `   c. Pertanyaan Pemantik: "Bagaimana konsep ${topik} dapat menjadi solusi atas permasalahan di sekitar kita?"\n`;
            doc += "   d. Penyampaian Tujuan: Guru menjelaskan indikator keberhasilan dan mekanisme penilaian sesi ini.\n\n";

            doc += `2. KEGIATAN INTI (70% Alokasi Waktu) - Sintaks ${model} & Deep Learning:\n`;
            doc += `   a. Fase Orientasi Masalah (Memahami - Mindful): Siswa mencermati kasus kontekstual seputar ${topik}.\n`;
            doc += `   b. Fase Pengorganisasian Belajar (Mengaplikasi - Meaningful): Siswa bergabung dalam kelompok dan membedah LKPD Pertemuan ${i}.\n`;
            doc += "   c. Fase Penyelidikan Mandiri & Kelompok: Siswa mengumpulkan fakta, menganalisis data, dan menyusun alternatif solusi.\n";
            doc += "   d. Fase Penyajian Hasil Karya (Joyful Learning): Perwakilan kelompok mempresentasikan temuan karya secara komunikatif.\n";
            doc += "   e. Fase Evaluasi & Refleksi: Guru memberikan penguatan konsep dan meluruskan miskonsepsi bersama siswa.\n\n";

            doc += "3. KEGIATAN PENUTUP (15% Alokasi Waktu)\n";
            doc += `   a. Rangkuman Bersama: Siswa menyimpulkan poin-poin utama materi ${topik}.\n`;
            doc += "   b. Refleksi Deep Learning: Siswa mengisi lembar refleksi pemahaman dan perasaan belajar hari ini.\n";
            doc += "   c. Tindak Lanjut: Informasi penugasan pengayaan dan agenda topik pada pertemuan selanjutnya.\n";
            doc += "   d. Doa & Penutup: Sesi diakhiri dengan doa syukur bersama.\n";
            doc += "--------------------------------------------------------------------------------\n\n";
        }

        doc += "D. ASESMEN PEMBELAJARAN\n";
        doc += "--------------------------------------------------------------------------------\n";
        doc += "1. Asesmen Formatif:\n";
        if (data.fmt_pretest) doc += "   - Pretest Awal Pembelajaran: Pemetaan kesiapan dan pemahaman awal materi.\n";
        if (data.fmt_kuis) doc += "   - Kuis Cepat: Evaluasi pemahaman berkala di tengah proses belajar.\n";
        if (data.fmt_observasi) doc += "   - Lembar Observasi Sikap: Penilaian keaktifan, nalar kritis, dan kolaborasi.\n";
        if (data.fmt_unjuk_kerja) doc += "   - Penilaian Unjuk Kerja: Evaluasi keterampilan proses investigasi dan diskusi.\n";
        if (!data.fmt_pretest && !data.fmt_kuis && !data.fmt_observasi && !data.fmt_unjuk_kerja) {
            doc += "   - Observasi Partisipasi & Tanya Jawab Lisan.\n";
        }

        doc += "\n2. Asesmen Sumatif:\n";
        if (data.smt_proyek) doc += "   - Penilaian Tugas Proyek: Laporan karya dan pemecahan masalah kelompok.\n";
        if (data.smt_unjuk_kinerja) doc += "   - Penilaian Unjuk Kinerja: Presentasi dan demonstrasi hasil analisis.\n";
        if (data.smt_tes_tertulis) {
            let parts = [];
            if (data.smt_pg) parts.push(`Pilihan Ganda (${pgCount})`);
            if (data.smt_uraian) parts.push("Soal Uraian HOTS");
            doc += `   - Tes Tertulis: ${parts.join(" dan ")}.\n`;
        }
        if (!data.smt_proyek && !data.smt_unjuk_kinerja && !data.smt_tes_tertulis) {
            doc += `   - Evaluasi Akhir Topik ${topik}.\n`;
        }
        doc += "--------------------------------------------------------------------------------\n\n";

        doc += "PENGESAHAN MODUL AJAR\n";
        doc += `Mengetahui,                                         Dibuat pada: ${tglStr}\n`;
        doc += `Kepala ${schoolName}                          Guru Mata Pelajaran ${mapel}\n\n\n\n`;
        doc += `( ${headmasterName} )                             ( ${teacherName} )\n`;
        doc += `${headmasterNip}                                      ${teacherNip}\n\n`;

        doc += "================================================================================\n";
        doc += "                                  LAMPIRAN - LAMPIRAN                           \n";
        doc += "================================================================================\n\n";

        // LAMPIRAN 1: LKPD
        doc += "LAMPIRAN 1: LEMBAR KERJA PESERTA DIDIK (LKPD)\n";
        doc += "--------------------------------------------------------------------------------\n";
        for (let k = 1; k <= jmlPertemuan; k++) {
            doc += `LKPD PERTEMUAN KE-${k}: EKSPLORASI ${topik.toUpperCase()}\n`;
            doc += `Nama Kelompok : ___________________________    Kelas/Fase : ${kelas} / ${fase}\n`;
            doc += "Anggota       : 1. ________________________    2. ________________________\n";
            doc += "                3. ________________________    4. ________________________\n\n";

            doc += "A. Petunjuk Kerja:\n";
            doc += `   1. Diskusikan studi kasus ${topik} di bawah ini bersama teman satu kelompok.\n`;
            doc += "   2. Isikan data analisis dan alternatif solusi pada tabel investigasi yang tersedia.\n";
            doc += "   3. Presentasikan kesimpulan akhir di hadapan kelompok lain secara percaya diri.\n\n";

            doc += "B. Kasus Kontekstual:\n";
            doc += `   Penerapan konsep ${topik} memegang peranan krusial dalam dinamika industri dan kehidupan sehari-hari.\n`;
            doc += `   Sebuah kelompok mengidentifikasi kendala penerapan sistem ${topik} di lingkungan nyata karena kurangnya standarisasi.\n`;
            doc += "   Kelompok kalian ditugaskan menyusun rencana perbaikan terukur dan teruji!\n\n";

            doc += "C. Tabel Investigasi Data & Alternatif Solusi:\n";
            doc += "+----+----------------------------------+-----------------------------+-----------------------+\n";
            doc += "| No | Aspek Pengamatan                 | Analisis Faktor Penyebab    | Rekomendasi Solusi    |\n";
            doc += "+----+----------------------------------+-----------------------------+-----------------------+\n";
            doc += `| 01 | Identifikasi Komponen ${topik.substring(0, 10).padEnd(10, ' ')} | Pemahaman dasar belum padu  | Sosialisasi Konsep    |\n`;
            doc += "| 02 | Hambatan Operasional Lapangan    | Keterbatasan instrumen      | Optimalisasi Media    |\n";
            doc += "| 03 | Dampak pada Kinerja Akhir        | Efisiensi belum optimal     | Evaluasi Terprogram   |\n";
            doc += "+----+----------------------------------+-----------------------------+-----------------------+\n\n";

            doc += "D. Pertanyaan Diskusi:\n";
            doc += `   1. Bagaimana hubungan sebab-akibat antar komponen dalam materi ${topik}?\n`;
            doc += "   2. Susunlah satu ide solusi kreatif yang dapat diterapkan secara langsung!\n\n";

            doc += `[PROMPT GAMBAR: Diagram infografis ilustrasi sistem konsep ${topik} dengan alur terstruktur, modern flat educational vector, labelled layout, high clarity]\n\n`;
            doc += "--------------------------------------------------------------------------------\n";
        }

        // LAMPIRAN 2: FORMATIF
        doc += "\nLAMPIRAN 2: INSTRUMEN ASESMEN FORMATIF\n";
        doc += "--------------------------------------------------------------------------------\n";
        doc += "A. Pertanyaan Pretest Awal:\n";
        doc += `   1. Jelaskan menurut pemahamanmu sendiri apa yang dimaksud dengan ${topik}!\n`;
        doc += `   2. Sebutkan satu contoh penerapan ${topik} yang pernah kamu temui di lingkungan sekitar!\n\n`;

        doc += "B. Kuis Formatif Pilihan Ganda:\n";
        doc += `1. Karakteristik utama dari prinsip ${topik} dalam pembelajaran ${mapel} adalah...\n`;
        doc += "   A. Keteraturan pola dan integrasi sistemik antar variabel\n";
        doc += "   B. Tindakan tanpa perencanaan dan pengukuran data\n";
        doc += "   C. Pengabaian kondisi lingkungan sekitar\n";
        doc += "   D. Pendekatan teoritis semata tanpa pengujian fakta\n";
        if (is5Opsi) doc += "   E. Variasi bebas tanpa arah capaian yang jelas\n";
        doc += `   Kunci Jawaban: A (Keteraturan dan integrasi sistemik merupakan inti konsep ${topik}).\n\n`;

        doc += `2. Strategi efektif dalam mendalami materi ${topik} adalah...\n`;
        doc += "   A. Menghafal rumus/istilah tanpa memahami konteks\n";
        doc += "   B. Melakukan observasi kontekstual, diskusi kritis, dan refleksi mendalam\n";
        doc += "   C. Menghindari kolaborasi dan penggunaan sumber belajar digital\n";
        doc += "   D. Mengabaikan evaluasi dan masukan guru\n";
        if (is5Opsi) doc += "   E. Mengandalkan perkiraan tanpa bukti empiris\n";
        doc += "   Kunci Jawaban: B (Pembelajaran bermakna menuntut investigasi kontekstual dan refleksi).\n\n";

        // LAMPIRAN 3: SUMATIF
        doc += "--------------------------------------------------------------------------------\n";
        doc += "LAMPIRAN 3: INSTRUMEN ASESMEN SUMATIF & RUBRIK PENILAIAN\n";
        doc += "--------------------------------------------------------------------------------\n";
        doc += "A. Rubrik Penilaian Proyek / Unjuk Kinerja (Skala 1 - 4):\n";
        doc += "+---------------------+-------------------------------------------------------------------------+\n";
        doc += "| Kriteria Penilaian  | Deskriptor Capaian Skor                                                 |\n";
        doc += "+---------------------+-------------------------------------------------------------------------+\n";
        doc += `| 1. Pemahaman Konsep | Skor 4: Sangat menguasai konsep ${topik.substring(0, 10).padEnd(10, ' ')} secara komprehensif.        |\n`;
        doc += "|                     | Skor 3: Memahami sebagian besar konsep dengan tepat.                    |\n";
        doc += "|                     | Skor 2: Memahami konsep dasar namun membutuhkan bimbingan teknis.       |\n";
        doc += "|                     | Skor 1: Belum menunjukkan pemahaman yang memadai.                       |\n";
        doc += "+---------------------+-------------------------------------------------------------------------+\n";
        doc += "| 2. Nalar Kritis     | Skor 4: Mampu menganalisis masalah dan menyajikan argumen teruji.       |\n";
        doc += "|    & Kreativitas    | Skor 3: Memberikan alternatif solusi logis dan terstruktur.             |\n";
        doc += "|                     | Skor 2: Solusi masih bersifat umum dan belum terinci.                   |\n";
        doc += "|                     | Skor 1: Belum mampu memberikan solusi terhadap permasalahan.            |\n";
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

        doc += "C. Soal Uraian HOTS:\n";
        doc += `Soal: Analisislah sebuah fenomena nyata di lingkungan sekitarmu yang berhubungan dengan ${topik}!\n`;
        doc += `      Uraikan faktor penyebabnya serta rancanglah solusi berbasis pendekatan ${model}!\n`;
        doc += "Pedoman Penskoran Uraian (Skor Maksimal 10):\n";
        doc += "- Ketepatan identifikasi masalah & data: Skor 1 - 3\n";
        doc += "- Kedalaman analisis nalar kritis: Skor 1 - 4\n";
        doc += "- Orisinalitas dan kelayakan solusi: Skor 1 - 3\n\n";

        // LAMPIRAN 4: ILUSTRASI
        doc += "--------------------------------------------------------------------------------\n";
        doc += "LAMPIRAN 4: ILUSTRASI & MEDIA PEMBELAJARAN\n";
        doc += "--------------------------------------------------------------------------------\n";
        doc += `[ILUSTRASI: Peta Konsep Visual ${topik} - Menghubungkan Capaian Pembelajaran, Alur LKPD, dan Penerapan Nyata]\n`;
        doc += "================================================================================\n";
        doc += "                              -- AKHIR DOKUMEN MODUL AJAR --                    \n";
        doc += "================================================================================\n";

        renderRppResult(doc, topik, mapel);
        toastr.success('RPP & Modul Ajar berhasil disusun!');
    }
});
</script>
@endsection
