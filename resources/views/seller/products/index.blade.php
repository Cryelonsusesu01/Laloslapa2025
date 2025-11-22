@extends('seller.layouts.app')

@section('title', 'Seller Products')
@section('page_title', 'Products Management')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('seller.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Products</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $stats['total_products'] }}</h3>
                    <p>Total Products</p>
                </div>
                <div class="icon">
                    <i class="fas fa-box"></i>
                </div>
                <a href="{{ route('seller.products.index') }}" class="small-box-footer">
                    View All <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $stats['active_products'] }}</h3>
                    <p>Active Products</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <a href="{{ route('seller.products.index', ['status' => 'active']) }}" class="small-box-footer">
                    View Active <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $stats['out_of_stock'] }}</h3>
                    <p>Out of Stock</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <a href="{{ route('seller.products.inventory') }}" class="small-box-footer">
                    Manage Stock <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $stats['total_sold'] }}</h3>
                    <p>Total Sold</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <small>Analytics Coming Soon</small>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="btn-group">
                                <a href="{{ route('seller.products.create') }}" class="btn btn-success">
                                    <i class="fas fa-plus mr-2"></i> Add New Product
                                </a>
                                <a href="{{ route('seller.products.inventory') }}" class="btn btn-warning">
                                    <i class="fas fa-warehouse mr-2"></i> Manage Inventory
                                </a>
                                <a href="{{ route('seller.products.import') }}" class="btn btn-info">
                                    <i class="fas fa-upload mr-2"></i> Import Products
                                </a>
                                <button type="button" class="btn btn-secondary" onclick="exportProducts()">
                                    <i class="fas fa-download mr-2"></i> Export
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4 text-right">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search products..." id="searchInput">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" onclick="searchProducts()">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('seller.products.index') }}" method="GET" id="filterForm">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control" onchange="this.form.submit()">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="stock">Stock Status</label>
                                    <select name="stock" id="stock" class="form-control" onchange="this.form.submit()">
                                        <option value="">All Stock</option>
                                        <option value="in_stock" {{ request('stock') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                                        <option value="out_of_stock" {{ request('stock') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                                        <option value="low_stock" {{ request('stock') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="category">Category</label>
                                    <select name="category" id="category" class="form-control" onchange="this.form.submit()">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="sort">Sort By</label>
                                    <select name="sort" id="sort" class="form-control" onchange="this.form.submit()">
                                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name A-Z</option>
                                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name Z-A</option>
                                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price High to Low</option>
                                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price Low to High</option>
                                        <option value="best_selling" {{ request('sort') == 'best_selling' ? 'selected' : '' }}>Best Selling</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="price_min">Min Price</label>
                                    <input type="number" name="price_min" id="price_min" class="form-control" placeholder="Min" value="{{ request('price_min') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="price_max">Max Price</label>
                                    <input type="number" name="price_max" id="price_max" class="form-control" placeholder="Max" value="{{ request('price_max') }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 text-right">
                                <button type="submit" class="btn btn-primary mr-2">
                                    <i class="fas fa-filter mr-1"></i> Apply Filters
                                </button>
                                <a href="{{ route('seller.products.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times mr-1"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Grid/Table View -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Products ({{ $products->total() }})</h3>
                    <div class="card-tools">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-default active" id="tableViewBtn" onclick="toggleView('table')">
                                <i class="fas fa-list"></i> Table
                            </button>
                            <button type="button" class="btn btn-sm btn-default" id="gridViewBtn" onclick="toggleView('grid')">
                                <i class="fas fa-th"></i> Grid
                            </button>
                        </div>
                        <div class="form-check-inline ml-3">
                            <input type="checkbox" id="selectAll" class="form-check-input">
                            <label for="selectAll" class="form-check-label mr-3">Select All</label>
                        </div>
                        <div class="btn-group ml-3">
                            <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-cog mr-1"></i> Bulk Actions
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#" onclick="bulkUpdateStatus('active')">
                                    <i class="fas fa-check-circle text-success mr-2"></i> Activate
                                </a>
                                <a class="dropdown-item" href="#" onclick="bulkUpdateStatus('inactive')">
                                    <i class="fas fa-times-circle text-danger mr-2"></i> Deactivate
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" onclick="bulkUpdateStock()">
                                    <i class="fas fa-warehouse text-warning mr-2"></i> Update Stock
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="#" onclick="bulkDeleteProducts()">
                                    <i class="fas fa-trash mr-2"></i> Delete Products
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table View -->
                <div class="card-body p-0" id="tableView">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 30px;">
                                        <input type="checkbox" id="selectAllCheckbox">
                                    </th>
                                    <th style="width: 80px;">Image</th>
                                    <th>Product Info</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Sales</th>
                                    <th>Status</th>
                                    <th>Rating</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                <tr class="product-row {{ $product->stock_quantity == 0 ? 'table-danger' : ($product->stock_quantity < 10 ? 'table-warning' : '') }}">
                                    <td>
                                        <input type="checkbox" class="product-checkbox" value="{{ $product->id }}">
                                    </td>
                                    <td>
                                        @if($product->images && count($product->images) > 0)
                                        <img src="{{ asset('storage/' . $product->images[0]) }}"
                                             alt="{{ $product->name }}"
                                             class="img-thumbnail"
                                             style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                        <div class="img-thumbnail d-flex align-items-center justify-content-center bg-light"
                                             style="width: 60px; height: 60px;">
                                            <i class="fas fa-box text-muted"></i>
                                        </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="product-info">
                                            <div class="font-weight-bold">
                                                <a href="{{ route('seller.products.show', $product) }}" class="text-dark">
                                                    {{ Str::limit($product->name, 50) }}
                                                </a>
                                            </div>
                                            <small class="text-muted">SKU: {{ $product->sku }}</small>
                                            <div class="mt-1">
                                                @if($product->type === 'variable')
                                                <span class="badge badge-info">Variable</span>
                                                @endif
                                                @if($product->sale_price)
                                                <span class="badge badge-success">On Sale</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-light">{{ $product->category->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <div class="price-info">
                                            <div class="font-weight-bold text-primary">
                                                Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                            </div>
                                            @if($product->sale_price)
                                            <div class="text-success">
                                                <small>Sale: Rp {{ number_format($product->sale_price, 0, ',', '.') }}</small>
                                            </div>
                                            <div class="text-danger">
                                                <small>
                                                    <i class="fas fa-tag"></i>
                                                    {{ $product->discount_percentage }}% off
                                                </small>
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="stock-info">
                                            <span class="font-weight-bold {{ $product->stock_quantity == 0 ? 'text-danger' : ($product->stock_quantity < 10 ? 'text-warning' : 'text-success') }}">
                                                {{ $product->stock_quantity }}
                                            </span>
                                            <small class="text-muted">in stock</small>
                                            @if($product->type === 'variable')
                                            <div>
                                                <small class="text-info">
                                                    {{ $product->variants->count() }} variants
                                                </small>
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="sales-info text-center">
                                            <div class="font-weight-bold text-success">
                                                {{ $product->sold_count }}
                                            </div>
                                            <small class="text-muted">sold</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $product->is_active ? 'success' : 'secondary' }}">
                                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="rating-info text-center">
                                            <div class="star-rating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star{{ $i <= $product->average_rating ? ' text-warning' : ' text-muted' }}"></i>
                                                @endfor
                                            </div>
                                            <small class="text-muted">
                                                ({{ number_format($product->average_rating, 1) }})
                                            </small>
                                            <div>
                                                <small class="text-muted">
                                                    {{ $product->reviews_count }} reviews
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('seller.products.show', $product) }}" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-sm btn-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-secondary dropdown-toggle dropdown-toggle-split" data-toggle="dropdown">
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('seller.products.show', $product) }}">
                                                    <i class="fas fa-eye mr-2"></i> View Details
                                                </a>
                                                <a class="dropdown-item" href="{{ route('seller.products.edit', $product) }}">
                                                    <i class="fas fa-edit mr-2"></i> Edit Product
                                                </a>
                                                @if($product->type === 'variable')
                                                <a class="dropdown-item" href="{{ route('seller.products.variants', $product) }}">
                                                    <i class="fas fa-list mr-2"></i> Manage Variants
                                                </a>
                                                @endif
                                                <div class="dropdown-divider"></div>
                                                @if($product->is_active)
                                                <a class="dropdown-item text-warning" href="#" onclick="updateProductStatus({{ $product->id }}, 'inactive')">
                                                    <i class="fas fa-times-circle mr-2"></i> Deactivate
                                                </a>
                                                @else
                                                <a class="dropdown-item text-success" href="#" onclick="updateProductStatus({{ $product->id }}, 'active')">
                                                    <i class="fas fa-check-circle mr-2"></i> Activate
                                                </a>
                                                @endif
                                                <a class="dropdown-item" href="#" onclick="duplicateProduct({{ $product->id }})">
                                                    <i class="fas fa-copy mr-2"></i> Duplicate
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item text-danger" href="#" onclick="deleteProduct({{ $product->id }})">
                                                    <i class="fas fa-trash mr-2"></i> Delete
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                            <h4>No Products Found</h4>
                                            <p class="text-muted">You haven't added any products yet or no products match your filters.</p>
                                            <a href="{{ route('seller.products.create') }}" class="btn btn-success">
                                                <i class="fas fa-plus mr-1"></i> Add Your First Product
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Grid View -->
                <div class="card-body" id="gridView" style="display: none;">
                    <div class="row">
                        @foreach($products as $product)
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4">
                            <div class="card product-card h-100 {{ $product->stock_quantity == 0 ? 'border-danger' : ($product->stock_quantity < 10 ? 'border-warning' : '') }}">
                                <div class="position-relative">
                                    @if($product->images && count($product->images) > 0)
                                    <img src="{{ asset('storage/' . $product->images[0]) }}"
                                         class="card-img-top"
                                         alt="{{ $product->name }}"
                                         style="height: 200px; object-fit: cover;">
                                    @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="fas fa-box fa-3x text-muted"></i>
                                    </div>
                                    @endif
                                    <div class="position-absolute top-0 right-0 p-2">
                                        <input type="checkbox" class="product-checkbox" value="{{ $product->id }}">
                                    </div>
                                    <div class="position-absolute top-0 left-0 p-2">
                                        @if($product->type === 'variable')
                                        <span class="badge badge-info">Variable</span>
                                        @endif
                                        @if($product->sale_price)
                                        <span class="badge badge-success">Sale</span>
                                        @endif
                                        @if($product->stock_quantity == 0)
                                        <span class="badge badge-danger">Out of Stock</span>
                                        @elseif($product->stock_quantity < 10)
                                        <span class="badge badge-warning">Low Stock</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <a href="{{ route('seller.products.show', $product) }}" class="text-dark">
                                            {{ Str::limit($product->name, 50) }}
                                        </a>
                                    </h6>
                                    <p class="card-text">
                                        <small class="text-muted">SKU: {{ $product->sku }}</small>
                                    </p>
                                    <div class="price-section mb-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="h5 text-primary mb-0">
                                                Rp {{ number_format($product->sale_price ?? $product->base_price, 0, ',', '.') }}
                                            </span>
                                            @if($product->sale_price)
                                            <small class="text-muted text-decoration-line-through">
                                                Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                            </small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="product-meta">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <small class="text-muted">Stock</small>
                                                <div class="font-weight-bold {{ $product->stock_quantity == 0 ? 'text-danger' : ($product->stock_quantity < 10 ? 'text-warning' : 'text-success') }}">
                                                    {{ $product->stock_quantity }}
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-muted">Sold</small>
                                                <div class="font-weight-bold text-success">
                                                    {{ $product->sold_count }}
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-muted">Rating</small>
                                                <div class="star-rating">
                                                    <i class="fas fa-star text-warning"></i>
                                                    <small>{{ number_format($product->average_rating, 1) }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="btn-group w-100">
                                        <a href="{{ route('seller.products.show', $product) }}" class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-toggle="dropdown">
                                                <i class="fas fa-cog"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                @if($product->is_active)
                                                <a class="dropdown-item text-warning" href="#" onclick="updateProductStatus({{ $product->id }}, 'inactive')">
                                                    <i class="fas fa-times-circle mr-2"></i> Deactivate
                                                </a>
                                                @else
                                                <a class="dropdown-item text-success" href="#" onclick="updateProductStatus({{ $product->id }}, 'active')">
                                                    <i class="fas fa-check-circle mr-2"></i> Activate
                                                </a>
                                                @endif
                                                <a class="dropdown-item text-danger" href="#" onclick="deleteProduct({{ $product->id }})">
                                                    <i class="fas fa-trash mr-2"></i> Delete
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Pagination -->
                @if($products->hasPages())
                <div class="card-footer clearfix">
                    <div class="float-left">
                        <span class="text-muted">
                            Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} products
                        </span>
                    </div>
                    <div class="float-right">
                        {{ $products->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Bulk Actions Modal -->
<div class="modal fade" id="bulkActionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bulkActionModalTitle">Bulk Action</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="bulkActionModalMessage">Are you sure you want to perform this action on selected products?</p>
                <div id="bulkActionForm" style="display: none;">
                    <div class="form-group">
                        <label for="bulkStockQuantity">Stock Quantity</label>
                        <input type="number" class="form-control" id="bulkStockQuantity" min="0">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmBulkAction">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this product? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentView = 'table';
    let selectedProductId = null;
    let currentBulkAction = '';

    document.addEventListener('DOMContentLoaded', function() {
        // Select all functionality
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        const productCheckboxes = document.querySelectorAll('.product-checkbox');

        selectAllCheckbox?.addEventListener('change', function() {
            productCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Individual checkbox change
        productCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (!this.checked) {
                    selectAllCheckbox.checked = false;
                } else {
                    const allChecked = Array.from(productCheckboxes).every(cb => cb.checked);
                    selectAllCheckbox.checked = allChecked;
                }
            });
        });

        // Restore view preference
        const savedView = localStorage.getItem('productView');
        if (savedView) {
            toggleView(savedView);
        }
    });

    function toggleView(view) {
        currentView = view;
        localStorage.setItem('productView', view);

        const tableView = document.getElementById('tableView');
        const gridView = document.getElementById('gridView');
        const tableViewBtn = document.getElementById('tableViewBtn');
        const gridViewBtn = document.getElementById('gridViewBtn');

        if (view === 'table') {
            tableView.style.display = 'block';
            gridView.style.display = 'none';
            tableViewBtn.classList.add('active');
            gridViewBtn.classList.remove('active');
        } else {
            tableView.style.display = 'none';
            gridView.style.display = 'block';
            tableViewBtn.classList.remove('active');
            gridViewBtn.classList.add('active');
        }
    }

    function searchProducts() {
        const searchTerm = document.getElementById('searchInput').value;
        if (searchTerm) {
            window.location.href = `{{ route('seller.products.index') }}?search=${encodeURIComponent(searchTerm)}`;
        }
    }

    function exportProducts() {
        const params = new URLSearchParams({
            status: '{{ request('status') }}',
            stock: '{{ request('stock') }}',
            category: '{{ request('category') }}',
            sort: '{{ request('sort') }}',
            price_min: '{{ request('price_min') }}',
            price_max: '{{ request('price_max') }}',
            search: '{{ request('search') }}',
            export: 'true'
        });

        window.location.href = `{{ route('seller.products.index') }}?${params.toString()}`;
    }

    function getSelectedProducts() {
        const selected = [];
        document.querySelectorAll('.product-checkbox:checked').forEach(checkbox => {
            selected.push(checkbox.value);
        });
        return selected;
    }

    function bulkUpdateStatus(status) {
        const selected = getSelectedProducts();
        if (selected.length === 0) {
            alert('Please select at least one product.');
            return;
        }

        const actionText = status === 'active' ? 'activate' : 'deactivate';
        document.getElementById('bulkActionModalTitle').textContent = `Bulk ${actionText.charAt(0).toUpperCase() + actionText.slice(1)}`;
        document.getElementById('bulkActionModalMessage').textContent = `Are you sure you want to ${actionText} ${selected.length} product(s)?`;
        document.getElementById('bulkActionForm').style.display = 'none';

        currentBulkAction = 'status';
        document.getElementById('confirmBulkAction').onclick = function() {
            performBulkAction('status', { status: status, products: selected });
        };

        $('#bulkActionModal').modal('show');
    }

    function bulkUpdateStock() {
        const selected = getSelectedProducts();
        if (selected.length === 0) {
            alert('Please select at least one product.');
            return;
        }

        document.getElementById('bulkActionModalTitle').textContent = 'Bulk Update Stock';
        document.getElementById('bulkActionModalMessage').textContent = `Update stock quantity for ${selected.length} product(s):`;
        document.getElementById('bulkActionForm').style.display = 'block';

        currentBulkAction = 'stock';
        document.getElementById('confirmBulkAction').onclick = function() {
            const quantity = document.getElementById('bulkStockQuantity').value;
            if (!quantity || quantity < 0) {
                alert('Please enter a valid stock quantity.');
                return;
            }
            performBulkAction('stock', { quantity: quantity, products: selected });
        };

        $('#bulkActionModal').modal('show');
    }

    function bulkDeleteProducts() {
        const selected = getSelectedProducts();
        if (selected.length === 0) {
            alert('Please select at least one product.');
            return;
        }

        if (confirm(`Are you sure you want to delete ${selected.length} product(s)? This action cannot be undone.`)) {
            performBulkAction('delete', { products: selected });
        }
    }

    function performBulkAction(action, data) {
        fetch('{{ route("seller.products.bulk-action") }}', {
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
            $('#bulkActionModal').modal('hide');
        });
    }

    function updateProductStatus(productId, status) {
        if (confirm(`Are you sure you want to ${status === 'active' ? 'activate' : 'deactivate'} this product?`)) {
            fetch(`/seller/products/${productId}/status`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    status: status
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to update product status: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to update product status. Please try again.');
            });
        }
    }

    function duplicateProduct(productId) {
        if (confirm('Are you sure you want to duplicate this product?')) {
            fetch(`/seller/products/${productId}/duplicate`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Product duplicated successfully!');
                    location.reload();
                } else {
                    alert('Failed to duplicate product: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to duplicate product. Please try again.');
            });
        }
    }

    function deleteProduct(productId) {
        selectedProductId = productId;
        $('#deleteModal').modal('show');
    }

    document.getElementById('confirmDelete').addEventListener('click', function() {
        if (!selectedProductId) return;

        fetch(`/seller/products/${selectedProductId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to delete product: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to delete product. Please try again.');
        })
        .finally(() => {
            $('#deleteModal').modal('hide');
            selectedProductId = null;
        });
    });

    // Auto-submit price filters when both are filled
    const priceMin = document.getElementById('price_min');
    const priceMax = document.getElementById('price_max');

    [priceMin, priceMax].forEach(input => {
        input.addEventListener('change', function() {
            if (priceMin.value && priceMax.value) {
                setTimeout(() => {
                    document.getElementById('filterForm').submit();
                }, 500);
            }
        });
    });
</script>
@endpush

@push('styles')
<style>
    .product-row:hover {
        background-color: #f8f9fa;
    }

    .product-card {
        transition: all 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .star-rating {
        color: #ffc107;
    }

    .img-thumbnail {
        border-radius: 8px;
    }

    .empty-state {
        padding: 40px 20px;
        text-align: center;
    }

    .price-info .text-decoration-line-through {
        font-size: 0.8em;
    }

    .badge-lg {
        font-size: 0.85em;
        padding: 0.35em 0.65em;
    }

    .table-responsive {
        min-height: 400px;
    }

    @media (max-width: 768px) {
        .btn-group .btn {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
        }

        .card-title {
            font-size: 1.1rem;
        }
    }
</style>
@endpush
