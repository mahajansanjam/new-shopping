@extends('layouts.app')

@section('title', 'Mahajan Karyana Store | Store Dashboard & Sales Analytics')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('topbar')
<header class="app-topbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-light d-lg-none p-2 border" id="sidebarToggle" title="Toggle Navigation">
            <i class="fa-solid fa-bars fs-4"></i>
        </button>

        <div class="topbar-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Search Atta, Rice, Oil, Customer Khata...">
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill d-none d-sm-inline-flex align-items-center gap-2">
            <span class="spinner-grow spinner-grow-sm text-success status-spinner-dot"></span>
            <span class="fw-bold small">Mahajan Karyana: OPEN 🏪</span>
        </span>

        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill d-none d-md-inline-flex align-items-center gap-1">
            <i class="fa-solid fa-truck-fast"></i>
            <span class="fw-semibold small">Free Home Delivery</span>
        </span>

        <a href="{{ route('customers.create') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1 shadow-sm">
            <i class="fa-solid fa-user-plus"></i>
            <span class="d-none d-md-inline">Add Customer</span>
        </a>

        @include('partials.topbar-user-menu')
    </div>
</header>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">Mahajan Karyana Store 🌾</h2>
        <p class="text-muted small mb-0">Daily counter sales (Gullak), ration inventory, customer khata credit &amp; delivery tracking.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="text-muted small"><i class="fa-solid fa-calendar-days me-1"></i> {{ date('D, d M Y') }}</span>
        <button class="btn btn-outline-secondary btn-sm rounded-pill px-3" onclick="window.location.reload();">
            <i class="fa-solid fa-rotate-right me-1"></i> Refresh
        </button>
    </div>
</div>

<!-- Karyana KPI Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="card-shop-metric border-start border-4 border-success p-3 bg-white rounded-3 shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-bold text-uppercase">Today's Counter Sales</span>
                <div class="metric-icon-bubble bg-success-subtle text-success">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
            </div>
            <h3 class="fw-bold text-dark mb-1">₹{{ number_format($todayRevenue, 2) }}</h3>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success rounded-pill fw-semibold">
                    <i class="fa-solid fa-receipt me-1"></i> {{ $todayOrders }} Bills Cut
                </span>
                <small class="text-muted">UPI + Cash</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-shop-metric border-start border-4 border-primary p-3 bg-white rounded-3 shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-bold text-uppercase">7-Day Sales Turnover</span>
                <div class="metric-icon-bubble bg-primary-subtle text-primary">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
            </div>
            <h3 class="fw-bold text-dark mb-1">₹{{ number_format($weekRevenue, 2) }}</h3>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary-subtle text-primary rounded-pill fw-semibold">
                    <i class="fa-solid fa-bag-shopping me-1"></i> {{ $weekOrders }} Bills
                </span>
                <small class="text-muted">Avg ₹{{ number_format($avgBillValue, 0) }}/bill</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-shop-metric border-start border-4 border-warning p-3 bg-white rounded-3 shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-bold text-uppercase">Customer Khata (Udhar)</span>
                <div class="metric-icon-bubble bg-warning-subtle text-warning">
                    <i class="fa-solid fa-book-bookmark"></i>
                </div>
            </div>
            <h3 class="fw-bold text-dark mb-1">₹{{ number_format($totalKhataBalance, 2) }}</h3>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('customers.index') }}" class="badge bg-warning-subtle text-warning-emphasis text-decoration-none rounded-pill fw-semibold">
                    <i class="fa-solid fa-users me-1"></i> {{ $totalCustomers }} Customers
                </a>
                <small class="text-muted">Pending recovery</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-shop-metric border-start border-4 border-danger p-3 bg-white rounded-3 shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-bold text-uppercase">Ration Stock Alert</span>
                <div class="metric-icon-bubble bg-danger-subtle text-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <h3 class="fw-bold text-dark mb-1">{{ $lowStockCount }} Items Low</h3>
            <div class="d-flex align-items-center gap-2">
                <span class="badge {{ $lowStockCount > 0 ? 'bg-danger text-white' : 'bg-success-subtle text-success' }} rounded-pill fw-semibold">
                    <i class="{{ $lowStockCount > 0 ? 'fa-solid fa-arrow-down' : 'fa-solid fa-check' }} me-1"></i>
                    {{ $lowStockCount > 0 ? 'Reorder Needed' : 'Healthy' }}
                </span>
                <small class="text-muted">Items &le; 10 units</small>
            </div>
        </div>
    </div>
