@extends('layouts.app')

@section('title', 'Staff & Delivery Boys | Mahajan Karyana Store')

@section('topbar')
<header class="app-topbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-light d-lg-none p-2 border" id="sidebarToggle" title="Toggle Navigation">
            <i class="fa-solid fa-bars fs-4"></i>
        </button>
        <div class="topbar-search">
            <form action="{{ route('staff.index') }}" method="GET" class="m-0">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Search staff by name, phone, code..." value="{{ $search }}">
            </form>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill d-none d-sm-inline-flex align-items-center gap-2">
            <span class="spinner-grow spinner-grow-sm text-success" style="width: 8px; height: 8px;"></span>
            <span class="fw-bold small">Mahajan Karyana: OPEN 🏪</span>
        </span>

        <a href="{{ route('staff.create') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1 shadow-sm">
            <i class="fa-solid fa-user-plus me-1"></i> Add Staff
        </a>

        @include('partials.topbar-user-menu')
    </div>
</header>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">Staff &amp; Delivery Boys Directory 🛵</h2>
        <p class="text-muted small mb-0">Manage shop assistants, home delivery boys, counter cashiers, salaries &amp; work shifts for Mahajan Karyana Store.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('staff.create') }}" class="btn btn-success rounded-pill px-3 fw-semibold shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> Add New Staff Member
        </a>
    </div>
</div>

