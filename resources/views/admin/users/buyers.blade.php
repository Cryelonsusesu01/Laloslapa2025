@extends('admin.layouts.app')

@section('title', 'Buyers Management')
@section('page_title', 'Buyers Management')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Buyers</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Buyers List</h3>
                <div class="card-tools">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <input type="text" name="search" class="form-control float-right" placeholder="Search buyers..."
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
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $stats['total_buyers'] }}</h3>
                                <p>Total Buyers</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $stats['active_buyers'] }}</h3>
                                <p>Active Buyers</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $stats['active_buyers'] }}</h3>
                                <p>Active Buyers</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h3>{{ $stats['inactive_buyers'] }}</h3>
                                <p>Inactive Buyers</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-times"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Action Buttons -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="btn-group">
                            <a href="{{ route('admin.users.buyers') }}"
                               class="btn btn-{{ !request('status') && !request('email_verified') ? 'primary' : 'outline-primary' }}">
                                <i class="fas fa-list"></i> All Buyers
                            </a>
                            <a href="{{ route('admin.users.buyers', ['status' => 'active']) }}"
                               class="btn btn-{{ request('status') == 'active' ? 'success' : 'outline-success' }}">
                                <i class="fas fa-user-check"></i> Active
                                <span class="badge badge-light ml-1">{{ $stats['active_buyers'] }}</span>
                            </a>
                            <a href="{{ route('admin.users.buyers', ['status' => 'suspended']) }}"
                               class="btn btn-{{ request('status') == 'suspended' ? 'danger' : 'outline-danger' }}">
                                <i class="fas fa-user-slash"></i> Suspended
                                <span class="badge badge-light ml-1">{{ $stats['suspended_buyers'] }}</span>
                            </a>
                            <a href="{{ route('admin.users.buyers', ['email_verified' => 'verified']) }}"
                               class="btn btn-{{ request('email_verified') == 'verified' ? 'info' : 'outline-info' }}">
                                <i class="fas fa-envelope"></i> Email Verified
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <form method="GET" action="{{ route('admin.users.buyers') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3">
                                    <select name="status" class="form-control" onchange="this.form.submit()">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="email_verified" class="form-control" onchange="this.form.submit()">
                                        <option value="">All Email Status</option>
                                        <option value="verified" {{ request('email_verified') == 'verified' ? 'selected' : '' }}>Verified</option>
                                        <option value="unverified" {{ request('email_verified') == 'unverified' ? 'selected' : '' }}>Unverified</option>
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

                <!-- Buyers Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>Buyer Info</th>
                                <th>Orders</th>
                                <th>Total Spent</th>
                                <th>Reviews</th>
                                <th>Email Status</th>
                                <th>Account Status</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($buyers as $buyer)
                            <tr>
                                <td>{{ $loop->iteration + ($buyers->currentPage() - 1) * $buyers->perPage() }}</td>
                                <td>
                                    <div class="user-block">
                                        <img class="img-circle img-bordered-sm"
                                             src="{{ $buyer->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($buyer->name) . '&background=random' }}"
                                             alt="User Image" width="40">
                                        <span class="username">
                                            <a href="{{ route('admin.users.buyers.show', $buyer->id) }}">
                                                {{ $buyer->name }}
                                            </a>
                                        </span>
                                        <span class="description">{{ $buyer->email }}</span>
                                        <span class="description">
                                            <i class="fas fa-phone"></i> {{ $buyer->phone ?? 'N/A' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-info badge-lg">{{ $buyer->orders_count }}</span>
                                    @if($buyer->orders_count > 0)
                                    <br>
                                    <small class="text-muted">
                                        {{ $buyer->orders->where('status', 'completed')->count() }} completed
                                    </small>
                                    @endif
                                </td>
                                <td>
                                    @if($buyer->total_spent > 0)
                                    <strong class="text-success">
                                        Rp {{ number_format($buyer->total_spent, 0, ',', '.') }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        Avg: Rp {{ number_format($buyer->orders_count > 0 ? $buyer->total_spent / $buyer->orders_count : 0, 0, ',', '.') }}
                                    </small>
                                    @else
                                    <span class="text-muted">No purchases</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-warning">{{ $buyer->reviews_count }}</span>
                                    @if($buyer->reviews_count > 0)
                                    <br>
                                    <small class="text-muted">
                                        @php
                                            $avgRating = $buyer->reviews->avg('rating') ?? 0;
                                        @endphp
                                        {{ number_format($avgRating, 1) }} ⭐
                                    </small>
                                    @endif
                                </td>
                                <td>
                                    @if($buyer->email_verified_at)
                                    <span class="badge badge-success">
                                        <i class="fas fa-check"></i> Verified
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        {{ $buyer->email_verified_at->format('M d, Y') }}
                                    </small>
                                    @else
                                    <span class="badge badge-warning">
                                        <i class="fas fa-clock"></i> Unverified
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    @if($buyer->status == 'active')
                                    <span class="badge badge-success">Active</span>
                                    @elseif($buyer->status == 'inactive')
                                    <span class="badge badge-secondary">Inactive</span>
                                    @else
                                    <span class="badge badge-danger">Suspended</span>
                                    @endif
                                    <br>
                                    <small class="text-muted">
                                        Last login:
                                        {{ $buyer->last_login_at ? $buyer->last_login_at->diffForHumans() : 'Never' }}
                                    </small>
                                </td>
                                <td>
                                    <small>{{ $buyer->created_at->format('M d, Y') }}</small>
                                    <br>
                                    <small class="text-muted">{{ $buyer->created_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.users.buyers.show', $buyer->id) }}"
                                           class="btn btn-sm btn-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-default dropdown-toggle"
                                                data-toggle="dropdown" aria-expanded="false">
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right" role="menu">
                                            <a class="dropdown-item" href="{{ route('admin.users.buyers.show', $buyer->id) }}">
                                                <i class="fas fa-eye mr-2"></i> View Details
                                            </a>
                                            <a class="dropdown-item" href="mailto:{{ $buyer->email }}">
                                                <i class="fas fa-envelope mr-2"></i> Send Email
                                            </a>
                                            @if($buyer->phone)
                                            <a class="dropdown-item" href="tel:{{ $buyer->phone }}">
                                                <i class="fas fa-phone mr-2"></i> Call Customer
                                            </a>
                                            @endif
                                            <div class="dropdown-divider"></div>
                                            @if($buyer->status == 'active')
                                            <a class="dropdown-item suspend-buyer" href="#"
                                               data-id="{{ $buyer->id }}" data-name="{{ $buyer->name }}">
                                                <i class="fas fa-ban mr-2"></i> Suspend Account
                                            </a>
                                            @else
                                            <a class="dropdown-item activate-buyer" href="#"
                                               data-id="{{ $buyer->id }}" data-name="{{ $buyer->name }}">
                                                <i class="fas fa-check mr-2"></i> Activate Account
                                            </a>
                                            @endif
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item text-danger delete-buyer" href="#"
                                               data-id="{{ $buyer->id }}" data-name="{{ $buyer->name }}">
                                                <i class="fas fa-trash mr-2"></i> Delete Account
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No buyers found</h5>
                                    <p class="text-muted">There are no buyers matching your criteria.</p>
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
                            Showing {{ $buyers->firstItem() }} to {{ $buyers->lastItem() }} of {{ $buyers->total() }} entries
                        </p>
                    </div>
                    <div class="col-md-6">
                        <div class="float-right">
                            {{ $buyers->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Suspend Buyer Modal -->
<div class="modal fade" id="suspendBuyerModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Suspend Buyer Account</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to suspend <strong id="suspendBuyerName"></strong>'s account?</p>
                <p class="text-danger">This will prevent the buyer from logging in and making purchases.</p>
                <div class="form-group">
                    <label>Suspension Reason (Optional)</label>
                    <textarea id="suspendReason" class="form-control" rows="3"
                              placeholder="Enter reason for suspension..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="suspendBuyerForm" method="POST" style="display: inline;">
                    @csrf
                    <input type="hidden" name="status" value="suspended">
                    <button type="submit" class="btn btn-danger">Suspend Account</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Activate Buyer Modal -->
<div class="modal fade" id="activateBuyerModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Activate Buyer Account</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to activate <strong id="activateBuyerName"></strong>'s account?</p>
                <p class="text-success">The buyer will be able to login and make purchases again.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="activateBuyerForm" method="POST" style="display: inline;">
                    @csrf
                    <input type="hidden" name="status" value="active">
                    <button type="submit" class="btn btn-success">Activate Account</button>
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
    window.location.href = "{{ route('admin.users.buyers') }}";
}

// Handle Enter key in search
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        performSearch();
    }
});

// Buyer management functionality
document.addEventListener('DOMContentLoaded', function() {
    // Suspend buyer
    const suspendButtons = document.querySelectorAll('.suspend-buyer');
    suspendButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const buyerId = this.getAttribute('data-id');
            const buyerName = this.getAttribute('data-name');

            document.getElementById('suspendBuyerName').textContent = buyerName;
            document.getElementById('suspendBuyerForm').action = `/admin/users/buyers/${buyerId}/status`;

            $('#suspendBuyerModal').modal('show');
        });
    });

    // Activate buyer
    const activateButtons = document.querySelectorAll('.activate-buyer');
    activateButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const buyerId = this.getAttribute('data-id');
            const buyerName = this.getAttribute('data-name');

            document.getElementById('activateBuyerName').textContent = buyerName;
            document.getElementById('activateBuyerForm').action = `/admin/users/buyers/${buyerId}/status`;

            $('#activateBuyerModal').modal('show');
        });
    });

    // Delete buyer
    const deleteButtons = document.querySelectorAll('.delete-buyer');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const buyerId = this.getAttribute('data-id');
            const buyerName = this.getAttribute('data-name');

            if (confirm(`Are you sure you want to delete ${buyerName}'s account? This action cannot be undone and will delete all associated data.`)) {
                // Implement delete functionality
                alert('Delete buyer: ' + buyerId);
            }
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
.user-block {
    display: flex;
    flex-direction: column;
}
.user-block .username {
    font-weight: 600;
    font-size: 14px;
}
.user-block .description {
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
