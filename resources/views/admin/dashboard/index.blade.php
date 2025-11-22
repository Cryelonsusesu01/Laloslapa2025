@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Quick Stats Row -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ number_format($stats['total_orders']) }}</h3>
                    <p>Total Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
                    <p>Total Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <a href="{{ route('admin.finance.sales-report') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ number_format($stats['total_products']) }}</h3>
                    <p>Total Products</p>
                </div>
                <div class="icon">
                    <i class="fas fa-box"></i>
                </div>
                <a href="{{ route('admin.products.index') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ number_format($stats['total_users']) }}</h3>
                    <p>Total Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('admin.users.buyers') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Second Row Stats -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ number_format($stats['pending_orders']) }}</h3>
                    <p>Pending Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <a href="{{ route('admin.orders.pending') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ number_format($stats['total_sellers']) }}</h3>
                    <p>Verified Sellers</p>
                </div>
                <div class="icon">
                    <i class="fas fa-store"></i>
                </div>
                <a href="{{ route('admin.users.sellers') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-dark">
                <div class="inner">
                    <h3>{{ $notifications['pending_reviews'] }}</h3>
                    <p>Pending Reviews</p>
                </div>
                <div class="icon">
                    <i class="fas fa-star"></i>
                </div>
                <a href="{{ route('admin.products.reviews.pending') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-indigo">
                <div class="inner">
                    <h3>{{ $notifications['refund_requests'] }}</h3>
                    <p>Refund Requests</p>
                </div>
                <div class="icon">
                    <i class="fas fa-undo"></i>
                </div>
                <a href="{{ route('admin.orders.refunds.index') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Charts and Main Content Row -->
    <div class="row">
        <!-- Sales Chart -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title">Sales Overview (Last 30 Days)</h3>
                        <div class="card-tools">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-period="7days">7 Days</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary active" data-period="30days">30 Days</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-period="90days">90 Days</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="position-relative mb-4">
                        <canvas id="sales-chart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications and Quick Actions -->
        <div class="col-lg-4">
            <!-- Notifications -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bell mr-2"></i>
                        Recent Notifications
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-danger">{{ array_sum($notifications) }} New</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <ul class="nav nav-pills flex-column">
                        @if($notifications['pending_reviews'] > 0)
                        <li class="nav-item">
                            <a href="{{ route('admin.products.reviews.pending') }}" class="nav-link">
                                <i class="fas fa-star text-warning mr-2"></i>
                                {{ $notifications['pending_reviews'] }} Pending Reviews
                                <span class="float-right text-warning">
                                    <i class="fas fa-exclamation-circle"></i>
                                </span>
                            </a>
                        </li>
                        @endif

                        @if($notifications['refund_requests'] > 0)
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.refunds') }}" class="nav-link">
                                <i class="fas fa-undo text-info mr-2"></i>
                                {{ $notifications['refund_requests'] }} Refund Requests
                                <span class="float-right text-info">
                                    <i class="fas fa-exclamation-circle"></i>
                                </span>
                            </a>
                        </li>
                        @endif

                        @if($notifications['pending_payouts'] > 0)
                        <li class="nav-item">
                            <a href="{{ route('admin.finance.payouts') }}" class="nav-link">
                                <i class="fas fa-wallet text-success mr-2"></i>
                                {{ $notifications['pending_payouts'] }} Pending Payouts
                                <span class="float-right text-success">
                                    <i class="fas fa-exclamation-circle"></i>
                                </span>
                            </a>
                        </li>
                        @endif

                        @if($notifications['support_tickets'] > 0)
                        <li class="nav-item">
                            <a href="{{ route('admin.support.tickets') }}" class="nav-link">
                                <i class="fas fa-ticket-alt text-danger mr-2"></i>
                                {{ $notifications['support_tickets'] }} Support Tickets
                                <span class="float-right text-danger">
                                    <i class="fas fa-exclamation-circle"></i>
                                </span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('admin.notifications.history') }}" class="btn btn-sm btn-default">
                        View All Notifications
                    </a>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-2"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <a href="{{ route('admin.products.create') }}" class="btn btn-app bg-success">
                                <i class="fas fa-plus"></i> Add Product
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="{{ route('admin.promotions.vouchers') }}" class="btn btn-app bg-info">
                                <i class="fas fa-ticket-alt"></i> Create Voucher
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="{{ route('admin.reports.sales') }}" class="btn btn-app bg-warning">
                                <i class="fas fa-chart-bar"></i> Generate Report
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="{{ route('admin.system.backup') }}" class="btn btn-app bg-danger">
                                <i class="fas fa-download"></i> Backup Data
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders and Top Products Row -->
    <div class="row">
        <!-- Recent Orders -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title">Recent Orders</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-tool btn-sm">
                            View All
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                        <thead>
                            <tr>
                                <th>Order No</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}">
                                        {{ $order->order_no }}
                                    </a>
                                </td>
                                <td>{{ $order->user->name }}</td>
                                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title">Top Selling Products</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.reports.products') }}" class="btn btn-tool btn-sm">
                            View All
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Sold</th>
                                <th>Rating</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topProducts as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $product->images[0] ?? '/admin/img/default-product.png' }}"
                                             alt="{{ $product->name }}"
                                             class="img-size-50 mr-3 img-circle">
                                        <div>
                                            <div class="font-weight-bold">{{ Str::limit($product->name, 30) }}</div>
                                            <small class="text-muted">{{ $product->seller->shop_name ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($product->base_price, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-success">{{ $product->sold_count }}</span>
                                </td>
                                <td>
                                    <div class="text-warning">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= floor($product->average_rating))
                                                <i class="fas fa-star"></i>
                                            @elseif($i - 0.5 <= $product->average_rating)
                                                <i class="fas fa-star-half-alt"></i>
                                            @else
                                                <i class="far fa-star"></i>
                                            @endif
                                        @endfor
                                        <small class="text-muted">({{ number_format($product->average_rating, 1) }})</small>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Sellers Row -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Top Sellers</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.reports.sellers') }}" class="btn btn-tool">
                            View All
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($topSellers as $seller)
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-store"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">{{ $seller->shop_name }}</span>
                                    <span class="info-box-number">
                                        Rp {{ number_format($seller->total_sales * 1000, 0, ',', '.') }}
                                    </span>
                                    <div class="progress">
                                        <div class="progress-bar bg-info" style="width: {{ ($seller->total_sales / ($topSellers->first()->total_sales ?: 1)) * 100 }}%"></div>
                                    </div>
                                    <small class="text-muted">
                                        {{ $seller->products_count }} Products •
                                        <span class="text-warning">
                                            <i class="fas fa-star"></i> {{ number_format($seller->rating_avg, 1) }}
                                        </span>
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .small-box {
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    .small-box:hover {
        transform: translateY(-5px);
    }
    .btn-app {
        border-radius: 10px;
        margin: 0;
        width: 100%;
    }
    .info-box {
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize sales chart
        initSalesChart('30days');

        // Period selector
        $('[data-period]').on('click', function() {
            $('[data-period]').removeClass('active');
            $(this).addClass('active');
            const period = $(this).data('period');
            initSalesChart(period);
        });

        function initSalesChart(period) {
            $.ajax({
                url: '{{ route("admin.dashboard.chart-data") }}',
                method: 'GET',
                data: { period: period },
                success: function(response) {
                    drawSalesChart(response);
                },
                error: function(xhr) {
                    console.error('Error loading chart data:', xhr);
                }
            });
        }

        function drawSalesChart(data) {
            const ctx = document.getElementById('sales-chart').getContext('2d');

            // Destroy existing chart if it exists
            if (window.salesChart instanceof Chart) {
                window.salesChart.destroy();
            }

            window.salesChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.dates,
                    datasets: [
                        {
                            label: 'Sales (Rp)',
                            data: data.sales,
                            borderColor: '#007bff',
                            backgroundColor: 'rgba(0, 123, 255, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Orders',
                            data: data.orders,
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.dataset.label === 'Sales (Rp)') {
                                        label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                    } else {
                                        label += context.parsed.y;
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    if (value >= 1000000) {
                                        return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                                    } else if (value >= 1000) {
                                        return 'Rp ' + (value / 1000).toFixed(0) + 'K';
                                    }
                                    return 'Rp ' + value;
                                }
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
        }

        // Auto-refresh dashboard every 2 minutes
        setInterval(function() {
            $.get('{{ route("admin.dashboard") }}', function(data) {
                // You can implement partial refresh here if needed
                console.log('Dashboard auto-refreshed');
            });
        }, 120000);

        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endpush
