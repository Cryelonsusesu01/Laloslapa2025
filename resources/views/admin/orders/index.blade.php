@extends('admin.layouts.app')

@section('title', 'Orders Management')
@section('page_title', 'All Orders')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">All Orders</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Orders List</h3>
                <div class="card-tools">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <input type="text" name="search" class="form-control float-right" placeholder="Search..."
                               value="{{ request('search') }}" id="searchInput">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-default" onclick="performSearch()">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-lg-2 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $stats['total_orders'] }}</h3>
                                <p>Total Orders</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $stats['today_orders'] }}</h3>
                                <p>Today's Orders</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="small-box bg-secondary">
                            <div class="inner">
                                <h3>{{ $stats['monthly_orders'] }}</h3>
                                <p>This Month</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $stats['pending_orders'] }}</h3>
                                <p>Pending Orders</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $stats['completed_orders'] }}</h3>
                                <p>Completed</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h3>Rp {{ number_format($stats['total_revenue'] / 1000000, 1) }}M</h3>
                                <p>Total Revenue</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Action Buttons -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="btn-group">
                            <a href="{{ route('admin.orders.index') }}"
                               class="btn btn-{{ !request('status') ? 'primary' : 'outline-primary' }}">
                                <i class="fas fa-list"></i> All Orders
                            </a>
                            <a href="{{ route('admin.orders.pending') }}"
                               class="btn btn-{{ request()->routeIs('admin.orders.pending') ? 'warning' : 'outline-warning' }}">
                                <i class="fas fa-clock"></i> Pending
                                <span class="badge badge-light ml-1">{{ $stats['pending_orders'] }}</span>
                            </a>
                            <a href="{{ route('admin.orders.completed') }}"
                               class="btn btn-{{ request()->routeIs('admin.orders.completed') ? 'success' : 'outline-success' }}">
                                <i class="fas fa-check-circle"></i> Completed
                            </a>
                            <a href="{{ route('admin.orders.cancelled') }}"
                               class="btn btn-{{ request()->routeIs('admin.orders.cancelled') ? 'danger' : 'outline-danger' }}">
                                <i class="fas fa-times-circle"></i> Cancelled
                            </a>
                            <a href="{{ route('admin.orders.refunds.index') }}"
                               class="btn btn-{{ request()->routeIs('admin.orders.refunds.index') ? 'info' : 'outline-info' }}">
                                <i class="fas fa-undo"></i> Refunds
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <form method="GET" action="{{ route('admin.orders.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3">
                                    <select name="status" class="form-control" onchange="this.form.submit()">
                                        <option value="">All Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="seller_id" class="form-control" onchange="this.form.submit()">
                                        <option value="">All Sellers</option>
                                        @foreach($sellers as $seller)
                                        <option value="{{ $seller->id }}" {{ request('seller_id') == $seller->id ? 'selected' : '' }}>
                                            {{ $seller->shop_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="date" name="date_from" class="form-control"
                                           value="{{ request('date_from') }}" placeholder="From Date">
                                </div>
                                <div class="col-md-2">
                                    <input type="date" name="date_to" class="form-control"
                                           value="{{ request('date_to') }}" placeholder="To Date">
                                </div>
                                <div class="col-md-1">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-default" onclick="resetFilters()">
                                        <i class="fas fa-redo"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Orders Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>Order No</th>
                                <th>Customer</th>
                                <th>Seller</th>
                                <th>Items</th>
                                <th>Amount</th>
                                <th>Order Status</th>
                                <th>Payment Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td>
                                    <strong>
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-primary">
                                            {{ $order->order_no }}
                                        </a>
                                    </strong>
                                    <br>
                                    <small class="text-muted">{{ $order->created_at->format('M d, Y H:i') }}</small>
                                </td>
                                <td>
                                    <div class="user-block">
                                        <span class="username">
                                            <a href="#">{{ $order->user->name }}</a>
                                        </span>
                                        <span class="description">{{ $order->user->email }}</span>
                                        <span class="description">
                                            <i class="fas fa-phone"></i> {{ $order->user->phone ?? 'N/A' }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="seller-block">
                                        <span class="username">
                                            <a href="{{ route('admin.users.sellers.show', $order->seller_id) }}">
                                                {{ $order->seller->shop_name }}
                                            </a>
                                        </span>
                                        <span class="description">
                                            @if($order->seller->verified)
                                                <span class="badge badge-success btn-xs">Verified</span>
                                            @else
                                                <span class="badge badge-warning btn-xs">Unverified</span>
                                            @endif
                                        </span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-info">{{ $order->items->count() }} items</span>
                                </td>
                                <td>
                                    <strong class="text-success">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        Sub: Rp {{ number_format($order->subtotal_amount, 0, ',', '.') }}
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        Ship: Rp {{ number_format($order->shipping_amount, 0, ',', '.') }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge badge-{{ getOrderStatusColor($order->status) }} badge-lg">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    @if($order->status == 'shipped' && $order->shipment)
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-truck"></i> {{ $order->shipment->tracking_no }}
                                    </small>
                                    @endif
                                </td>
                                <td>
                                    @if($order->payment)
                                    <span class="badge badge-{{ getPaymentStatusColor($order->payment->status) }}">
                                        {{ ucfirst($order->payment->status) }}
                                    </span>
                                    <br>
                                    <small class="text-muted">{{ ucfirst($order->payment_method) }}</small>
                                    @else
                                    <span class="badge badge-secondary">No Payment</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $order->created_at->format('M d, Y') }}</small>
                                    <br>
                                    <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                           class="btn btn-sm btn-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-default dropdown-toggle"
                                                data-toggle="dropdown" aria-expanded="false">
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right" role="menu">
                                            <a class="dropdown-item" href="{{ route('admin.orders.show', $order->id) }}">
                                                <i class="fas fa-eye mr-2"></i> View Details
                                            </a>
                                            <a class="dropdown-item" href="#" data-toggle="modal"
                                               data-target="#statusModal{{ $order->id }}">
                                                <i class="fas fa-edit mr-2"></i> Update Status
                                            </a>
                                            @if($order->payment)
                                            <a class="dropdown-item" href="#" data-toggle="modal"
                                               data-target="#paymentModal{{ $order->id }}">
                                                <i class="fas fa-credit-card mr-2"></i> Update Payment
                                            </a>
                                            @endif
                                            <div class="dropdown-divider"></div>
                                            @if($order->status != 'cancelled')
                                            <a class="dropdown-item text-danger cancel-order" href="#"
                                               data-id="{{ $order->id }}" data-order="{{ $order->order_no }}">
                                                <i class="fas fa-times mr-2"></i> Cancel Order
                                            </a>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Status Update Modal -->
                                    <div class="modal fade" id="statusModal{{ $order->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Update Order Status</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                        </div>
                                                        <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}" class="status-update-form" data-order-id="{{ $order->id }}">
                                                            @csrf
                                                            @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Current Status:
                                                                <span class="badge badge-{{ getOrderStatusColor($order->status) }}">
                                                                    {{ ucfirst($order->status) }}
                                                                </span>
                                                            </label>
                                                            <select name="status" class="form-control" required>
                                                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Update Status</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Payment Update Modal -->
                                    @if($order->payment)
                                    <div class="modal fade" id="paymentModal{{ $order->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Update Payment Status</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form method="POST" action="{{ route('admin.orders.updatePaymentStatus', $order->id) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Current Payment Status:
                                                                <span class="badge badge-{{ getPaymentStatusColor($order->payment->status) }}">
                                                                    {{ ucfirst($order->payment->status) }}
                                                                </span>
                                                            </label>
                                                            <select name="payment_status" class="form-control" required>
                                                                <option value="initiated" {{ $order->payment->status == 'initiated' ? 'selected' : '' }}>Initiated</option>
                                                                <option value="pending" {{ $order->payment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                <option value="paid" {{ $order->payment->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                                                <option value="failed" {{ $order->payment->status == 'failed' ? 'selected' : '' }}>Failed</option>
                                                                <option value="cancelled" {{ $order->payment->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                                <option value="refunded" {{ $order->payment->status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Update Payment</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No orders found</h5>
                                    <p class="text-muted">There are no orders matching your criteria.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="row mt-3">
                    <div class="col-md-6">
                        <p class="text-muted">
                            Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} entries
                        </p>
                    </div>
                    <div class="col-md-6">
                        <div class="float-right">
                            {{ $orders->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Order Modal -->
<div class="modal fade" id="cancelOrderModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Order</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to cancel order <strong id="cancelOrderNumber"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">No, Keep Order</button>
                <form id="cancelOrderForm" method="POST" style="display: inline;">
                    @csrf
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn btn-danger">Yes, Cancel Order</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function performSearch() {
    const searchValue = document.getElementById('searchInput').value;
    const url = new URL(window.location.href);
    url.searchParams.set('search', searchValue);
    window.location.href = url.toString();
}

function resetFilters() {
    window.location.href = "{{ route('admin.orders.index') }}";
}

// Handle Enter key in search
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        performSearch();
    }
});

// Cancel order functionality
document.addEventListener('DOMContentLoaded', function() {
    const cancelButtons = document.querySelectorAll('.cancel-order');
    cancelButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const orderId = this.getAttribute('data-id');
            const orderNumber = this.getAttribute('data-order');

            document.getElementById('cancelOrderNumber').textContent = orderNumber;
            document.getElementById('cancelOrderForm').action = `/admin/orders/${orderId}/status`;

            $('#cancelOrderModal').modal('show');
        });
    });

    // Auto-submit date filters when both are filled
    const dateFrom = document.querySelector('input[name="date_from"]');
    const dateTo = document.querySelector('input[name="date_to"]');

    if (dateFrom && dateTo) {
        dateFrom.addEventListener('change', checkDates);
        dateTo.addEventListener('change', checkDates);
    }

    function checkDates() {
        if (dateFrom.value && dateTo.value) {
            document.getElementById('filterForm').submit();
        }
    }
});
</script>
@endpush

@push('styles')
<style>
.user-block, .seller-block {
    display: flex;
    flex-direction: column;
}
.user-block .username, .seller-block .username {
    font-weight: 600;
    font-size: 14px;
}
.user-block .description, .seller-block .description {
    font-size: 12px;
    color: #6c757d;
}
.badge-lg {
    font-size: 12px;
    padding: 6px 10px;
}
.small-box {
    transition: transform 0.2s;
}
.small-box:hover {
    transform: translateY(-5px);
}
.table-responsive {
    border-radius: 8px;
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

// Helper function to get payment status color
function getPaymentStatusColor($status) {
    switch ($status) {
        case 'initiated': return 'info';
        case 'pending': return 'warning';
        case 'paid': return 'success';
        case 'failed': return 'danger';
        case 'cancelled': return 'secondary';
        case 'refunded': return 'info';
        default: return 'secondary';
    }
}
?>
