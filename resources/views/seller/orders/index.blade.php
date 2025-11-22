@extends('seller.layouts.app')

@section('title', 'Seller Orders')
@section('page_title', 'Orders Management')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('seller.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Orders</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $stats['total_orders'] }}</h3>
                    <p>Total Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <a href="{{ route('seller.orders.index') }}" class="small-box-footer">
                    View All <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $stats['pending_orders'] }}</h3>
                    <p>Pending Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <a href="{{ route('seller.orders.pending') }}" class="small-box-footer">
                    Process Now <i class="fas fa-arrow-circle-right"></i>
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
                <a href="#" class="small-box-footer">
                    <small>Report Coming Soon</small>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $stats['avg_processing_time'] }}d</h3>
                    <p>Avg. Processing Time</p>
                </div>
                <div class="icon">
                    <i class="fas fa-truck"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <small>Analytics Coming Soon</small>
                </a>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <form action="{{ route('seller.orders.index') }}" method="GET" id="filter-form">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select name="status" id="status" class="form-control" onchange="document.getElementById('filter-form').submit()">
                                                <option value="">All Status</option>
                                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="date_from">Date From</label>
                                            <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="date_to">Date To</label>
                                            <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="search">Search</label>
                                            <div class="input-group">
                                                <input type="text" name="search" id="search" class="form-control" placeholder="Order #, Customer..." value="{{ request('search') }}">
                                                <div class="input-group-append">
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fas fa-search"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex flex-column justify-content-end h-100">
                                <div class="btn-group w-100">
                                    <button type="button" class="btn btn-success" onclick="exportOrders()">
                                        <i class="fas fa-download mr-1"></i> Export
                                    </button>
                                    <button type="button" class="btn btn-info" onclick="printOrders()">
                                        <i class="fas fa-print mr-1"></i> Print
                                    </button>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown">
                                            <i class="fas fa-cog mr-1"></i> Actions
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" onclick="bulkUpdateStatus('processing')">
                                                <i class="fas fa-cog mr-2"></i> Mark as Processing
                                            </a>
                                            <a class="dropdown-item" href="#" onclick="bulkUpdateStatus('shipped')">
                                                <i class="fas fa-truck mr-2"></i> Mark as Shipped
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item text-danger" href="#" onclick="bulkCancelOrders()">
                                                <i class="fas fa-times mr-2"></i> Cancel Orders
                                            </a>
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

    <!-- Orders Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Orders List</h3>
                    <div class="card-tools">
                        <div class="form-check-inline">
                            <input type="checkbox" id="select-all" class="form-check-input">
                            <label for="select-all" class="form-check-label mr-3">Select All</label>
                        </div>
                        <span class="badge badge-primary">Total: {{ $orders->total() }} orders</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 30px;">
                                        <input type="checkbox" id="select-all-checkbox">
                                    </th>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                <tr class="order-row {{ $order->status === 'pending' ? 'table-warning' : '' }} {{ $order->status === 'cancelled' ? 'table-danger' : '' }}">
                                    <td>
                                        <input type="checkbox" class="order-checkbox" value="{{ $order->id }}">
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">
                                            <a href="{{ route('seller.orders.show', $order) }}" class="text-primary">
                                                #{{ $order->order_no }}
                                            </a>
                                        </div>
                                        <small class="text-muted">{{ $order->items->count() }} items</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($order->user->name) }}&background=random"
                                                 alt="{{ $order->user->name }}"
                                                 class="img-circle img-size-32 mr-2">
                                            <div>
                                                <div class="font-weight-bold">{{ $order->user->name }}</div>
                                                <small class="text-muted">{{ $order->user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @foreach($order->items->take(2) as $item)
                                        <div class="text-truncate" style="max-width: 150px;" title="{{ $item->product_name }}">
                                            <small>{{ $item->product_name }}</small>
                                            <span class="badge badge-light">x{{ $item->quantity }}</span>
                                        </div>
                                        @endforeach
                                        @if($order->items->count() > 2)
                                        <small class="text-muted">+{{ $order->items->count() - 2 }} more</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-success">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </div>
                                        <small class="text-muted">
                                            Commission: Rp {{ number_format($order->commission?->commission_amount ?? 0, 0, ',', '.') }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $order->getStatusBadgeColor() }} badge-lg">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                        @if($order->shipment)
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-truck mr-1"></i>{{ ucfirst($order->shipment->status) }}
                                        </small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($order->payment)
                                        <div>
                                            <span class="badge badge-{{ $order->payment->status === 'paid' ? 'success' : 'warning' }}">
                                                {{ ucfirst($order->payment->status) }}
                                            </span>
                                        </div>
                                        <small class="text-muted">
                                            {{ $order->payment_method }}
                                        </small>
                                        @else
                                        <span class="badge badge-secondary">No Payment</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-nowrap">
                                            {{ $order->created_at->format('M j, Y') }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $order->created_at->format('H:i') }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('seller.orders.show', $order) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-secondary dropdown-toggle dropdown-toggle-split" data-toggle="dropdown">
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('seller.orders.show', $order) }}">
                                                    <i class="fas fa-eye mr-2"></i> View Details
                                                </a>
                                                <a class="dropdown-item" href="{{ route('seller.chats.show', $order->chat ?? 'new') }}">
                                                    <i class="fas fa-comment mr-2"></i> Message Customer
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                @if($order->status === 'pending')
                                                <a class="dropdown-item text-success" href="#" onclick="updateOrderStatus({{ $order->id }}, 'confirmed')">
                                                    <i class="fas fa-check mr-2"></i> Confirm Order
                                                </a>
                                                @endif
                                                @if(in_array($order->status, ['confirmed', 'pending']))
                                                <a class="dropdown-item text-info" href="#" onclick="updateOrderStatus({{ $order->id }}, 'processing')">
                                                    <i class="fas fa-cog mr-2"></i> Mark as Processing
                                                </a>
                                                @endif
                                                @if($order->status === 'processing')
                                                <a class="dropdown-item text-primary" href="#" onclick="updateOrderStatus({{ $order->id }}, 'shipped')">
                                                    <i class="fas fa-truck mr-2"></i> Mark as Shipped
                                                </a>
                                                @endif
                                                @if($order->status === 'shipped')
                                                <a class="dropdown-item text-warning" href="#" onclick="updateOrderStatus({{ $order->id }}, 'delivered')">
                                                    <i class="fas fa-box-open mr-2"></i> Mark as Delivered
                                                </a>
                                                @endif
                                                @if(in_array($order->status, ['pending', 'confirmed']))
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item text-danger" href="#" onclick="cancelOrder({{ $order->id }})">
                                                    <i class="fas fa-times mr-2"></i> Cancel Order
                                                </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                                            <h4>No Orders Found</h4>
                                            <p class="text-muted">You don't have any orders matching your criteria.</p>
                                            @if(request()->hasAny(['status', 'search', 'date_from']))
                                            <a href="{{ route('seller.orders.index') }}" class="btn btn-primary">
                                                <i class="fas fa-times mr-1"></i> Clear Filters
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Pagination -->
                @if($orders->hasPages())
                <div class="card-footer clearfix">
                    <div class="float-left">
                        <span class="text-muted">
                            Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders
                        </span>
                    </div>
                    <div class="float-right">
                        {{ $orders->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusModalTitle">Update Order Status</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="statusModalMessage">Are you sure you want to update this order status?</p>
                <form id="statusForm">
                    @csrf
                    <input type="hidden" name="order_id" id="order_id">
                    <input type="hidden" name="status" id="new_status">
                    <div class="form-group" id="trackingSection" style="display: none;">
                        <label for="tracking_number">Tracking Number</label>
                        <input type="text" name="tracking_number" id="tracking_number" class="form-control" placeholder="Enter tracking number">
                        <small class="form-text text-muted">Required when marking order as shipped</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmStatusUpdate">Update Status</button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Action Modal -->
<div class="modal fade" id="bulkModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bulkModalTitle">Bulk Action</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="bulkModalMessage">Are you sure you want to perform this action on selected orders?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmBulkAction">Confirm</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Select all checkbox
        const selectAllCheckbox = document.getElementById('select-all-checkbox');
        const orderCheckboxes = document.querySelectorAll('.order-checkbox');

        selectAllCheckbox.addEventListener('change', function() {
            orderCheckboxes.forEach(checkbox => {
                checkbox.checked = selectAllCheckbox.checked;
            });
        });

        // Individual checkbox change
        orderCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (!this.checked) {
                    selectAllCheckbox.checked = false;
                } else {
                    const allChecked = Array.from(orderCheckboxes).every(cb => cb.checked);
                    selectAllCheckbox.checked = allChecked;
                }
            });
        });

        // Auto-submit date filters
        const dateFrom = document.getElementById('date_from');
        const dateTo = document.getElementById('date_to');

        [dateFrom, dateTo].forEach(input => {
            input.addEventListener('change', function() {
                if (dateFrom.value || dateTo.value) {
                    document.getElementById('filter-form').submit();
                }
            });
        });
    });

    function updateOrderStatus(orderId, status) {
        document.getElementById('order_id').value = orderId;
        document.getElementById('new_status').value = status;

        const statusMessages = {
            'confirmed': 'Are you sure you want to confirm this order?',
            'processing': 'Are you sure you want to mark this order as processing?',
            'shipped': 'Are you sure you want to mark this order as shipped?',
            'delivered': 'Are you sure you want to mark this order as delivered?'
        };

        document.getElementById('statusModalMessage').textContent = statusMessages[status] || 'Are you sure you want to update this order status?';
        document.getElementById('statusModalTitle').textContent = `Update to ${status.charAt(0).toUpperCase() + status.slice(1)}`;

        // Show tracking number field for shipped status
        const trackingSection = document.getElementById('trackingSection');
        trackingSection.style.display = status === 'shipped' ? 'block' : 'none';

        $('#statusModal').modal('show');
    }

    function cancelOrder(orderId) {
        if (confirm('Are you sure you want to cancel this order? This action cannot be undone.')) {
            fetch(`/seller/orders/${orderId}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    status: 'cancelled',
                    _method: 'PUT'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to cancel order: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to cancel order. Please try again.');
            });
        }
    }

    document.getElementById('confirmStatusUpdate').addEventListener('click', function() {
        const form = document.getElementById('statusForm');
        const formData = new FormData(form);

        fetch(`/seller/orders/${formData.get('order_id')}/status`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to update status: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to update status. Please try again.');
        })
        .finally(() => {
            $('#statusModal').modal('hide');
        });
    });

    function getSelectedOrders() {
        const selected = [];
        document.querySelectorAll('.order-checkbox:checked').forEach(checkbox => {
            selected.push(checkbox.value);
        });
        return selected;
    }

    function bulkUpdateStatus(status) {
        const selected = getSelectedOrders();
        if (selected.length === 0) {
            alert('Please select at least one order.');
            return;
        }

        document.getElementById('bulkModalTitle').textContent = `Bulk Update to ${status.charAt(0).toUpperCase() + status.slice(1)}`;
        document.getElementById('bulkModalMessage').textContent = `Are you sure you want to update ${selected.length} order(s) to ${status}?`;

        document.getElementById('confirmBulkAction').onclick = function() {
            performBulkAction('status', { status: status, orders: selected });
        };

        $('#bulkModal').modal('show');
    }

    function bulkCancelOrders() {
        const selected = getSelectedOrders();
        if (selected.length === 0) {
            alert('Please select at least one order.');
            return;
        }

        document.getElementById('bulkModalTitle').textContent = 'Bulk Cancel Orders';
        document.getElementById('bulkModalMessage').textContent = `Are you sure you want to cancel ${selected.length} order(s)? This action cannot be undone.`;

        document.getElementById('confirmBulkAction').onclick = function() {
            performBulkAction('cancel', { orders: selected });
        };

        $('#bulkModal').modal('show');
    }

    function performBulkAction(action, data) {
        fetch('/seller/orders/bulk-action', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                action: action,
                ...data
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to perform bulk action: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to perform bulk action. Please try again.');
        })
        .finally(() => {
            $('#bulkModal').modal('hide');
        });
    }

    function exportOrders() {
        const params = new URLSearchParams({
            status: '{{ request('status') }}',
            date_from: '{{ request('date_from') }}',
            date_to: '{{ request('date_to') }}',
            search: '{{ request('search') }}',
            export: 'true'
        });

        window.location.href = `{{ route('seller.orders.index') }}?${params.toString()}`;
    }

    function printOrders() {
        window.print();
    }
</script>
@endpush

@push('styles')
<style>
    .order-row:hover {
        background-color: #f8f9fa;
    }

    .badge-lg {
        font-size: 0.85em;
        padding: 0.35em 0.65em;
    }

    .img-size-32 {
        width: 32px;
        height: 32px;
        object-fit: cover;
    }

    .empty-state {
        padding: 40px 20px;
        text-align: center;
    }

    .table-responsive {
        min-height: 400px;
    }

    @media print {
        .card-header, .card-footer, .btn, .dropdown-menu {
            display: none !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush
