@php
    $userName = Auth::user()->name ?? 'Store Owner';
    $userRole = ucfirst(Auth::user()->role ?? 'Admin');
    $unreadDirectCount = Auth::check()
        ? \App\Models\DirectMessage::where('receiver_id', Auth::id())
            ->where('deleted_by_receiver', false)
            ->whereNull('read_at')
            ->count()
        : 0;
@endphp

<aside class="app-sidebar" id="appSidebar">
    <div>
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}" class="brand-logo-container">
                <div class="brand-icon-box sidebar-brand-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </div>
                <div class="brand-name-group">
                    <h4 class="text-dark fs-5 fw-bold mb-0">Mahajan Karyana</h4>
                    <span class="text-success fw-bold brand-tagline">KARYANA &amp; GROCERY CRM</span>
                </div>
            </a>
        </div>

        <div class="sidebar-menu">
            <div class="sidebar-heading">Main Overview</div>
            <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-shop text-success"></i>
                <span>Store Dashboard</span>
            </a>

            <div class="sidebar-heading mt-2">Khata &amp; Customers</div>
            <a href="{{ route('customers.index') }}" class="nav-link-custom {{ request()->routeIs('customers.index', 'customers.edit') ? 'active' : '' }}">
                <i class="fa-solid fa-users text-success"></i>
                <span>Customer Directory &amp; Khata</span>
                <span class="badge bg-success-subtle text-success rounded-pill ms-auto small">Live</span>
            </a>
            <a href="{{ route('customers.create') }}" class="nav-link-custom {{ request()->routeIs('customers.create') ? 'active' : '' }}">
                <i class="fa-solid fa-user-plus text-warning"></i>
                <span>Add New Customer</span>
            </a>
            <a href="{{ route('aadhaar.index') }}" class="nav-link-custom {{ request()->routeIs('aadhaar.index') ? 'active' : '' }}">
                <i class="fa-solid fa-camera-retro text-danger"></i>
                <span>Aadhaar Live KYC</span>
                <span class="badge bg-danger text-white rounded-pill ms-auto small badge-camera-micro">Camera</span>
            </a>

            <div class="sidebar-heading mt-2">Ration &amp; Stock Inventory</div>
            <a href="{{ route('dashboard') }}#inventory" class="nav-link-custom">
                <i class="fa-solid fa-boxes-stacked text-info"></i>
                <span>Grocery &amp; Ration Stock</span>
            </a>
            <a href="{{ route('dashboard') }}#orders" class="nav-link-custom">
                <i class="fa-solid fa-receipt text-primary"></i>
                <span>Counter Bills &amp; POS</span>
            </a>

            <div class="sidebar-heading mt-2">Team &amp; Shop Management</div>
            <a href="{{ route('messages.index') }}" class="nav-link-custom {{ request()->routeIs('messages.*') ? 'active' : '' }}">
                <i class="fa-brands fa-whatsapp text-success"></i>
                <span>1-to-1 WhatsApp Chat</span>
                @if($unreadDirectCount > 0)
                    <span class="badge bg-success text-white rounded-pill ms-auto small" id="sidebarChatUnreadBadge">{{ $unreadDirectCount }}</span>
                @else
                    <span class="badge bg-success text-white rounded-pill ms-auto small d-none" id="sidebarChatUnreadBadge">0</span>
                @endif
            </a>
            <a href="{{ route('staff.index') }}" class="nav-link-custom {{ request()->routeIs('staff.index', 'staff.edit') ? 'active' : '' }}">
                <i class="fa-solid fa-user-group text-secondary"></i>
                <span>Staff &amp; Delivery Boys</span>
            </a>
            <a href="{{ route('staff.create') }}" class="nav-link-custom {{ request()->routeIs('staff.create') ? 'active' : '' }}">
                <i class="fa-solid fa-user-plus text-primary"></i>
                <span>Add Staff Member</span>
            </a>
            <a href="{{ route('mail.test') }}" class="nav-link-custom {{ request()->routeIs('mail.test') ? 'active' : '' }}">
                <i class="fa-solid fa-envelope-open-text text-info"></i>
                <span>Mailtrap Setup &amp; Test</span>
            </a>
            <a href="{{ route('dashboard') }}#settings" class="nav-link-custom">
                <i class="fa-solid fa-gear text-muted"></i>
                <span>Store Settings</span>
            </a>
        </div>
    </div>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light border">
            <div class="d-flex align-items-center gap-2 overflow-hidden">
                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold sidebar-user-avatar">
                    {{ strtoupper(substr($userName, 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="fw-bold text-dark text-truncate small lh-1">{{ $userName }}</div>
                    <span class="badge bg-success-subtle text-success p-0 sidebar-user-role-badge">{{ $userRole }}</span>
                </div>
            </div>
            <a href="{{ route('logout') }}" class="text-secondary p-1 rounded hover-bg" title="Logout">
                <i class="fa-solid fa-right-from-bracket fs-5 text-danger"></i>
            </a>
        </div>
    </div>
</aside>

@unless(request()->routeIs('messages.*'))
    @include('partials.help-chat-widget')
@endunless
