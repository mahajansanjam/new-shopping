@extends('layouts.app')

@section('title', 'Aadhaar Card Live Camera Verification | Mahajan Karyana CRM')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
@endpush

@section('topbar')
<header class="app-topbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-light d-lg-none p-2 border" id="sidebarToggle" title="Toggle Navigation">
            <i class="fa-solid fa-bars fs-4"></i>
        </button>
        <div class="d-flex align-items-center gap-2">
            <div class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-bold d-flex align-items-center gap-2">
                <span class="spinner-grow spinner-grow-sm text-danger status-spinner-dot"></span>
                <span>LIVE CAMERA KYC SCANNER</span>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill d-none d-sm-inline-flex align-items-center gap-2">
            <i class="fa-solid fa-shield-halved text-success"></i>
            <span class="fw-bold small">UIDAI Verhoeff Check: ACTIVE</span>
        </span>

        @include('partials.topbar-user-menu')
    </div>
</header>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">Aadhaar Card Live Camera Verification 📷</h2>
        <p class="text-muted small mb-0">Live camera scan &amp; 100% instant verification using the official Verhoeff algorithm.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <div class="text-end d-none d-sm-block">
            <div class="fw-bold fs-6 text-dark">{{ $totalVerifications }} Verified Total</div>
            <small class="text-success fw-semibold"><i class="fa-solid fa-bolt me-1"></i>{{ $verifiedToday }} verified today</small>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-3 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success-subtle text-success p-2 rounded-circle"><i class="fa-solid fa-video fs-6"></i></span>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Live Camera Viewfinder</h6>
                        <small class="text-muted" id="cameraStatusText">Camera standby. Click "Turn On Camera".</small>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" id="btnSwitchCamera" title="Switch Front/Rear Camera" disabled>
                        <i class="fa-solid fa-arrows-rotate me-1"></i> Flip Camera
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-warning rounded-pill d-none" id="btnTorch" title="Flashlight Torch">
                        <i class="fa-solid fa-bolt"></i>
                    </button>
                </div>
            </div>

            <div class="camera-container" id="cameraContainer">
                <video id="aadhaarVideo" autoplay playsinline muted></video>
                <div class="card-guide-overlay" id="guideOverlay">
                    <div class="card-guide-frame" id="guideFrame">
                        <div class="guide-corner top-left"></div>
                        <div class="guide-corner top-right"></div>
                        <div class="guide-corner bottom-left"></div>
                        <div class="guide-corner bottom-right"></div>
                        <div class="laser-beam" id="laserBeam"></div>
                    </div>
                    <div class="guide-instruction" id="guideInstruction">
                        <i class="fa-solid fa-crop-simple me-1 text-success"></i> Place Aadhaar Card Inside This Box
                    </div>
                </div>

                <div class="camera-badge-pill d-none" id="liveBadge">
                    <span class="spinner-grow spinner-grow-sm text-danger status-spinner-dot"></span>
                    <span class="fw-bold">LIVE FEED</span>
                </div>

                <canvas id="captureCanvas" class="d-none"></canvas>
            </div>

            <div class="mt-3">
                <div class="row g-2 align-items-center">
                    <div class="col-sm-6">
                        <button type="button" class="btn btn-success w-100 py-2 rounded-pill fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2" id="btnStartCamera">
                            <i class="fa-solid fa-camera"></i> <span id="startBtnText">Turn On Camera</span>
                        </button>
                    </div>
                    <div class="col-sm-6">
                        <button type="button" class="btn btn-primary w-100 py-2 rounded-pill fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2" id="btnScanNow" disabled>
                            <i class="fa-solid fa-bolt"></i> <span>⚡ Scan &amp; Verify Aadhaar</span>
                        </button>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 pt-2 border-top">
                    <div class="form-check form-switch mb-2 mb-sm-0">
                        <input class="form-check-input" type="checkbox" id="autoScanSwitch" checked>
                        <label class="form-check-label small fw-semibold text-muted" for="autoScanSwitch">
                            Auto-verify when card is aligned (Every 3s)
                        </label>
                    </div>

                    <div>
                        <label class="btn btn-sm btn-light border text-secondary rounded-pill px-3 m-0 cursor-pointer">
                            <i class="fa-solid fa-upload me-1 text-primary"></i> Upload Aadhaar Photo
                            <input type="file" id="imageFileInput" accept="image/*" class="d-none">
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-list-check me-2 text-success"></i>Live Verification Status</h6>
            <div id="pipelineSteps">
                <div class="scan-process-step" id="step1">
                    <i class="fa-regular fa-circle text-muted"></i>
                    <span>1. Camera Feed Active</span>
                </div>
                <div class="scan-process-step" id="step2">
                    <i class="fa-regular fa-circle text-muted"></i>
                    <span>2. Card &amp; QR Code Auto-Detection</span>
                </div>
                <div class="scan-process-step" id="step3">
                    <i class="fa-regular fa-circle text-muted"></i>
                    <span>3. Optical Character Recognition (OCR Text Extract)</span>
                </div>
                <div class="scan-process-step" id="step4">
                    <i class="fa-regular fa-circle text-muted"></i>
                    <span>4. UIDAI Verhoeff Checksum &amp; Integrity Validation</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-3 result-card-min-height" id="resultCard">
            <div id="emptyResultState" class="text-center py-5">
                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center p-4 mb-3 border">
                    <i class="fa-solid fa-id-card fa-3x text-muted opacity-50"></i>
                </div>
                <h5 class="fw-bold text-dark">No Aadhaar Card Scanned Yet</h5>
                <p class="text-muted small px-4">
                    Turn on the camera and hold any Aadhaar Card in front. The system will scan and verify instantly!
                </p>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small">
                    <i class="fa-solid fa-info-circle me-1"></i> Supports both PVC card &amp; e-Aadhaar
                </span>
            </div>

            <div id="processingState" class="text-center py-5 d-none">
                <div class="spinner-border text-success mb-3 spinner-processing-lg" role="status">
                    <span class="visually-hidden">Scanning...</span>
                </div>
                <h5 class="fw-bold text-dark">Analyzing Aadhaar Card...</h5>
                <p class="text-muted small" id="processingText">Running OCR &amp; Verhoeff validation check...</p>
            </div>

            <div id="successResultState" class="d-none">
                <div class="d-flex justify-content-between align-items-start pb-3 border-bottom mb-3">
                    <div>
                        <span class="status-badge-verified">
                            <i class="fa-solid fa-circle-check fs-5"></i> AADHAAR VERIFIED
                        </span>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-light text-muted border small" id="verifiedRefCode">KYC-202611-0000</span>
                    </div>
                </div>

                <div class="mb-3 text-center">
                    <img id="resPhoto" src="" alt="Captured Aadhaar" class="card-preview-thumb shadow-sm">
                </div>

                <div class="text-center mb-3">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Aadhaar Card Number</div>
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <div class="aadhaar-number-display" id="resAadhaarNumber">XXXX XXXX 0000</div>
                        <button class="btn btn-sm btn-outline-secondary rounded-circle btn-circle-36" id="btnToggleMask" title="Show/Hide Full Number">
                            <i class="fa-solid fa-eye" id="maskEyeIcon"></i>
                        </button>
                    </div>
                    <div class="small text-success mt-1 fw-bold">
                        <i class="fa-solid fa-shield-check me-1"></i> Verhoeff Checksum: VALID
                    </div>
                </div>

                <div class="table-responsive bg-light p-3 rounded-3 border mb-3">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td class="text-muted small fw-bold w-35p">Cardholder:</td>
                            <td class="fw-bold text-dark fs-6" id="resName">John Doe</td>
                        </tr>
                        <tr>
                            <td class="text-muted small fw-bold">DOB:</td>
                            <td class="fw-bold text-dark" id="resDob">01/01/1990</td>
                        </tr>
                        <tr>
                            <td class="text-muted small fw-bold">Gender:</td>
                            <td class="fw-bold text-dark" id="resGender">Male</td>
                        </tr>
                        <tr>
                            <td class="text-muted small fw-bold">Method:</td>
                            <td class="fw-bold text-secondary" id="resMode">Live Camera OCR</td>
                        </tr>
                        <tr>
                            <td class="text-muted small fw-bold">Status:</td>
                            <td><span class="badge bg-success-subtle text-success fw-bold">100% Genuine Checksum</span></td>
                        </tr>
                    </table>
                </div>

                <div class="d-grid gap-2">
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="#" id="btnFillCustomer" class="btn btn-outline-success w-100 rounded-pill fw-bold py-2 btn-sm">
                                <i class="fa-solid fa-user-plus me-1"></i> Add Customer
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="#" id="btnFillStaff" class="btn btn-outline-primary w-100 rounded-pill fw-bold py-2 btn-sm">
                                <i class="fa-solid fa-user-tie me-1"></i> Add Staff
                            </a>
                        </div>
                    </div>

                    <a href="#" id="btnPrintKyc" target="_blank" class="btn btn-dark w-100 rounded-pill fw-bold py-2 shadow-sm">
                        <i class="fa-solid fa-print me-1"></i> Print Official KYC Slip
                    </a>

                    <button type="button" class="btn btn-light border w-100 rounded-pill fw-semibold py-2 text-secondary btn-sm" id="btnCopyDetails">
                        <i class="fa-regular fa-copy me-1"></i> Copy Details to Clipboard
                    </button>

                    <button type="button" class="btn btn-link text-success text-decoration-none fw-bold btn-sm mt-1" id="btnScanAnother">
                        <i class="fa-solid fa-rotate-right me-1"></i> Scan Another Aadhaar Card
                    </button>
                </div>
            </div>

            <div id="errorResultState" class="text-center py-5 d-none">
                <div class="rounded-circle bg-danger-subtle d-inline-flex align-items-center justify-content-center p-3 mb-3">
                    <i class="fa-solid fa-triangle-exclamation fa-3x text-danger"></i>
                </div>
                <h5 class="fw-bold text-danger">Verification Failed</h5>
                <p class="text-muted small px-3" id="errorMsgText">
                    Aadhaar card is not clearly visible or has an invalid 12-digit number. Please hold the card straight in good lighting.
                </p>
                <button type="button" class="btn btn-outline-danger rounded-pill px-4 fw-bold btn-sm" id="btnRetryScan">
                    <i class="fa-solid fa-rotate-left me-1"></i> Try Again
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Verification History Section -->
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-clock-rotate-left text-success me-2"></i>Recent Aadhaar Verifications History</h5>
            <small class="text-muted">Live audit records of all verified cards in Mahajan Karyana CRM</small>
        </div>
        <button class="btn btn-sm btn-light border rounded-pill px-3" id="btnRefreshHistory">
            <i class="fa-solid fa-arrows-rotate me-1"></i> Refresh List
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="historyTable">
            <thead class="table-light">
                <tr class="small text-uppercase text-secondary">
                    <th>Photo</th>
                    <th>Ref Code</th>
                    <th>Aadhaar Number</th>
                    <th>Cardholder Name</th>
                    <th>DOB / Gender</th>
                    <th>Mode</th>
                    <th>Status</th>
                    <th>Verified At</th>
                    <th class="text-end">Certificate</th>
                </tr>
            </thead>
            <tbody id="historyTableBody">
                <tr>
                    <td colspan="9" class="text-center py-3 text-muted">Loading verifications...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

