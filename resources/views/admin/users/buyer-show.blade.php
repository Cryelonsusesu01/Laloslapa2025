@extends('admin.layouts.app')

@section('title', 'Buyer Details - ' . $buyer->name)
@section('page_title', 'Buyer Details: ' . $buyer->name)

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.users.buyers') }}">Buyers</a></li>
<li class="breadcrumb-item active">{{ $buyer->name }}</li>
@endsection

@section('content')
<div class="row">
    <!-- Buyer Information -->
    <div class="col-md-4">
        <!-- Buyer Profile Card -->
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Buyer Profile</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <img class="img-circle img-bordered-lg"
                         src="{{ $buyer->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($buyer->name) . '&background=random&size=150' }}"
                         alt="Buyer Avatar" width="120">
                    <h4 class="mt-2 mb-0">{{ $buyer->name }}</h4>
                    <p class="text-muted">{{ $buyer->email }}</p>

                    <div class="row">
                        <div class="col-6">
                            @if($buyer->email_verified_at)
                            <span class="badge badge-success"><i class="fas fa-check"></i> Verified</span>
                            @else
                            <span class="badge badge-warning"><i class="fas fa-clock"></i> Unverified</span>
                            @endif
                        </div>
                        <div class="col-6">
                            @if($buyer->status == 'active')
                            <span class="badge badge-success">Active</span>
                            @elseif($buyer->status == 'inactive')
                            <span class="badge badge-secondary">Inactive</span>
                            @else
                            <span class="badge badge-danger">Suspended</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="buyer-info">
                    <h5>Contact Information</h5>
                    <p><strong><i class="fas fa-phone mr-2"></i>Phone:</strong>
                       {{ $buyer->phone ?? 'Not provided' }}</p>

                    <p><strong><i class="fas fa-calendar mr-2"></i>Member Since:</strong>
                       {{ $buyer->created_at->format('M d, Y') }}</p>

                    <p><strong><i class="fas fa-clock mr-2"></i>Last Login:</strong>
                       {{ $buyer->last_login_at ? $buyer->last_login_at->diffForHumans() : 'Never' }}</p>

                    @if($buyer->meta && is_array($buyer->meta))
                    <h5 class="mt-3">Additional Information</h5>
                    @foreach($buyer->meta as $key => $value)
                    @if(!in_array($key, ['avatar', 'last_login_at']))
                    <p><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong> {{ $value }}</p>
                    @endif
                    @endforeach
                    @endif
                </div>
            </div>
            <div class="card-footer">
                <div class="btn-group w-100">
                    @if($buyer->status == 'active')
                    <form method="POST" action="{{ route('admin.users.buyers.updateStatus', $buyer->id) }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="status" value="suspended">
                        <button type="submit" class="btn btn-warning btn-sm">
                            <i class="fas fa-ban"></i> Suspend
                        </button>
                    </form>
                    @else
                    <form method="POST" action="{{ route('admin.users.buyers.updateStatus', $buyer->id) }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="status" value="active">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fas fa-check"></i> Activate
                        </button>
                    </form>
                    @endif

                    <a href="mailto:{{ $buyer->email }}" class="btn btn-info btn-sm">
                        <i class="fas fa-envelope"></i> Email
                    </a>
                    @if($buyer->phone)
                    <a href="tel:{{ $buyer->phone }}" class="btn btn-success btn-sm">
                        <i class="fas fa-phone"></i> Call
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Loyalty & Rewards -->
        <div class="card card-secondary mt-3">
            <div class="card-header">
                <h3 class="card-title">Loyalty & Rewards</h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 border-right">
                        <div class="loyalty-item">
                            <h3 class="mb-0 text-warning">{{ $buyerStats['loyalty_points'] }}</h3>
                            <small class="text-muted">Loyalty Points</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="loyalty-item">
                            <h3 class="mb-0 text-info">{{ $buyerStats['active_vouchers'] }}</h3>
                            <small class="text-muted">Active Vouchers</small>
                        </div>
                    </div>
                </div>

                @if($buyer->vouchers->count() > 0)
                <div class="mt-3">
                    <h6>Active Vouchers</h6>
                    @foreach($buyer->vouchers->where('redeemed', false)->take(3) as $voucher)
                    <div class="voucher-item mb-2 p-2 border rounded">
                        <strong class="d-block">{{ $voucher->code }}</strong>
                        <small class="text-muted">{{ $voucher->campaign->name }}</small>
                        <br>
                        <small class="text-muted">Expires: {{ $voucher->campaign->end_date->format('M d, Y') }}</small>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistics & Activity -->
    <div class="col-md-8">
        <!-- Quick Stats -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $buyerStats['total_orders'] }}</h3>
                        <p>Total Orders</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <a href="#" class="small-box-footer">View Orders <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>Rp {{ number_format($buyerStats['total_spent'], 0, ',', '.') }}</h3>
                        <p>Total Spent</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <a href="#" class="small-box-footer">View Spending <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $buyerStats['total_reviews'] }}</h3>
                        <p>Total Reviews</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <a href="#" class="small-box-footer">View Reviews <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>Rp {{ number_format($buyerStats['average_order_value'], 0, ',', '.') }}</h3>
                        <p>Avg Order Value</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <a href="#" class="small-box-footer">View Analytics <i class="fas fa-arrow-circle-right"></i></a>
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
                        <a class="nav-link" href="#reviews" data-toggle="tab">
                            <i class="fas fa-star mr-1"></i> Reviews
                            <span class="badge badge-warning ml-1">{{ $buyerStats['total_reviews'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#cart" data-toggle="tab">
                            <i class="fas fa-shopping-basket mr-1"></i> Cart
                            <span class="badge badge-info ml-1">{{ $buyerStats['cart_items'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#activity" data-toggle="tab">
                            <i class="fas fa-chart-bar mr-1"></i> Activity
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <!-- Recent Orders Tab -->
                    <div class="tab-pane active" id="recent-orders">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order No</th>
                                        <th>Seller</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($buyer->orders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $order->id) }}" class="font-weight-bold">
                                                {{ $order->order_no }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-light">{{ $order->seller->shop_name }}</span>
                                        </td>
                                        <td class="font-weight-bold text-success">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ getOrderStatusColor($order->status) }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $order->created_at->format('M d, Y') }}</td>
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
                                            <p class="text-muted">This buyer hasn't placed any orders yet.</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($buyer->orders->count() > 10)
                        <div class="text-center mt-3">
                            <a href="{{ route('admin.orders.index', ['user' => $buyer->id]) }}"
                               class="btn btn-outline-primary">
                                View All Orders <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        @endif
                    </div>

                    <!-- Reviews Tab -->
                    <div class="tab-pane" id="reviews">
                        <div class="row">
                            @forelse($buyer->reviews as $review)
                            <div class="col-md-6 mb-3">
                                <div class="card review-card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0">{{ $review->product->name }}</h6>
                                            <div class="rating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $review->rating)
                                                    <i class="fas fa-star text-warning"></i>
                                                    @else
                                                    <i class="far fa-star text-warning"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                        <h6 class="card-subtitle mb-2 text-muted">{{ $review->title }}</h6>
                                        <p class="card-text">{{ Str::limit($review->body, 100) }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                {{ $review->created_at->format('M d, Y') }}
                                            </small>
                                            <span class="badge badge-{{ $review->status == 'approved' ? 'success' : 'warning' }}">
                                                {{ ucfirst($review->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-12 text-center py-4">
                                <i class="fas fa-star fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No reviews found</h5>
                                <p class="text-muted">This buyer hasn't written any reviews yet.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Cart Tab -->
                    <div class="tab-pane" id="cart">
                        @if($buyer->carts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>Added</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($buyer->carts as $cart)
                                        @foreach($cart->items as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($item->variant->product->images && count($item->variant->product->images) > 0)
                                                    <img src="{{ asset('storage/' . $item->variant->product->images[0]) }}"
                                                         class="img-thumbnail mr-3" width="40" alt="{{ $item->variant->product->name }}">
                                                    @else
                                                    <div class="img-thumbnail mr-3 d-flex align-items-center justify-content-center"
                                                         style="width: 40px; height: 40px; background: #f8f9fa;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                    @endif
                                                    <div>
                                                        <strong>{{ $item->variant->product->name }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $item->variant->variant_name }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>Rp {{ number_format($item->price_snapshot, 0, ',', '.') }}</td>
                                            <td class="text-center">
                                                <span class="badge badge-primary">{{ $item->quantity }}</span>
                                            </td>
                                            <td class="font-weight-bold">
                                                Rp {{ number_format($item->price_snapshot * $item->quantity, 0, ',', '.') }}
                                            </td>
                                            <td>
                                                <small>{{ $item->created_at->format('M d, Y') }}</small>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="text-center py-4">
                            <i class="fas fa-shopping-basket fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Cart is Empty</h5>
                            <p class="text-muted">This buyer doesn't have any items in their cart.</p>
                        </div>
                        @endif
                    </div>

                    <!-- Activity Tab -->
                    <div class="tab-pane" id="activity">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Order Activity</h3>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="orderActivityChart" style="min-height: 250px;"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Spending Categories</h3>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="spendingChart" style="min-height: 250px;"></canvas>
                                    </div>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load buyer activity data
    fetch(`/admin/users/buyers/{{ $buyer->id }}/activity`)
        .then(response => response.json())
        .then(data => {
            // Order Activity Chart
            const orderCtx = document.getElementById('orderActivityChart').getContext('2d');
            const orderChart = new Chart(orderCtx, {
                type: 'line',
                data: {
                    labels: data.order_activity.map(item => `${item.year}-${item.month}`),
                    datasets: [{
                        label: 'Orders',
                        data: data.order_activity.map(item => item.orders),
                        borderColor: '#007bff',
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        borderWidth: 2,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Spending Categories Chart
            const spendingCtx = document.getElementById('spendingChart').getContext('2d');
            const spendingChart = new Chart(spendingCtx, {
                type: 'doughnut',
                data: {
                    labels: data.spending_categories.map(item => item.category),
                    datasets: [{
                        data: data.spending_categories.map(item => item.total_spent),
                        backgroundColor: [
                            '#007bff', '#28a745', '#ffc107', '#dc3545',
                            '#6f42c1', '#e83e8c', '#fd7e14', '#20c997'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });

    // Tab functionality
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        // Update charts when switching to activity tab
        if ($(e.target).attr('href') === '#activity') {
            setTimeout(() => {
                window.orderChart?.update();
                window.spendingChart?.update();
            }, 100);
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.buyer-info h5 {
    border-bottom: 2px solid #007bff;
    padding-bottom: 5px;
    margin-top: 20px;
    color: #343a40;
}

.loyalty-item, .voucher-item {
    padding: 10px 0;
}

.review-card {
    transition: transform 0.2s;
    border: 1px solid #e3e6f0;
}

.review-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.rating {
    display: flex;
    gap: 2px;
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

.voucher-item {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 1px dashed #dee2e6 !important;
}
</style>
@endpush

<?php
// Helper function to get order status color
function getOrderStatusColor($status) {
    switch ($status) {
        case 'pending': return 'warning';
        case 'confirmed': return 'info';
        case 'processing': return 'primary';
        case 'shipped': return 'secondary';
        case 'delivered': return 'success';
        case 'completed': return 'success';
        case 'cancelled': return 'danger';
        default: return 'secondary';
    }
}
?>
