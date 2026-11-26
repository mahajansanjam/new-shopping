@extends('layouts.app')

@section('title', 'Mailtrap Setup & Email Tester | Mahajan Karyana Store')

@section('topbar')
<header class="app-topbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-light d-lg-none p-2 border" id="sidebarToggle" title="Toggle Navigation">
            <i class="fa-solid fa-bars fs-4"></i>
        </button>
        <div class="topbar-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Search customer khata, phone...">
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold">
            <i class="fa-solid fa-users me-1"></i> Customer Directory
        </a>
        <a href="{{ route('customers.create') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-bold shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> Add Customer
        </a>
        @include('partials.topbar-user-menu')
    </div>
</header>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('customers.index') }}" class="text-decoration-none text-muted">Customers</a></li>
                <li class="breadcrumb-item active text-success fw-bold">Mailtrap Settings</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-dark mb-1">Mailtrap SMTP Setup &amp; Email Tester 📬</h2>
        <p class="text-muted small mb-0">Send customer welcome emails and khata notifications directly into your Mailtrap inbox.</p>
    </div>
    <div>
        <a href="https://mailtrap.io/inboxes" target="_blank" class="btn btn-outline-primary rounded-pill px-3 fw-semibold">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open Mailtrap Inbox
        </a>
    </div>
</div>

@if(request()->has('saved'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 py-3 px-4 mb-4" role="alert">
        <div class="d-flex align-items-center gap-3">
            <i class="fa-solid fa-circle-check fs-3 text-success"></i>
            <div>
                <strong class="d-block text-success">Mailtrap Credentials Saved Successfully! 🎉</strong>
                <span class="small text-secondary">Every newly registered customer with an email address will now receive a welcome letter directly in your Mailtrap inbox.</span>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('saveError'))
    <div class="alert alert-danger border-0 shadow-sm rounded-3 py-3 px-4 mb-4">
        <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('saveError') }}
    </div>
@endif

<div class="row">
    <div class="col-lg-7">
        <div class="mail-setup-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-success-subtle text-success p-2 rounded-3"><i class="fa-solid fa-server fs-5"></i></div>
                    <h5 class="fw-bold text-dark mb-0">Mailtrap Credentials</h5>
                </div>
                @if($mailUsername !== 'YOUR_MAILTRAP_USERNAME' && !empty($mailUsername))
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                        <i class="fa-solid fa-circle-check me-1"></i> Configured
                    </span>
                @else
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-2">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> Setup Needed
                    </span>
                @endif
            </div>

            <p class="text-muted small mb-4">
                Log in to <a href="https://mailtrap.io" target="_blank" class="text-success fw-bold">mailtrap.io</a>, go to <strong>Inboxes &rarr; My Inbox &rarr; SMTP Settings &rarr; Integrations</strong>, and copy your Username &amp; Password here:
            </p>

            <form method="POST" action="{{ route('mail.save') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label-custom">SMTP Host</label>
                        <input type="text" class="form-control" name="mail_host" value="{{ $mailHost }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label-custom">SMTP Port</label>
                        <input type="number" class="form-control" name="mail_port" value="{{ $mailPort }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-custom">Mailtrap Username</label>
                        <input type="text" class="form-control" name="mail_username"
                               placeholder="e.g. 20ff7b..."
                               value="{{ $mailUsername !== 'YOUR_MAILTRAP_USERNAME' ? $mailUsername : '' }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-custom">Mailtrap Password</label>
                        <input type="password" class="form-control" name="mail_password"
                               placeholder="e.g. 56abcd..."
                               value="{{ $mailPassword !== 'YOUR_MAILTRAP_PASSWORD' ? $mailPassword : '' }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-custom">From Email</label>
                        <input type="email" class="form-control" name="mail_from_email" value="{{ $mailFromEmail }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-custom">From Name</label>
                        <input type="text" class="form-control" name="mail_from_name" value="{{ $mailFromName }}" required>
                    </div>
                </div>

                <div class="mt-4 pt-2">
                    <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Save Mailtrap Credentials
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="mail-setup-card border-top border-4 border-success">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="bg-primary-subtle text-primary p-2 rounded-3"><i class="fa-solid fa-paper-plane fs-5"></i></div>
                <h5 class="fw-bold text-dark mb-0">Send Test Welcome Email</h5>
            </div>

            <p class="text-muted small mb-3">
                Dispatch a sample Customer Welcome Email with Khata details to see how it renders in your Mailtrap inbox.
            </p>

            <form method="POST" action="{{ route('mail.send') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label-custom">Recipient Email</label>
                    <input type="email" class="form-control" name="test_to" value="customer.test@example.com" required>
                    <small class="text-muted form-field-hint">Mailtrap captures any recipient safely.</small>
                </div>

                <button type="submit" class="btn btn-outline-success w-100 py-3 fw-bold rounded-pill">
                    <i class="fa-solid fa-envelope-open-text me-1"></i> Dispatch Test Email to Mailtrap
                </button>
            </form>

            @if($testResult !== null)
                <div class="mt-4 p-3 rounded-3 {{ $testResult['success'] ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }}">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="fa-solid {{ $testResult['success'] ? 'fa-circle-check text-success' : 'fa-triangle-exclamation text-danger' }} fs-5"></i>
                        <strong class="small">{{ $testResult['success'] ? 'Email Sent Successfully!' : 'Email Dispatch Failed' }}</strong>
                    </div>
                    <div class="text-fs-78">{{ $testResult['message'] ?? '' }}</div>
                    @if($testResult['success'])
                        <div class="mt-2 pt-2 border-top border-success-subtle">
                            <a href="https://mailtrap.io/inboxes" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 fw-bold">
                                <i class="fa-solid fa-inbox me-1"></i> View in Mailtrap
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="mail-setup-card bg-light border-0">
            <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-lightbulb text-warning me-1"></i> How Mailtrap Works:</h6>
            <ol class="small text-muted ps-3 mb-0 line-height-18">
                <li>Whenever you add a customer with an email address in <strong>Add Customer</strong>, an email is dispatched instantly.</li>
                <li>Because you are using Mailtrap, all test emails safely land in your <strong>Mailtrap Inbox</strong> instead of real inboxes.</li>
                <li>You can preview HTML styling, images, mobile responsiveness, and spam scores directly inside Mailtrap.</li>
            </ol>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($testResult !== null && $testResult['success'])
<script>
    Swal.fire({
        icon: 'success',
        title: 'Test Email Dispatched! 🎉',
        html: `<p class="text-secondary mb-2">${@json($testResult['message'])}</p><p class="small text-muted">You can open your Mailtrap inbox right now to view the branded welcome letter.</p>`,
        confirmButtonText: '<i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open Mailtrap Inbox',
        confirmButtonColor: '#16a34a',
        showCancelButton: true,
        cancelButtonText: 'Close'
    }).then((res) => {
        if (res.isConfirmed) window.open('https://mailtrap.io/inboxes', '_blank');
    });
</script>
@elseif($testResult !== null && !$testResult['success'])
<script>
    Swal.fire({
        icon: 'error',
        title: 'Email Failed',
        text: @json($testResult['message']),
        confirmButtonColor: '#dc2626'
    });
</script>
@endif
@endpush
