@extends('layouts.auth')

@section('title', 'Sign In | Mahajan Karyana Store - Grocery & Retail CRM')

@section('content')
<div class="auth-split-wrapper">
    <div class="auth-banner-side">
        <div class="banner-content-top">
            <div class="brand-logo-container">
                <div class="brand-icon-box brand-icon-gradient">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </div>
                <div class="brand-name-group text-white">
                    <h4 class="text-white">Mahajan Karyana Store</h4>
                    <span class="text-warning">Smart Grocery &amp; Khata CRM</span>
                </div>
            </div>
        </div>

        <div class="banner-content-middle">
            <h1 class="banner-heading">
                Transform Your Karyana Store with <span>Smart Management</span>
            </h1>
            <p class="banner-subtext">
                All-in-one Karyana &amp; grocery store CRM to manage customer khata, daily counter sales (Gullak), ration inventory, and instant home deliveries.
            </p>

            <div class="banner-badges-grid">
                <div class="banner-badge-card">
                    <div class="banner-badge-icon banner-icon-gradient">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                    <div>
                        <p class="banner-badge-title">Instant Mobile OTP Login</p>
                        <p class="banner-badge-desc">Fast and secure 1-click OTP verification to mobile</p>
                    </div>
                </div>

                <div class="banner-badge-card">
                    <div class="banner-badge-icon banner-icon-gradient">
                        <i class="fa-solid fa-book-bookmark"></i>
                    </div>
                    <div>
                        <p class="banner-badge-title">Customer Ledger &amp; Credit Book</p>
                        <p class="banner-badge-desc">Track customer credit &amp; monthly family ration</p>
                    </div>
                </div>

                <div class="banner-badge-card">
                    <div class="banner-badge-icon banner-icon-gradient">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div>
                        <p class="banner-badge-title">Ration Stock Warnings</p>
                        <p class="banner-badge-desc">Auto alerts on Atta, Ghee, Cooking Oils &amp; Sugar</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="banner-content-bottom">
            <div class="d-flex align-items-center gap-2">
                <div class="review-stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <span class="small text-white-50"><strong>4.9 / 5.0</strong> trusted by 1,200+ local grocery stores</span>
            </div>
            <span class="small text-white-50">v2.5 Pro (Laravel)</span>
        </div>
    </div>

    <div class="auth-form-side">
        <div class="form-inner-box">
            <div class="d-lg-none mb-4">
                <div class="brand-logo-container">
                    <div class="brand-icon-box brand-icon-gradient">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                    </div>
                    <div class="brand-name-group">
                        <h4 class="text-dark">Mahajan Karyana Store</h4>
                        <span class="text-success fw-bold">Grocery &amp; Khata Portal</span>
                    </div>
                </div>
            </div>

            <h2 class="form-header-title">Welcome Back 👋</h2>
            <p class="form-header-sub">Sign in to your Mahajan Karyana Store dashboard.</p>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center py-2 px-3 mb-3 border-0 rounded-3 shadow-sm" role="alert">
                    <i class="fa-solid fa-triangle-exclamation fs-5 me-2 text-danger"></i>
                    <div class="small flex-grow-1">{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @include('partials.social-auth-buttons', [
                'origin' => 'login',
                'dividerText' => 'or sign in with mobile & password',
            ])

            <div class="nav-tabs-login">
                <button type="button" class="nav-link-login active" id="tabOtpBtn" onclick="switchLoginMode('otp')">
                    <i class="fa-solid fa-mobile-screen-button me-1"></i> Mobile OTP Login
                </button>
                <button type="button" class="nav-link-login" id="tabPassBtn" onclick="switchLoginMode('pass')">
                    <i class="fa-solid fa-key me-1"></i> Password Login
                </button>
            </div>

            <!-- MODE 1: MOBILE OTP SIGN-IN -->
            <div id="otpLoginSection">
                <div id="otpStepSend">
                    <form id="otpRequestForm">
                        <div class="mb-3">
                            <label for="otpPhone" class="form-label-custom">Registered Mobile Number / Email</label>
                            <div class="input-box-wrapper">
                                <span class="input-icon-left"><i class="fa-solid fa-phone"></i></span>
                                <input type="text" class="form-control" id="otpPhone" name="phone"
                                       placeholder="e.g. 9876543210 or admin@shoping.com" required
                                       value="{{ request()->cookie('user_login', '+91 98765 43210') }}">
                            </div>
                            <small class="text-muted form-field-hint">A 6-digit OTP will be dispatched to this number.</small>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label-custom mb-0">Security Captcha</label>
                                <span class="text-muted form-field-hint">Click code to refresh</span>
                            </div>
                            <div class="captcha-box-card mb-2">
                                <div class="captcha-img-holder" title="Click to refresh image" onclick="refreshCaptchaOtp()">
                                    <img src="{{ route('captcha') }}" alt="Captcha Code" id="captchaOtpImg">
                                </div>
                                <button type="button" class="btn-captcha-reload" onclick="refreshCaptchaOtp()" title="Refresh Captcha">
                                    <i class="fa-solid fa-rotate-right fs-5"></i>
                                </button>
                            </div>
                            <div class="input-box-wrapper">
                                <span class="input-icon-left"><i class="fa-solid fa-shield-halved"></i></span>
                                <input type="text" class="form-control" id="otpCaptcha" name="captcha"
                                       placeholder="Type the 5 characters above" required autocomplete="off" maxlength="6">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-submit-main btn-gradient-submit" id="btnSendOtp">
                            <span id="btnSendOtpText"><i class="fa-solid fa-paper-plane me-1"></i> Send OTP to Mobile</span>
                            <span id="btnSendOtpSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>
                    </form>
                </div>

                <div id="otpStepVerify" class="d-none">
                    <div class="p-3 bg-success-subtle border border-success-subtle rounded-3 mb-3 text-center shadow-sm">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge bg-success text-white px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i> OTP Sent!</span>
                            <small class="text-muted">Sent to: <strong id="sentPhoneText" class="text-dark">+91 XXXXX X1234</strong></small>
                        </div>
                        <div class="py-1">
                            <small class="text-muted d-block mb-1 form-section-subtitle">Your 6-Digit OTP Code (Auto-Filled Below):</small>
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <span class="fs-1 fw-bolder font-monospace text-success otp-code-display" id="inlineOtpValue">------</span>
                                <button type="button" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm py-1 fw-bold" id="btnCopyInlineOtp">
                                    <i class="fa-regular fa-copy me-1"></i> Copy
                                </button>
                            </div>
                        </div>
                        <small class="text-success fw-bold d-block mt-1 form-field-hint">
                            <i class="fa-solid fa-arrow-down me-1"></i> OTP code has been auto-filled into the field below!
                        </small>
                    </div>

                    <form id="otpVerifyForm">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="otpCodeInput" class="form-label-custom mb-0">6-Digit OTP Code</label>
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-2 py-0 fw-semibold btn-launch-aadhaar-pill" id="btnManualPasteOtp" title="Paste OTP from clipboard">
                                    <i class="fa-regular fa-paste me-1"></i> Paste Code
                                </button>
                            </div>
                            <div class="input-box-wrapper">
                                <input type="text" class="form-control otp-input-box text-center font-monospace fw-bold fs-4" id="otpCodeInput" name="otp"
                                       placeholder="••••••" maxlength="6" required autocomplete="one-time-code">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3 small">
                            <span class="text-muted" id="timerNotice">Resend OTP in <strong id="countdownSec" class="text-success">60</strong>s</span>
                            <a href="javascript:void(0)" id="btnResendLink" class="text-success fw-bold d-none text-decoration-none" onclick="resendOtpCode()">Resend OTP</a>
                        </div>

                        <button type="submit" class="btn btn-submit-main btn-gradient-submit" id="btnVerifyOtp">
                            <span id="btnVerifyText"><i class="fa-solid fa-circle-check me-1"></i> Verify OTP &amp; Sign In</span>
                            <span id="btnVerifySpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>

                        <div class="text-center mt-3">
                            <a href="javascript:void(0)" onclick="backToPhoneStep()" class="text-secondary small text-decoration-none">
                                <i class="fa-solid fa-arrow-left me-1"></i> Change Mobile Number
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- MODE 2: PASSWORD SIGN-IN -->
            <div id="passLoginSection" class="d-none">
                <form action="{{ route('login.submit') }}" method="POST" id="passwordLoginForm">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label-custom">Email or Mobile Number</label>
                        <div class="input-box-wrapper">
                            <span class="input-icon-left"><i class="fa-solid fa-envelope"></i></span>
                            <input type="text" class="form-control" id="email" name="email"
                                   placeholder="name@mahajankaryana.com or Mobile" required
                                   value="{{ old('email', request()->cookie('user_login', '')) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="password" class="form-label-custom">Password</label>
                            <a href="javascript:void(0)" onclick="alert('Password reset link will be sent to your registered email/phone.')" class="text-decoration-none small text-success fw-semibold">Forgot password?</a>
                        </div>
                        <div class="input-box-wrapper">
                            <span class="input-icon-left"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password"
                                   placeholder="Enter your password" required>
                            <button type="button" class="btn-toggle-eye" id="btnTogglePass" title="Show/Hide Password">
                                <i class="fa-solid fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label-custom mb-0">Security Captcha</label>
                            <span class="text-muted form-field-hint">Click code to refresh</span>
                        </div>
                        <div class="captcha-box-card mb-2">
                            <div class="captcha-img-holder" title="Click to refresh image" onclick="refreshCaptchaPass()">
                                <img src="{{ route('captcha') }}" alt="Captcha Code" id="captchaPassImg">
                            </div>
                            <button type="button" class="btn-captcha-reload" onclick="refreshCaptchaPass()" title="Refresh Captcha">
                                <i class="fa-solid fa-rotate-right fs-5"></i>
                            </button>
                        </div>
                        <div class="input-box-wrapper">
                            <span class="input-icon-left"><i class="fa-solid fa-shield-halved"></i></span>
                            <input type="text" class="form-control" id="captchaPass" name="captcha"
                                   placeholder="Type the 5 characters above" required autocomplete="off" maxlength="6">
                        </div>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember" checked>
                        <label class="form-check-label small text-secondary" for="remember">Keep me signed in for 30 days</label>
                    </div>

                    <button type="submit" class="btn btn-submit-main btn-gradient-submit" id="submitPassBtn">
                        <span id="btnPassText"><i class="fa-solid fa-right-to-bracket me-1"></i> Sign In with Password</span>
                        <span id="btnPassSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                    </button>
                </form>
            </div>

            <div class="text-center mt-4 pt-2">
                <p class="small text-secondary mb-0">
                    New to Mahajan Karyana Store?
                    <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Create an Account</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    @if(request()->has('registered'))
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'You are registered successfully! 🎉',
            html: '<p class="text-secondary mb-1">Welcome to <b>Mahajan Karyana Store</b>!</p><p class="small text-muted">Please enter your Mobile Number below to sign in via OTP.</p>',
            confirmButtonText: '<i class="fa-solid fa-circle-check me-1"></i> Got It, Sign In',
            confirmButtonColor: '#16a34a'
        });
    });
    @endif

    @if(session('error') && !session('oauth_error'))
    document.addEventListener('DOMContentLoaded', function () {
        switchLoginMode('pass');
    });
    @endif

    function switchLoginMode(mode) {
        const tabOtpBtn = document.getElementById('tabOtpBtn');
        const tabPassBtn = document.getElementById('tabPassBtn');
        const otpSection = document.getElementById('otpLoginSection');
        const passSection = document.getElementById('passLoginSection');

        if (mode === 'otp') {
            tabOtpBtn.classList.add('active');
            tabPassBtn.classList.remove('active');
            otpSection.classList.remove('d-none');
            passSection.classList.add('d-none');
        } else {
            tabPassBtn.classList.add('active');
            tabOtpBtn.classList.remove('active');
            passSection.classList.remove('d-none');
            otpSection.classList.add('d-none');
        }
    }

    function refreshCaptchaOtp() {
        document.getElementById('captchaOtpImg').src = '{{ route('captcha') }}?v=' + Date.now();
        const inp = document.getElementById('otpCaptcha');
        inp.value = '';
        inp.focus();
    }

    function refreshCaptchaPass() {
        document.getElementById('captchaPassImg').src = '{{ route('captcha') }}?v=' + Date.now();
        const inp = document.getElementById('captchaPass');
        inp.value = '';
        inp.focus();
    }

    const btnTogglePass = document.getElementById('btnTogglePass');
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    if (btnTogglePass) {
        btnTogglePass.addEventListener('click', function () {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    }

    let countdownInterval = null;

    document.getElementById('otpRequestForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const phone = document.getElementById('otpPhone').value.trim();
        const captcha = document.getElementById('otpCaptcha').value.trim();
        const btn = document.getElementById('btnSendOtp');
        const text = document.getElementById('btnSendOtpText');
        const spinner = document.getElementById('btnSendOtpSpinner');

        if (!phone || !captcha) {
            Swal.fire({ icon: 'warning', title: 'Missing Info', text: 'Please enter both your mobile number and captcha.', confirmButtonColor: '#16a34a' });
            return;
        }

        btn.disabled = true;
        spinner.classList.remove('d-none');
        text.innerText = ' Dispatching OTP...';

        const formData = new FormData();
        formData.append('phone', phone);
        formData.append('captcha', captcha);

        fetch('{{ route('otp.send') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            spinner.classList.add('d-none');
            text.innerHTML = '<i class="fa-solid fa-paper-plane me-1"></i> Send OTP to Mobile';

            if (data.status === 'success') {
                document.getElementById('sentPhoneText').innerText = data.masked_phone;
                document.getElementById('inlineOtpValue').innerText = data.otp_code;
                document.getElementById('otpStepSend').classList.add('d-none');
                document.getElementById('otpStepVerify').classList.remove('d-none');

                window.lastReceivedOtp = String(data.otp_code);
                const otpInput = document.getElementById('otpCodeInput');
                if (otpInput) otpInput.value = data.otp_code;

                startCountdownTimer(60);

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(data.otp_code).catch(() => {});
                }

                function placeCursorInOtp() {
                    const inp = document.getElementById('otpCodeInput');
                    if (inp) {
                        inp.focus();
                        const len = inp.value.length;
                        inp.setSelectionRange(len, len);
                    }
                }
                placeCursorInOtp();
                setTimeout(placeCursorInOtp, 80);
                setTimeout(placeCursorInOtp, 250);

                Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3500, timerProgressBar: true })
                    .fire({ icon: 'success', title: 'OTP: ' + data.otp_code + ' Auto-Filled in Login! ✨' });
            } else if (data.status === 'not_found') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Number Not Registered',
                    html: `${data.message}`,
                    confirmButtonText: 'Register New Account',
                    confirmButtonColor: '#16a34a',
                    showCancelButton: true,
                    cancelButtonText: 'Try Again'
                }).then(result => {
                    if (result.isConfirmed) {
                        window.location.href = '{{ route('register') }}';
                    } else {
                        refreshCaptchaOtp();
                    }
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Request Failed', text: data.message, confirmButtonColor: '#dc2626' });
                refreshCaptchaOtp();
            }
        })
        .catch(() => {
            btn.disabled = false;
            spinner.classList.add('d-none');
            text.innerHTML = '<i class="fa-solid fa-paper-plane me-1"></i> Send OTP to Mobile';
            Swal.fire({ icon: 'error', title: 'Network Error', text: 'Could not connect to OTP service. Please try again.', confirmButtonColor: '#dc2626' });
            refreshCaptchaOtp();
        });
    });

    const btnCopyInline = document.getElementById('btnCopyInlineOtp');
    if (btnCopyInline) {
        btnCopyInline.addEventListener('click', function () {
            const code = window.lastReceivedOtp || document.getElementById('inlineOtpValue').innerText.trim();
            if (code && code !== '------') {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(code).catch(() => {});
                }
                const inp = document.getElementById('otpCodeInput');
                if (inp) { inp.value = code; inp.focus(); }
                Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 1800 })
                    .fire({ icon: 'success', title: 'OTP Copied & Filled! ✅' });
            }
        });
    }

    const btnManualPaste = document.getElementById('btnManualPasteOtp');
    if (btnManualPaste) {
        btnManualPaste.addEventListener('click', async function () {
            let pastedText = '';
            try {
                if (navigator.clipboard && navigator.clipboard.readText) {
                    pastedText = await navigator.clipboard.readText();
                }
            } catch (err) {}

            const cleanOtp = (pastedText ? pastedText.replace(/\D/g, '').slice(0, 6) : '') || window.lastReceivedOtp || '';
            if (cleanOtp) {
                const inp = document.getElementById('otpCodeInput');
                if (inp) { inp.value = cleanOtp; inp.focus(); }
                Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 1800 })
                    .fire({ icon: 'success', title: 'OTP Pasted! ✅' });
            } else {
                Swal.fire({ icon: 'info', title: 'Clipboard Empty', text: 'No 6-digit OTP code found in clipboard. Please copy your code first.', confirmButtonColor: '#16a34a' });
            }
        });
    }

    document.getElementById('otpVerifyForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const otp = document.getElementById('otpCodeInput').value.trim();
        const btn = document.getElementById('btnVerifyOtp');
        const text = document.getElementById('btnVerifyText');
        const spinner = document.getElementById('btnVerifySpinner');

        if (!otp || otp.length < 6) {
            Swal.fire({ icon: 'warning', title: 'Invalid OTP', text: 'Please enter all 6 digits of the OTP code.', confirmButtonColor: '#16a34a' });
            return;
        }

        btn.disabled = true;
        spinner.classList.remove('d-none');
        text.innerText = ' Verifying...';

        const formData = new FormData();
        formData.append('otp', otp);

        fetch('{{ route('otp.verify') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            spinner.classList.add('d-none');
            text.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> Verify OTP &amp; Sign In';

            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'OTP Verified! 🎉',
                    text: 'Welcome back! Redirecting to Mahajan Karyana Store dashboard...',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = data.redirect || '{{ route('dashboard') }}';
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Verification Failed', text: data.message, confirmButtonColor: '#dc2626' });
            }
        })
        .catch(() => {
            btn.disabled = false;
            spinner.classList.add('d-none');
            text.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> Verify OTP &amp; Sign In';
            Swal.fire({ icon: 'error', title: 'Error', text: 'Could not verify OTP. Please try again.', confirmButtonColor: '#dc2626' });
        });
    });

    function startCountdownTimer(seconds) {
        clearInterval(countdownInterval);
        const timerNotice = document.getElementById('timerNotice');
        const countdownSec = document.getElementById('countdownSec');
        const btnResendLink = document.getElementById('btnResendLink');

        timerNotice.classList.remove('d-none');
        btnResendLink.classList.add('d-none');

        let remaining = seconds;
        countdownSec.innerText = remaining;

        countdownInterval = setInterval(() => {
            remaining--;
            countdownSec.innerText = remaining;
            if (remaining <= 0) {
                clearInterval(countdownInterval);
                timerNotice.classList.add('d-none');
                btnResendLink.classList.remove('d-none');
            }
        }, 1000);
    }

    function resendOtpCode() {
        backToPhoneStep();
        refreshCaptchaOtp();
        Swal.fire({ icon: 'info', title: 'Resend OTP', text: 'Please enter captcha code and click Send OTP.', confirmButtonColor: '#16a34a' });
    }

    function backToPhoneStep() {
        clearInterval(countdownInterval);
        document.getElementById('otpStepVerify').classList.add('d-none');
        document.getElementById('otpStepSend').classList.remove('d-none');
        refreshCaptchaOtp();
    }
</script>
@endpush
