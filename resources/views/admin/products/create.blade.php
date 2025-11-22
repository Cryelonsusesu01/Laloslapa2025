@extends('admin.layouts.app')

@section('title', 'Add New Product')
@section('page_title', 'Add New Product')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
    <li class="breadcrumb-item active">Add New</li>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.css" rel="stylesheet">
<style>
    .image-preview {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border: 2px dashed #ddd;
        border-radius: 5px;
        padding: 5px;
        margin: 5px;
    }
    .image-preview-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }
    .required-field::after {
        content: " *";
        color: red;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Product Information</h3>
            </div>
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="name" class="required-field">Product Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name') }}"
                                       placeholder="Enter product name" required>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sku" class="required-field">SKU</label>
                                        <input type="text" class="form-control @error('sku') is-invalid @enderror"
                                               id="sku" name="sku" value="{{ old('sku') }}"
                                               placeholder="Product SKU" required>
                                        @error('sku')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="seller_id" class="required-field">Seller</label>
                                        <select class="form-control select2 @error('seller_id') is-invalid @enderror"
                                                id="seller_id" name="seller_id" required>
                                            <option value="">Select Seller</option>
                                            @foreach($sellers as $seller)
                                                <option value="{{ $seller->id }}"
                                                    {{ old('seller_id') == $seller->id ? 'selected' : '' }}>
                                                    {{ $seller->shop_name }} ({{ $seller->user->email }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('seller_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="category_id" class="required-field">Category</label>
                                        <select class="form-control select2 @error('category_id') is-invalid @enderror"
                                                id="category_id" name="category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="brand_id">Brand</label>
                                        <select class="form-control select2 @error('brand_id') is-invalid @enderror"
                                                id="brand_id" name="brand_id">
                                            <option value="">Select Brand</option>
                                            @foreach($brands as $brand)
                                                <option value="{{ $brand->id }}"
                                                    {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                                    {{ $brand->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('brand_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="short_desc">Short Description</label>
                                <textarea class="form-control @error('short_desc') is-invalid @enderror"
                                          id="short_desc" name="short_desc" rows="3"
                                          placeholder="Brief product description">{{ old('short_desc') }}</textarea>
                                @error('short_desc')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="long_desc" class="required-field">Full Description</label>
                                <textarea class="form-control summernote @error('long_desc') is-invalid @enderror"
                                          id="long_desc" name="long_desc" rows="10" required>{{ old('long_desc') }}</textarea>
                                @error('long_desc')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Pricing & Status -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Pricing & Inventory</h3>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="base_price" class="required-field">Base Price (Rp)</label>
                                        <input type="number" class="form-control @error('base_price') is-invalid @enderror"
                                               id="base_price" name="base_price" value="{{ old('base_price') }}"
                                               min="0" step="0.01" required>
                                        @error('base_price')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="sale_price">Sale Price (Rp)</label>
                                        <input type="number" class="form-control @error('sale_price') is-invalid @enderror"
                                               id="sale_price" name="sale_price" value="{{ old('sale_price') }}"
                                               min="0" step="0.01">
                                        @error('sale_price')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="stock_quantity" class="required-field">Stock Quantity</label>
                                        <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror"
                                               id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', 0) }}"
                                               min="0" required>
                                        @error('stock_quantity')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="weight">Weight (kg)</label>
                                        <input type="number" class="form-control @error('weight') is-invalid @enderror"
                                               id="weight" name="weight" value="{{ old('weight', 0) }}"
                                               min="0" step="0.001">
                                        @error('weight')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h3 class="card-title">Product Images</h3>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="images">Upload Images</label>
                                        <input type="file" class="form-control-file" id="images" name="images[]" multiple accept="image/*">
                                        <small class="form-text text-muted">
                                            You can select multiple images. First image will be the main image.
                                        </small>
                                    </div>
                                    <div class="image-preview-container" id="imagePreview"></div>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h3 class="card-title">Status</h3>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" checked>
                                            <label class="custom-control-label" for="is_active">Active Product</label>
                                        </div>
                                        <small class="form-text text-muted">
                                            Inactive products won't be visible to customers.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create Product
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-default">
                        <i class="fas fa-arrow-left"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4'
    });

    // Initialize Summernote
    $('.summernote').summernote({
        height: 300,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ]
    });

    // Image preview
    $('#images').on('change', function() {
        $('#imagePreview').empty();
        const files = this.files;

        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const reader = new FileReader();

            reader.onload = function(e) {
                const img = $('<img>').attr('src', e.target.result).addClass('image-preview');
                $('#imagePreview').append(img);
            }

            reader.readAsDataURL(file);
        }
    });

    // Auto-generate SKU if empty
    $('#name').on('blur', function() {
        if (!$('#sku').val()) {
            const name = $(this).val();
            if (name) {
                const sku = name.toUpperCase().replace(/[^A-Z0-9]/g, '').substring(0, 8) +
                           Math.floor(1000 + Math.random() * 9000);
                $('#sku').val(sku);
            }
        }
    });

    // Validate sale price
    $('#sale_price').on('blur', function() {
        const basePrice = parseFloat($('#base_price').val()) || 0;
        const salePrice = parseFloat($(this).val()) || 0;

        if (salePrice > basePrice) {
            alert('Sale price cannot be higher than base price');
            $(this).val('');
        }
    });
});
</script>
@endpush
