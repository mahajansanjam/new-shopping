@extends('layouts.app')

@section('title', 'Edit Staff Member | ' . $staff->name . ' | Mahajan Karyana Store')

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
            <i class="fa-solid fa-arrow-left me-1"></i> Staff Directory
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
                <li class="breadcrumb-item"><a href="{{ route('staff.index') }}" class="text-decoration-none text-muted">Staff Directory</a></li>
                <li class="breadcrumb-item active text-success fw-bold" aria-current="page">Edit {{ $staff->staff_code }}</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-dark mb-1">Edit Staff Profile ✏️</h2>
        <p class="text-muted small mb-0">Update personal info, salary, shift schedules &amp; status for <strong>{{ $staff->name }}</strong>.</p>
    </div>
    <div>
        <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Directory
        </a>
    </div>
</div>

<form id="editStaffForm" autocomplete="off">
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
                        <input type="text" class="form-control" id="name" name="name" value="{{ $staff->name }}" required>
                    </div>

                    <div class="col-md-5">
                        <label for="phone" class="form-label-custom">Primary Mobile Number <span class="required-star">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 fw-semibold text-secondary">+91</span>
                            <input type="tel" class="form-control" id="phone" name="phone" value="{{ $staff->phone }}" required maxlength="15">
                        </div>
                        <small class="text-muted form-field-hint">Used for order delivery calls</small>
                    </div>

                    <div class="col-md-6">
                        <label for="alternate_phone" class="form-label-custom">Alternate / WhatsApp Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-success border-end-0"><i class="fa-brands fa-whatsapp"></i></span>
                            <input type="tel" class="form-control" id="alternate_phone" name="alternate_phone" value="{{ $staff->alternate_phone }}" placeholder="Family / WhatsApp phone">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label-custom">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" value="{{ $staff->email }}" placeholder="staff@mahajankaryana.com (Optional)">
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label-custom">Residential Address / Mohalla</label>
                        <textarea class="form-control" id="address" name="address" rows="2" placeholder="e.g. Gali No. 2, Old City, Near Water Tank">{{ $staff->address }}</textarea>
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
                            <input type="text" class="form-control" id="id_proof_number" name="id_proof_number" value="{{ $staff->id_proof_number }}" placeholder="e.g. 1234 5678 9012 (Optional)">
                            <button type="button" class="btn btn-danger btn-launch-aadhaar-modal" title="Scan Aadhaar Live via Camera">
                                <i class="fa-solid fa-camera"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="joining_date" class="form-label-custom">Date of Joining</label>
                        <input type="date" class="form-control" id="joining_date" name="joining_date" value="{{ $staff->joining_date ? $staff->joining_date->format('Y-m-d') : date('Y-m-d') }}">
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
                            <option value="Delivery Boy" {{ $staff->role === 'Delivery Boy' ? 'selected' : '' }}>🛵 Delivery Boy (Home Ration Orders)</option>
                            <option value="Store Helper / Packer" {{ $staff->role === 'Store Helper / Packer' ? 'selected' : '' }}>📦 Store Helper &amp; Ration Packer</option>
                            <option value="Counter Cashier" {{ $staff->role === 'Counter Cashier' ? 'selected' : '' }}>💵 Counter Cashier (POS &amp; Gullak)</option>
                            <option value="Inventory Manager" {{ $staff->role === 'Inventory Manager' ? 'selected' : '' }}>🏢 Inventory &amp; Godown Stock Keeper</option>
                            <option value="Store Assistant" {{ $staff->role === 'Store Assistant' ? 'selected' : '' }}>🤝 General Store Assistant</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="shift_timing" class="form-label-custom">Duty Shift Timing</label>
                        <select class="form-select" id="shift_timing" name="shift_timing">
                            <option value="Full Day (8:00 AM - 8:00 PM)" {{ $staff->shift_timing === 'Full Day (8:00 AM - 8:00 PM)' ? 'selected' : '' }}>Full Day (8:00 AM - 8:00 PM)</option>
                            <option value="Morning Shift (7:00 AM - 3:00 PM)" {{ $staff->shift_timing === 'Morning Shift (7:00 AM - 3:00 PM)' ? 'selected' : '' }}>Morning Shift (7:00 AM - 3:00 PM)</option>
                            <option value="Evening Shift (1:00 PM - 10:00 PM)" {{ $staff->shift_timing === 'Evening Shift (1:00 PM - 10:00 PM)' ? 'selected' : '' }}>Evening Shift (1:00 PM - 10:00 PM)</option>
                            <option value="Flexible / On-Call Deliveries" {{ $staff->shift_timing === 'Flexible / On-Call Deliveries' ? 'selected' : '' }}>Flexible / On-Call Deliveries</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-section-card">
                <div class="section-header-title">
                    <div class="section-icon-badge bg-secondary-subtle text-secondary"><i class="fa-solid fa-notes-medical"></i></div>
                    <div>
                        <span>Store Remarks &amp; Notes</span>
                        <small class="text-muted fw-normal d-block form-section-subtitle">Internal background notes</small>
                    </div>
                </div>
                <hr class="my-3 text-muted opacity-25">

                <div class="mb-2">
                    <label for="notes" class="form-label-custom">Store Owner's Confidential Notes</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="e.g. Reliable delivery rider with own bike; trustworthy for counter cash...">{{ $staff->notes }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="staff-summary-pill mb-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold fs-4 staff-avatar-large">
                        {{ strtoupper(substr($staff->name, 0, 1)) }}
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-0">{{ $staff->name }}</h5>
                        <span class="badge bg-secondary-subtle text-secondary fw-semibold">{{ $staff->staff_code }}</span>
                        <span class="badge bg-info-subtle text-info fw-semibold">{{ $staff->role }}</span>
                    </div>
                </div>
            </div>

            <div class="form-section-card">
                <div class="section-header-title">
                    <div class="section-icon-badge bg-warning-subtle text-warning-emphasis"><i class="fa-solid fa-indian-rupee-sign"></i></div>
                    <div>
                        <span>Salary &amp; Status</span>
                        <small class="text-muted fw-normal d-block form-section-subtitle">Payroll and duty status</small>
                    </div>
                </div>
                <hr class="my-3 text-muted opacity-25">

                <div class="mb-3">
                    <label for="salary" class="form-label-custom">Monthly Fixed Salary (₹) <span class="required-star">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light fw-bold text-dark">₹</span>
                        <input type="number" step="100" min="0" class="form-control fw-bold fs-5 text-dark" id="salary" name="salary" value="{{ $staff->salary }}" required>
                    </div>
                    <small class="text-muted form-field-hint">Fixed monthly stipend or salary</small>
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label-custom">Employment Status <span class="required-star">*</span></label>
                    <select class="form-select fw-semibold" id="status" name="status" required>
                        <option value="Active" {{ $staff->status === 'Active' ? 'selected' : '' }}>🟢 Active (Currently on Duty)</option>
                        <option value="On Leave" {{ $staff->status === 'On Leave' ? 'selected' : '' }}>🟡 On Leave (Temporary)</option>
                        <option value="Inactive" {{ $staff->status === 'Inactive' ? 'selected' : '' }}>🔴 Inactive / Left Job</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success btn-lg fw-bold rounded-pill shadow-sm py-2" id="saveStaffBtn">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Update Staff Details
                    </button>
                    <a href="{{ route('staff.index') }}" class="btn btn-light border rounded-pill py-2 text-secondary fw-semibold">
                        Cancel &amp; Return
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