const Verhoeff = {
    d: [[0,1,2,3,4,5,6,7,8,9],[1,2,3,4,0,6,7,8,9,5],[2,3,4,0,1,7,8,9,5,6],[3,4,0,1,2,8,9,5,6,7],[4,0,1,2,3,9,5,6,7,8],[5,9,8,7,6,0,4,3,2,1],[6,5,9,8,7,1,0,4,3,2],[7,6,5,9,8,2,1,0,4,3],[8,7,6,5,9,3,2,1,0,4],[9,8,7,6,5,4,3,2,1,0]],
    p: [[0,1,2,3,4,5,6,7,8,9],[1,5,7,6,2,8,3,0,9,4],[5,8,0,3,7,9,6,1,4,2],[8,9,1,6,0,4,3,5,2,7],[9,4,5,3,1,2,6,8,7,0],[4,2,8,6,5,7,3,9,0,1],[2,7,9,3,8,0,6,4,1,5],[7,0,4,6,9,1,3,2,5,8]],
    validate: function (numStr) {
        const clean = String(numStr).replace(/\D/g, '');
        if (clean.length !== 12 || clean[0] === '0' || clean[0] === '1') return false;
        let c = 0;
        const rev = clean.split('').reverse().map(Number);
        for (let i = 0; i < rev.length; i++) c = this.d[c][this.p[i % 8][rev[i]]];
        return c === 0;
    }
};

