@extends('admin.layouts.app')

@section('title', 'Sellers Management')
@section('page_title', 'Sellers Management')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Sellers</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Sellers List</h3>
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
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $stats['total_sellers'] }}</h3>
                                <p>Total Sellers</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-store"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $stats['verified_sellers'] }}</h3>
                                <p>Verified Sellers</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $stats['pending_verification'] }}</h3>
                                <p>Pending Verification</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h3>{{ $stats['active_sellers'] }}</h3>
                                <p>Active Sellers</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <form method="GET" action="{{ route('admin.users.sellers') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3">
                                    <select name="verified" class="form-control" onchange="this.form.submit()">
                                        <option value="">All Verification Status</option>
                                        <option value="1" {{ request('verified') == '1' ? 'selected' : '' }}>Verified</option>
                                        <option value="0" {{ request('verified') == '0' ? 'selected' : '' }}>Not Verified</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="status" class="form-control" onchange="this.form.submit()">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-default" onclick="resetFilters()">
                                        <i class="fas fa-redo"></i> Reset
                                    </button>
                                </div>
                                <div class="col-md-3 text-right">
                                    <a href="{{ route('admin.users.export.sellers') }}" class="btn btn-success">
                                        <i class="fas fa-download"></i> Export
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Sellers Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Seller Info</th>
                                <th>Shop Details</th>
                                <th>Products</th>
                                <th>Orders</th>
                                <th>Total Sales</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sellers as $seller)
                            <tr>
                                <td>{{ $loop->iteration + ($sellers->currentPage() - 1) * $sellers->perPage() }}</td>
                                <td>
                                    <div class="user-block">
                                        <img class="img-circle img-bordered-sm"
                                             src="{{ $seller->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($seller->user->name) . '&background=random' }}"
                                             alt="User Image" width="40">
                                        <span class="username">
                                            <a href="{{ route('admin.users.sellers.show', $seller->id) }}">
                                                {{ $seller->user->name }}
                                            </a>
                                        </span>
                                        <span class="description">{{ $seller->user->email }}</span>
                                        <span class="description">
                                            <i class="fas fa-phone"></i> {{ $seller->user->phone ?? 'N/A' }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $seller->shop_name }}</strong><br>
                                    <small class="text-muted">{{ Str::limit($seller->description, 50) }}</small><br>
                                    @if($seller->verified)
                                        <span class="badge badge-success"><i class="fas fa-check"></i> Verified</span>
                                    @else
                                        <span class="badge badge-warning"><i class="fas fa-clock"></i> Pending</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-info">{{ $seller->products_count }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-primary">{{ $seller->orders_count }}</span>
                                </td>
                                <td>
                                    <strong>Rp {{ number_format($seller->total_sales_amount ?? 0, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    <div class="rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= floor($seller->rating_avg))
                                                <i class="fas fa-star text-warning"></i>
                                            @elseif($i == ceil($seller->rating_avg) && fmod($seller->rating_avg, 1) != 0)
                                                <i class="fas fa-star-half-alt text-warning"></i>
                                            @else
                                                <i class="far fa-star text-warning"></i>
                                            @endif
                                        @endfor
                                        <small class="text-muted">({{ number_format($seller->rating_avg, 1) }})</small>
                                    </div>
                                </td>
                                <td>
                                    @if($seller->user->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @elseif($seller->user->status == 'inactive')
                                        <span class="badge badge-secondary">Inactive</span>
                                    @else
                                        <span class="badge badge-danger">Suspended</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.users.sellers.show', $seller->id) }}"
                                           class="btn btn-sm btn-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-default dropdown-toggle"
                                                data-toggle="dropdown" aria-expanded="false">
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right" role="menu">
                                            <a class="dropdown-item" href="{{ route('admin.users.sellers.show', $seller->id) }}">
                                                <i class="fas fa-eye mr-2"></i> View Details
                                            </a>
                                            @if(!$seller->verified)
                                                <a class="dropdown-item verify-seller" href="#"
                                                   data-id="{{ $seller->id }}" data-name="{{ $seller->shop_name }}">
                                                    <i class="fas fa-check-circle mr-2"></i> Verify Seller
                                                </a>
                                            @endif
                                            @if($seller->user->status == 'active')
                                                <a class="dropdown-item suspend-seller" href="#"
                                                   data-id="{{ $seller->id }}" data-name="{{ $seller->shop_name }}">
                                                    <i class="fas fa-ban mr-2"></i> Suspend
                                                </a>
                                            @else
                                                <a class="dropdown-item activate-seller" href="#"
                                                   data-id="{{ $seller->id }}" data-name="{{ $seller->shop_name }}">
                                                    <i class="fas fa-check mr-2"></i> Activate
                                                </a>
                                            @endif
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item text-danger delete-seller" href="#"
                                               data-id="{{ $seller->id }}" data-name="{{ $seller->shop_name }}">
                                                <i class="fas fa-trash mr-2"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="fas fa-store fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No sellers found</h5>
                                    <p class="text-muted">There are no sellers matching your criteria.</p>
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
                            Showing {{ $sellers->firstItem() }} to {{ $sellers->lastItem() }} of {{ $sellers->total() }} entries
                        </p>
                    </div>
                    <div class="col-md-6">
                        <div class="float-right">
                            {{ $sellers->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Verification Modal -->
<div class="modal fade" id="verifySellerModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Verify Seller</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to verify <strong id="verifySellerName"></strong>?</p>
                <p class="text-muted">This will mark the seller as verified and they will be able to access all seller features.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="verifySellerForm" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-success">Verify Seller</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Suspend Modal -->
<div class="modal fade" id="suspendSellerModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Suspend Seller</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to suspend <strong id="suspendSellerName"></strong>?</p>
                <p class="text-danger">This will deactivate all their products and prevent them from accessing seller features.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="suspendSellerForm" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Suspend Seller</button>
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
    window.location.href = "{{ route('admin.users.sellers') }}";
}

// Handle Enter key in search
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        performSearch();
    }
});

// Verification modal
document.addEventListener('DOMContentLoaded', function() {
    const verifyButtons = document.querySelectorAll('.verify-seller');
    verifyButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const sellerId = this.getAttribute('data-id');
            const sellerName = this.getAttribute('data-name');

            document.getElementById('verifySellerName').textContent = sellerName;
            document.getElementById('verifySellerForm').action = `/admin/users/sellers/${sellerId}/verify`;

            $('#verifySellerModal').modal('show');
        });
    });

    // Suspend modal
    const suspendButtons = document.querySelectorAll('.suspend-seller');
    suspendButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const sellerId = this.getAttribute('data-id');
            const sellerName = this.getAttribute('data-name');

            document.getElementById('suspendSellerName').textContent = sellerName;
            document.getElementById('suspendSellerForm').action = `/admin/users/sellers/${sellerId}/suspend`;

            $('#suspendSellerModal').modal('show');
        });
    });

    // Activate seller
    const activateButtons = document.querySelectorAll('.activate-seller');
    activateButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const sellerId = this.getAttribute('data-id');
            const sellerName = this.getAttribute('data-name');

            if (confirm(`Are you sure you want to activate ${sellerName}?`)) {
                fetch(`/admin/users/sellers/${sellerId}/activate`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                }).then(response => {
                    if (response.ok) {
                        location.reload();
                    }
                });
            }
        });
    });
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
.rating {
    display: flex;
    align-items: center;
    gap: 2px;
}
.small-box {
    transition: transform 0.2s;
}
.small-box:hover {
    transform: translateY(-5px);
}
</style>
@endpush
