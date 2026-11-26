@extends('layouts.app')

@section('title', 'Add Staff Member | Mahajan Karyana Store')

@section('topbar')
<header class="app-topbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-light d-lg-none p-2 border" id="sidebarToggle" title="Toggle Navigation">
            <i class="fa-solid fa-bars fs-4"></i>
        </button>
        <div class="topbar-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Search staff, delivery boys...">
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill d-none d-sm-inline-flex align-items-center gap-2">
            <span class="spinner-grow spinner-grow-sm text-success status-spinner-dot"></span>
            <span class="fw-bold small">Mahajan Karyana: OPEN 🏪</span>
        </span>

        <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1">
            <i class="fa-solid fa-user-group me-1"></i> View Staff Directory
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
                <li class="breadcrumb-item"><a href="{{ route('staff.index') }}" class="text-decoration-none text-muted">Staff</a></li>
                <li class="breadcrumb-item active text-success fw-bold" aria-current="page">Add Staff</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-dark mb-1">Add New Staff Member 🤝</h2>
        <p class="text-muted small mb-0">Register store assistants, delivery boys, counter cashiers &amp; packing helpers.</p>
    </div>
    <div>
        <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold">
            <i class="fa-solid fa-arrow-left me-1"></i> Staff Directory
        </a>
    </div>
</div>

<form id="addStaffForm" autocomplete="off">
    <div class="row">
        <div class="col-lg-8">
            <div class="form-section-card">
                <div class="section-header-title">
                    <div class="section-icon-badge bg-success-subtle text-success"><i class="fa-solid fa-id-card"></i></div>
                    <div>
                        <span>Personal &amp; Contact Information</span>
                        <small class="text-muted fw-normal d-block form-section-subtitle">Staff identity and contact details</small>
                    </div>
                </div>
                <hr class="my-3 text-muted opacity-25">

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="name" class="form-label-custom">Full Name <span class="required-star">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $prefillName }}" placeholder="e.g. Suraj Sharma / Vikas Kumar" required>
                    </div>

                    <div class="col-md-5">
                        <label for="phone" class="form-label-custom">Primary Mobile Number <span class="required-star">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 fw-semibold text-secondary">+91</span>
                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="98765 43210" required maxlength="15">
                        </div>
                        <small class="text-muted form-field-hint">Used for calling &amp; delivery coordination</small>
                    </div>

                    <div class="col-md-6">
                        <label for="alternate_phone" class="form-label-custom">Alternate / WhatsApp Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-success border-end-0"><i class="fa-brands fa-whatsapp"></i></span>
                            <input type="tel" class="form-control" id="alternate_phone" name="alternate_phone" placeholder="Family / WhatsApp phone">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label-custom">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" placeholder="staff@mahajankaryana.com (Optional)">
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label-custom">Residential Address / Mohalla</label>
                        <textarea class="form-control" id="address" name="address" rows="2" placeholder="e.g. Gali No. 2, Old City, Near Water Tank"></textarea>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="id_proof_number" class="form-label-custom mb-0">Aadhaar Card / ID Proof</label>
                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0 fw-bold btn-launch-aadhaar-modal btn-launch-aadhaar-pill">
                                <i class="fa-solid fa-camera me-1"></i> Scan with Camera
                            </button>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-id-card"></i></span>
                            <input type="text" class="form-control" id="id_proof_number" name="id_proof_number" value="{{ $prefillIdProof }}" placeholder="e.g. 1234 5678 9012 (Optional)">
                            <button type="button" class="btn btn-danger btn-launch-aadhaar-modal" title="Scan Aadhaar Live via Camera">
                                <i class="fa-solid fa-camera"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="joining_date" class="form-label-custom">Date of Joining</label>
                        <input type="date" class="form-control" id="joining_date" name="joining_date" value="{{ date('Y-m-d') }}">
                    </div>
                </div>
            </div>

            <div class="form-section-card">
                <div class="section-header-title">
                    <div class="section-icon-badge bg-primary-subtle text-primary"><i class="fa-solid fa-business-time"></i></div>
                    <div>
                        <span>Store Role &amp; Work Schedule</span>
                        <small class="text-muted fw-normal d-block form-section-subtitle">Job assignment and duty hours</small>
                    </div>
                </div>
                <hr class="my-3 text-muted opacity-25">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="role" class="form-label-custom">Designation / Role <span class="required-star">*</span></label>
                        <select class="form-select fw-semibold" id="role" name="role" required>
                            <option value="Delivery Boy" selected>🛵 Delivery Boy (Home Ration Orders)</option>
                            <option value="Store Helper / Packer">📦 Store Helper &amp; Ration Packer</option>
                            <option value="Counter Cashier">💵 Counter Cashier (POS &amp; Gullak)</option>
                            <option value="Inventory Manager">🏢 Inventory &amp; Godown Stock Keeper</option>
                            <option value="Store Assistant">🤝 General Store Assistant</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="shift_timing" class="form-label-custom">Duty Shift Timing</label>
                        <select class="form-select" id="shift_timing" name="shift_timing">
                            <option value="Full Day (8:00 AM - 8:00 PM)" selected>Full Day (8:00 AM - 8:00 PM)</option>
                            <option value="Morning Shift (7:00 AM - 3:00 PM)">Morning Shift (7:00 AM - 3:00 PM)</option>
                            <option value="Evening Shift (1:00 PM - 10:00 PM)">Evening Shift (1:00 PM - 10:00 PM)</option>
                            <option value="Flexible / On-Call Deliveries">Flexible / On-Call Deliveries</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="notes" class="form-label-custom">Special Remarks / Emergency Contact Details</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="e.g. Has own bike for delivery, Emergency Contact: Brother (98765XXXXX)"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="form-section-card border-top border-4 border-success">
                <div class="section-header-title">
                    <div class="section-icon-badge bg-success text-white"><i class="fa-solid fa-money-bill-wave"></i></div>
                    <div>
                        <span>Salary &amp; Status</span>
                        <small class="text-muted fw-normal d-block form-section-subtitle">Payroll settings</small>
                    </div>
                </div>
                <hr class="my-3 text-muted opacity-25">

                <div class="mb-3">
                    <label for="salary" class="form-label-custom">Monthly Salary (₹)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted">₹</span>
                        <input type="number" step="100" class="form-control fw-bold text-dark" id="salary" name="salary" value="12000.00" placeholder="12000.00" required>
                    </div>
                    <small class="text-muted form-field-hint">Fixed monthly stipend / wage</small>
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label-custom">Employment Status</label>
                    <select class="form-select fw-semibold" id="status" name="status">
                        <option value="Active" selected>🟢 Active &amp; On Duty</option>
                        <option value="On Leave">🟡 On Leave / Temporary Away</option>
                        <option value="Inactive">🔴 Inactive / Left Job</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-submit-main btn-gradient-submit py-3 w-100" id="btnSaveStaff">
                    <span id="btnSaveText"><i class="fa-solid fa-circle-check me-1"></i> Save Staff Member</span>
                    <span id="btnSaveSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                </button>

                <button type="reset" class="btn btn-light w-100 mt-2 py-2 text-secondary fw-semibold border">
                    <i class="fa-solid fa-rotate-left me-1"></i> Clear Form
                </button>
            </div>
        </div>
    </div>
