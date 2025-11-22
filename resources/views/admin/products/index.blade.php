@extends('admin.layouts.app')

@section('title', 'Product Management')
@section('page_title', 'Product Management')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Products</li>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .product-image {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 5px;
    }
    .status-badge {
        font-size: 0.75rem;
    }
    .action-buttons .btn {
        padding: 0.25rem 0.5rem;
        margin: 0.1rem;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(0,0,0,0.025);
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">All Products</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.products.create') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <input type="text" class="form-control" id="searchInput" placeholder="Search products...">
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="out_of_stock">Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" id="categoryFilter">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-default" id="resetFilters">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="table-responsive">
                    <table class="table table-hover table-striped" id="productsTable">
                        <thead>
                            <tr>
                                <th width="50">Image</th>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Category</th>
                                <th>Seller</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Sales</th>
                                <th width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td>
                                    @if(!empty($product->images) && count($product->images) > 0)
                                        @php
                                            $imageSrc = $product->images[0];
                                            if (filter_var($imageSrc, FILTER_VALIDATE_URL)) {
                                                $src = $imageSrc;
                                            } else {
                                                $src = asset('storage/' . $imageSrc);
                                            }
                                        @endphp
                                        <img src="{{ $src }}"
                                             alt="{{ $product->name }}"
                                             class="product-image"
                                             onerror="this.src='/admin/img/default-product.png'">
                                    @else
                                        <img src="/admin/img/default-product.png"
                                             alt="No Image"
                                             class="product-image">
                                    @endif
                                </td>
                                <td>
                                    <div class="font-weight-bold">{{ Str::limit($product->name, 40) }}</div>
                                    <small class="text-muted">{{ Str::limit($product->short_desc, 50) }}</small>
                                </td>
                                <td>
                                    <code>{{ $product->sku }}</code>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $product->category->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <small>{{ $product->seller->shop_name ?? 'N/A' }}</small>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-primary">
                                        Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                    </div>
                                    @if($product->sale_price)
                                        <small class="text-success text-decoration-line-through">
                                            Rp {{ number_format($product->sale_price, 0, ',', '.') }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($product->stock_quantity > 10)
                                        <span class="badge bg-success">{{ $product->stock_quantity }}</span>
                                    @elseif($product->stock_quantity > 0)
                                        <span class="badge bg-warning">{{ $product->stock_quantity }}</span>
                                    @else
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge status-badge badge-{{ $product->is_active ? 'success' : 'danger' }}">
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <div class="font-weight-bold">{{ $product->sold_count }}</div>
                                        <small class="text-muted">sold</small>
                                    </div>
                                </td>
                                <td class="action-buttons">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="btn btn-sm btn-primary"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button"
                                                class="btn btn-sm btn-{{ $product->is_active ? 'warning' : 'success' }} toggle-status"
                                                data-id="{{ $product->id }}"
                                                data-status="{{ $product->is_active }}"
                                                title="{{ $product->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="fas fa-{{ $product->is_active ? 'eye-slash' : 'eye' }}"></i>
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-danger delete-product"
                                                data-id="{{ $product->id }}"
                                                data-name="{{ $product->name }}"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="dataTables_info">
                            Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} entries
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="float-right">
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete product "<strong id="productName"></strong>"?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Product</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    const table = $('#productsTable').DataTable({
        "paging": false,
        "searching": false,
        "info": false,
        "ordering": true,
        "autoWidth": false,
        "responsive": true
    });

    // Search functionality
    $('#searchInput').on('keyup', function() {
        table.search(this.value).draw();
    });

    // Status filter
    $('#statusFilter').on('change', function() {
        const status = this.value;
        table.column(7).search(status).draw();
    });

    // Category filter
    $('#categoryFilter').on('change', function() {
        const categoryId = this.value;
        table.column(3).search(categoryId).draw();
    });

    // Reset filters
    $('#resetFilters').on('click', function() {
        $('#searchInput').val('');
        $('#statusFilter').val('');
        $('#categoryFilter').val('');
        table.search('').columns().search('').draw();
    });

    // Toggle product status
    $('.toggle-status').on('click', function() {
        const productId = $(this).data('id');
        const currentStatus = $(this).data('status');
        const newStatus = !currentStatus;

        $.ajax({
            url: '{{ url("admin/products") }}/' + productId + '/status',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                is_active: newStatus
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    toastr.error('Failed to update product status');
                }
            },
            error: function(xhr) {
                toastr.error('An error occurred while updating product status');
            }
        });
    });

    // Delete product confirmation
    $('.delete-product').on('click', function() {
        const productId = $(this).data('id');
        const productName = $(this).data('name');

        $('#productName').text(productName);
        $('#deleteForm').attr('action', '{{ url("admin/products") }}/' + productId);
        $('#deleteModal').modal('show');
    });

    // Success message from session
    @if(session('success'))
        toastr.success('{{ session('success') }}');
    @endif

    @if(session('error'))
        toastr.error('{{ session('error') }}');
    @endif
});
</script>
@endpush