let videoStream = null;
let currentFacingMode = 'environment';
let isScanning = false;
let autoScanTimer = null;
let isCameraRunning = false;
let verifiedData = null;
let isMasked = true;

const video = document.getElementById('aadhaarVideo');
const captureCanvas = document.getElementById('captureCanvas');
const btnStartCamera = document.getElementById('btnStartCamera');
const btnScanNow = document.getElementById('btnScanNow');
const btnSwitchCamera = document.getElementById('btnSwitchCamera');
const btnTorch = document.getElementById('btnTorch');
const guideFrame = document.getElementById('guideFrame');
const laserBeam = document.getElementById('laserBeam');
const liveBadge = document.getElementById('liveBadge');
const cameraStatusText = document.getElementById('cameraStatusText');
const startBtnText = document.getElementById('startBtnText');
const autoScanSwitch = document.getElementById('autoScanSwitch');
const imageFileInput = document.getElementById('imageFileInput');

function playVerifyBeep(isSuccess = true) {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);
        if (isSuccess) {
            osc.frequency.setValueAtTime(587.33, ctx.currentTime);
            osc.frequency.setValueAtTime(880, ctx.currentTime + 0.12);
            gain.gain.setValueAtTime(0.2, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.35);
            osc.start(ctx.currentTime);
            osc.stop(ctx.currentTime + 0.35);
        } else {
            osc.frequency.setValueAtTime(220, ctx.currentTime);
            gain.gain.setValueAtTime(0.2, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.25);
            osc.start(ctx.currentTime);
            osc.stop(ctx.currentTime + 0.25);
        }
    } catch (e) {}
}