</div>

<!-- Sales Graph & Highlights -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="dashboard-card-wrap p-4 bg-white rounded-3 shadow-sm border">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-0">Store Sales Turnover &amp; Daily Orders 📈</h5>
                    <p class="text-muted small mb-0">Daily counter turnover (₹) &amp; completed grocery bills for Mahajan Karyana</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fw-bold">
                        <i class="fa-solid fa-wallet me-1"></i> 7-Day: ₹{{ number_format($weekRevenue, 0) }}
                    </span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 fw-bold">
                        <i class="fa-solid fa-receipt me-1"></i> {{ $weekOrders }} Bills
                    </span>
                </div>
            </div>
            <div class="chart-container-310">
                <canvas id="karyanaSalesChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="dashboard-card-wrap p-0 bg-white rounded-3 shadow-sm border overflow-hidden h-100 d-flex flex-column">
            <div class="p-3 bg-light border-bottom d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="fw-bold text-dark mb-0">Sales Highlights &amp; Summary 💵</h6>
                    <small class="text-muted">Total sale &amp; counter earnings</small>
                </div>
                <span class="badge bg-success text-white rounded-pill px-2.5 py-1 small">Live Store</span>
            </div>

            <div class="p-3 flex-grow-1 d-flex flex-column justify-content-around">
                <div class="sales-highlight-row">
                    <div class="d-flex align-items-center gap-2">
                        <div class="sales-stat-icon bg-success-subtle text-success"><i class="fa-solid fa-sun"></i></div>
                        <div>
                            <div class="fw-bold text-dark small">Today's Sales</div>
                            <small class="text-muted">{{ $todayOrders }} bills cut</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-success fs-6">₹{{ number_format($todayRevenue, 2) }}</div>
                        <small class="text-muted">Gullak + UPI</small>
                    </div>
                </div>

                <div class="sales-highlight-row">
                    <div class="d-flex align-items-center gap-2">
                        <div class="sales-stat-icon bg-secondary-subtle text-secondary"><i class="fa-solid fa-calendar-day"></i></div>
                        <div>
                            <div class="fw-bold text-dark small">Yesterday's Sales</div>
                            <small class="text-muted">{{ $yesterdayOrders }} bills cut</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-dark fs-6">₹{{ number_format($yesterdayRevenue, 2) }}</div>
                        <small class="text-muted">{{ ($salesGrowthPercent >= 0 ? '+' : '') . $salesGrowthPercent }}% today</small>
                    </div>
                </div>

                <div class="sales-highlight-row">
                    <div class="d-flex align-items-center gap-2">
                        <div class="sales-stat-icon bg-primary-subtle text-primary"><i class="fa-solid fa-calendar-week"></i></div>
                        <div>
                            <div class="fw-bold text-dark small">This Week's Turnover</div>
                            <small class="text-muted">{{ $weekOrders }} customer bills</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-primary fs-6">₹{{ number_format($weekRevenue, 2) }}</div>
                        <small class="text-muted">7-day gross</small>
                    </div>
                </div>

                <div class="sales-highlight-row">
                    <div class="d-flex align-items-center gap-2">
                        <div class="sales-stat-icon bg-warning-subtle text-warning-emphasis"><i class="fa-solid fa-coins"></i></div>
                        <div>
                            <div class="fw-bold text-dark small">{{ date('F') }} Monthly Total</div>
                            <small class="text-muted">{{ $monthOrders }} orders</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-dark fs-6">₹{{ number_format($monthRevenue, 2) }}</div>
                        <small class="text-muted">Monthly</small>
                    </div>
                </div>

                <div class="sales-highlight-row">
                    <div class="d-flex align-items-center gap-2">
                        <div class="sales-stat-icon bg-info-subtle text-info"><i class="fa-solid fa-star"></i></div>
                        <div>
                            <div class="fw-bold text-dark small">Peak Day &amp; Avg Bill</div>
                            <small class="text-muted">{{ $bestDayName }}</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-info fs-6">₹{{ number_format($maxDaySale, 0) }} peak</div>
                        <small class="text-muted">₹{{ number_format($avgBillValue, 0) }} avg/bill</small>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-light border-top">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small fw-bold text-secondary text-uppercase form-field-hint">Payment Modes</span>
                    <span class="small text-muted form-field-hint">UPI vs Cash Gullak</span>
                </div>
                <div class="d-flex flex-wrap gap-1">
                    @forelse($paymentSplit as $pm)
                        <span class="badge bg-white text-dark border rounded-pill px-2 py-1 form-field-hint">
                            <i class="fa-solid fa-circle text-success me-1 fs-dot-5"></i>
                            {{ $pm->payment_method }}: <strong>₹{{ number_format($pm->total, 0) }}</strong>
                        </span>
                    @empty
                        <span class="badge bg-white text-secondary border">UPI &amp; Cash active</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent POS Bills & Category Breakdown -->
