@extends('seller.layouts.app')

@section('title', 'Seller Dashboard')
@section('page_title', 'Seller Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Small Stats Cards -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3 id="today-orders-count">{{ $stats['today_orders'] }}</h3>
                    <p>Today's Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <a href="{{ route('seller.orders.index') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3 id="total-earnings">Rp {{ number_format($stats['total_earnings'], 0, ',', '.') }}</h3>
                    <p>Total Earnings</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <a href="{{ route('seller.payouts.index') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3 id="pending-orders-count">{{ $stats['pending_orders'] }}</h3>
                    <p>Pending Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <a href="{{ route('seller.orders.pending') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3 id="total-products-count">{{ $stats['total_products'] }}</h3>
                    <p>Total Products</p>
                </div>
                <div class="icon">
                    <i class="fas fa-box"></i>
                </div>
                <a href="{{ route('seller.products.index') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row">
        <!-- Sales Chart -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Sales Overview (Last 30 Days)</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="salesChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats & Actions -->
        <div class="col-md-4">
            <!-- Store Rating -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Store Rating</h3>
                </div>
                <div class="card-body text-center">
                    <div class="rating-display mb-3">
                        <h1 class="text-warning">
                            <i class="fas fa-star"></i> {{ number_format($stats['store_rating'], 1) }}
                        </h1>
                        <p class="text-muted">Based on {{ $stats['total_reviews'] }} reviews</p>
                    </div>
                    <div class="progress-group">
                        5 Stars
                        <span class="float-right"><b>{{ $stats['rating_breakdown'][5] ?? 0 }}</b>/{{ $stats['total_reviews'] }}</span>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-success" style="width: {{ ($stats['rating_breakdown'][5] ?? 0) / max($stats['total_reviews'], 1) * 100 }}%"></div>
                        </div>
                    </div>
                    <div class="progress-group">
                        4 Stars
                        <span class="float-right"><b>{{ $stats['rating_breakdown'][4] ?? 0 }}</b>/{{ $stats['total_reviews'] }}</span>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-primary" style="width: {{ ($stats['rating_breakdown'][4] ?? 0) / max($stats['total_reviews'], 1) * 100 }}%"></div>
                        </div>
                    </div>
                    <div class="progress-group">
                        3 Stars
                        <span class="float-right"><b>{{ $stats['rating_breakdown'][3] ?? 0 }}</b>/{{ $stats['total_reviews'] }}</span>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-info" style="width: {{ ($stats['rating_breakdown'][3] ?? 0) / max($stats['total_reviews'], 1) * 100 }}%"></div>
                        </div>
                    </div>
                    <div class="progress-group">
                        2 Stars
                        <span class="float-right"><b>{{ $stats['rating_breakdown'][2] ?? 0 }}</b>/{{ $stats['total_reviews'] }}</span>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-warning" style="width: {{ ($stats['rating_breakdown'][2] ?? 0) / max($stats['total_reviews'], 1) * 100 }}%"></div>
                        </div>
                    </div>
                    <div class="progress-group">
                        1 Star
                        <span class="float-right"><b>{{ $stats['rating_breakdown'][1] ?? 0 }}</b>/{{ $stats['total_reviews'] }}</span>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-danger" style="width: {{ ($stats['rating_breakdown'][1] ?? 0) / max($stats['total_reviews'], 1) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body p-0">
                    <ul class="nav nav-pills flex-column">
                        <li class="nav-item">
                            <a href="{{ route('seller.products.create') }}" class="nav-link">
                                <i class="fas fa-plus mr-2 text-success"></i> Add New Product
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.orders.pending') }}" class="nav-link">
                                <i class="fas fa-clock mr-2 text-warning"></i> Process Pending Orders
                                <span class="badge badge-warning float-right">{{ $stats['pending_orders'] }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.payouts.index') }}" class="nav-link">
                                <i class="fas fa-wallet mr-2 text-info"></i> Request Payout
                                <span class="badge badge-info float-right">Rp {{ number_format($stats['available_balance'], 0, ',', '.') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.products.reviews') }}" class="nav-link">
                                <i class="fas fa-star mr-2 text-warning"></i> View Reviews
                                <span class="badge badge-warning float-right">{{ $stats['pending_reviews'] }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Top Products -->
    <div class="row">
        <!-- Recent Orders -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Orders</h3>
                    <div class="card-tools">
                        <a href="{{ route('seller.orders.index') }}" class="btn btn-sm btn-primary">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('seller.orders.show', $order) }}" class="font-weight-bold">
                                            #{{ $order->order_no }}
                                        </a>
                                    </td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge badge-{{ $order->status === 'pending' ? 'warning' : ($order->status === 'completed' ? 'success' : 'info') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('seller.orders.show', $order) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-shopping-bag fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">No orders yet</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Top Selling Products</h3>
                    <div class="card-tools">
                        <a href="{{ route('seller.products.index') }}" class="btn btn-sm btn-primary">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Sold</th>
                                    <th>Stock</th>
                                    <th>Rating</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topProducts as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($product->images && count($product->images) > 0)
                                            <img src="{{ asset('storage/' . $product->images[0]) }}"
                                                 alt="{{ $product->name }}"
                                                 class="img-size-50 mr-3 img-circle">
                                            @else
                                            <div class="img-size-50 mr-3 bg-secondary d-flex align-items-center justify-content-center img-circle">
                                                <i class="fas fa-box text-white"></i>
                                            </div>
                                            @endif
                                            <div>
                                                <div class="font-weight-bold">{{ Str::limit($product->name, 20) }}</div>
                                                <small class="text-muted">{{ $product->sku }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($product->base_price, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge badge-success">{{ $product->sold_count }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $product->stock_quantity > 10 ? 'success' : ($product->stock_quantity > 0 ? 'warning' : 'danger') }}">
                                            {{ $product->stock_quantity }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star{{ $i <= $product->average_rating ? ' text-warning' : ' text-muted' }}"></i>
                                            @endfor
                                            <small class="text-muted">({{ number_format($product->average_rating, 1) }})</small>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-box fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">No products yet</p>
                                        <a href="{{ route('seller.products.create') }}" class="btn btn-success btn-sm">
                                            <i class="fas fa-plus mr-1"></i> Add Your First Product
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Metrics -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Store Performance Metrics</h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 col-6">
                            <div class="info-box bg-gradient-info">
                                <span class="info-box-icon"><i class="fas fa-shopping-cart"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Conversion Rate</span>
                                    <span class="info-box-number">{{ number_format($stats['conversion_rate'], 1) }}%</span>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: {{ $stats['conversion_rate'] }}%"></div>
                                    </div>
                                    <span class="progress-description">
                                        {{ $stats['total_orders'] }} orders from {{ $stats['total_visitors'] }} visitors
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="info-box bg-gradient-success">
                                <span class="info-box-icon"><i class="fas fa-dollar-sign"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Average Order Value</span>
                                    <span class="info-box-number">Rp {{ number_format($stats['average_order_value'], 0, ',', '.') }}</span>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 70%"></div>
                                    </div>
                                    <span class="progress-description">
                                        Last 30 days average
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="info-box bg-gradient-warning">
                                <span class="info-box-icon"><i class="fas fa-undo"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Return Rate</span>
                                    <span class="info-box-number">{{ number_format($stats['return_rate'], 1) }}%</span>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: {{ $stats['return_rate'] }}%"></div>
                                    </div>
                                    <span class="progress-description">
                                        {{ $stats['return_orders'] }} returns
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="info-box bg-gradient-danger">
                                <span class="info-box-icon"><i class="fas fa-truck"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Shipping Time</span>
                                    <span class="info-box-number">{{ $stats['avg_shipping_time'] }} days</span>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 85%"></div>
                                    </div>
                                    <span class="progress-description">
                                        Average delivery time
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: @json($salesData['dates']),
                datasets: [{
                    label: 'Sales (Rp)',
                    data: @json($salesData['sales']),
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Sales: Rp ' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Update stats every 30 seconds
        function updateStats() {
            fetch('{{ route("seller.dashboard.stats") }}')
                .then(response => response.json())
                .then(data => {
                    // Update counters
                    document.getElementById('today-orders-count').textContent = data.today_orders;
                    document.getElementById('total-earnings').textContent = 'Rp ' + data.total_earnings.toLocaleString();
                    document.getElementById('pending-orders-count').textContent = data.pending_orders;
                    document.getElementById('total-products-count').textContent = data.total_products;

                    // Update sidebar counters
                    const sidebarPending = document.getElementById('sidebar-pending-orders');
                    if (sidebarPending) {
                        sidebarPending.textContent = data.pending_orders;
                    }
                })
                .catch(error => console.error('Error updating stats:', error));
        }

        // Update every 30 seconds
        setInterval(updateStats, 30000);

        // Auto refresh recent data every 2 minutes
        setInterval(() => {
            location.reload();
        }, 120000);
    });
</script>
@endpush

@push('styles')
<style>
    .rating-display h1 {
        font-size: 3rem;
        margin-bottom: 0.5rem;
    }

    .progress-group {
        margin-bottom: 1rem;
    }

    .img-size-50 {
        width: 50px;
        height: 50px;
        object-fit: cover;
    }

    .info-box {
        border-radius: 10px;
        margin-bottom: 0;
    }

    .info-box-icon {
        border-radius: 10px 0 0 10px;
    }

    .table td {
        vertical-align: middle;
    }
</style>
@endpush