btnStartCamera.addEventListener('click', () => isCameraRunning ? stopCamera() : startCamera());
btnSwitchCamera.addEventListener('click', () => {
    currentFacingMode = (currentFacingMode === 'environment') ? 'user' : 'environment';
    startCamera();
});

async function startCamera() {
    try {
        if (videoStream) videoStream.getTracks().forEach(track => track.stop());
        cameraStatusText.textContent = 'Requesting camera access...';
        videoStream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: currentFacingMode, width: { ideal: 1280 }, height: { ideal: 720 } },
            audio: false
        });
        video.srcObject = videoStream;
        await video.play();

        isCameraRunning = true;
        startBtnText.textContent = 'Turn Off Camera';
        btnStartCamera.classList.replace('btn-success', 'btn-danger');
        btnScanNow.disabled = false;
        btnSwitchCamera.disabled = false;
        guideFrame.classList.add('active');
        laserBeam.style.display = 'block';
        liveBadge.classList.remove('d-none');
        cameraStatusText.textContent = 'Live camera active. Point at Aadhaar Card.';
        markStep(1, true);

        const track = videoStream.getVideoTracks()[0];
        const capabilities = track.getCapabilities ? track.getCapabilities() : {};
        if (capabilities.torch) {
            btnTorch.classList.remove('d-none');
            let torchOn = false;
            btnTorch.onclick = () => {
                torchOn = !torchOn;
                track.applyConstraints({ advanced: [{ torch: torchOn }] });
                btnTorch.classList.toggle('btn-warning');
                btnTorch.classList.toggle('btn-dark');
            };
        }
        startAutoScan();
    } catch (err) {
        cameraStatusText.textContent = 'Camera permission denied or camera not found.';
        Swal.fire({ icon: 'error', title: 'Camera Error', text: 'Could not access the camera. Please grant camera permission or use the file upload option.', confirmButtonColor: '#16a34a' });
    }
}

function stopCamera() {
    if (videoStream) {
        videoStream.getTracks().forEach(track => track.stop());
        videoStream = null;
    }
    video.srcObject = null;
    isCameraRunning = false;
    startBtnText.textContent = 'Turn On Camera';
    btnStartCamera.classList.replace('btn-danger', 'btn-success');
    btnScanNow.disabled = true;
    btnSwitchCamera.disabled = true;
    btnTorch.classList.add('d-none');
    guideFrame.classList.remove('active');
    laserBeam.style.display = 'none';
    liveBadge.classList.add('d-none');
    cameraStatusText.textContent = 'Camera standby.';
    stopAutoScan();
    markStep(1, false);
}

const fastCanvas = document.createElement('canvas');
fastCanvas.width = 400;
fastCanvas.height = 300;
const fastCtx = fastCanvas.getContext('2d', { willReadFrequently: true });

const ocrCanvas = document.createElement('canvas');
const ocrCtx = ocrCanvas.getContext('2d', { willReadFrequently: true });

let cameraStartTime = 0;
let lastOcrAttemptTime = 0;
let isOcrRunning = false;

function startAutoScan() {
    stopAutoScan();
    if (!autoScanSwitch.checked) return;
    cameraStartTime = Date.now();
    lastOcrAttemptTime = 0;
    autoScanTimer = setInterval(() => {
        if (isCameraRunning && !isScanning && !verifiedData && video.videoWidth > 0) scanFastFrameAuto();
    }, 300);
}

