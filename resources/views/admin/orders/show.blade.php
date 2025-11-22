@extends('admin.layouts.app')

@section('title', 'Order Details - ' . $order->order_no)
@section('page_title', 'Order Details: ' . $order->order_no)

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Orders</a></li>
<li class="breadcrumb-item active">{{ $order->order_no }}</li>
@endsection

@section('content')
<div class="row">
    <!-- Order Information -->
    <div class="col-md-4">
        <!-- Order Summary Card -->
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Order Summary</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Order Number:</strong>
                    </div>
                    <div class="col-6">
                        <span class="badge badge-dark">{{ $order->order_no }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Order Date:</strong>
                    </div>
                    <div class="col-6">
                        {{ $order->created_at->format('M d, Y H:i') }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Order Status:</strong>
                    </div>
                    <div class="col-6">
                        <span class="badge badge-{{ getOrderStatusColor($order->status) }} badge-lg">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Payment Status:</strong>
                    </div>
                    <div class="col-6">
                        @if($order->payment)
                        <span class="badge badge-{{ getPaymentStatusColor($order->payment->status) }}">
                            {{ ucfirst($order->payment->status) }}
                        </span>
                        @else
                        <span class="badge badge-secondary">No Payment</span>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Payment Method:</strong>
                    </div>
                    <div class="col-6">
                        {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Currency:</strong>
                    </div>
                    <div class="col-6">
                        {{ $order->currency }}
                    </div>
                </div>

                @if($order->customer_notes)
                <div class="row mb-3">
                    <div class="col-12">
                        <strong>Customer Notes:</strong>
                        <p class="text-muted mt-1">{{ $order->customer_notes }}</p>
                    </div>
                </div>
                @endif

                <!-- Status Timeline -->
                <div class="timeline">
                    @if($order->placed_at)
                    <div class="time-label">
                        <span class="bg-success">{{ $order->placed_at->format('M d') }}</span>
                    </div>
                    <div>
                        <i class="fas fa-shopping-cart bg-blue"></i>
                        <div class="timeline-item">
                            <span class="time"><i class="fas fa-clock"></i> {{ $order->placed_at->format('H:i') }}</span>
                            <h3 class="timeline-header">Order Placed</h3>
                        </div>
                    </div>
                    @endif

                    @if($order->confirmed_at)
                    <div>
                        <i class="fas fa-check-circle bg-green"></i>
                        <div class="timeline-item">
                            <span class="time"><i class="fas fa-clock"></i> {{ $order->confirmed_at->format('H:i') }}</span>
                            <h3 class="timeline-header">Order Confirmed</h3>
                        </div>
                    </div>
                    @endif

                    @if($order->completed_at)
                    <div>
                        <i class="fas fa-flag-checkered bg-purple"></i>
                        <div class="timeline-item">
                            <span class="time"><i class="fas fa-clock"></i> {{ $order->completed_at->format('H:i') }}</span>
                            <h3 class="timeline-header">Order Completed</h3>
                        </div>
                    </div>
                    @endif

                    @if($order->cancelled_at)
                    <div>
                        <i class="fas fa-times-circle bg-red"></i>
                        <div class="timeline-item">
                            <span class="time"><i class="fas fa-clock"></i> {{ $order->cancelled_at->format('H:i') }}</span>
                            <h3 class="timeline-header">Order Cancelled</h3>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="card card-info mt-3">
            <div class="card-header">
                <h3 class="card-title">Customer Information</h3>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <img class="img-circle img-bordered-sm"
                         src="{{ $order->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($order->user->name) . '&background=random' }}"
                         alt="User Image" width="80">
                    <h5 class="mt-2 mb-0">{{ $order->user->name }}</h5>
                    <p class="text-muted">{{ $order->user->email }}</p>
                </div>

                <div class="customer-details">
                    <p><strong><i class="fas fa-phone mr-2"></i>Phone:</strong>
                       {{ $order->user->phone ?? 'Not provided' }}</p>

                    <p><strong><i class="fas fa-calendar mr-2"></i>Member Since:</strong>
                       {{ $order->user->created_at->format('M d, Y') }}</p>

                    <p><strong><i class="fas fa-shopping-cart mr-2"></i>Total Orders:</strong>
                       {{ $order->user->orders->count() }}</p>
                </div>

                <div class="text-center mt-3">
                    <a href="mailto:{{ $order->user->email }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-envelope"></i> Email Customer
                    </a>
                    @if($order->user->phone)
                    <a href="tel:{{ $order->user->phone }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-phone"></i> Call Customer
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Seller Information -->
        <div class="card card-warning mt-3">
            <div class="card-header">
                <h3 class="card-title">Seller Information</h3>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <img class="img-circle img-bordered-sm"
                         src="{{ $order->seller->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($order->seller->shop_name) . '&background=random' }}"
                         alt="Seller Image" width="80">
                    <h5 class="mt-2 mb-0">{{ $order->seller->shop_name }}</h5>
                    <p class="text-muted">by {{ $order->seller->user->name }}</p>
                    @if($order->seller->verified)
                    <span class="badge badge-success"><i class="fas fa-check"></i> Verified</span>
                    @else
                    <span class="badge badge-warning"><i class="fas fa-clock"></i> Unverified</span>
                    @endif
                </div>

                <div class="seller-details">
                    <p><strong><i class="fas fa-envelope mr-2"></i>Email:</strong>
                       {{ $order->seller->user->email }}</p>

                    <p><strong><i class="fas fa-star mr-2"></i>Rating:</strong>
                       {{ number_format($order->seller->rating_avg, 1) }}/5.0</p>

                    <p><strong><i class="fas fa-box mr-2"></i>Total Products:</strong>
                       {{ $order->seller->products->count() }}</p>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('admin.users.sellers.show', $order->seller_id) }}"
                       class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-store"></i> View Seller
                    </a>
                    <a href="mailto:{{ $order->seller->user->email }}" class="btn btn-sm btn-outline-info">
                        <i class="fas fa-envelope"></i> Email Seller
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Details & Actions -->
    <div class="col-md-8">
        <!-- Order Items -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Order Items ({{ $order->items->count() }})</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Variant</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($item->product->images && count($item->product->images) > 0)
                                        <img src="{{ asset('storage/' . $item->product->images[0]) }}"
                                             class="img-thumbnail mr-3" width="50" alt="{{ $item->product->name }}">
                                        @else
                                        <div class="img-thumbnail mr-3 d-flex align-items-center justify-content-center"
                                             style="width: 50px; height: 50px; background: #f8f9fa;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                        @endif
                                        <div>
                                            <strong>{{ $item->product->name }}</strong>
                                            <br>
                                            <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($item->variant)
                                    <span class="badge badge-light">
                                        {{ $item->variant->variant_name }}
                                    </span>
                                    @else
                                    <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-primary">{{ $item->quantity }}</span>
                                </td>
                                <td class="font-weight-bold text-success">
                                    Rp {{ number_format($item->total_price, 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="badge badge-{{ $item->product->is_active ? 'success' : 'secondary' }}">
                                        {{ $item->product->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="row mt-3">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Financial Summary</h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-6">Subtotal:</div>
                            <div class="col-6 text-right">Rp {{ number_format($order->subtotal_amount, 0, ',', '.') }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">Shipping:</div>
                            <div class="col-6 text-right">Rp {{ number_format($order->shipping_amount, 0, ',', '.') }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">Tax:</div>
                            <div class="col-6 text-right">Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">Discount:</div>
                            <div class="col-6 text-right text-danger">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</div>
                        </div>
                        <hr>
                        <div class="row mb-0">
                            <div class="col-6"><strong>Total Amount:</strong></div>
                            <div class="col-6 text-right">
                                <strong class="text-success" style="font-size: 1.2em;">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Quick Actions</h3>
                    </div>
                    <div class="card-body">
                        <div class="btn-group-vertical w-100">
                            <!-- Status Update -->
                            <button type="button" class="btn btn-outline-primary text-left mb-2" data-toggle="modal" data-target="#statusModal">
                                <i class="fas fa-edit mr-2"></i> Update Order Status
                            </button>

                            <!-- Payment Update -->
                            @if($order->payment)
                            <button type="button" class="btn btn-outline-info text-left mb-2" data-toggle="modal" data-target="#paymentModal">
                                <i class="fas fa-credit-card mr-2"></i> Update Payment Status
                            </button>
                            @endif

                            <!-- Shipping Update -->
                            @if($order->shipment)
                            <button type="button" class="btn btn-outline-warning text-left mb-2" data-toggle="modal" data-target="#shippingModal">
                                <i class="fas fa-truck mr-2"></i> Update Shipping
                            </button>
                            @endif

                            <!-- Refund Action -->
                            @if($order->payment && $order->payment->status == 'paid' && $order->status != 'cancelled')
                            <button type="button" class="btn btn-outline-danger text-left mb-2" data-toggle="modal" data-target="#refundModal">
                                <i class="fas fa-undo mr-2"></i> Process Refund
                            </button>
                            @endif

                            <!-- Cancel Order -->
                            @if(!in_array($order->status, ['cancelled', 'completed']))
                            <button type="button" class="btn btn-outline-danger text-left mb-2 cancel-order"
                                    data-order="{{ $order->order_no }}">
                                <i class="fas fa-times mr-2"></i> Cancel Order
                            </button>
                            @endif

                            <!-- Print Invoice -->
                            <a href="{{ route('admin.finance.invoices.generate', $order->id) }}"
                               target="_blank" class="btn btn-outline-secondary text-left">
                                <i class="fas fa-print mr-2"></i> Print Invoice
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shipping & Payment Information -->
        <div class="row mt-3">
            <!-- Shipping Address -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Shipping Address</h3>
                    </div>
                    <div class="card-body">
                        @if($order->shipping_address)
                        <address>
                            <strong>{{ $order->shipping_address['name'] ?? 'N/A' }}</strong><br>
                            {{ $order->shipping_address['phone'] ?? '' }}<br>
                            {{ $order->shipping_address['address'] ?? '' }}<br>
                            {{ $order->shipping_address['city'] ?? '' }},
                            {{ $order->shipping_address['state'] ?? '' }}
                            {{ $order->shipping_address['postal_code'] ?? '' }}<br>
                            {{ $order->shipping_address['country'] ?? 'Indonesia' }}
                        </address>
                        @else
                        <p class="text-muted">No shipping address provided</p>
                        @endif

                        @if($order->shipment)
                        <hr>
                        <h6>Shipping Details</h6>
                        <p>
                            <strong>Courier:</strong> {{ $order->shipment->courier->name }}<br>
                            <strong>Tracking No:</strong>
                            <span class="badge badge-info">{{ $order->shipment->tracking_no }}</span><br>
                            <strong>Status:</strong>
                            <span class="badge badge-{{ getShippingStatusColor($order->shipment->status) }}">
                                {{ ucfirst($order->shipment->status) }}
                            </span><br>
                            @if($order->shipment->shipped_at)
                            <strong>Shipped:</strong> {{ $order->shipment->shipped_at->format('M d, Y H:i') }}<br>
                            @endif
                            @if($order->shipment->delivered_at)
                            <strong>Delivered:</strong> {{ $order->shipment->delivered_at->format('M d, Y H:i') }}
                            @endif
                        </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Billing & Payment Information -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Billing & Payment</h3>
                    </div>
                    <div class="card-body">
                        <h6>Billing Address</h6>
                        @if($order->billing_address)
                        <address>
                            <strong>{{ $order->billing_address['name'] ?? 'N/A' }}</strong><br>
                            {{ $order->billing_address['phone'] ?? '' }}<br>
                            {{ $order->billing_address['address'] ?? '' }}<br>
                            {{ $order->billing_address['city'] ?? '' }},
                            {{ $order->billing_address['state'] ?? '' }}
                            {{ $order->billing_address['postal_code'] ?? '' }}<br>
                            {{ $order->billing_address['country'] ?? 'Indonesia' }}
                        </address>
                        @else
                        <p class="text-muted">Same as shipping address</p>
                        @endif

                        @if($order->payment)
                        <hr>
                        <h6>Payment Details</h6>
                        <p>
                            <strong>Provider:</strong> {{ ucfirst($order->payment->payment_provider) }}<br>
                            <strong>Transaction ID:</strong> {{ $order->payment->provider_txn_id ?? 'N/A' }}<br>
                            <strong>Amount:</strong> Rp {{ number_format($order->payment->amount, 0, ',', '.') }}<br>
                            <strong>Paid At:</strong>
                            {{ $order->payment->paid_at ? $order->payment->paid_at->format('M d, Y H:i') : 'Not paid' }}<br>
                            @if($order->payment->expired_at)
                            <strong>Expires:</strong> {{ $order->payment->expired_at->format('M d, Y H:i') }}
                            @endif
                        </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Refund History -->
        @if($order->refunds && $order->refunds->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">Refund History</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Refund ID</th>
                                <th>Amount</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->refunds as $refund)
                            <tr>
                                <td>#{{ $refund->id }}</td>
                                <td class="text-danger">- Rp {{ number_format($refund->amount, 0, ',', '.') }}</td>
                                <td>{{ Str::limit($refund->reason, 50) }}</td>
                                <td>
                                    <span class="badge badge-{{ getRefundStatusColor($refund->status) }}">
                                        {{ ucfirst($refund->status) }}
                                    </span>
                                </td>
                                <td>{{ $refund->created_at->format('M d, Y') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-info view-refund" data-refund="{{ $refund->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Order Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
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
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog">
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

<!-- Shipping Update Modal -->
@if($order->shipment)
<div class="modal fade" id="shippingModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Shipping Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.shipping.shipments.updateStatus', $order->shipment->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Current Shipping Status:
                            <span class="badge badge-{{ getShippingStatusColor($order->shipment->status) }}">
                                {{ ucfirst($order->shipment->status) }}
                            </span>
                        </label>
                        <select name="status" class="form-control" required>
                            <option value="pending" {{ $order->shipment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="packed" {{ $order->shipment->status == 'packed' ? 'selected' : '' }}>Packed</option>
                            <option value="shipped" {{ $order->shipment->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="in_transit" {{ $order->shipment->status == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                            <option value="out_for_delivery" {{ $order->shipment->status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                            <option value="delivered" {{ $order->shipment->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="failed" {{ $order->shipment->status == 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>

                    @if($order->shipment->status == 'shipped')
                    <div class="form-group">
                        <label>Tracking Number</label>
                        <input type="text" name="tracking_no" class="form-control"
                               value="{{ $order->shipment->tracking_no }}" required>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Shipping</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Refund Modal -->
@if($order->payment && $order->payment->status == 'paid' && $order->status != 'cancelled')
<div class="modal fade" id="refundModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Process Refund</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.orders.refunds.store') }}">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <input type="hidden" name="payment_id" value="{{ $order->payment->id }}">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Refund Amount</label>
                        <input type="number" name="amount" class="form-control"
                               value="{{ $order->total_amount }}" min="1" max="{{ $order->total_amount }}"
                               step="0.01" required>
                        <small class="form-text text-muted">
                            Maximum refundable amount: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </small>
                    </div>
                    <div class="form-group">
                        <label>Refund Reason</label>
                        <textarea name="reason" class="form-control" rows="3"
                                  placeholder="Enter reason for refund..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Process Refund</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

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
                <p class="text-danger">This action cannot be undone and may trigger automatic refund if payment was made.</p>
                <div class="form-group">
                    <label>Cancellation Reason</label>
                    <textarea id="cancelReason" class="form-control" rows="3"
                              placeholder="Optional: Enter reason for cancellation"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Keep Order</button>
                <form id="cancelOrderForm" method="POST" style="display: inline;">
                    @csrf
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn btn-danger">Cancel Order</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cancel order functionality
    const cancelButtons = document.querySelectorAll('.cancel-order');
    cancelButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const orderNumber = this.getAttribute('data-order');

            document.getElementById('cancelOrderNumber').textContent = orderNumber;
            document.getElementById('cancelOrderForm').action = "{{ route('admin.orders.updateStatus', $order->id) }}";

            $('#cancelOrderModal').modal('show');
        });
    });

    // View refund details
    const viewRefundButtons = document.querySelectorAll('.view-refund');
    viewRefundButtons.forEach(button => {
        button.addEventListener('click', function() {
            const refundId = this.getAttribute('data-refund');
            // Implement refund details view
            alert('View refund details for ID: ' + refundId);
        });
    });

    // Auto-format currency inputs
    const currencyInputs = document.querySelectorAll('input[type="number"]');
    currencyInputs.forEach(input => {
        input.addEventListener('blur', function() {
            this.value = parseFloat(this.value).toFixed(2);
        });
    });
});
</script>
@endpush

@push('styles')
<style>
.timeline {
    position: relative;
    margin: 0 0 30px 0;
    padding: 0;
    list-style: none;
}
.timeline:before {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    width: 4px;
    background: #ddd;
    left: 31px;
    margin: 0;
    border-radius: 2px;
}
.timeline > .time-label > span {
    font-weight: 600;
    padding: 5px 10px;
    display: inline-block;
    background-color: #e9ecef;
    border-radius: 15px;
}
.timeline > div {
    position: relative;
    margin-bottom: 15px;
}
.timeline > div:before, .timeline > div:after {
    content: " ";
    display: table;
}
.timeline > div > .timeline-item {
    box-shadow: 0 1px 1px rgba(0,0,0,0.1);
    border-radius: 3px;
    margin-top: 0;
    background: #fff;
    color: #444;
    margin-left: 60px;
    margin-right: 15px;
    padding: 0;
    position: relative;
}
.timeline > div > .fa {
    width: 30px;
    height: 30px;
    font-size: 15px;
    line-height: 30px;
    position: absolute;
    color: #666;
    background: #d2d6de;
    border-radius: 50%;
    text-align: center;
    left: 18px;
    top: 0;
}

.badge-lg {
    font-size: 14px;
    padding: 8px 12px;
}

.customer-details p, .seller-details p {
    margin-bottom: 8px;
    font-size: 14px;
}

.btn-group-vertical .btn {
    text-align: left;
    padding: 12px 15px;
    margin-bottom: 8px;
    border-radius: 6px;
}

.address {
    line-height: 1.6;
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

// Helper function to get shipping status color
function getShippingStatusColor($status) {
    switch ($status) {
        case 'pending': return 'warning';
        case 'packed': return 'info';
        case 'shipped': return 'primary';
        case 'in_transit': return 'secondary';
        case 'out_for_delivery': return 'success';
        case 'delivered': return 'success';
        case 'failed': return 'danger';
        default: return 'secondary';
    }
}

// Helper function to get refund status color
function getRefundStatusColor($status) {
    switch ($status) {
        case 'requested': return 'warning';
        case 'approved': return 'info';
        case 'rejected': return 'danger';
        case 'processed': return 'success';
        default: return 'secondary';
    }
}
?>
