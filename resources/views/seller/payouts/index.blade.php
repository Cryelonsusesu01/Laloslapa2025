@extends('seller.layouts.app')

@section('title', 'Seller Payouts')
@section('page_title', 'Payouts & Earnings')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('seller.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Payouts</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Earnings Overview Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>Rp {{ number_format($earnings['available_balance'], 0, ',', '.') }}</h3>
                    <p>Available Balance</p>
                </div>
                <div class="icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <a href="#request-payout" class="small-box-footer" onclick="showPayoutModal()">
                    Request Payout <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Rp {{ number_format($earnings['total_earnings'], 0, ',', '.') }}</h3>
                    <p>Total Earnings</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <a href="{{ route('seller.commissions.index') }}" class="small-box-footer">
                    View Commissions <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>Rp {{ number_format($earnings['pending_payouts'], 0, ',', '.') }}</h3>
                    <p>Pending Payouts</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <a href="#pending-payouts" class="small-box-footer" onclick="filterPayouts('pending')">
                    View Pending <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>Rp {{ number_format($earnings['paid_out'], 0, ',', '.') }}</h3>
                    <p>Total Paid Out</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <a href="#completed-payouts" class="small-box-footer" onclick="filterPayouts('completed')">
                    View History <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Payout Request Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Request Payout</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="payout-info">
                                <h5>Available for Payout: <span class="text-success">Rp {{ number_format($earnings['available_balance'], 0, ',', '.') }}</span></h5>
                                <p class="text-muted">
                                    Minimum payout amount: Rp {{ number_format($minPayoutAmount, 0, ',', '.') }}
                                    @if($earnings['available_balance'] < $minPayoutAmount)
                                    <span class="text-danger">• You need Rp {{ number_format($minPayoutAmount - $earnings['available_balance'], 0, ',', '.') }} more to request payout</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4 text-right">
                            @if($earnings['available_balance'] >= $minPayoutAmount)
                            <button type="button" class="btn btn-success btn-lg" onclick="showPayoutModal()">
                                <i class="fas fa-money-check-alt mr-2"></i> Request Payout
                            </button>
                            @else
                            <button type="button" class="btn btn-secondary btn-lg" disabled>
                                <i class="fas fa-money-check-alt mr-2"></i> Insufficient Balance
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payout Methods -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Payout Methods</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-sm btn-primary" onclick="showPayoutMethodModal()">
                            <i class="fas fa-plus mr-1"></i> Add Method
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($payoutMethods as $method)
                        <div class="col-md-4 mb-3">
                            <div class="payout-method-card {{ $method->is_default ? 'border-primary' : '' }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">
                                            {{ ucfirst($method->method) }}
                                            @if($method->is_default)
                                            <span class="badge badge-primary ml-1">Default</span>
                                            @endif
                                        </h6>
                                        <p class="mb-1 text-muted">
                                            @if($method->method === 'bank_transfer')
                                            {{ $method->bank_name }} • {{ $method->account_number }}
                                            @else
                                            {{ $method->account_info }}
                                            @endif
                                        </p>
                                        <small class="text-muted">Account Holder: {{ $method->account_holder }}</small>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-toggle="dropdown">
                                            <i class="fas fa-cog"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @if(!$method->is_default)
                                            <a class="dropdown-item" href="#" onclick="setDefaultMethod({{ $method->id }})">
                                                <i class="fas fa-star mr-2"></i> Set as Default
                                            </a>
                                            @endif
                                            <a class="dropdown-item" href="#" onclick="editPayoutMethod({{ $method->id }})">
                                                <i class="fas fa-edit mr-2"></i> Edit
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item text-danger" href="#" onclick="deletePayoutMethod({{ $method->id }})">
                                                <i class="fas fa-trash mr-2"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-4">
                            <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                            <h5>No Payout Methods</h5>
                            <p class="text-muted">Add a payout method to receive your earnings</p>
                            <button type="button" class="btn btn-primary" onclick="showPayoutMethodModal()">
                                <i class="fas fa-plus mr-1"></i> Add Payout Method
                            </button>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payout History -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Payout History</h3>
                    <div class="card-tools">
                        <div class="input-group input-group-sm" style="width: 200px;">
                            <input type="text" name="table_search" class="form-control float-right" placeholder="Search..." id="payout-search">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-default" onclick="searchPayouts()">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Payout ID</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                    <th>Requested Date</th>
                                    <th>Processed Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payouts as $payout)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold">#{{ $payout->id }}</div>
                                        <small class="text-muted">{{ $payout->payout_method }}</small>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-success">
                                            Rp {{ number_format($payout->amount, 0, ',', '.') }}
                                        </div>
                                        <small class="text-muted">
                                            Fee: Rp {{ number_format($payout->fee ?? 0, 0, ',', '.') }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="text-capitalize">{{ str_replace('_', ' ', $payout->payout_method) }}</div>
                                        <small class="text-muted">
                                            @if(isset($payout->details['bank_name']))
                                            {{ $payout->details['bank_name'] }}
                                            @endif
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $payout->getStatusBadgeColor() }} badge-lg">
                                            {{ ucfirst($payout->status) }}
                                        </span>
                                        @if($payout->status === 'processing')
                                        <div class="progress progress-xs mt-1">
                                            <div class="progress-bar bg-warning" style="width: 70%"></div>
                                        </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-nowrap">
                                            {{ $payout->requested_at->format('M j, Y') }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $payout->requested_at->format('H:i') }}
                                        </small>
                                    </td>
                                    <td>
                                        @if($payout->processed_at)
                                        <div class="text-nowrap">
                                            {{ $payout->processed_at->format('M j, Y') }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $payout->processed_at->format('H:i') }}
                                        </small>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-info" onclick="viewPayoutDetails({{ $payout->id }})" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @if($payout->status === 'pending')
                                            <button type="button" class="btn btn-sm btn-warning" onclick="cancelPayout({{ $payout->id }})" title="Cancel Payout">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-money-check fa-3x text-muted mb-3"></i>
                                            <h4>No Payout History</h4>
                                            <p class="text-muted">You haven't requested any payouts yet.</p>
                                            @if($earnings['available_balance'] >= $minPayoutAmount)
                                            <button type="button" class="btn btn-success" onclick="showPayoutModal()">
                                                <i class="fas fa-money-check-alt mr-1"></i> Request Your First Payout
                                            </button>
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
                @if($payouts->hasPages())
                <div class="card-footer clearfix">
                    <div class="float-left">
                        <span class="text-muted">
                            Showing {{ $payouts->firstItem() }} to {{ $payouts->lastItem() }} of {{ $payouts->total() }} payouts
                        </span>
                    </div>
                    <div class="float-right">
                        {{ $payouts->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Payout Request Modal -->
<div class="modal fade" id="payoutModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Request Payout</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="payoutForm" action="{{ route('seller.payouts.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="payout_amount">Payout Amount</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number"
                                   name="amount"
                                   id="payout_amount"
                                   class="form-control"
                                   min="{{ $minPayoutAmount }}"
                                   max="{{ $earnings['available_balance'] }}"
                                   value="{{ $earnings['available_balance'] >= $minPayoutAmount ? $earnings['available_balance'] : 0 }}"
                                   required>
                        </div>
                        <small class="form-text text-muted">
                            Available: Rp {{ number_format($earnings['available_balance'], 0, ',', '.') }} |
                            Min: Rp {{ number_format($minPayoutAmount, 0, ',', '.') }}
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="payout_method">Payout Method</label>
                        <select name="payout_method_id" id="payout_method" class="form-control" required>
                            <option value="">Select Payout Method</option>
                            @foreach($payoutMethods as $method)
                            <option value="{{ $method->id }}" {{ $method->is_default ? 'selected' : '' }}>
                                {{ ucfirst($method->method) }} -
                                @if($method->method === 'bank_transfer')
                                {{ $method->bank_name }} ({{ $method->account_number }})
                                @else
                                {{ $method->account_info }}
                                @endif
                            </option>
                            @endforeach
                        </select>
                        @if($payoutMethods->isEmpty())
                        <small class="text-danger">
                            You need to add a payout method first.
                            <a href="#" onclick="showPayoutMethodModal()">Add Payout Method</a>
                        </small>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="notes">Notes (Optional)</label>
                        <textarea name="notes" id="notes" class="form-control" rows="2" placeholder="Any additional notes..."></textarea>
                    </div>

                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> Payout Information</h6>
                        <ul class="mb-0 pl-3">
                            <li>Processing time: 2-5 business days</li>
                            <li>Minimum payout: Rp {{ number_format($minPayoutAmount, 0, ',', '.') }}</li>
                            <li>Transaction fee: Rp {{ number_format($payoutFee, 0, ',', '.') }} per payout</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="submitPayout" {{ $payoutMethods->isEmpty() ? 'disabled' : '' }}>
                        <i class="fas fa-paper-plane mr-1"></i> Request Payout
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Payout Method Modal -->
<div class="modal fade" id="payoutMethodModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="payoutMethodModalTitle">Add Payout Method</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="payoutMethodForm" action="{{ route('seller.payouts.methods.store') }}" method="POST">
                @csrf
                <input type="hidden" name="method_id" id="method_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="method_type">Payout Method</label>
                        <select name="method" id="method_type" class="form-control" required onchange="toggleMethodFields()">
                            <option value="">Select Method</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="e_wallet">E-Wallet</option>
                            <option value="cash">Cash Pickup</option>
                        </select>
                    </div>

                    <!-- Bank Transfer Fields -->
                    <div id="bank_fields" style="display: none;">
                        <div class="form-group">
                            <label for="bank_name">Bank Name</label>
                            <select name="bank_name" id="bank_name" class="form-control">
                                <option value="">Select Bank</option>
                                <option value="BCA">BCA</option>
                                <option value="BRI">BRI</option>
                                <option value="BNI">BNI</option>
                                <option value="Mandiri">Mandiri</option>
                                <option value="CIMB">CIMB Niaga</option>
                                <option value="Permata">Permata Bank</option>
                                <option value="Other">Other Bank</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="account_number">Account Number</label>
                            <input type="text" name="account_number" id="account_number" class="form-control" placeholder="Enter account number">
                        </div>
                    </div>

                    <!-- E-Wallet Fields -->
                    <div id="ewallet_fields" style="display: none;">
                        <div class="form-group">
                            <label for="ewallet_provider">E-Wallet Provider</label>
                            <select name="account_info" id="ewallet_provider" class="form-control">
                                <option value="">Select Provider</option>
                                <option value="Gopay">Gopay</option>
                                <option value="OVO">OVO</option>
                                <option value="Dana">DANA</option>
                                <option value="LinkAja">LinkAja</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="ewallet_number">Phone Number</label>
                            <input type="text" name="account_number" id="ewallet_number" class="form-control" placeholder="Enter phone number">
                        </div>
                    </div>

                    <!-- Common Fields -->
                    <div class="form-group">
                        <label for="account_holder">Account Holder Name</label>
                        <input type="text" name="account_holder" id="account_holder" class="form-control" placeholder="Enter account holder name" required>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" name="is_default" id="is_default" class="form-check-input">
                        <label for="is_default" class="form-check-label">Set as default payout method</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="submitPayoutMethod">Save Method</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Payout Details Modal -->
<div class="modal fade" id="payoutDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Payout Details</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="payoutDetailsContent">
                <!-- Details will be loaded via AJAX -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize payout amount slider
        const amountInput = document.getElementById('payout_amount');
        if (amountInput) {
            amountInput.addEventListener('input', function() {
                const min = parseInt(this.min);
                const max = parseInt(this.max);
                const value = parseInt(this.value);

                if (value < min) {
                    this.value = min;
                } else if (value > max) {
                    this.value = max;
                }
            });
        }
    });

    function showPayoutModal() {
        if ({{ $payoutMethods->isEmpty() ? 'true' : 'false' }}) {
            alert('Please add a payout method first.');
            showPayoutMethodModal();
            return;
        }
        $('#payoutModal').modal('show');
    }

    function showPayoutMethodModal() {
        document.getElementById('payoutMethodModalTitle').textContent = 'Add Payout Method';
        document.getElementById('payoutMethodForm').reset();
        document.getElementById('method_id').value = '';
        resetMethodFields();
        $('#payoutMethodModal').modal('show');
    }

    function toggleMethodFields() {
        const methodType = document.getElementById('method_type').value;

        // Hide all fields first
        document.getElementById('bank_fields').style.display = 'none';
        document.getElementById('ewallet_fields').style.display = 'none';

        // Show relevant fields
        if (methodType === 'bank_transfer') {
            document.getElementById('bank_fields').style.display = 'block';
        } else if (methodType === 'e_wallet') {
            document.getElementById('ewallet_fields').style.display = 'block';
        }
    }

    function resetMethodFields() {
        document.getElementById('bank_fields').style.display = 'none';
        document.getElementById('ewallet_fields').style.display = 'none';
        document.getElementById('bank_name').value = '';
        document.getElementById('account_number').value = '';
        document.getElementById('ewallet_provider').value = '';
        document.getElementById('ewallet_number').value = '';
    }

    function setDefaultMethod(methodId) {
        if (confirm('Are you sure you want to set this as your default payout method?')) {
            fetch(`/seller/payouts/methods/${methodId}/set-default`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to set default method: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to set default method. Please try again.');
            });
        }
    }

    function editPayoutMethod(methodId) {
        fetch(`/seller/payouts/methods/${methodId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const method = data.method;
                    document.getElementById('payoutMethodModalTitle').textContent = 'Edit Payout Method';
                    document.getElementById('method_id').value = method.id;
                    document.getElementById('method_type').value = method.method;
                    document.getElementById('account_holder').value = method.account_holder;
                    document.getElementById('is_default').checked = method.is_default;

                    toggleMethodFields();

                    if (method.method === 'bank_transfer') {
                        document.getElementById('bank_name').value = method.bank_name;
                        document.getElementById('account_number').value = method.account_number;
                    } else if (method.method === 'e_wallet') {
                        document.getElementById('ewallet_provider').value = method.account_info;
                        document.getElementById('ewallet_number').value = method.account_number;
                    }

                    $('#payoutMethodModal').modal('show');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to load method details.');
            });
    }

    function deletePayoutMethod(methodId) {
        if (confirm('Are you sure you want to delete this payout method? This action cannot be undone.')) {
            fetch(`/seller/payouts/methods/${methodId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to delete method: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to delete method. Please try again.');
            });
        }
    }

    function viewPayoutDetails(payoutId) {
        fetch(`/seller/payouts/${payoutId}/details`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('payoutDetailsContent').innerHTML = html;
                $('#payoutDetailsModal').modal('show');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to load payout details.');
            });
    }

    function cancelPayout(payoutId) {
        if (confirm('Are you sure you want to cancel this payout request? This action cannot be undone.')) {
            fetch(`/seller/payouts/${payoutId}/cancel`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to cancel payout: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to cancel payout. Please try again.');
            });
        }
    }

    function filterPayouts(status) {
        window.location.href = `{{ route('seller.payouts.index') }}?status=${status}`;
    }

    function searchPayouts() {
        const searchTerm = document.getElementById('payout-search').value;
        if (searchTerm) {
            window.location.href = `{{ route('seller.payouts.index') }}?search=${encodeURIComponent(searchTerm)}`;
        }
    }

    // Form submissions
    document.getElementById('payoutForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                $('#payoutModal').modal('hide');
                location.reload();
            } else {
                alert('Failed to request payout: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to request payout. Please try again.');
        });
    });

    document.getElementById('payoutMethodForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                $('#payoutMethodModal').modal('hide');
                location.reload();
            } else {
                alert('Failed to save payout method: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to save payout method. Please try again.');
        });
    });
</script>
@endpush

@push('styles')
<style>
    .payout-method-card {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 15px;
        transition: all 0.3s ease;
    }

    .payout-method-card:hover {
        border-color: #007bff;
        box-shadow: 0 2px 10px rgba(0,123,255,0.1);
    }

    .payout-method-card.border-primary {
        border-color: #007bff !important;
        background-color: #f8f9ff;
    }

    .badge-lg {
        font-size: 0.85em;
        padding: 0.35em 0.65em;
    }

    .empty-state {
        padding: 40px 20px;
        text-align: center;
    }

    .progress-xs {
        height: 3px;
    }

    .table-responsive {
        min-height: 400px;
    }
</style>
@endpush