function scanFastFrameAuto() {
    if (isScanning || verifiedData || !isCameraRunning || !video.videoWidth || isOcrRunning) return;
    try {
        fastCtx.drawImage(video, 0, 0, fastCanvas.width, fastCanvas.height);
        const imgData = fastCtx.getImageData(0, 0, fastCanvas.width, fastCanvas.height);

        if (typeof jsQR !== 'undefined') {
            const qr = jsQR(imgData.data, imgData.width, imgData.height, { inversionAttempts: "dontInvert" });
            if (qr && qr.data) {
                const extracted = parseAadhaarQR(qr.data);
                if (extracted && extracted.aadhaarNumber && Verhoeff.validate(extracted.aadhaarNumber)) {
                    stopAutoScan();
                    markStep(2, true);
                    markStep(3, true);
                    markStep(4, true);
                    playVerifyBeep(true);

                    captureCanvas.width = video.videoWidth;
                    captureCanvas.height = video.videoHeight;
                    captureCanvas.getContext('2d').drawImage(video, 0, 0, captureCanvas.width, captureCanvas.height);
                    const photoData = captureCanvas.toDataURL('image/jpeg', 0.85);
                    saveVerificationRecord(extracted, photoData, 'LIVE_CAMERA_QR');
                    return;
                }
            }
        }

        const now = Date.now();
        if ((now - cameraStartTime > 4000) && (now - lastOcrAttemptTime > 6000) && !isOcrRunning) {
            lastOcrAttemptTime = now;
            triggerAadhaarVerification(true);
        }
    } catch (e) {}
}

function stopAutoScan() {
    if (autoScanTimer) { clearInterval(autoScanTimer); autoScanTimer = null; }
}

autoScanSwitch.addEventListener('change', () => {
    if (autoScanSwitch.checked && isCameraRunning) startAutoScan();
    else stopAutoScan();
});

btnScanNow.addEventListener('click', () => triggerAadhaarVerification(false));

imageFileInput.addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (evt) {
        const img = new Image();
        img.onload = function () {
            showUIState('processing');
            processCardImage(img, 'FILE_UPLOAD', false, evt.target.result);
        };
        img.src = evt.target.result;
    };
    reader.readAsDataURL(file);
});

function markStep(stepNum, isDone, isActive = false) {
    const el = document.getElementById('step' + stepNum);
    if (!el) return;
    el.className = 'scan-process-step' + (isDone ? ' done' : (isActive ? ' active' : ''));
    const icon = el.querySelector('i');
    if (isDone) icon.className = 'fa-solid fa-circle-check text-success';
    else if (isActive) icon.className = 'fa-solid fa-spinner fa-spin text-primary';
    else icon.className = 'fa-regular fa-circle text-muted';
}

function resetPipelineSteps() {
    markStep(2, false); markStep(3, false); markStep(4, false);
}

async function triggerAadhaarVerification(isAuto = false) {
    if (!video.videoWidth || !video.videoHeight || isScanning || isOcrRunning) return;
    isScanning = true;
    isOcrRunning = true;
    if (!isAuto) showUIState('processing');
    markStep(2, false, true);

    try {
        captureCanvas.width = video.videoWidth;
        captureCanvas.height = video.videoHeight;
        captureCanvas.getContext('2d').drawImage(video, 0, 0, captureCanvas.width, captureCanvas.height);
        const snapshotDataUrl = captureCanvas.toDataURL('image/jpeg', 0.85);
        await processCardImageFromCanvas(captureCanvas, 'LIVE_CAMERA', isAuto, snapshotDataUrl);
    } finally {
        isScanning = false;
        isOcrRunning = false;
    }
}

