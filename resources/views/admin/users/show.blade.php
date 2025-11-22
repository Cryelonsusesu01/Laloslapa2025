@extends('admin.layouts.app')

@section('title', 'Seller Details - ' . $seller->shop_name)
@section('page_title', 'Seller Details: ' . $seller->shop_name)

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.users.sellers') }}">Sellers</a></li>
<li class="breadcrumb-item active">{{ $seller->shop_name }}</li>
@endsection

@section('content')
<div class="row">
    <!-- Seller Information -->
    <div class="col-md-4">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Seller Information</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <img class="img-circle img-bordered-lg"
                         src="{{ $seller->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($seller->user->name) . '&background=random&size=150' }}"
                         alt="Seller Avatar" width="120">
                    <h4 class="mt-2">{{ $seller->user->name }}</h4>
                    <p class="text-muted">{{ $seller->user->email }}</p>

                    <div class="row">
                        <div class="col-6">
                            @if($seller->verified)
                                <span class="badge badge-success"><i class="fas fa-check"></i> Verified</span>
                            @else
                                <span class="badge badge-warning"><i class="fas fa-clock"></i> Pending</span>
                            @endif
                        </div>
                        <div class="col-6">
                            @if($seller->user->status == 'active')
                                <span class="badge badge-success">Active</span>
                            @elseif($seller->user->status == 'inactive')
                                <span class="badge badge-secondary">Inactive</span>
                            @else
                                <span class="badge badge-danger">Suspended</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="seller-info">
                    <h5>Shop Information</h5>
                    <p><strong>Shop Name:</strong> {{ $seller->shop_name }}</p>
                    <p><strong>Rating:</strong>
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($seller->rating_avg))
                                <i class="fas fa-star text-warning"></i>
                            @elseif($i == ceil($seller->rating_avg) && fmod($seller->rating_avg, 1) != 0)
                                <i class="fas fa-star-half-alt text-warning"></i>
                            @else
                                <i class="far fa-star text-warning"></i>
                            @endif
                        @endfor
                        ({{ number_format($seller->rating_avg, 1) }})
                    </p>
                    <p><strong>Description:</strong><br>{{ $seller->description ?? 'No description' }}</p>

                    <h5 class="mt-3">Bank Information</h5>
                    <p><strong>Bank:</strong> {{ $seller->bank_name ?? 'Not set' }}</p>
                    <p><strong>Account Number:</strong> {{ $seller->bank_account ?? 'Not set' }}</p>
                    <p><strong>Account Name:</strong> {{ $seller->bank_account_name ?? 'Not set' }}</p>

                    <h5 class="mt-3">Contact Information</h5>
                    <p><strong>Phone:</strong> {{ $seller->user->phone ?? 'Not set' }}</p>
                    <p><strong>Joined:</strong> {{ $seller->created_at->format('M d, Y') }}</p>
                </div>
            </div>
            <div class="card-footer">
                <div class="btn-group w-100">
                    @if(!$seller->verified)
                        <form method="POST" action="{{ route('admin.users.sellers.verify', $seller->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Verify
                            </button>
                        </form>
                    @endif

                    @if($seller->user->status == 'active')
                        <form method="POST" action="{{ route('admin.users.sellers.suspend', $seller->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-warning btn-sm">
                                <i class="fas fa-ban"></i> Suspend
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.users.sellers.activate', $seller->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Activate
                            </button>
                        </form>
                    @endif

                    <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#editSellerModal">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                </div>
            </div>
        </div>

        <!-- Performance Summary -->
        <div class="card card-secondary mt-3">
            <div class="card-header">
                <h3 class="card-title">Performance Summary</h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 border-right">
                        <div class="performance-item">
                            <h4 class="mb-0 text-success">{{ $sellerStats['active_products'] }}</h4>
                            <small class="text-muted">Active Products</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="performance-item">
                            <h4 class="mb-0 text-primary">{{ $sellerStats['pending_orders'] }}</h4>
                            <small class="text-muted">Pending Orders</small>
                        </div>
                    </div>
                </div>
                <div class="row text-center mt-3">
                    <div class="col-6 border-right">
                        <div class="performance-item">
                            <h4 class="mb-0 text-warning">Rp {{ number_format($sellerStats['total_commission'], 0, ',', '.') }}</h4>
                            <small class="text-muted">Total Commission</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="performance-item">
                            <h4 class="mb-0 text-info">{{ $seller->total_sales ?? 0 }}</h4>
                            <small class="text-muted">Total Items Sold</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics & Charts -->
    <div class="col-md-8">
        <!-- Quick Stats -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $sellerStats['total_products'] }}</h3>
                        <p>Total Products</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <a href="{{ route('admin.products.index', ['seller' => $seller->id]) }}" class="small-box-footer">
                        View Products <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $sellerStats['total_orders'] }}</h3>
                        <p>Total Orders</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <a href="{{ route('admin.orders.index', ['seller' => $seller->id]) }}" class="small-box-footer">
                        View Orders <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>Rp {{ number_format($sellerStats['total_sales'], 0, ',', '.') }}</h3>
                        <p>Total Sales</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <a href="{{ route('admin.finance.sales-report', ['seller' => $seller->id]) }}" class="small-box-footer">
                        View Sales <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>Rp {{ number_format($sellerStats['pending_payout'], 0, ',', '.') }}</h3>
                        <p>Pending Payout</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <a href="{{ route('admin.finance.payouts') }}" class="small-box-footer">
                        Process Payout <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Performance Charts -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Sales Overview (30 Days)</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="salesChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Top Products</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="productsChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs for Detailed Information -->
        <div class="card">
            <div class="card-header p-0">
                <ul class="nav nav-pills ml-auto p-2">
                    <li class="nav-item">
                        <a class="nav-link active" href="#recent-orders" data-toggle="tab">
                            <i class="fas fa-shopping-cart mr-1"></i> Recent Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#products" data-toggle="tab">
                            <i class="fas fa-box mr-1"></i> Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#commissions" data-toggle="tab">
                            <i class="fas fa-percentage mr-1"></i> Commissions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#payouts" data-toggle="tab">
                            <i class="fas fa-wallet mr-1"></i> Payouts
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <!-- Recent Orders Tab -->
                    <div class="tab-pane active" id="recent-orders">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Order No</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($seller->orders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $order->id) }}" class="font-weight-bold">
                                                {{ $order->order_no }}
                                            </a>
                                        </td>
                                        <td>
                                            <div class="user-block">
                                                <span class="username">{{ $order->user->name }}</span>
                                                <span class="description">{{ $order->user->email }}</span>
                                            </div>
                                        </td>
                                        <td class="font-weight-bold text-success">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ getOrderStatusColor($order->status) }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $order->id) }}"
                                               class="btn btn-sm btn-info" title="View Order">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No orders found</h5>
                                            <p class="text-muted">This seller hasn't received any orders yet.</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($seller->orders->count() > 10)
                        <div class="text-center mt-3">
                            <a href="{{ route('admin.orders.index', ['seller' => $seller->id]) }}"
                               class="btn btn-outline-primary">
                                View All Orders <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        @endif
                    </div>

                    <!-- Products Tab -->
                    <div class="tab-pane" id="products">
                        <div class="row">
                            @forelse($seller->products as $product)
                            <div class="col-md-6 mb-3">
                                <div class="card product-card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-4">
                                                @if($product->images && count($product->images) > 0)
                                                <img src="{{ asset('storage/' . $product->images[0]) }}"
                                                     class="img-fluid rounded" alt="{{ $product->name }}">
                                                @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                     style="height: 80px;">
                                                    <i class="fas fa-image text-muted fa-2x"></i>
                                                </div>
                                                @endif
                                            </div>
                                            <div class="col-8">
                                                <h6 class="card-title mb-1">{{ Str::limit($product->name, 40) }}</h6>
                                                <p class="card-text mb-1">
                                                    <strong>Rp {{ number_format($product->base_price, 0, ',', '.') }}</strong>
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <small class="text-muted">
                                                        Stock: {{ $product->stock_quantity }}
                                                    </small>
                                                    <span class="badge badge-{{ $product->is_active ? 'success' : 'secondary' }}">
                                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </div>
                                                <div class="mt-2">
                                                    <small class="text-muted">
                                                        Sold: {{ $product->order_items_count ?? 0 }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer p-2">
                                        <div class="btn-group w-100">
                                            <a href="{{ route('admin.products.edit', $product->id) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('products.show', $product->slug) }}"
                                               target="_blank" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger"
                                                    onclick="confirmDelete('{{ $product->id }}', '{{ $product->name }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-12 text-center py-4">
                                <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No products found</h5>
                                <p class="text-muted">This seller hasn't added any products yet.</p>
                            </div>
                            @endforelse
                        </div>
                        @if($seller->products->count() > 0)
                        <div class="text-center mt-3">
                            <a href="{{ route('admin.products.index', ['seller' => $seller->id]) }}"
                               class="btn btn-outline-primary">
                                View All Products <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        @endif
                    </div>

                    <!-- Commissions Tab -->
                    <div class="tab-pane" id="commissions">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order No</th>
                                        <th>Amount</th>
                                        <th>Commission Rate</th>
                                        <th>Commission</th>
                                        <th>Marketplace Fee</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($seller->commissions as $commission)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $commission->order_id) }}">
                                                {{ $commission->order->order_no }}
                                            </a>
                                        </td>
                                        <td>Rp {{ number_format($commission->order->total_amount, 0, ',', '.') }}</td>
                                        <td>{{ $commission->commission_rate }}%</td>
                                        <td class="font-weight-bold text-primary">
                                            Rp {{ number_format($commission->commission_amount, 0, ',', '.') }}
                                        </td>
                                        <td class="text-danger">
                                            Rp {{ number_format($commission->marketplace_fee, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $commission->status == 'paid' ? 'success' : 'warning' }}">
                                                {{ ucfirst($commission->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $commission->created_at->format('M d, Y') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            No commission records found
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Payouts Tab -->
                    <div class="tab-pane" id="payouts">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Payout ID</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Status</th>
                                        <th>Requested</th>
                                        <th>Processed</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($seller->payouts as $payout)
                                    <tr>
                                        <td class="font-weight-bold">#{{ $payout->id }}</td>
                                        <td class="font-weight-bold text-success">
                                            Rp {{ number_format($payout->amount, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <span class="badge badge-info">{{ ucfirst($payout->payout_method) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ getPayoutStatusColor($payout->status) }}">
                                                {{ ucfirst($payout->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $payout->requested_at->format('M d, Y') }}</td>
                                        <td>
                                            {{ $payout->processed_at ? $payout->processed_at->format('M d, Y') : 'Pending' }}
                                        </td>
                                        <td>
                                            @if($payout->status == 'pending')
                                            <form method="POST" action="{{ route('admin.finance.payouts.process', $payout->id) }}"
                                                  class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Process Payout">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            @endif
                                            <button class="btn btn-sm btn-info view-payout"
                                                    data-payout="{{ $payout->id }}" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            No payout records found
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
    </div>
</div>

<!-- Edit Seller Modal -->
<div class="modal fade" id="editSellerModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Seller Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.users.sellers.update', $seller->id) }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Shop Name *</label>
                                <input type="text" name="shop_name" class="form-control"
                                       value="{{ $seller->shop_name }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Rating</label>
                                <input type="text" class="form-control"
                                       value="{{ number_format($seller->rating_avg, 1) }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Enter shop description">{{ $seller->description }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Bank Name</label>
                                <input type="text" name="bank_name" class="form-control"
                                       value="{{ $seller->bank_name }}" placeholder="e.g., BCA, Mandiri, etc.">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Account Number</label>
                                <input type="text" name="bank_account" class="form-control"
                                       value="{{ $seller->bank_account }}" placeholder="Account number">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Account Name</label>
                                <input type="text" name="bank_account_name" class="form-control"
                                       value="{{ $seller->bank_account_name }}" placeholder="Account holder name">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Information</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: @json($salesData['dates']),
            datasets: [{
                label: 'Sales',
                data: @json($salesData['sales']),
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value + ' orders';
                        }
                    }
                }
            }
        }
    });

    // Products Chart
    const productsCtx = document.getElementById('productsChart').getContext('2d');
    const productsChart = new Chart(productsCtx, {
        type: 'bar',
        data: {
            labels: @json($productPerformance->pluck('name')->map(function($name) {
                return Str::limit($name, 20);
            })),
            datasets: [{
                label: 'Units Sold',
                data: @json($productPerformance->pluck('total_sold')),
                backgroundColor: '#28a745',
                borderColor: '#28a745',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Tab functionality
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        // Update charts when switching tabs
        salesChart.update();
        productsChart.update();
    });

    // View payout details
    $('.view-payout').on('click', function() {
        const payoutId = $(this).data('payout');
        // Implement payout details modal
        alert('Payout details for ID: ' + payoutId);
    });
});

function confirmDelete(productId, productName) {
    if (confirm(`Are you sure you want to delete "${productName}"?`)) {
        // Implement delete functionality
        alert('Delete product: ' + productId);
    }
}
</script>
@endpush

@push('styles')
<style>
.seller-info h5 {
    border-bottom: 2px solid #007bff;
    padding-bottom: 5px;
    margin-top: 20px;
    color: #343a40;
}

.performance-item {
    padding: 10px 0;
}

.product-card {
    transition: transform 0.2s;
    border: 1px solid #e3e6f0;
}

.product-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.user-block .username {
    font-weight: 600;
    font-size: 14px;
}

.user-block .description {
    font-size: 12px;
    color: #6c757d;
}

.nav-pills .nav-link.active {
    background-color: #007bff;
    border-color: #007bff;
}

.small-box {
    transition: transform 0.2s;
}

.small-box:hover {
    transform: translateY(-5px);
}
</style>
@endpush

<?php
// Helper function to get order status color
function getOrderStatusColor($status) {
    switch ($status) {
        case 'completed': return 'success';
        case 'pending': return 'warning';
        case 'cancelled': return 'danger';
        case 'processing': return 'info';
        case 'shipped': return 'primary';
        default: return 'secondary';
    }
}

// Helper function to get payout status color
function getPayoutStatusColor($status) {
    switch ($status) {
        case 'completed': return 'success';
        case 'pending': return 'warning';
        case 'processing': return 'info';
        case 'failed': return 'danger';
        default: return 'secondary';
    }
}
?>
