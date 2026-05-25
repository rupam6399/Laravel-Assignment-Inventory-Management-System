@extends('layouts.app')

@section('title', $showDeleted ? 'Deleted Products' : 'Products')

@section('header_actions')
    @if($showDeleted)
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            View Active Products
        </a>
    @else
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('products.index', ['show_deleted' => 1]) }}" class="btn btn-secondary">
                View Deleted Products
            </a>
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                Add Product
            </a>
        </div>
    @endif
@endsection

@section('content')
<div class="panel">
    <!-- Search & Filter Bar -->
    <form action="{{ route('products.index') }}" method="GET" class="search-filter-bar">
        @if($showDeleted)
            <input type="hidden" name="show_deleted" value="1">
        @endif
        
        <div class="search-input-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="search-icon-svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21-21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.604 10.604Z" />
            </svg>
            <input type="text" name="search" class="search-input" placeholder="Search by name or SKU..." value="{{ $search }}">
        </div>

        <div style="display: flex; gap: 12px;">
            <div class="input-wrapper" style="width: 200px;">
                <select name="category_id" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn btn-secondary">Filter</button>
            
            @if($search || $categoryId)
                <a href="{{ route('products.index', $showDeleted ? ['show_deleted' => 1] : []) }}" class="btn btn-secondary" style="padding: 10px;">
                    Clear
                </a>
            @endif
        </div>
    </form>

    <!-- Products Table -->
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                @if($product->image_path)
                                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="table-img">
                                @else
                                    <div class="table-img-placeholder">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px; height: 20px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                        </svg>
                                    </div>
                                @endif
                                <div>
                                    <div style="font-weight: 600; color: #fff;">{{ $product->name }}</div>
                                    <div style="font-size: 11px; color: var(--text-muted);">{{ $product->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td><code>{{ $product->sku }}</code></td>
                        <td>{{ $product->category->name ?? 'None' }}</td>
                        <td style="font-weight: 500;">${{ number_format($product->price, 2) }}</td>
                        <td>
                            @if($product->quantity === 0)
                                <span class="badge badge-danger">Out of stock</span>
                            @elseif($product->quantity < 10)
                                <span class="badge badge-warning">{{ $product->quantity }} Low</span>
                            @else
                                <span class="badge badge-success">{{ $product->quantity }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $product->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                                {{ $product->status }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                @if($product->trashed())
                                    <form action="{{ route('products.restore', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Restore</button>
                                    </form>
                                @else
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete {{ $product->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 32px 0;">
                            No products found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Links -->
    @if($products->hasPages())
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} products
            </div>
            <div class="pagination-links">
                {{-- Previous Page Link --}}
                @if ($products->onFirstPage())
                    <span class="disabled">&laquo;</span>
                @else
                    <a href="{{ $products->previousPageUrl() }}">&laquo;</a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                    @if ($page == $products->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}">&raquo;</a>
                @else
                    <span class="disabled">&raquo;</span>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
