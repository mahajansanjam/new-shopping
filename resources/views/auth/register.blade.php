@extends('layouts.auth')

@section('title', 'Create Account | Mahajan Karyana Store - Grocery & Retail CRM')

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
                Join the <span>Mahajan Karyana Store</span> Network
            </h1>
            <p class="banner-subtext">
                Start tracking customer khata inquiries, manage daily ration stock, coordinate delivery helpers, and scale your grocery store with smart digital tools.
            </p>

            <div class="banner-badges-grid">
                <div class="banner-badge-card">
                    <div class="banner-badge-icon banner-icon-gradient">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                    <div>
                        <p class="banner-badge-title">Mobile OTP Verification</p>
                        <p class="banner-badge-desc">Instant 6-digit OTP dispatched to verify your number</p>
                    </div>
                </div>

                <div class="banner-badge-card">
                    <div class="banner-badge-icon banner-icon-gradient">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <p class="banner-badge-title">Bank-Grade Data Protection</p>
                        <p class="banner-badge-desc">Secure password hashing &amp; session integrity</p>
                    </div>
                </div>

                <div class="banner-badge-card">
                    <div class="banner-badge-icon banner-icon-gradient">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                    <div>
                        <p class="banner-badge-title">Karyana &amp; Ration Tracking</p>
                        <p class="banner-badge-desc">Never miss customer monthly khata orders</p>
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
                <span class="small text-white-50"><strong>4.9 / 5.0</strong> trusted by 1,200+ local businesses</span>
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

            <h2 class="form-header-title">Create Account 🚀</h2>
            <p class="form-header-sub">Register with Mobile OTP to access your Karyana dashboard.</p>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center py-2 px-3 mb-3 border-0 rounded-3 shadow-sm" role="alert">
                    <i class="fa-solid fa-triangle-exclamation fs-5 me-2 text-danger"></i>
                    <div class="small flex-grow-1">{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @include('partials.social-auth-buttons', [
                'origin' => 'register',
                'dividerText' => 'or register with mobile & email',
            ])

            <form id="registerForm">
                <div class="mb-3">
                    <label for="name" class="form-label-custom">Full Name</label>
                    <div class="input-box-wrapper">
                        <span class="input-icon-left"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control" id="name" name="name" placeholder="e.g. Ramesh Mahajan" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label-custom">Mobile Number (For Verification OTP)</label>
                    <div class="input-box-wrapper">
                        <span class="input-icon-left"><i class="fa-solid fa-phone"></i></span>
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="e.g. 9876543210" required>
                    </div>
                    <small class="text-muted form-field-hint">An OTP code will be sent to this number to complete registration.</small>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label-custom">Email Address</label>
                    <div class="input-box-wrapper">
                        <span class="input-icon-left"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" placeholder="name@mahajankaryana.com" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label-custom">Password</label>
                    <div class="input-box-wrapper">
                        <span class="input-icon-left"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Minimum 6 characters" required minlength="6">
                        <button type="button" class="btn-toggle-eye" id="btnTogglePass1" title="Show/Hide">
                            <i class="fa-solid fa-eye" id="toggleIcon1"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="confirm_password" class="form-label-custom">Confirm Password</label>
                    <div class="input-box-wrapper">
                        <span class="input-icon-left"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" required minlength="6">
                        <button type="button" class="btn-toggle-eye" id="btnTogglePass2" title="Show/Hide">
                            <i class="fa-solid fa-eye" id="toggleIcon2"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label-custom mb-0">Security Captcha</label>
                        <span class="text-muted form-field-hint">Click code to refresh</span>
                    </div>
                    <div class="captcha-box-card mb-2">
                        <div class="captcha-img-holder" title="Click to refresh image" onclick="refreshCaptcha()">
                            <img src="{{ route('captcha') }}" alt="Captcha Code" id="captchaImg">
                        </div>
                        <button type="button" class="btn-captcha-reload" onclick="refreshCaptcha()" title="Refresh Captcha">
                            <i class="fa-solid fa-rotate-right fs-5"></i>
                        </button>
                    </div>
                    <div class="input-box-wrapper">
                        <span class="input-icon-left"><i class="fa-solid fa-shield-halved"></i></span>
                        <input type="text" class="form-control" id="captcha" name="captcha" placeholder="Type the 5 characters above" required autocomplete="off" maxlength="6">
                    </div>
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="terms" required checked>
                    <label class="form-check-label small text-secondary" for="terms">
                        I agree to Mahajan Karyana Store <a href="javascript:void(0)" class="text-success text-decoration-none">Terms of Service</a>
                    </label>
                </div>

                <button type="submit" class="btn btn-submit-main btn-gradient-submit" id="submitBtn">
                    <span id="btnText"><i class="fa-solid fa-shield-halved me-1"></i> Send OTP &amp; Register Account</span>
                    <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                </button>
            </form>

            <div class="text-center mt-4 pt-2">
                <p class="small text-secondary mb-0">
                    Already registered?
                    <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Sign In Here</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function setupToggle(btnId, inputId, iconId) {
        const btn = document.getElementById(btnId);
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        btn.addEventListener('click', function () {
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    }

    setupToggle('btnTogglePass1', 'password', 'toggleIcon1');
    setupToggle('btnTogglePass2', 'confirm_password', 'toggleIcon2');

    function refreshCaptcha() {
        const captchaImg = document.getElementById('captchaImg');
        const refreshBtn = document.querySelector('.btn-captcha-reload');
        refreshBtn.classList.add('rotate-spin');
        captchaImg.src = '{{ route('captcha') }}?v=' + Date.now();
        setTimeout(() => refreshBtn.classList.remove('rotate-spin'), 450);
        const captchaInput = document.getElementById('captcha');
        captchaInput.value = '';
        captchaInput.focus();
    }

    document.getElementById('registerForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const name = document.getElementById('name').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const confirm_password = document.getElementById('confirm_password').value;
        const captcha = document.getElementById('captcha').value.trim();

        if (!name || !phone || !email || !password || !confirm_password || !captcha) {
            Swal.fire({ icon: 'warning', title: 'Missing Info', text: 'Please fill in all required fields.', confirmButtonColor: '#16a34a' });
            return;
        }
        if (password.length < 6) {
            Swal.fire({ icon: 'warning', title: 'Weak Password', text: 'Password must be at least 6 characters long.', confirmButtonColor: '#16a34a' });
            return;
        }
        if (password !== confirm_password) {
            Swal.fire({ icon: 'warning', title: 'Password Mismatch', text: 'Passwords do not match. Please verify.', confirmButtonColor: '#16a34a' });
            return;
        }

        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('btnSpinner');
        const text = document.getElementById('btnText');

        btn.disabled = true;
        spinner.classList.remove('d-none');
        text.innerText = ' Dispatching Registration OTP...';

        const formData = new FormData();
        formData.append('name', name);
        formData.append('phone', phone);
        formData.append('email', email);
        formData.append('password', password);
        formData.append('confirm_password', confirm_password);
        formData.append('captcha', captcha);

        fetch('{{ route('register.send-otp') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            spinner.classList.add('d-none');
            text.innerHTML = '<i class="fa-solid fa-shield-halved me-1"></i> Send OTP &amp; Register Account';

            if (data.status === 'success') {
                Swal.fire({
                    title: 'Verify Mobile Number 📱',
                    html: `
                        <p class="text-secondary small mb-1">A 6-digit registration code was dispatched to <b>${data.masked_phone}</b>.</p>
                        <div class="p-3 my-2 bg-success-subtle text-success border border-success-subtle rounded-3 text-center cursor-pointer"
                             onclick="const inp=document.getElementById('swalOtpInput'); if(inp){inp.value='${data.otp_code}'; inp.focus();} if(navigator.clipboard){navigator.clipboard.writeText('${data.otp_code}');}"
                             title="Click to auto-fill code below">
                            <small class="text-muted d-block mb-1">Your Registration OTP is (Click to Auto-Fill):</small>
                            <span class="fs-1 fw-bolder font-monospace text-success letter-spacing-2">${data.otp_code}</span>
                        </div>
                        <div class="mt-3">
                            <label class="form-label small fw-bold text-dark d-block">Enter the 6-Digit OTP:</label>
                            <input type="text" id="swalOtpInput" class="swal-otp-input" maxlength="6" placeholder="••••••" autocomplete="one-time-code">
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: '<i class="fa-solid fa-circle-check me-1"></i> Verify OTP & Complete Registration',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#16a34a',
                    cancelButtonColor: '#64748b',
                    allowOutsideClick: false,
                    preConfirm: () => {
                        const inputOtp = document.getElementById('swalOtpInput').value.trim();
                        if (!inputOtp || inputOtp.length < 6) {
                            Swal.showValidationMessage('Please enter the complete 6-digit OTP code');
                            return false;
                        }
                        return inputOtp;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        verifyAndRegister(result.value);
                    }
                });

                setTimeout(() => {
                    const swalInp = document.getElementById('swalOtpInput');
                    if (swalInp) swalInp.focus();
                }, 300);
            } else {
                Swal.fire({ icon: 'error', title: 'Registration Error', text: data.message, confirmButtonColor: '#dc2626' });
                refreshCaptcha();
            }
        })
        .catch(() => {
            btn.disabled = false;
            spinner.classList.add('d-none');
            text.innerHTML = '<i class="fa-solid fa-shield-halved me-1"></i> Send OTP &amp; Register Account';
            Swal.fire({ icon: 'error', title: 'Network Error', text: 'Could not connect to server. Please try again.', confirmButtonColor: '#dc2626' });
            refreshCaptcha();
        });
    });

    function verifyAndRegister(otpCode) {
        Swal.fire({
            title: 'Verifying OTP...',
            text: 'Creating your Mahajan Karyana Store account',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        const formData = new FormData();
        formData.append('otp', otpCode);

        fetch('{{ route('register.verify-otp') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'You are registered successfully! 🎉',
                    html: '<p class="text-secondary mb-1">Welcome to <b>Mahajan Karyana Store</b>.</p><p class="small text-muted">Your mobile number is verified. You can now sign in with your number or email.</p>',
                    confirmButtonText: '<i class="fa-solid fa-right-to-bracket me-1"></i> Proceed to Sign In',
                    confirmButtonColor: '#16a34a',
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href = data.redirect || '{{ route('login', ['registered' => 1]) }}';
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Verification Failed', text: data.message, confirmButtonColor: '#dc2626' });
            }
        })
        .catch(() => {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Verification failed. Please try again.', confirmButtonColor: '#dc2626' });
        });
    }
</script>
@endpush