</form>

@include('partials.aadhaar-scanner-modal')
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    document.getElementById('addStaffForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const nameInput = document.getElementById('name').value.trim();
        const phoneInput = document.getElementById('phone').value.trim();
        const btn = document.getElementById('btnSaveStaff');
        const text = document.getElementById('btnSaveText');
        const spinner = document.getElementById('btnSaveSpinner');

        if (!nameInput || !phoneInput) {
            Swal.fire({ icon: 'warning', title: 'Missing Information', text: 'Please enter both Staff Full Name and Primary Mobile Number.', confirmButtonColor: '#16a34a' });
            return;
        }

        btn.disabled = true;
        spinner.classList.remove('d-none');
        text.innerText = ' Saving Staff Member...';

        const formData = new FormData(this);

        fetch('{{ route('staff.store') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            spinner.classList.add('d-none');
            text.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> Save Staff Member';

            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Staff Member Added! 🎉',
                    html: `
                        <div class="text-center">
                            <p class="text-secondary mb-2">${data.message}</p>
                            <div class="p-3 my-3 bg-light rounded-3 border text-start">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted small">Staff Code:</span>
                                    <strong class="text-success">${data.staff_code}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted small">Full Name:</span>
                                    <strong class="text-dark">${data.staff_name}</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted small">Role:</span>
                                    <span class="badge bg-primary-subtle text-primary">${data.role}</span>
                                </div>
                            </div>
                            <small class="text-muted">What would you like to do next?</small>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: '<i class="fa-solid fa-user-group me-1"></i> View Staff Directory',
                    cancelButtonText: '<i class="fa-solid fa-plus me-1"></i> Add Another Staff',
                    confirmButtonColor: '#16a34a',
                    cancelButtonColor: '#0f172a',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '{{ route('staff.index') }}';
                    } else {
                        document.getElementById('addStaffForm').reset();
                        document.getElementById('name').focus();
                    }
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Could Not Add Staff', text: data.message, confirmButtonColor: '#dc2626' });
            }
        })
        .catch(() => {
            btn.disabled = false;
            spinner.classList.add('d-none');
            text.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> Save Staff Member';
            Swal.fire({ icon: 'error', title: 'Server Connection Error', text: 'Could not connect to save staff member. Please verify your connection.', confirmButtonColor: '#dc2626' });
        });
    });
</script>
@endpush