@include('partials.aadhaar-scanner-modal')
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const editStaffForm = document.getElementById('editStaffForm');
    const saveStaffBtn = document.getElementById('saveStaffBtn');

    editStaffForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const nameVal = document.getElementById('name').value.trim();
        const phoneVal = document.getElementById('phone').value.trim();

        if (!nameVal) {
            Swal.fire({ icon: 'warning', title: 'Name Required', text: 'Please enter the staff member\'s full name.', confirmButtonColor: '#16a34a' });
            return;
        }
        if (!phoneVal || phoneVal.length < 10) {
            Swal.fire({ icon: 'warning', title: 'Valid Phone Required', text: 'Please enter a valid 10-digit primary mobile number.', confirmButtonColor: '#16a34a' });
            return;
        }

        saveStaffBtn.disabled = true;
        saveStaffBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Updating Staff...';

        const formData = new FormData(editStaffForm);

        fetch('{{ route('staff.update', $staff) }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            saveStaffBtn.disabled = false;
            saveStaffBtn.innerHTML = '<i class="fa-solid fa-floppy-disk me-2"></i> Update Staff Details';

            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Staff Updated! 🎉',
                    html: `<b>${data.message}</b><br><small class="text-muted">Redirecting to staff directory...</small>`,
                    timer: 1800,
                    showConfirmButton: false,
                    customClass: { popup: 'rounded-4 shadow-lg border-0' }
                }).then(() => {
                    window.location.href = '{{ route('staff.index') }}';
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Update Failed', text: data.message || 'Could not update staff member.', confirmButtonColor: '#dc2626' });
            }
        })
        .catch(() => {
            saveStaffBtn.disabled = false;
            saveStaffBtn.innerHTML = '<i class="fa-solid fa-floppy-disk me-2"></i> Update Staff Details';
            Swal.fire({ icon: 'error', title: 'Server Error', text: 'Failed to communicate with the server.', confirmButtonColor: '#dc2626' });
        });
    });
</script>
@endpush
