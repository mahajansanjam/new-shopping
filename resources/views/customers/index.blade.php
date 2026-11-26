@extends('layouts.app')

@section('title', 'Customer Directory & Khata | Mahajan Karyana Store')

@section('topbar')
<header class="app-topbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-light d-lg-none p-2 border" id="sidebarToggle" title="Toggle Navigation">
            <i class="fa-solid fa-bars fs-4"></i>
        </button>
        <div class="topbar-search">
            <form action="{{ route('customers.index') }}" method="GET" class="m-0">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Search customer, phone, code..." value="{{ $search }}">
            </form>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill d-none d-sm-inline-flex align-items-center gap-2">
            <span class="spinner-grow spinner-grow-sm text-success status-spinner-dot"></span>
            <span class="fw-bold small">Mahajan Karyana: OPEN 🏪</span>
        </span>

        <a href="{{ route('customers.create') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1 shadow-sm">
            <i class="fa-solid fa-user-plus me-1"></i> Add Customer
        </a>

        @include('partials.topbar-user-menu')
    </div>
</header>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">Customer Directory &amp; Khata 📒</h2>
        <p class="text-muted small mb-0">Manage customer accounts, monthly family ration profiles, delivery landmarks &amp; credit limits.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('customers.create') }}" class="btn btn-success rounded-pill px-3 fw-semibold shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> Add New Customer
        </a>
    </div>
</div>

<!-- Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-shop-metric border-start border-4 border-success">
            <span class="text-secondary small fw-bold text-uppercase">Total Customers</span>
            <h3 class="fw-bold text-dark mt-2 mb-0">{{ $totalCustomers }} Profiles</h3>
            <small class="text-muted">Registered neighborhood accounts</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-shop-metric border-start border-4 border-primary">
            <span class="text-secondary small fw-bold text-uppercase">Active Khata Accounts</span>
            <h3 class="fw-bold text-dark mt-2 mb-0">{{ $activeKhata }} Khatas</h3>
            <small class="text-muted">Monthly billing &amp; ration accounts</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-shop-metric border-start border-4 border-warning">
            <span class="text-secondary small fw-bold text-uppercase">Total Pending Udhar</span>
            <h3 class="fw-bold text-dark mt-2 mb-0">₹{{ number_format($totalUdhar, 2) }}</h3>
            <small class="text-muted">Current credit balance across all customers</small>
        </div>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="dashboard-card-wrap mb-4 p-3 bg-white">
    <form action="{{ route('customers.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search by name, phone, code, landmark..." value="{{ $search }}">
            </div>
        </div>
        <div class="col-md-4">
            <select class="form-select" name="khata_type" onchange="this.form.submit()">
                <option value="">All Khata Types</option>
                <option value="Regular Monthly" {{ $filterType === 'Regular Monthly' ? 'selected' : '' }}>Regular Monthly Khata</option>
                <option value="Daily Cash Buyer" {{ $filterType === 'Daily Cash Buyer' ? 'selected' : '' }}>Daily Cash Buyer</option>
                <option value="Commercial / Wholesale" {{ $filterType === 'Commercial / Wholesale' ? 'selected' : '' }}>Commercial / Wholesale</option>
                <option value="VIP Preferred" {{ $filterType === 'VIP Preferred' ? 'selected' : '' }}>VIP Preferred Customer</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-outline-success w-100 fw-semibold">Filter</button>
            @if(!empty($search) || !empty($filterType))
                <a href="{{ route('customers.index') }}" class="btn btn-light border" title="Clear Filters"><i class="fa-solid fa-xmark"></i></a>
            @endif
        </div>
    </form>
</div>

<!-- Customer Directory Table -->
<div class="dashboard-card-wrap">
    <div class="dashboard-card-header">
        <div>
            <h5 class="fw-bold text-dark mb-0">Registered Customers</h5>
            <small class="text-muted">Showing all customer profiles</small>
        </div>
        <span class="badge bg-light text-dark border">{{ $customers->count() }} Found</span>
    </div>
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th>Customer Details</th>
                    <th>Contact &amp; WhatsApp</th>
                    <th>Address &amp; Landmark</th>
                    <th>Khata Type &amp; Limit</th>
                    <th>Current Balance</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $cust)
                    @php
                        $waPhone = preg_replace('/[^0-9]/', '', $cust->alternate_phone ?: $cust->phone);
                    @endphp
                    <tr id="row-{{ $cust->id }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="customer-avatar-40">{{ strtoupper(substr($cust->name, 0, 1)) }}</div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $cust->name }}</div>
                                    <span class="badge bg-light text-secondary border fw-normal form-field-hint">{{ $cust->customer_code ?? 'CUST-' . $cust->id }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark"><i class="fa-solid fa-phone text-muted me-1"></i> {{ $cust->phone }}</div>
                            @if(!empty($cust->alternate_phone))
                                <small class="text-success d-block"><i class="fa-brands fa-whatsapp me-1"></i> {{ $cust->alternate_phone }}</small>
                            @endif
                        </td>
                        <td>
                            <div class="text-dark small text-truncate max-w-200">{{ $cust->address ?: 'Local' }}</div>
                            @if(!empty($cust->landmark))
                                <small class="text-muted"><i class="fa-solid fa-location-dot me-1"></i> {{ $cust->landmark }}</small>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $cust->khata_type }}</div>
                            <small class="text-muted">Limit: ₹{{ number_format($cust->credit_limit, 2) }}</small>
                        </td>
                        <td>
                            @if($cust->current_balance > 0)
                                <span class="badge bg-danger-subtle text-danger fs-6 fw-bold">₹{{ number_format($cust->current_balance, 2) }}</span>
                            @else
                                <span class="badge bg-success-subtle text-success fs-6 fw-bold">₹0.00</span>
                            @endif
                        </td>
                        <td>
                            @if($cust->status === 'Active')
                                <span class="badge bg-success-subtle text-success rounded-pill px-2">Active</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-2">Suspended</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a href="https://wa.me/91{{ $waPhone }}" target="_blank" class="btn btn-sm btn-outline-success" title="WhatsApp Customer">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                                <a href="{{ route('customers.edit', $cust) }}" class="btn btn-sm btn-outline-primary" title="Edit Customer">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        onclick="confirmDeleteCustomer({{ $cust->id }}, {{ \Illuminate\Support\Js::from($cust->name) }})"
                                        title="Delete Customer">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-user-slash fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            <div class="fw-bold text-dark mb-1">No Customers Found</div>
                            <p class="small text-muted mb-3">No customer records matching your search or filters.</p>
                            <a href="{{ route('customers.create') }}" class="btn btn-sm btn-success rounded-pill px-3">+ Add New Customer</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function confirmDeleteCustomer(customerId, customerName) {
        Swal.fire({
            title: 'Delete Customer?',
            html: `Are you sure you want to remove <b>${customerName}</b> from Mahajan Karyana Store directory?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fa-solid fa-trash-can me-1"></i> Yes, Delete Account',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`{{ url('/customers') }}/${customerId}`, {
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
                        Swal.fire({
                            icon: 'success',
                            title: 'Customer Deleted',
                            text: data.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            const row = document.getElementById('row-' + customerId);
                            if (row) row.remove();
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: data.message, confirmButtonColor: '#dc2626' });
                    }
                })
                .catch(() => {
                    Swal.fire({ icon: 'error', title: 'Server Error', text: 'Could not connect to delete customer.', confirmButtonColor: '#dc2626' });
                });
            }
        });
    }
</script>
@endpush
