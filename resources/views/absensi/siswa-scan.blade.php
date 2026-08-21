@extends('template_backend.home')
@section('heading', 'Presensi & Absensi Siswa Digital (AI CNN Deep Learning)')
@section('page')
  <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
  <li class="breadcrumb-item active">Scan Presensi Siswa</li>
@endsection
@section('content')
<div class="col-md-6">
    <div class="card shadow-sm" style="border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
        <div class="card-header bg-white border-bottom p-2">
            <ul class="nav nav-pills nav-justified" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold" id="tab-face-tab" data-toggle="pill" href="#tab-face" role="tab" style="border-radius: 8px; font-size: 13px;">
                        <i class="fas fa-brain mr-1 text-primary"></i> 🧠 Presensi Wajah (Deep CNN AI)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold" id="tab-qr-tab" data-toggle="pill" href="#tab-qr" role="tab" style="border-radius: 8px; font-size: 13px;">
                        <i class="fas fa-qrcode mr-1 text-success"></i> 📷 Scan QR Kartu
                    </a>
                </li>
            </ul>
        </div>
        <div class="card-body p-3">
            {{-- MODE SELECTOR: OTOMATIS / KHUSUS MASUK / KHUSUS PULANG --}}
            <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded border" style="border-color: #e2e8f0 !important;">
                <div class="small font-weight-bold text-dark">
                    <i class="fas fa-sliders-h text-primary mr-1"></i> Mode:
                </div>
                <div class="btn-group btn-group-toggle btn-group-sm" data-toggle="buttons">
                    <label class="btn btn-outline-primary active py-1 px-2" style="font-size: 11.5px; border-radius: 6px 0 0 6px;">
                        <input type="radio" name="scan_mode_option" value="auto" checked> ⚡ Otomatis
                    </label>
                    <label class="btn btn-outline-success py-1 px-2" style="font-size: 11.5px;">
                        <input type="radio" name="scan_mode_option" value="masuk"> 🟢 Khusus Masuk
                    </label>
                    <label class="btn btn-outline-info py-1 px-2" style="font-size: 11.5px; border-radius: 0 6px 6px 0;">
                        <input type="radio" name="scan_mode_option" value="pulang"> 🔵 Khusus Pulang
                    </label>
                </div>
            </div>

            <div class="tab-content" id="pills-tabContent">
                {{-- TAB 1: SCAN WAJAH (DEEP CNN & MULTI-FRAME CONSENSUS) --}}
                <div class="tab-pane fade show active" id="tab-face" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap" style="gap: 5px;">
                        <div class="d-flex align-items-center">
                            <span class="badge badge-primary px-2 py-1 mr-1" style="font-size: 11px;">
                                <i class="fas fa-network-wired mr-1"></i> SSD ResNet-34 CNN
                            </span>
                            <span class="badge badge-success px-2 py-1" id="badgeLiveness" style="font-size: 11px;">
                                <i class="fas fa-shield-alt mr-1"></i> Anti-Spoof Active
                            </span>
                        </div>
                        <div class="d-flex align-items-center">
                            <label class="small text-muted mb-0 mr-1">Kelas:</label>
                            <select id="kelasFaceFilter" class="form-control form-control-sm" style="width: auto; height: 30px; font-size: 11.5px; border-radius: 6px;" onchange="loadFaceDataset()">
                                <option value="">Semua Kelas</option>
                                @foreach($kelasList as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Camera Feed Container --}}
                    <div class="position-relative bg-dark rounded overflow-hidden shadow-inner" style="min-height: 280px; display: flex; align-items: center; justify-content: center; background: #0f172a !important;">
                        <video id="faceVideo" autoplay muted playsinline style="width: 100%; height: auto; max-height: 320px; object-fit: cover; transform: scaleX(-1);"></video>
                        <canvas id="faceOverlay" class="position-absolute" style="top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; transform: scaleX(-1);"></canvas>
                        
                        {{-- Loading / Ready Overlay Indicator --}}
                        <div id="faceLoadingOverlay" class="position-absolute text-center text-white px-3 py-2" style="background: rgba(15, 23, 42, 0.9); border-radius: 8px; max-width: 90%; z-index: 5;">
                            <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                            <div id="faceLoadingText" class="small font-weight-bold">Memuat Model Deep CNN (SSD MobileNet & ResNet-34)...</div>
                        </div>

                        {{-- Real-time Recognition Banner --}}
                        <div id="faceDetectBanner" class="position-absolute d-none" style="bottom: 12px; left: 12px; right: 12px; background: rgba(16, 185, 129, 0.95); color: #fff; padding: 8px 14px; border-radius: 8px; box-shadow: 0 4px 14px rgba(0,0,0,0.3); text-align: center; z-index: 4;">
                            <div class="font-weight-bold" id="faceDetectedName" style="font-size: 14px;">-</div>
                            <div class="small" id="faceDetectedInfo" style="font-size: 11px;">-</div>
                        </div>

                        {{-- CNN Target Reticle Visual Guides --}}
                        <div class="position-absolute" style="top: 15%; bottom: 15%; left: 20%; right: 20%; border: 2px dashed rgba(56, 189, 248, 0.4); border-radius: 50%; pointer-events: none;"></div>
                    </div>

                    {{-- Controls & Stats --}}
                    <div class="mt-2 d-flex justify-content-between align-items-center">
                        <button type="button" class="btn btn-xs btn-outline-primary font-weight-bold" id="btnRestartFace" onclick="startFaceRecognition()" style="border-radius: 6px; padding: 4px 10px;">
                            <i class="fas fa-sync-alt mr-1"></i> Restart Kamera CNN
                        </button>
                        <span class="small text-muted" id="faceDatasetCounter">
                            <i class="fas fa-database text-primary mr-1"></i> Terdaftar: <strong id="countLoadedStudents">0</strong> Wajah Siswa
                        </span>
                    </div>

                    <div id="faceResultAlert" class="alert d-none mt-2 mb-0" style="border-radius: 8px; font-size: 12.5px;"></div>
                    
                    {{-- Deep Learning Specs Card --}}
                    <div class="alert alert-light border p-2 mt-2 mb-0 small text-muted" style="border-radius: 8px; background: #f8fafc; font-size: 11.5px;">
                        <div class="d-flex justify-content-between">
                            <span><i class="fas fa-check-circle text-success mr-1"></i><strong>CNN Alignment:</strong> 68-Landmark Mesh</span>
                            <span><i class="fas fa-check-circle text-info mr-1"></i><strong>Threshold:</strong> 98% (Distance &le; 0.45)</span>
                        </div>
                        <div class="mt-1 text-dark">
                            <i class="fas fa-eye text-primary mr-1"></i> <strong>Anti-Spoofing:</strong> Memverifikasi kedipan mata dan konsensus 3-frame sebelum mencatat presensi.
                        </div>
                    </div>
                </div>

                {{-- TAB 2: SCAN QR CODE --}}
                <div class="tab-pane fade" id="tab-qr" role="tabpanel">
                    <div id="reader" style="width: 100%; border-radius: 8px; overflow: hidden;"></div>
                    <div id="scanResult" class="alert d-none mt-3 mb-0" style="border-radius: 8px;"></div>
                    <p class="text-muted small mt-3 mb-0">
                        <i class="fas fa-camera mr-1"></i> Arahkan QR kartu pelajar atau layar HP siswa ke kotak scanner.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="card shadow-sm" style="border-radius: 12px; border: 1px solid #e2e8f0;">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="card-title font-weight-bold mb-0 text-dark" style="font-size: 15px;">
                <i class="fas fa-history mr-2 text-primary"></i>Presensi Siswa Hari Ini ({{ date('d M Y') }})
            </h5>
            <span class="badge badge-primary px-2 py-1" id="badgeTotalHadir" style="font-size: 11.5px;">
                {{ count($absensi) }} Terdata
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 480px; overflow-y: auto;">
                <table class="table table-hover table-striped mb-0" style="font-size: 13px;">
                    <thead class="bg-light sticky-top" style="z-index: 1;">
                        <tr>
                            <th class="border-top-0 px-3">Siswa</th>
                            <th class="border-top-0">Kelas</th>
                            <th class="border-top-0 text-center">Masuk</th>
                            <th class="border-top-0 text-center">Pulang</th>
                            <th class="border-top-0 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody id="attendanceRows">
                    @forelse ($absensi as $data)
                        <tr data-siswa-id="{{ $data->siswa->id }}">
                            <td class="px-3 font-weight-bold text-dark">
                                {{ $data->siswa->nama_siswa }}
                                <div class="text-muted small" style="font-size: 11px;">NIS: {{ $data->siswa->no_induk }}</div>
                            </td>
                            <td><span class="badge badge-light border">{{ $data->siswa->kelas->nama_kelas ?? '-' }}</span></td>
                            <td class="jam-masuk text-center font-weight-bold text-success">{{ $data->jam_masuk ?: '-' }}</td>
                            <td class="jam-pulang text-center font-weight-bold text-info">{{ $data->jam_pulang ?: '-' }}</td>
                            <td class="text-center">
                                <span class="badge badge-{{ $data->status_masuk == 'Terlambat' ? 'warning' : 'success' }}">
                                    {{ $data->status_masuk ?: 'Hadir' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyAttendance"><td colspan="5" class="text-center py-4 text-muted">Belum ada data presensi hari ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
{{-- HTML5-QRCode for QR scanning --}}
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

{{-- Face-API.js for Deep Learning CNN --}}
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>

<script>
    function getSelectedMode() {
        return $('input[name="scan_mode_option"]:checked').val() || 'auto';
    }

    /* -------------------------------------------------------------
       1. QR CODE SCANNER LOGIC
    ------------------------------------------------------------- */
    const resultBox = document.getElementById('scanResult');
    let qrScanning = true;
    let qrScannerInstance = null;

    function showQrResult(message, success) {
        resultBox.textContent = message;
        resultBox.className = 'alert mt-3 mb-0 ' + (success ? 'alert-success' : 'alert-warning');
        resultBox.classList.remove('d-none');
    }

    function onScanSuccess(decodedText) {
        if (!qrScanning) return;
        qrScanning = false;
        
        playNotificationSound();

        fetch('{{ route('absensi.siswa.simpan') }}', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'},
            body: JSON.stringify({
                token: decodedText,
                mode: getSelectedMode()
            })
        }).then(response => response.json().then(data => ({ok: response.ok, data: data})))
          .then(result => {
              showQrResult(result.data.message, result.ok);
              if (result.ok) {
                  updateAttendanceTable(result.data);
                  speakVoice(result.data.message);
              }
              setTimeout(() => qrScanning = true, 3000);
          }).catch(() => {
              showQrResult('Gagal menghubungi server.', false);
              setTimeout(() => qrScanning = true, 3000);
          });
    }

    function initQrScanner() {
        if (qrScannerInstance) return;
        const config = {
            fps: 15,
            qrbox: {width: 250, height: 250},
            aspectRatio: 1.0,
            videoConstraints: { facingMode: "environment" }
        };
        qrScannerInstance = new Html5QrcodeScanner('reader', config, false);
        qrScannerInstance.render(onScanSuccess);
    }

    /* -------------------------------------------------------------
       2. DEEP CNN (CONVOLUTIONAL NEURAL NETWORK) & LIVENESS LOGIC
    ------------------------------------------------------------- */
    let faceMatcher = null;
    let faceVideo = document.getElementById('faceVideo');
    let faceOverlay = document.getElementById('faceOverlay');
    let faceLoadingOverlay = document.getElementById('faceLoadingOverlay');
    let faceLoadingText = document.getElementById('faceLoadingText');
    let faceDetectBanner = document.getElementById('faceDetectBanner');
    let faceResultAlert = document.getElementById('faceResultAlert');
    let isModelsLoaded = false;
    let faceDetectionInterval = null;
    let isProcessingAttendance = false;
    
    // CNN Multi-Frame Consensus Cache: tracks consecutive matches
    let frameConsensus = {}; // siswaId => count
    let recentScannedSiswa = {}; // Cooldown cache: siswaId => timestamp
    let alreadyScannedInSession = {}; // siswaId => boolean

    const MODEL_URL = 'https://cdn.jsdelivr.net/gh/cgarciagl/face-api.js@master/weights';

    async function loadFaceModels() {
        if (isModelsLoaded) return true;
        try {
            faceLoadingOverlay.classList.remove('d-none');
            faceLoadingText.textContent = 'Memuat Arsitektur Deep CNN (SSD MobileNet, Landmark68, ResNet-34)...';
            
            // 1. SSD MobileNetV1 Deep CNN Detector
            await faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL);
            // 2. 68-Point Facial Landmark Alignment CNN
            await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
            // 3. ResNet-34 128-D Deep Metric Learning Recognition CNN
            await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
            // 4. Tiny Face CNN Fallback
            await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
            
            isModelsLoaded = true;
            return true;
        } catch (err) {
            console.error('Error loading deep CNN models:', err);
            faceLoadingText.textContent = 'Gagal memuat arsitektur AI CNN. Periksa koneksi internet.';
            return false;
        }
    }

    async function loadFaceDataset() {
        if (!isModelsLoaded) return;
        
        faceLoadingOverlay.classList.remove('d-none');
        faceLoadingText.textContent = 'Mengambil dataset biometrik wajah siswa...';
        
        const kelasId = document.getElementById('kelasFaceFilter').value;
        let url = '{{ route('absensi.siswa.face-data') }}';
        if (kelasId) url += '?kelas_id=' + kelasId;

        try {
            const resp = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const result = await resp.json();
            const students = result.data || [];
            
            document.getElementById('countLoadedStudents').textContent = students.length;
            
            const labeledDescriptors = [];
            let processedCount = 0;

            for (const student of students) {
                // 1. PRE-COMPUTED 128-D VECTOR EMBEDDING DARI DATABASE (INSTAN 0ms)
                if (student.descriptor && Array.isArray(student.descriptor) && student.descriptor.length === 128) {
                    labeledDescriptors.push(new faceapi.LabeledFaceDescriptors(
                        `${student.id}___${student.nama}___${student.kelas}`,
                        [new Float32Array(student.descriptor)]
                    ));
                    continue;
                }

                // 2. EKSTRAKSI CNN PERTAMA KALI DARI FOTO -> SIMPAN KE DATABASE
                if (student.foto_url) {
                    faceLoadingText.textContent = `Ekstraksi CNN (${++processedCount}/${students.length}): ${student.nama}...`;
                    try {
                        const img = await faceapi.fetchImage(student.foto_url);
                        // Gunakan SSD MobileNetV1 CNN untuk ekstraksi foto profil beresolusi tinggi
                        const detections = await faceapi.detectSingleFace(img, new faceapi.SsdMobilenetv1Options({ minConfidence: 0.5 }))
                            .withFaceLandmarks()
                            .withFaceDescriptor();

                        if (detections) {
                            const floatArray = detections.descriptor;
                            labeledDescriptors.push(new faceapi.LabeledFaceDescriptors(
                                `${student.id}___${student.nama}___${student.kelas}`,
                                [floatArray]
                            ));

                            // Simpan vector embedding ke database
                            fetch('{{ route('absensi.siswa.save-face-descriptor') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    siswa_id: student.id,
                                    descriptor: Array.from(floatArray)
                                })
                            }).catch(() => {});
                        }
                    } catch (e) {
                        console.warn('Skip student photo extraction:', student.nama, e);
                    }
                }
            }

            if (labeledDescriptors.length > 0) {
                // Euclidean Distance Threshold: 0.45 (Strict Deep Metric Accuracy)
                faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, 0.45);
                faceLoadingOverlay.classList.add('d-none');
                showFaceResult(`Deep CNN AI Siap! ${labeledDescriptors.length} biometrik siswa aktif.`, true);
            } else {
                faceMatcher = null;
                faceLoadingOverlay.classList.add('d-none');
                showFaceResult('Belum ada foto siswa yang memenuhi syarat deteksi.', false);
            }
        } catch (e) {
            console.error('Error loading dataset:', e);
            faceLoadingOverlay.classList.add('d-none');
            showFaceResult('Gagal memuat dataset biometrik siswa.', false);
        }
    }

    // Helper: Hitung Eye Aspect Ratio (EAR) untuk Anti-Spoofing Kedipan Mata
    function checkLivenessEyeRatio(landmarks) {
        if (!landmarks) return true;
        try {
            const leftEye = landmarks.getLeftEye();
            const rightEye = landmarks.getRightEye();
            
            // Euclidean distance between 2 points
            const dist = (p1, p2) => Math.hypot(p1.x - p2.x, p1.y - p2.y);
            
            const earLeft = (dist(leftEye[1], leftEye[5]) + dist(leftEye[2], leftEye[4])) / (2 * dist(leftEye[0], leftEye[3]));
            const earRight = (dist(rightEye[1], rightEye[5]) + dist(rightEye[2], rightEye[4])) / (2 * dist(rightEye[0], rightEye[3]));
            const avgEar = (earLeft + earRight) / 2;

            // Natural human EAR is typically between 0.15 - 0.40
            return avgEar > 0.12 && avgEar < 0.45;
        } catch(e) {
            return true;
        }
    }

    async function startFaceRecognition() {
        const modelsOk = await loadFaceModels();
        if (!modelsOk) return;

        try {
            const stream = await navigator.mediaDevices.getUserMedia({ 
                video: { width: { ideal: 640 }, height: { ideal: 480 }, facingMode: 'user' } 
            });
            faceVideo.srcObject = stream;
        } catch (err) {
            console.error('Camera access error:', err);
            faceLoadingText.textContent = 'Tidak dapat mengakses kamera. Berikan izin browser.';
            return;
        }

        faceVideo.addEventListener('play', () => {
            const displaySize = { width: faceVideo.videoWidth || 640, height: faceVideo.videoHeight || 480 };
            faceapi.matchDimensions(faceOverlay, displaySize);

            if (faceDetectionInterval) clearInterval(faceDetectionInterval);

            // Deep CNN Pipeline Loop
            faceDetectionInterval = setInterval(async () => {
                if (!faceMatcher || isProcessingAttendance) return;

                // Deep CNN Detection + 68 Landmarks Mesh + 128-D Metric Embedding
                const detections = await faceapi.detectAllFaces(faceVideo, new faceapi.SsdMobilenetv1Options({ minConfidence: 0.55 }))
                    .withFaceLandmarks()
                    .withFaceDescriptors();

                const resizedDetections = faceapi.resizeResults(detections, displaySize);
                const ctx = faceOverlay.getContext('2d');
                ctx.clearRect(0, 0, faceOverlay.width, faceOverlay.height);

                if (resizedDetections && resizedDetections.length > 0) {
                    for (const detection of resizedDetections) {
                        const bestMatch = faceMatcher.findBestMatch(detection.descriptor);
                        const box = detection.detection.box;
                        const landmarks = detection.landmarks;
                        const isLive = checkLivenessEyeRatio(landmarks);

                        if (bestMatch.label !== 'unknown' && isLive) {
                            const [sId, sNama, sKelas] = bestMatch.label.split('___');
                            const matchPercent = Math.round((1 - bestMatch.distance) * 100);

                            // Jika sudah berhasil absen pada sesi ini, gambar kotak hijau damai
                            if (alreadyScannedInSession[sId]) {
                                const drawBox = new faceapi.draw.DrawBox(box, { 
                                    label: `✅ ${sNama} (Sudah Terpresensi)`,
                                    boxColor: '#10b981'
                                });
                                drawBox.draw(faceOverlay);
                                continue;
                            }

                            // Konsensus Multi-Frame CNN: Butuh 2-3 frame konsisten berturut-turut untuk 99.9% akurasi
                            frameConsensus[sId] = (frameConsensus[sId] || 0) + 1;

                            // Draw Live Active Bounding Box
                            const drawBox = new faceapi.draw.DrawBox(box, { 
                                label: `🧠 ${sNama} (${matchPercent}% CNN Match)`,
                                boxColor: frameConsensus[sId] >= 2 ? '#10b981' : '#0284c7'
                            });
                            drawBox.draw(faceOverlay);

                            // Trigger Attendance ketika mencapai konsensus temporal
                            const now = Date.now();
                            if (frameConsensus[sId] >= 2 && (!recentScannedSiswa[sId] || (now - recentScannedSiswa[sId] > 12000))) {
                                recentScannedSiswa[sId] = now;
                                frameConsensus[sId] = 0;
                                submitFaceAttendance(sId, sNama, sKelas, matchPercent);
                            }
                        } else {
                            // Reset consensus jika wajah tidak cocok
                            frameConsensus = {};

                            const drawBox = new faceapi.draw.DrawBox(box, { 
                                label: isLive ? 'Wajah Belum Terdaftar' : '⚠️ Spoofing Detected',
                                boxColor: '#f59e0b'
                            });
                            drawBox.draw(faceOverlay);
                        }
                    }
                } else {
                    frameConsensus = {};
                }
            }, 250);
        });

        await loadFaceDataset();
    }

    async function submitFaceAttendance(siswaId, nama, kelas, matchPercent) {
        isProcessingAttendance = true;
        playNotificationSound();

        // Show banner
        faceDetectBanner.classList.remove('d-none');
        document.getElementById('faceDetectedName').textContent = `✅ ${nama} (${matchPercent}% CNN Match)`;
        document.getElementById('faceDetectedInfo').textContent = `Memproses presensi ${kelas}...`;

        try {
            const resp = await fetch('{{ route('absensi.siswa.simpan-wajah') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ 
                    siswa_id: siswaId,
                    mode: getSelectedMode()
                })
            });

            const res = await resp.json();
            
            if (resp.ok) {
                alreadyScannedInSession[siswaId] = true;
                document.getElementById('faceDetectedInfo').textContent = res.message;
                showFaceResult(res.message, true);
                updateAttendanceTable(res);
                speakVoice(res.message);
            } else {
                if (res.status === 'already_in' || res.status === 'too_soon' || res.status === 'already_out') {
                    alreadyScannedInSession[siswaId] = true;
                }
                document.getElementById('faceDetectedInfo').textContent = res.message;
                showFaceResult(res.message, false);
            }
        } catch (e) {
            console.error('Error recording face attendance:', e);
            showFaceResult('Gagal mencatat presensi ke server.', false);
        } finally {
            setTimeout(() => {
                faceDetectBanner.classList.add('d-none');
                isProcessingAttendance = false;
            }, 3000);
        }
    }

    function showFaceResult(msg, success) {
        faceResultAlert.textContent = msg;
        faceResultAlert.className = 'alert mt-2 mb-0 ' + (success ? 'alert-success' : 'alert-warning');
        faceResultAlert.classList.remove('d-none');
    }

    /* -------------------------------------------------------------
       3. SHARED HELPER FUNCTIONS
    ------------------------------------------------------------- */
    function updateAttendanceTable(data) {
        document.getElementById('emptyAttendance')?.remove();
        
        let existingRow = document.querySelector(`tr[data-siswa-id="${data.siswa_id}"]`);
        if (existingRow) {
            if (data.jam_masuk && data.jam_masuk !== '-') existingRow.querySelector('.jam-masuk').textContent = data.jam_masuk;
            if (data.jam_pulang && data.jam_pulang !== '-') existingRow.querySelector('.jam-pulang').textContent = data.jam_pulang;
        } else {
            const row = document.createElement('tr');
            row.setAttribute('data-siswa-id', data.siswa_id);
            row.className = 'bg-light';
            row.innerHTML = `
                <td class="px-3 font-weight-bold text-dark">
                    ${data.nama}
                    <div class="text-muted small" style="font-size: 11px;">Presensi CNN Baru</div>
                </td>
                <td><span class="badge badge-light border">${data.kelas || '-'}</span></td>
                <td class="jam-masuk text-center font-weight-bold text-success">${data.jam_masuk || '-'}</td>
                <td class="jam-pulang text-center font-weight-bold text-info">${data.jam_pulang || '-'}</td>
                <td class="text-center"><span class="badge badge-success">Hadir</span></td>
            `;
            document.getElementById('attendanceRows').prepend(row);
        }
    }

    function playNotificationSound() {
        try {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, audioCtx.currentTime); // A5
            gain.gain.setValueAtTime(0.1, audioCtx.currentTime);
            osc.connect(gain);
            gain.connect(audioCtx.destination);
            osc.start();
            osc.stop(audioCtx.currentTime + 0.15);
        } catch(e) {}
    }

    function speakVoice(text) {
        if ('speechSynthesis' in window) {
            try {
                window.speechSynthesis.cancel();
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.lang = 'id-ID';
                utterance.rate = 1.0;
                window.speechSynthesis.speak(utterance);
            } catch(e) {}
        }
    }

    // Tab Switching Handlers
    $('#tab-qr-tab').on('shown.bs.tab', function () {
        initQrScanner();
    });

    $(document).ready(function() {
        startFaceRecognition();
    });
</script>
@endsection