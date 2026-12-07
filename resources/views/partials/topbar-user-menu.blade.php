@php
    $userName = Auth::user()->name ?? 'Store Owner';
    $userEmail = Auth::user()->email ?? 'owner@mahajankaryana.com';
@endphp
<div class="dropdown">
    <button class="btn btn-light border-0 d-flex align-items-center gap-2 p-1 rounded-pill" type="button" data-bs-toggle="dropdown">
        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold user-avatar-circle">
            {{ strtoupper(substr($userName, 0, 1)) }}
        </div>
    </button>
    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 mt-2">
        <li class="px-3 py-2 border-bottom">
            <div class="fw-bold text-dark">{{ $userName }}</div>
            <small class="text-muted">{{ $userEmail }}</small>
        </li>
        <li><a class="dropdown-item py-2" href="{{ route('messages.index') }}"><i class="fa-brands fa-whatsapp me-2 text-success"></i> 1-to-1 WhatsApp Chat</a></li>
        <li><a class="dropdown-item py-2" href="{{ route('staff.index') }}"><i class="fa-solid fa-user-group me-2 text-primary"></i> Staff Management</a></li>
        <li><a class="dropdown-item py-2" href="{{ route('customers.index') }}"><i class="fa-solid fa-users me-2 text-success"></i> Customer Khata</a></li>
        <li><a class="dropdown-item py-2" href="{{ route('mail.test') }}"><i class="fa-solid fa-envelope me-2 text-info"></i> Mailtrap Setup</a></li>
        <li><a class="dropdown-item py-2" href="{{ route('dashboard') }}#settings"><i class="fa-solid fa-gear me-2 text-secondary"></i> Store Settings</a></li>
        <li><hr class="dropdown-divider my-1"></li>
        <li><a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}"><i class="fa-solid fa-right-from-bracket me-2"></i> Log Out</a></li>
    </ul>
</div>
