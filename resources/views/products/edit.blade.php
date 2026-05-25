@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="panel" style="max-width: 720px; margin: 0 auto;">
    <div class="panel-header">
        <h2 class="panel-title">Edit Product Details</h2>
        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
    </div>

    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <!-- Name -->
            <div class="form-group">
                <label for="name">Product Name *</label>
                <div class="input-wrapper">
                    <input type="text" id="name" name="name" placeholder="e.g. Wireless Mouse" required value="{{ old('name', $product->name) }}">
                </div>
            </div>

            <!-- SKU -->
            <div class="form-group">
                <label for="sku">SKU (Stock Keeping Unit) *</label>
                <div class="input-wrapper">
                    <input type="text" id="sku" name="sku" placeholder="e.g. TECH-MSE-001" required value="{{ old('sku', $product->sku) }}">
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
            <!-- Category -->
            <div class="form-group">
                <label for="category_id">Category *</label>
                <div class="input-wrapper">
                    <select name="category_id" id="category_id" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Price -->
            <div class="form-group">
                <label for="price">Price ($) *</label>
                <div class="input-wrapper">
                    <input type="number" id="price" name="price" step="0.01" min="0" placeholder="e.g. 29.99" required value="{{ old('price', $product->price) }}">
                </div>
            </div>

            <!-- Quantity -->
            <div class="form-group">
                <label for="quantity">Quantity *</label>
                <div class="input-wrapper">
                    <input type="number" id="quantity" name="quantity" min="0" placeholder="e.g. 50" required value="{{ old('quantity', $product->quantity) }}">
                </div>
                <small style="display: block; font-size: 11px; color: var(--text-muted); margin-top: 4px;">
                    Changing this value will generate a stock adjustment log.
                </small>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <!-- Status -->
            <div class="form-group">
                <label for="status">Status *</label>
                <div class="input-wrapper">
                    <select name="status" id="status" required>
                        <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Image Upload Zone -->
        <div class="form-group">
            <label>Product Image</label>
            <div class="upload-zone" id="upload-zone">
                @if($product->image_path)
                    <img id="image-preview" src="{{ asset('storage/' . $product->image_path) }}" class="upload-preview" style="display: inline-block;" alt="Image preview">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="upload-icon" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <div class="upload-label" style="display: none;">
                        <span>Click to replace image</span> or drag new image here
                    </div>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="upload-icon">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <div class="upload-label">
                        <span>Click to upload image</span> or drag and drop image here
                    </div>
                    <img id="image-preview" class="upload-preview" alt="Image preview">
                @endif
                <input type="file" id="image" name="image" accept="image/*" style="display: none;">
            </div>
        </div>

        <div style="margin-top: 32px; display: flex; justify-content: flex-end; gap: 12px;">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const uploadZone = document.getElementById('upload-zone');
        const fileInput = document.getElementById('image');
        const previewImg = document.getElementById('image-preview');
        const uploadIcon = uploadZone.querySelector('.upload-icon');
        const uploadLabel = uploadZone.querySelector('.upload-label');

        // Trigger input file click when clicking the zone
        uploadZone.addEventListener('click', function() {
            fileInput.click();
        });

        // Prevent defaults on drag & drop
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        // Highlight upload zone on drag over
        ['dragenter', 'dragover'].forEach(eventName => {
            uploadZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            uploadZone.style.borderColor = 'var(--primary)';
            uploadZone.style.background = 'rgba(99, 102, 241, 0.04)';
        }

        function unhighlight() {
            uploadZone.style.borderColor = 'var(--border-color)';
            uploadZone.style.background = 'rgba(255, 255, 255, 0.01)';
        }

        // Handle drop event
        uploadZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            previewFile(files[0]);
        }

        // Handle file select
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                previewFile(this.files[0]);
            }
        });

        function previewFile(file) {
            if (!file || !file.type.startsWith('image/')) return;
            
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onloadend = function() {
                previewImg.src = reader.result;
                previewImg.style.display = 'inline-block';
                if (uploadIcon) uploadIcon.style.display = 'none';
                if (uploadLabel) uploadLabel.style.display = 'none';
            }
        }
    });
</script>
@endsection