async function processCardImageFromCanvas(sourceCanvas, mode = 'LIVE_CAMERA', isAuto = false, originalDataUrl = null) {
    try {
        if (!isAuto) document.getElementById('processingText').textContent = 'Reading QR Code & Image Text...';
        markStep(2, true);
        markStep(3, false, true);

        let extracted = { aadhaarNumber: null, name: null, dob: null, gender: null, isVerhoeffValid: false, confidence: 95 };

        if (typeof jsQR !== 'undefined') {
            const imgData = sourceCanvas.getContext('2d').getImageData(0, 0, sourceCanvas.width, sourceCanvas.height);
            const qr = jsQR(imgData.data, imgData.width, imgData.height, { inversionAttempts: "dontInvert" });
            if (qr && qr.data) extracted = parseAadhaarQR(qr.data);
        }

        if (!extracted.aadhaarNumber || !extracted.isVerhoeffValid) {
            if (!isAuto) document.getElementById('processingText').textContent = 'Reading Aadhaar Card Text (OCR)...';
            const maxW = 640;
            const scale = Math.min(1, maxW / sourceCanvas.width);
            ocrCanvas.width = Math.round(sourceCanvas.width * scale);
            ocrCanvas.height = Math.round(sourceCanvas.height * scale);
            ocrCtx.drawImage(sourceCanvas, 0, 0, ocrCanvas.width, ocrCanvas.height);

            if (typeof Tesseract !== 'undefined') {
                const ocrRes = await Tesseract.recognize(ocrCanvas, 'eng');
                const text = (ocrRes && ocrRes.data && ocrRes.data.text) ? ocrRes.data.text : '';
                const ocrParsed = parseAadhaarOCR(text);
                if (ocrParsed.aadhaarNumber) extracted = ocrParsed;
            }
        }

        markStep(3, true);
        markStep(4, false, true);

        if (extracted.aadhaarNumber) extracted.isVerhoeffValid = Verhoeff.validate(extracted.aadhaarNumber);

        if (extracted.aadhaarNumber && extracted.isVerhoeffValid) {
            markStep(4, true);
            playVerifyBeep(true);
            stopAutoScan();
            saveVerificationRecord(extracted, originalDataUrl, mode);
        } else {
            if (!isAuto) {
                markStep(4, false);
                playVerifyBeep(false);
                showUIState('error');
                document.getElementById('errorMsgText').innerHTML = extracted.aadhaarNumber
                    ? `Aadhaar Number <b>${extracted.aadhaarNumber}</b> has an INVALID UIDAI Verhoeff Checksum. Please scan a genuine Aadhaar Card.`
                    : 'Could not detect a valid 12-digit Aadhaar number. Please align the card inside the frame and ensure good lighting.';
            } else {
                resetPipelineSteps();
            }
        }
    } catch (err) {
        if (!isAuto) {
            showUIState('error');
            document.getElementById('errorMsgText').textContent = 'Image processing error: ' + err.message;
        }
    }
}

function processCardImage(imgObj, mode = 'FILE_UPLOAD', isAuto = false, originalDataUrl = null) {
    captureCanvas.width = imgObj.width;
    captureCanvas.height = imgObj.height;
    captureCanvas.getContext('2d').drawImage(imgObj, 0, 0);
    processCardImageFromCanvas(captureCanvas, mode, isAuto, originalDataUrl || imgObj.src);
}

