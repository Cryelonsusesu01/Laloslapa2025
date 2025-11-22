@extends('admin.layouts.app')

@section('title', 'Pending Orders')
@section('page_title', 'Pending Orders')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Orders</a></li>
<li class="breadcrumb-item active">Pending</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pending Orders ({{ $stats['pending_orders'] }})</h3>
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
                <!-- Quick Stats -->
                <div class="row mb-4">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $stats['pending_orders'] }}</h3>
                                <p>Pending Orders</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <a href="{{ route('admin.orders.pending') }}" class="small-box-footer">
                                View All <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $stats['pending_payment'] }}</h3>
                                <p>Pending Payment</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                View Payments <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $stats['today_orders'] }}</h3>
                                <p>Today's Orders</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <a href="{{ route('admin.orders.index', ['date_from' => today()->format('Y-m-d')]) }}" class="small-box-footer">
                                View Today <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $stats['total_orders'] }}</h3>
                                <p>Total Orders</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <a href="{{ route('admin.orders.index') }}" class="small-box-footer">
                                View All Orders <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Quick Action Buttons -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="btn-group">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-list"></i> All Orders
                            </a>
                            <a href="{{ route('admin.orders.pending') }}" class="btn btn-warning">
                                <i class="fas fa-clock"></i> Pending
                                <span class="badge badge-light ml-1">{{ $stats['pending_orders'] }}</span>
                            </a>
                            <a href="{{ route('admin.orders.completed') }}" class="btn btn-outline-success">
                                <i class="fas fa-check-circle"></i> Completed
                            </a>
                            <a href="{{ route('admin.orders.cancelled') }}" class="btn btn-outline-danger">
                                <i class="fas fa-times-circle"></i> Cancelled
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Pending Orders Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-warning">
                            <tr>
                                <th>Order No</th>
                                <th>Customer</th>
                                <th>Seller</th>
                                <th>Amount</th>
                                <th>Payment Status</th>
                                <th>Pending Since</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr class="{{ $order->created_at->diffInHours(now()) > 24 ? 'table-danger' : '' }}">
                                <td>
                                    <strong>
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-dark">
                                            {{ $order->order_no }}
                                        </a>
                                    </strong>
                                    <br>
                                    <small class="text-muted">{{ $order->created_at->format('M d, Y H:i') }}</small>
                                </td>
                                <td>
                                    <div class="user-block">
                                        <span class="username">{{ $order->user->name }}</span>
                                        <span class="description">{{ $order->user->email }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-light">{{ $order->seller->shop_name }}</span>
                                </td>
                                <td>
                                    <strong class="text-success">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    @if($order->payment)
                                    <span class="badge badge-{{ getPaymentStatusColor($order->payment->status) }}">
                                        {{ ucfirst($order->payment->status) }}
                                    </span>
                                    @else
                                    <span class="badge badge-secondary">No Payment</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-warning">
                                        {{ $order->created_at->diffForHumans() }}
                                    </span>
                                    @if($order->created_at->diffInHours(now()) > 24)
                                    <br>
                                    <small class="text-danger">
                                        <i class="fas fa-exclamation-triangle"></i> Over 24 hours
                                    </small>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                           class="btn btn-sm btn-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-success" data-toggle="modal"
                                           data-target="#confirmModal{{ $order->id }}" title="Confirm Order">
                                            <i class="fas fa-check"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-danger cancel-order"
                                           data-id="{{ $order->id }}" data-order="{{ $order->order_no }}" title="Cancel Order">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </div>

                                    <!-- Confirm Order Modal -->
                                    <div class="modal fade" id="confirmModal{{ $order->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Confirm Order</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to confirm order <strong>{{ $order->order_no }}</strong>?</p>
                                                        <p class="text-muted">This will move the order to "Confirmed" status.</p>
                                                        <input type="hidden" name="status" value="confirmed">
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-success">Confirm Order</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                    <h5 class="text-success">No Pending Orders</h5>
                                    <p class="text-muted">All orders have been processed!</p>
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
@endsection

@push('scripts')
<script>
// Similar search and cancel functionality as index page
</script>
@endpush