<div class="row g-4 mb-4">
    <div class="col-lg-8" id="orders">
        <div class="dashboard-card-wrap bg-white rounded-3 shadow-sm border overflow-hidden">
            <div class="dashboard-card-header d-flex justify-content-between align-items-center p-3 border-bottom">
                <div>
                    <h5 class="fw-bold text-dark mb-0">Recent Counter Bills &amp; POS Sales 🧾</h5>
                    <small class="text-muted">Live grocery billing and cash receipts</small>
                </div>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1">
                    <i class="fa-solid fa-circle-check me-1"></i> {{ $totalOrders }} Bills Recorded
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-custom mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Bill / Order #</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Bill Total</th>
                            <th>Payment Mode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $ord)
                            <tr>
                                <td>
                                    <span class="fw-bold text-dark">{{ $ord->order_no }}</span>
                                    <small class="text-muted d-block form-field-hint">
                                        {{ $ord->created_at ? $ord->created_at->format('d M, h:i A') : '' }}
                                    </small>
                                </td>
                                <td><div class="fw-semibold text-dark">{{ $ord->customer_name }}</div></td>
                                <td><span class="badge bg-light text-secondary border">{{ $ord->items_count }} grocery items</span></td>
                                <td><span class="fw-bold text-success fs-6">₹{{ number_format($ord->total_amount, 2) }}</span></td>
                                <td>
                                    <span class="badge bg-light text-dark border small fw-normal">
                                        <i class="fa-solid fa-credit-card text-muted me-1"></i> {{ $ord->payment_method }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 small">
                                        <i class="fa-solid fa-check me-1"></i> {{ $ord->order_status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No counter sales recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="dashboard-card-wrap p-4 bg-white rounded-3 shadow-sm border h-100 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-0">Ration Categories</h5>
                    <p class="text-muted small mb-0">Inventory item distribution</p>
                </div>
                <div class="sales-stat-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-basket-shopping"></i>
                </div>
            </div>
            <div class="chart-container-220">
                <canvas id="karyanaCategoryChart"></canvas>
            </div>
            <div class="mt-3 pt-2 border-top">
                <div class="row g-1 text-center small">
                    @php $catColors = ['#16a34a', '#f59e0b', '#0284c7', '#8b5cf6', '#ef4444', '#64748b']; @endphp
                    @foreach($catLabels as $idx => $cLabel)
                        <div class="col-6 text-start p-1">
                            <span class="d-inline-block rounded-circle me-1 dot-8" style="background: {{ $catColors[$idx % count($catColors)] }};"></span>
                            <span class="text-dark fw-semibold fs-75">{{ $cLabel }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Khata Directory & Low Stock Inventory -->
<div class="row g-4">
    <div class="col-lg-7" id="leadsSection">
        <div class="dashboard-card-wrap bg-white rounded-3 shadow-sm border">
            <div class="dashboard-card-header d-flex justify-content-between align-items-center p-3 border-bottom">
                <div>
                    <h5 class="fw-bold text-dark mb-0">Customer Khata &amp; Ration Accounts 📒</h5>
                    <small class="text-muted">Monthly ration lists &amp; credit book entries</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">View All</a>
                    <a href="{{ route('customers.create') }}" class="btn btn-outline-success btn-sm rounded-pill px-3">+ Add Customer</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-custom mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Customer</th>
                            <th>Ration Items / List</th>
                            <th>Khata Balance (₹)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCustomers as $cust)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="customer-avatar-36">{{ strtoupper(substr($cust->name ?? 'C', 0, 1)) }}</div>
                                        <div>
                                            <div class="fw-bold text-dark lh-1">{{ $cust->name }}</div>
                                            <small class="text-muted fs-75">{{ $cust->phone }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="fw-medium text-dark small">{{ $cust->ration_preferences ?: 'General Ration' }}</span></td>
                                <td><span class="fw-bold text-danger">₹{{ number_format((float) ($cust->current_balance ?? 0), 2) }}</span></td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 small">{{ $cust->status ?? 'Active' }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No customer khata records yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5" id="inventory">
        <div class="dashboard-card-wrap bg-white rounded-3 shadow-sm border">
            <div class="dashboard-card-header d-flex justify-content-between align-items-center p-3 border-bottom">
                <div>
                    <h5 class="fw-bold text-dark mb-0">Karyana Stock &amp; Ration</h5>
                    <small class="text-muted">Inventory tracking for grocery essentials</small>
                </div>
                <span class="badge bg-light text-secondary border px-2 py-1">Inventory</span>
            </div>
            <div class="table-responsive">
                <table class="table table-custom mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Item Name</th>
                            <th>Price (₹)</th>
                            <th>Stock Left</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($productList as $prod)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark small">{{ $prod->name }}</div>
                                    <small class="text-muted form-field-hint">{{ $prod->category }}</small>
                                </td>
                                <td><span class="fw-bold text-dark">₹{{ number_format($prod->price, 2) }}</span></td>
                                <td>
                                    @if($prod->stock_qty <= 10)
                                        <span class="badge bg-danger text-white rounded-pill px-2">Only {{ $prod->stock_qty }} Left</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success rounded-pill px-2">{{ $prod->stock_qty }} Units</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No products found in inventory.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctxKaryana = document.getElementById('karyanaSalesChart').getContext('2d');
    const greenGradient = ctxKaryana.createLinearGradient(0, 0, 0, 280);
    greenGradient.addColorStop(0, 'rgba(22, 163, 74, 0.28)');
    greenGradient.addColorStop(1, 'rgba(22, 163, 74, 0.01)');

    new Chart(ctxKaryana, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Counter Sales (₹)',
                    data: @json($chartSales),
                    borderColor: '#16a34a',
                    backgroundColor: greenGradient,
                    fill: true,
                    tension: 0.35,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#16a34a',
                    pointBorderWidth: 2.5,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    yAxisID: 'y'
                },
                {
                    label: 'Bills Cut (Orders)',
                    data: @json($chartOrders),
                    borderColor: '#0284c7',
                    backgroundColor: 'rgba(2, 132, 199, 0.15)',
                    borderDash: [5, 5],
                    fill: false,
                    tension: 0.3,
                    borderWidth: 2,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#0284c7',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: { boxWidth: 12, usePointStyle: true, font: { family: "'Plus Jakarta Sans', sans-serif", weight: '600' } }
                },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.92)',
                    padding: 12,
                    titleFont: { size: 13, weight: '700' },
                    bodyFont: { size: 12 },
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            if (context.dataset.yAxisID === 'y') {
                                return ' 💵 Sales: ₹' + context.parsed.y.toLocaleString('en-IN', {minimumFractionDigits: 2});
                            }
                            return ' 🧾 Bills: ' + context.parsed.y + ' orders completed';
                        }
                    }
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        callback: value => '₹' + (value >= 1000 ? (value / 1000).toFixed(0) + 'k' : value),
                        font: { family: "'Plus Jakarta Sans', sans-serif" }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    grid: { drawOnChartArea: false },
                    ticks: {
                        stepSize: 2,
                        callback: value => value + ' bills',
                        font: { family: "'Plus Jakarta Sans', sans-serif" }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", weight: '600' } }
                }
            }
        }
    });

    const ctxCat = document.getElementById('karyanaCategoryChart').getContext('2d');
    new Chart(ctxCat, {
        type: 'doughnut',
        data: {
            labels: @json($catLabels),
            datasets: [{
                data: @json($catCounts),
                backgroundColor: ['#16a34a', '#f59e0b', '#0284c7', '#8b5cf6', '#ef4444', '#64748b'],
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: context => ' ' + context.label + ': ' + context.parsed + ' items in stock'
                    }
                }
            }
        }
    });
</script>
@endpush