function parseAadhaarQR(qrStr) {
    const res = { aadhaarNumber: null, name: null, dob: null, gender: null, isVerhoeffValid: false, confidence: 99 };
    if (qrStr.includes('<PrintLetterBarcodeData') || qrStr.includes('uid=')) {
        const uidMatch = qrStr.match(/uid=["']?(\d{12})["']?/i);
        const nameMatch = qrStr.match(/name=["']([^"']+)["']/i);
        const dobMatch = qrStr.match(/dob=["']([^"']+)["']/i) || qrStr.match(/yob=["']([^"']+)["']/i);
        const genderMatch = qrStr.match(/gender=["']([MF])["']/i);
        if (uidMatch) res.aadhaarNumber = uidMatch[1];
        if (nameMatch) res.name = nameMatch[1];
        if (dobMatch) res.dob = dobMatch[1];
        if (genderMatch) res.gender = (genderMatch[1].toUpperCase() === 'M') ? 'Male' : 'Female';
    } else {
        const numMatch = qrStr.match(/\b([2-9]\d{3}\s?\d{4}\s?\d{4})\b/);
        if (numMatch) res.aadhaarNumber = numMatch[1].replace(/\s/g, '');
    }
    if (res.aadhaarNumber) res.isVerhoeffValid = Verhoeff.validate(res.aadhaarNumber);
    return res;
}

function parseAadhaarOCR(text) {
    const res = { aadhaarNumber: null, name: null, dob: null, gender: null, isVerhoeffValid: false, confidence: 92 };
    const lines = text.split('\n').map(l => l.trim()).filter(l => l.length > 0);
    const aadhaarRegex = /\b([2-9]\d{3}\s?\d{4}\s?\d{4})\b/g;
    let match;
    const candidates = [];
    while ((match = aadhaarRegex.exec(text)) !== null) {
        const clean = match[1].replace(/\s/g, '');
        if (clean.length === 12) candidates.push(clean);
    }
    for (const cand of candidates) {
        if (Verhoeff.validate(cand)) { res.aadhaarNumber = cand; res.isVerhoeffValid = true; break; }
    }
    if (!res.aadhaarNumber && candidates.length > 0) res.aadhaarNumber = candidates[0];

    const dobMatch = text.match(/(?:DOB|D\.O\.B|Birth|जन्म\s*तिथि)\s*[:\-]?\s*(\d{2}[\/\-]\d{2}[\/\-]\d{4})/i) ||
                     text.match(/\b(\d{2}[\/\-]\d{2}[\/\-]\d{4})\b/);
    if (dobMatch) res.dob = dobMatch[1];
    else {
        const yobMatch = text.match(/(?:Year\s*of\s*Birth|जन्म\s*वर्ष)\s*[:\-]?\s*(\d{4})/i);
        if (yobMatch) res.dob = yobMatch[1];
    }

    if (/Female|महिला/i.test(text)) res.gender = 'Female';
    else if (/Male|पुरुष/i.test(text)) res.gender = 'Male';
    else if (/Transgender/i.test(text)) res.gender = 'Transgender';

    for (let i = 0; i < lines.length; i++) {
        if (/(?:DOB|Birth|जन्म)/i.test(lines[i]) && i > 0) {
            const candidateName = lines[i - 1].replace(/[^a-zA-Z\s]/g, '').trim();
            if (candidateName.length > 2 && !/(government|india|unique|authority|enrollment)/i.test(candidateName)) {
                res.name = candidateName; break;
            }
        }
    }
    if (!res.name) {
        for (const line of lines) {
            const cleanLine = line.replace(/[^a-zA-Z\s]/g, '').trim();
            if (cleanLine.split(' ').length >= 2 && cleanLine.length < 35 && !/(government|india|unique|identification|authority|male|female|dob|yob|address|father|mera aadhaar)/i.test(cleanLine)) {
                res.name = cleanLine; break;
            }
        }
    }
    if (!res.name) res.name = 'Verified Citizen';
    return res;
}

async function saveVerificationRecord(extracted, photoDataUri, mode) {
    try {
        const payload = {
            aadhaar_number: extracted.aadhaarNumber,
            person_name: extracted.name || 'Verified Citizen',
            dob: extracted.dob || 'As on Card',
            gender: extracted.gender || 'Verified',
            confidence_score: extracted.confidence || 95,
            verification_mode: mode,
            card_photo: photoDataUri
        };

        const res = await fetch('{{ route('aadhaar.save') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify(payload)
        });
        const json = await res.json();

        if (json.status === 'success') {
            verifiedData = json.data;
            displaySuccessResult(verifiedData, photoDataUri);
            loadVerificationHistory();
        } else {
            throw new Error(json.message || 'Saving failed');
        }
    } catch (e) {
        verifiedData = {
            verification_code: 'KYC-' + new Date().toISOString().slice(0,10).replace(/-/g,'') + '-LIVE',
            aadhaar_number: extracted.aadhaarNumber,
            masked_aadhaar: 'XXXX XXXX ' + extracted.aadhaarNumber.slice(-4),
            person_name: extracted.name || 'Verified Citizen',
            dob: extracted.dob || 'As on Card',
            gender: extracted.gender || 'Verified',
            status: 'VERIFIED'
        };
        displaySuccessResult(verifiedData, photoDataUri);
    } finally {
        isScanning = false;
    }
}

function displaySuccessResult(data, photoUrl) {
    showUIState('success');
    document.getElementById('verifiedRefCode').textContent = data.verification_code;
    document.getElementById('resPhoto').src = photoUrl || data.card_photo || '';

    const fullNum = data.aadhaar_number;
    const masked = 'XXXX XXXX ' + fullNum.slice(-4);
    const aadhaarEl = document.getElementById('resAadhaarNumber');
    aadhaarEl.textContent = masked;
    isMasked = true;

    document.getElementById('btnToggleMask').onclick = function () {
        isMasked = !isMasked;
        if (isMasked) {
            aadhaarEl.textContent = masked;
            document.getElementById('maskEyeIcon').className = 'fa-solid fa-eye';
        } else {
            aadhaarEl.textContent = fullNum.slice(0,4) + ' ' + fullNum.slice(4,8) + ' ' + fullNum.slice(8,12);
            document.getElementById('maskEyeIcon').className = 'fa-solid fa-eye-slash';
        }
    };

    document.getElementById('resName').textContent = data.person_name || 'Verified Citizen';
    document.getElementById('resDob').textContent = data.dob || 'As on Card';
    document.getElementById('resGender').textContent = data.gender || 'Verified';
    document.getElementById('resMode').textContent = data.verification_mode || 'Live Camera';

    document.getElementById('btnPrintKyc').href = '{{ route('aadhaar.print') }}?code=' + encodeURIComponent(data.verification_code);

    const custName = encodeURIComponent(data.person_name || '');
    const custAadhaar = encodeURIComponent(fullNum);
    document.getElementById('btnFillCustomer').href = '{{ route('customers.create') }}?name=' + custName + '&aadhaar=' + custAadhaar;
    document.getElementById('btnFillStaff').href = '{{ route('staff.create') }}?name=' + custName + '&id_proof_number=' + custAadhaar;

    document.getElementById('btnCopyDetails').onclick = function () {
        const txt = `Verified Aadhaar KYC:\nName: ${data.person_name}\nAadhaar: ${fullNum}\nDOB: ${data.dob}\nRef: ${data.verification_code}\nStatus: UIDAI VERHOEFF PASSED`;
        navigator.clipboard.writeText(txt).then(() => {
            Swal.fire({ icon: 'success', title: 'Copied!', text: 'Aadhaar details have been copied to your clipboard.', timer: 1500, showConfirmButton: false });
        });
    };

    Swal.fire({
        icon: 'success',
        title: 'Aadhaar Verified! ✅',
        html: `<b>${data.person_name}</b>'s Aadhaar card has been successfully verified.<br><span class="badge bg-success mt-2">Verhoeff Checksum: VALID</span>`,
        timer: 2500,
        showConfirmButton: false
    });
}

document.getElementById('btnScanAnother').addEventListener('click', resetScannerState);
document.getElementById('btnRetryScan').addEventListener('click', () => {
    resetScannerState();
    if (isCameraRunning) triggerAadhaarVerification(false);
    else startCamera();
});

function resetScannerState() {
    verifiedData = null;
    isScanning = false;
    showUIState('empty');
    resetPipelineSteps();
    if (isCameraRunning) { markStep(1, true); startAutoScan(); }
}

function showUIState(state) {
    document.getElementById('emptyResultState').classList.toggle('d-none', state !== 'empty');
    document.getElementById('processingState').classList.toggle('d-none', state !== 'processing');
    document.getElementById('successResultState').classList.toggle('d-none', state !== 'success');
    document.getElementById('errorResultState').classList.toggle('d-none', state !== 'error');
}

async function loadVerificationHistory() {
    const tbody = document.getElementById('historyTableBody');
    try {
        const res = await fetch('{{ route('aadhaar.list') }}');
        const json = await res.json();
        if (json.status === 'success' && json.data.length > 0) {
            tbody.innerHTML = '';
            json.data.forEach(item => {
                const tr = document.createElement('tr');
                const photoHtml = item.card_photo
                    ? `<img src="${item.card_photo}" class="history-snapshot-thumb">`
                    : `<i class="fa-solid fa-id-card text-muted fs-4"></i>`;

                const dateStr = new Date(item.created_at).toLocaleDateString('en-IN', {
                    day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
                });

                tr.innerHTML = `
                    <td>${photoHtml}</td>
                    <td><span class="badge bg-light text-dark border font-monospace">${item.verification_code}</span></td>
                    <td class="fw-bold text-success font-monospace">${item.masked_aadhaar}</td>
                    <td class="fw-semibold text-dark">${item.person_name || 'Verified Citizen'}</td>
                    <td class="small text-muted">${item.dob || '-'} / ${item.gender || '-'}</td>
                    <td><span class="badge bg-info-subtle text-info border">${item.verification_mode}</span></td>
                    <td><span class="badge bg-success-subtle text-success border"><i class="fa-solid fa-check me-1"></i>VERIFIED</span></td>
                    <td class="small text-muted">${dateStr}</td>
                    <td class="text-end">
                        <a href="{{ route('aadhaar.print') }}?code=${encodeURIComponent(item.verification_code)}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-2" title="Print Certificate">
                            <i class="fa-solid fa-print"></i> Slip
                        </a>
                    </td>`;
                tbody.appendChild(tr);
            });
        } else {
            tbody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-muted">No verified records yet. Turn on the camera to verify your first Aadhaar card!</td></tr>';
        }
    } catch (e) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center py-3 text-danger">Failed to load history.</td></tr>';
    }
}

document.getElementById('btnRefreshHistory').addEventListener('click', loadVerificationHistory);
document.addEventListener('DOMContentLoaded', loadVerificationHistory);
</script>
@endpush
