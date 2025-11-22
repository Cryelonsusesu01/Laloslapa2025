@extends('seller.layouts.app')

@section('title', $product->name . ' - Product Details')
@section('page_title', 'Product Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('seller.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('seller.products.index') }}">Products</a></li>
    <li class="breadcrumb-item active">{{ Str::limit($product->name, 30) }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="btn-group">
                                <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-primary">
                                    <i class="fas fa-edit mr-2"></i> Edit Product
                                </a>
                                <a href="{{ route('seller.products.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-2"></i> Back to Products
                                </a>
                                @if($product->type === 'variable')
                                <a href="{{ route('seller.products.variants', $product) }}" class="btn btn-info">
                                    <i class="fas fa-list mr-2"></i> Manage Variants
                                </a>
                                @endif
                                <button type="button" class="btn btn-success" onclick="duplicateProduct()">
                                    <i class="fas fa-copy mr-2"></i> Duplicate
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4 text-right">
                            <div class="btn-group">
                                @if($product->is_active)
                                <button type="button" class="btn btn-warning" onclick="updateProductStatus('inactive')">
                                    <i class="fas fa-times-circle mr-2"></i> Deactivate
                                </button>
                                @else
                                <button type="button" class="btn btn-success" onclick="updateProductStatus('active')">
                                    <i class="fas fa-check-circle mr-2"></i> Activate
                                </button>
                                @endif
                                <button type="button" class="btn btn-danger" onclick="deleteProduct()">
                                    <i class="fas fa-trash mr-2"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Product Images & Basic Info -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Product Images</h3>
                </div>
                <div class="card-body">
                    <!-- Main Image -->
                    <div class="text-center mb-4">
                        @if($product->images && count($product->images) > 0)
                        <img id="mainImage" src="{{ asset('storage/' . $product->images[0]) }}"
                             alt="{{ $product->name }}"
                             class="img-fluid rounded main-product-image"
                             style="max-height: 400px; object-fit: contain;">
                        @else
                        <div class="main-product-image bg-light d-flex align-items-center justify-content-center rounded"
                             style="height: 400px;">
                            <i class="fas fa-box fa-4x text-muted"></i>
                        </div>
                        @endif
                    </div>

                    <!-- Thumbnail Images -->
                    @if($product->images && count($product->images) > 1)
                    <div class="thumbnail-gallery">
                        <div class="row">
                            @foreach($product->images as $index => $image)
                            <div class="col-3 mb-3">
                                <img src="{{ asset('storage/' . $image) }}"
                                     alt="{{ $product->name }} - Image {{ $index + 1 }}"
                                     class="img-thumbnail thumbnail-image {{ $index === 0 ? 'active' : '' }}"
                                     style="cursor: pointer; height: 80px; object-fit: cover;"
                                     onclick="changeMainImage('{{ asset('storage/' . $image) }}', this)">
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">Quick Stats</h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="info-box bg-light">
                                <span class="info-box-icon"><i class="fas fa-eye text-info"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Views</span>
                                    <span class="info-box-number">{{ number_format($product->view_count) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="info-box bg-light">
                                <span class="info-box-icon"><i class="fas fa-shopping-cart text-success"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Sold</span>
                                    <span class="info-box-number">{{ number_format($product->sold_count) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="info-box bg-light">
                                <span class="info-box-icon"><i class="fas fa-star text-warning"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Rating</span>
                                    <span class="info-box-number">{{ number_format($product->average_rating, 1) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-lg-7">
            <!-- Basic Information -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Product Information</h3>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Product Name:</strong>
                            <p class="text-dark">{{ $product->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>SKU:</strong>
                            <p class="text-dark">{{ $product->sku }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Category:</strong>
                            <p>
                                <span class="badge badge-primary">{{ $product->category->name ?? 'N/A' }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <strong>Brand:</strong>
                            <p>
                                @if($product->brand)
                                <span class="badge badge-secondary">{{ $product->brand->name }}</span>
                                @else
                                <span class="text-muted">No brand</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Product Type:</strong>
                            <p>
                                <span class="badge badge-{{ $product->type === 'variable' ? 'info' : 'success' }}">
                                    {{ ucfirst($product->type) }}
                                </span>
                                @if($product->type === 'variable')
                                <small class="text-muted">({{ $product->variants->count() }} variants)</small>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <p>
                                <span class="badge badge-{{ $product->is_active ? 'success' : 'secondary' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Base Price:</strong>
                            <p class="h5 text-primary">Rp {{ number_format($product->base_price, 0, ',', '.') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Sale Price:</strong>
                            <p class="h5 text-success">
                                @if($product->sale_price)
                                Rp {{ number_format($product->sale_price, 0, ',', '.') }}
                                <small class="text-danger">
                                    ({{ $product->discount_percentage }}% off)
                                </small>
                                @else
                                <span class="text-muted">No sale price</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Stock Quantity:</strong>
                            <p>
                                <span class="h5 {{ $product->stock_quantity == 0 ? 'text-danger' : ($product->stock_quantity < 10 ? 'text-warning' : 'text-success') }}">
                                    {{ $product->stock_quantity }}
                                </span>
                                <small class="text-muted">units in stock</small>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <strong>Weight:</strong>
                            <p>{{ $product->weight ? $product->weight . ' kg' : 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <strong>Short Description:</strong>
                            <p class="text-dark">{{ $product->short_desc }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Description -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">Product Description</h3>
                </div>
                <div class="card-body">
                    @if($product->long_desc)
                    <div class="product-description">
                        {!! $product->long_desc !!}
                    </div>
                    @else
                    <p class="text-muted">No detailed description provided.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Information & Variants -->
    <div class="row mt-4">
        <!-- Product Attributes -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Product Attributes</h3>
                </div>
                <div class="card-body">
                    @if($product->attributes && count($product->attributes) > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Attribute</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->attributes as $key => $value)
                                <tr>
                                    <td><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}</strong></td>
                                    <td>{{ is_array($value) ? implode(', ', $value) : $value }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-muted">No additional attributes specified.</p>
                    @endif
                </div>
            </div>

            <!-- Dimensions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">Dimensions</h3>
                </div>
                <div class="card-body">
                    @if($product->dimensions)
                    <div class="row">
                        <div class="col-4">
                            <strong>Length:</strong>
                            <p>{{ $product->dimensions['l'] ?? 'N/A' }} cm</p>
                        </div>
                        <div class="col-4">
                            <strong>Width:</strong>
                            <p>{{ $product->dimensions['w'] ?? 'N/A' }} cm</p>
                        </div>
                        <div class="col-4">
                            <strong>Height:</strong>
                            <p>{{ $product->dimensions['h'] ?? 'N/A' }} cm</p>
                        </div>
                    </div>
                    @else
                    <p class="text-muted">No dimension information provided.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Product Variants -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Product Variants
                        @if($product->type === 'variable')
                        <span class="badge badge-primary">{{ $product->variants->count() }}</span>
                        @endif
                    </h3>
                    @if($product->type === 'variable')
                    <div class="card-tools">
                        <a href="{{ route('seller.products.variants', $product) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus mr-1"></i> Manage Variants
                        </a>
                    </div>
                    @endif
                </div>
                <div class="card-body">
                    @if($product->type === 'variable' && $product->variants->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Variant</th>
                                    <th>SKU</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->variants->take(5) as $variant)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($variant->image)
                                            <img src="{{ asset('storage/' . $variant->image) }}"
                                                 alt="{{ $variant->variant_name }}"
                                                 class="img-thumbnail mr-2"
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <div class="font-weight-bold">{{ $variant->variant_name }}</div>
                                                <small class="text-muted">{{ $variant->attributes_display }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code>{{ $variant->sku }}</code></td>
                                    <td>
                                        <div class="text-success">
                                            Rp {{ number_format($variant->final_price, 0, ',', '.') }}
                                        </div>
                                        @if($variant->price_diff != 0)
                                        <small class="text-muted">
                                            ({{ $variant->price_diff > 0 ? '+' : '' }}Rp {{ number_format($variant->price_diff, 0, ',', '.') }})
                                        </small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $variant->stock_quantity == 0 ? 'danger' : ($variant->stock_quantity < 10 ? 'warning' : 'success') }}">
                                            {{ $variant->stock_quantity }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $variant->is_active ? 'success' : 'secondary' }}">
                                            {{ $variant->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($product->variants->count() > 5)
                    <div class="text-center mt-3">
                        <a href="{{ route('seller.products.variants', $product) }}" class="btn btn-sm btn-outline-primary">
                            View All {{ $product->variants->count() }} Variants
                        </a>
                    </div>
                    @endif
                    @elseif($product->type === 'variable')
                    <div class="text-center py-4">
                        <i class="fas fa-list fa-2x text-muted mb-3"></i>
                        <h5>No Variants Created</h5>
                        <p class="text-muted">This is a variable product but no variants have been created yet.</p>
                        <a href="{{ route('seller.products.variants', $product) }}" class="btn btn-primary">
                            <i class="fas fa-plus mr-1"></i> Create Variants
                        </a>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-box fa-2x text-muted mb-3"></i>
                        <h5>Simple Product</h5>
                        <p class="text-muted">This is a simple product with no variants.</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Recent Reviews -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">
                        Recent Reviews
                        <span class="badge badge-warning">{{ $product->reviews->count() }}</span>
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('seller.products.reviews') }}?product={{ $product->id }}" class="btn btn-sm btn-warning">
                            View All
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($product->reviews->count() > 0)
                    <div class="review-list">
                        @foreach($product->reviews->take(3) as $review)
                        <div class="review-item mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star{{ $i <= $review->rating ? ' text-warning' : ' text-muted' }}"></i>
                                    @endfor
                                </div>
                                <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                            </div>
                            <h6 class="mb-1">{{ $review->title }}</h6>
                            <p class="mb-1 text-muted">{{ Str::limit($review->body, 100) }}</p>
                            <small class="text-muted">by {{ $review->user->name }}</small>
                            <div class="mt-1">
                                <span class="badge badge-{{ $review->status === 'approved' ? 'success' : ($review->status === 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($review->status) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-star fa-2x text-muted mb-3"></i>
                        <h5>No Reviews Yet</h5>
                        <p class="text-muted">This product hasn't received any reviews yet.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Performance -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Sales Performance</h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 col-6">
                            <div class="info-box bg-gradient-info">
                                <span class="info-box-icon"><i class="fas fa-shopping-cart"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Sold</span>
                                    <span class="info-box-number">{{ number_format($product->sold_count) }}</span>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 70%"></div>
                                    </div>
                                    <span class="progress-description">
                                        Lifetime sales
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="info-box bg-gradient-success">
                                <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Revenue</span>
                                    <span class="info-box-number">Rp {{ number_format($product->sold_count * $product->base_price, 0, ',', '.') }}</span>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 70%"></div>
                                    </div>
                                    <span class="progress-description">
                                        Estimated total revenue
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="info-box bg-gradient-warning">
                                <span class="info-box-icon"><i class="fas fa-eye"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Page Views</span>
                                    <span class="info-box-number">{{ number_format($product->view_count) }}</span>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 70%"></div>
                                    </div>
                                    <span class="progress-description">
                                        Product page visits
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="info-box bg-gradient-primary">
                                <span class="info-box-icon"><i class="fas fa-percentage"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Conversion Rate</span>
                                    <span class="info-box-number">{{ $product->view_count > 0 ? number_format(($product->sold_count / $product->view_count) * 100, 2) : 0 }}%</span>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 70%"></div>
                                    </div>
                                    <span class="progress-description">
                                        Views to sales ratio
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
                <p>Are you sure you want to delete this product? This action cannot be undone and will remove all associated data including variants and images.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete Product</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function changeMainImage(imageSrc, element) {
        // Update main image
        document.getElementById('mainImage').src = imageSrc;

        // Update active thumbnail
        document.querySelectorAll('.thumbnail-image').forEach(img => {
            img.classList.remove('active');
        });
        element.classList.add('active');
    }

    function updateProductStatus(status) {
        const action = status === 'active' ? 'activate' : 'deactivate';
        if (confirm(`Are you sure you want to ${action} this product?`)) {
            fetch(`/seller/products/{{ $product->id }}/status`, {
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

    function duplicateProduct() {
        if (confirm('Are you sure you want to duplicate this product? A new product will be created with the same details.')) {
            fetch(`/seller/products/{{ $product->id }}/duplicate`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Product duplicated successfully!');
                    window.location.href = `/seller/products/${data.product_id}`;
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

    function deleteProduct() {
        $('#deleteModal').modal('show');
    }

    document.getElementById('confirmDelete').addEventListener('click', function() {
        fetch(`/seller/products/{{ $product->id }}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '{{ route("seller.products.index") }}';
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
        });
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl + E for edit
        if (e.ctrlKey && e.key === 'e') {
            e.preventDefault();
            window.location.href = '{{ route("seller.products.edit", $product) }}';
        }
        // Ctrl + B for back
        if (e.ctrlKey && e.key === 'b') {
            e.preventDefault();
            window.location.href = '{{ route("seller.products.index") }}';
        }
    });

    // Image zoom functionality
    document.getElementById('mainImage')?.addEventListener('click', function() {
        this.classList.toggle('zoomed');
    });
</script>
@endpush

@push('styles')
<style>
    .main-product-image {
        transition: transform 0.3s ease;
        cursor: zoom-in;
    }

    .main-product-image.zoomed {
        transform: scale(1.5);
        cursor: zoom-out;
    }

    .thumbnail-image {
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .thumbnail-image.active,
    .thumbnail-image:hover {
        border-color: #007bff;
    }

    .thumbnail-image.active {
        transform: scale(1.05);
    }

    .info-box {
        border-radius: 10px;
        margin-bottom: 0;
    }

    .info-box-icon {
        border-radius: 10px 0 0 10px;
    }

    .review-item {
        transition: background-color 0.3s ease;
    }

    .review-item:hover {
        background-color: #f8f9fa;
        border-radius: 5px;
        padding: 10px;
        margin: -10px -10px 10px -10px;
    }

    .star-rating {
        color: #ffc107;
    }

    .product-description {
        line-height: 1.6;
    }

    .product-description img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
    }

    .badge-lg {
        font-size: 0.85em;
        padding: 0.35em 0.65em;
    }

    @media (max-width: 768px) {
        .btn-group .btn {
            margin-bottom: 5px;
        }

        .info-box {
            margin-bottom: 15px;
        }
    }
</style>
@endpush