<!-- KPI Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-shop-metric border-start border-4 border-success p-3 bg-white rounded-3 shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="text-secondary small fw-bold text-uppercase">Total Team</span>
                <h3 class="fw-bold text-dark mt-1 mb-0">{{ $totalStaff }}</h3>
                <small class="text-muted">{{ $activeStaff }} on active duty</small>
            </div>
            <div class="metric-icon-box bg-success-subtle text-success"><i class="fa-solid fa-users-gear"></i></div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-shop-metric border-start border-4 border-warning p-3 bg-white rounded-3 shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="text-secondary small fw-bold text-uppercase">Delivery Boys</span>
                <h3 class="fw-bold text-dark mt-1 mb-0">{{ $deliveryBoys }}</h3>
                <small class="text-muted">Home ration delivery</small>
            </div>
            <div class="metric-icon-box bg-warning-subtle text-warning-emphasis"><i class="fa-solid fa-motorcycle"></i></div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-shop-metric border-start border-4 border-primary p-3 bg-white rounded-3 shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="text-secondary small fw-bold text-uppercase">Monthly Payroll</span>
                <h3 class="fw-bold text-dark mt-1 mb-0">₹{{ number_format($totalPayroll, 0) }}</h3>
                <small class="text-muted">Active staff salaries</small>
            </div>
            <div class="metric-icon-box bg-primary-subtle text-primary"><i class="fa-solid fa-wallet"></i></div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-shop-metric border-start border-4 border-info p-3 bg-white rounded-3 shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="text-secondary small fw-bold text-uppercase">Store Status</span>
                <h3 class="fw-bold text-dark mt-1 mb-0">{{ $activeStaff }} Active</h3>
                <small class="text-success fw-semibold"><i class="fa-solid fa-circle-check me-1"></i>Shift Operational</small>
            </div>
            <div class="metric-icon-box bg-info-subtle text-info"><i class="fa-solid fa-clock"></i></div>
        </div>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="dashboard-card-wrap mb-4 p-3 bg-white rounded-3 shadow-sm border">
    <form action="{{ route('staff.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search by name, mobile, staff code, address..." value="{{ $search }}">
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="role" onchange="this.form.submit()">
                <option value="">All Job Roles</option>
                <option value="Delivery Boy" {{ $filterRole === 'Delivery Boy' ? 'selected' : '' }}>🛵 Delivery Boy</option>
                <option value="Store Helper / Packer" {{ $filterRole === 'Store Helper / Packer' ? 'selected' : '' }}>📦 Store Helper / Packer</option>
                <option value="Counter Cashier" {{ $filterRole === 'Counter Cashier' ? 'selected' : '' }}>💵 Counter Cashier</option>
                <option value="Inventory Manager" {{ $filterRole === 'Inventory Manager' ? 'selected' : '' }}>🏢 Inventory Manager</option>
                <option value="Store Assistant" {{ $filterRole === 'Store Assistant' ? 'selected' : '' }}>🤝 Store Assistant</option>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="status" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="Active" {{ $filterStatus === 'Active' ? 'selected' : '' }}>Active</option>
                <option value="On Leave" {{ $filterStatus === 'On Leave' ? 'selected' : '' }}>On Leave</option>
                <option value="Inactive" {{ $filterStatus === 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-outline-success w-100 fw-semibold">Filter</button>
            @if(!empty($search) || !empty($filterRole) || !empty($filterStatus))
                <a href="{{ route('staff.index') }}" class="btn btn-light border" title="Clear Filters"><i class="fa-solid fa-xmark"></i></a>
            @endif
        </div>
    </form>
</div>

<!-- Staff Directory Table -->
<div class="dashboard-card-wrap bg-white rounded-3 shadow-sm border overflow-hidden">
    <div class="dashboard-card-header d-flex justify-content-between align-items-center p-3 border-bottom">
        <div>
            <h5 class="fw-bold text-dark mb-0">Staff Members &amp; Roles</h5>
            <small class="text-muted">Showing all registered store personnel</small>
        </div>
        <span class="badge bg-light text-dark border">{{ $staffList->count() }} Personnel</span>
    </div>
    <div class="table-responsive">
        <table class="table table-custom mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Staff Member</th>
                    <th>Role &amp; Designation</th>
                    <th>Shift Timing</th>
                    <th>Mobile &amp; Contact</th>
                    <th>Monthly Salary</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffList as $stf)
                    @php
                        $roleBadge = 'badge-role-assistant';
                        $roleIcon = 'fa-user-tie';
                        $avatarBg = '#f1f5f9';
                        $avatarColor = '#334155';

                        if ($stf->role === 'Delivery Boy') {
                            $roleBadge = 'badge-role-delivery';
                            $roleIcon = 'fa-motorcycle';
                            $avatarBg = '#ffedd5';
                            $avatarColor = '#c2410c';
                        } elseif ($stf->role === 'Store Helper / Packer') {
                            $roleBadge = 'badge-role-helper';
                            $roleIcon = 'fa-box-open';
                            $avatarBg = '#fef9c3';
                            $avatarColor = '#a16207';
                        } elseif ($stf->role === 'Counter Cashier') {
                            $roleBadge = 'badge-role-cashier';
                            $roleIcon = 'fa-cash-register';
                            $avatarBg = '#dcfce7';
                            $avatarColor = '#15803d';
                        } elseif ($stf->role === 'Inventory Manager') {
                            $roleBadge = 'badge-role-inventory';
                            $roleIcon = 'fa-warehouse';
                        }

                        $waPhone = preg_replace('/[^0-9]/', '', !empty($stf->alternate_phone) ? $stf->alternate_phone : $stf->phone);
                        if (strlen($waPhone) === 10) $waPhone = '91' . $waPhone;
                    @endphp
                    <tr id="row-{{ $stf->id }}">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="staff-avatar" style="background: {{ $avatarBg }}; color: {{ $avatarColor }};">
                                    {{ strtoupper(substr($stf->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark fs-6">{{ $stf->name }}</div>
                                    <div class="d-flex align-items-center gap-1 mt-0">
                                        <span class="badge bg-light text-secondary border fw-semibold" style="font-size: 0.72rem;">{{ $stf->staff_code }}</span>
                                        @if($stf->joining_date)
                                            <small class="text-muted" style="font-size: 0.72rem;">Joined: {{ $stf->joining_date->format('d M Y') }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $roleBadge }} px-2.5 py-1.5 rounded-pill fw-semibold d-inline-flex align-items-center gap-1">
                                <i class="fa-solid {{ $roleIcon }}"></i> {{ $stf->role }}
                            </span>
                        </td>
                        <td><div class="text-dark small fw-semibold"><i class="fa-regular fa-clock text-muted me-1"></i> {{ $stf->shift_timing }}</div></td>
                        <td>
                            <div class="fw-semibold text-dark"><i class="fa-solid fa-phone text-muted me-1"></i> {{ $stf->phone }}</div>
                            @if(!empty($stf->alternate_phone))
                                <small class="text-success d-block"><i class="fa-brands fa-whatsapp me-1"></i> {{ $stf->alternate_phone }}</small>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark fs-6">₹{{ number_format($stf->salary, 2) }}</div>
                            <small class="text-muted" style="font-size: 0.72rem;">per month</small>
                        </td>
                        <td>
                            @if($stf->status === 'Active')
                                <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1">Active</span>
                            @elseif($stf->status === 'On Leave')
                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2.5 py-1">On Leave</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a href="https://wa.me/{{ $waPhone }}" target="_blank" class="btn btn-sm btn-outline-success" title="WhatsApp Staff">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-info"
                                        onclick="viewStaffDetails({{ \Illuminate\Support\Js::from($stf) }})"
                                        title="Quick View Profile">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                                <a href="{{ route('staff.edit', $stf) }}" class="btn btn-sm btn-outline-primary" title="Edit Staff Details">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        onclick="confirmDeleteStaff({{ $stf->id }}, {{ \Illuminate\Support\Js::from($stf->name) }}, {{ \Illuminate\Support\Js::from($stf->staff_code) }})"
                                        title="Delete Staff">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="p-4">
                                <i class="fa-solid fa-user-group fs-1 d-block mb-3 text-secondary opacity-50"></i>
                                <h5 class="fw-bold text-dark mb-1">No Staff Members Found</h5>
                                <p class="small text-muted mb-3">No staff records match your current search keyword or role filter.</p>
                                <a href="{{ route('staff.create') }}" class="btn btn-success rounded-pill px-4 fw-semibold">
                                    <i class="fa-solid fa-user-plus me-1"></i> Add First Staff Member
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Quick View Staff Modal -->
<div class="modal fade" id="staffViewModal" tabindex="-1" aria-labelledby="staffViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem; overflow: hidden;">
            <div class="modal-header bg-light border-0 py-3 px-4">
                <div class="d-flex align-items-center gap-3">
                    <div id="modalStaffAvatar" class="staff-avatar bg-success-subtle text-success fs-5">S</div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="modalStaffName">Staff Member</h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-secondary-subtle text-secondary" id="modalStaffCode">STF-0001</span>
                            <span class="badge bg-success-subtle text-success" id="modalStaffStatus">Active</span>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="modal-info-label">Assigned Role</div>
                        <div class="modal-info-value" id="modalStaffRole">-</div>
                    </div>
                    <div class="col-6">
                        <div class="modal-info-label">Shift Timing</div>
                        <div class="modal-info-value" id="modalStaffShift">-</div>
                    </div>
                    <div class="col-6">
                        <div class="modal-info-label">Primary Mobile</div>
                        <div class="modal-info-value" id="modalStaffPhone">-</div>
                    </div>
                    <div class="col-6">
                        <div class="modal-info-label">Alternate / WhatsApp</div>
                        <div class="modal-info-value text-success" id="modalStaffAltPhone">-</div>
                    </div>
                    <div class="col-6">
                        <div class="modal-info-label">Monthly Salary</div>
                        <div class="modal-info-value text-dark fw-bold" id="modalStaffSalary">-</div>
                    </div>
                    <div class="col-6">
                        <div class="modal-info-label">Date of Joining</div>
                        <div class="modal-info-value" id="modalStaffJoining">-</div>
                    </div>
                    <div class="col-12">
                        <div class="modal-info-label">Email Address</div>
                        <div class="modal-info-value" id="modalStaffEmail">-</div>
                    </div>
                    <div class="col-12">
                        <div class="modal-info-label">Aadhaar / ID Proof</div>
                        <div class="modal-info-value" id="modalStaffIdProof">-</div>
                    </div>
                    <div class="col-12">
                        <div class="modal-info-label">Residential Address</div>
                        <div class="modal-info-value" id="modalStaffAddress">-</div>
                    </div>
                    <div class="col-12">
                        <div class="modal-info-label">Internal Store Notes</div>
                        <div class="modal-info-value text-muted small fst-italic" id="modalStaffNotes">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0 px-4 py-3 d-flex justify-content-between">
                <a href="#" id="modalEditBtn" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit Staff
                </a>
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const staffModal = new bootstrap.Modal(document.getElementById('staffViewModal'));

    function viewStaffDetails(staff) {
        document.getElementById('modalStaffAvatar').textContent = (staff.name || 'S').charAt(0).toUpperCase();
        document.getElementById('modalStaffName').textContent = staff.name || '-';
        document.getElementById('modalStaffCode').textContent = staff.staff_code || '-';
        document.getElementById('modalStaffStatus').textContent = staff.status || 'Active';
        document.getElementById('modalStaffStatus').className = 'badge ' +
            (staff.status === 'Active' ? 'bg-success-subtle text-success' :
            (staff.status === 'On Leave' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-danger-subtle text-danger'));

        document.getElementById('modalStaffRole').textContent = staff.role || '-';
        document.getElementById('modalStaffShift').textContent = staff.shift_timing || '-';
        document.getElementById('modalStaffPhone').textContent = staff.phone || '-';
        document.getElementById('modalStaffAltPhone').textContent = staff.alternate_phone || 'None';
        document.getElementById('modalStaffSalary').textContent = '₹' + parseFloat(staff.salary || 0).toLocaleString('en-IN', {minimumFractionDigits: 2});
        document.getElementById('modalStaffJoining').textContent = staff.joining_date ? String(staff.joining_date).slice(0, 10) : '-';
        document.getElementById('modalStaffEmail').textContent = staff.email || 'None';
        document.getElementById('modalStaffIdProof').textContent = staff.id_proof_number || 'Not provided';
        document.getElementById('modalStaffAddress').textContent = staff.address || 'Local area';
        document.getElementById('modalStaffNotes').textContent = staff.notes || 'No notes added.';
        document.getElementById('modalEditBtn').href = `{{ url('/staff') }}/${staff.id}/edit`;
        staffModal.show();
    }

    function confirmDeleteStaff(staffId, staffName, staffCode) {
        Swal.fire({
            title: 'Remove Staff Member?',
            html: `Are you sure you want to remove <b>${staffName}</b> (<code>${staffCode}</code>) from Mahajan Karyana Store staff records?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fa-solid fa-trash-can me-1"></i> Yes, Remove Staff',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            reverseButtons: true,
            customClass: { popup: 'rounded-4 shadow-lg border-0' }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Removing Staff...',
                    text: 'Please wait while we update store records.',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                fetch(`{{ url('/staff') }}/${staffId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({ icon: 'success', title: 'Staff Removed', text: data.message, timer: 1600, showConfirmButton: false })
                            .then(() => window.location.reload());
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: data.message, confirmButtonColor: '#dc2626' });
                    }
                })
                .catch(() => {
                    Swal.fire({ icon: 'error', title: 'Connection Error', text: 'Failed to communicate with store server.', confirmButtonColor: '#dc2626' });
                });
            }
        });
    }
</script>
@endpush
