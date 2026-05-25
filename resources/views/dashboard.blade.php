@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="stats-grid">
    <!-- Total Products -->
    <div class="stat-card">
        <div class="stat-details">
            <h3>Total Products</h3>
            <div class="value">{{ $totalProducts }}</div>
        </div>
        <div class="stat-icon primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 24px; height: 24px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
            </svg>
        </div>
    </div>

    <!-- Total Stock Items -->
    <div class="stat-card">
        <div class="stat-details">
            <h3>Total Stock</h3>
            <div class="value">{{ $totalStock }}</div>
        </div>
        <div class="stat-icon info">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 24px; height: 24px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5ZM13.5 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5Z" />
            </svg>
        </div>
    </div>

    <!-- Stock Valuation -->
    <div class="stat-card">
        <div class="stat-details">
            <h3>Stock Valuation</h3>
            <div class="value">${{ number_format($stockValue, 2) }}</div>
        </div>
        <div class="stat-icon success">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 24px; height: 24px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <div class="stat-card">
        <div class="stat-details">
            <h3>Low Stock Alerts</h3>
            <div class="value" style="color: {{ $lowStockCount > 0 ? 'var(--danger)' : '#fff' }}">{{ $lowStockCount }}</div>
        </div>
        <div class="stat-icon warning">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 24px; height: 24px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
        </div>
    </div>
</div>

<!-- Panels Section -->
<div class="split-layout">
    <!-- Low Stock Products -->
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">Low Stock Items (Qty &lt; 10)</h2>
            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">View All Products</a>
        </div>
        
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lowStockProducts as $product)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    @if($product->image_path)
                                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="table-img">
                                    @else
                                        <div class="table-img-placeholder">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px; height: 20px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <span>{{ $product->name }}</span>
                                </div>
                            </td>
                            <td><code>{{ $product->sku }}</code></td>
                            <td>{{ $product->category->name }}</td>
                            <td>
                                <span class="badge {{ $product->quantity === 0 ? 'badge-danger' : 'badge-warning' }}">
                                    {{ $product->quantity }} Left
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $product->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $product->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 24px 0;">
                                Excellent! No products are currently running low on stock.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Stock Movements -->
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">Recent Stock Activity</h2>
            <a href="{{ route('stock.index') }}" class="btn btn-secondary btn-sm">Stock History</a>
        </div>

        <div style="display: flex; flex-direction: column; gap: 16px;">
            @forelse($recentMovements as $movement)
                <div style="background: rgba(255,255,255,0.02); border: 1px solid var(--border-color); border-radius: 8px; padding: 14px; display: flex; flex-direction: column; gap: 6px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-weight: 600; font-size: 13px; color: white;">
                            {{ $movement->product->name ?? 'Deleted Product' }}
                        </span>
                        <span class="badge {{ $movement->type === 'in' ? 'badge-success' : 'badge-danger' }}">
                            {{ $movement->type === 'in' ? '+' : '-' }}{{ $movement->quantity }}
                        </span>
                    </div>
                    <div style="font-size: 12px; color: var(--text-secondary); text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">
                        {{ $movement->reference ?? 'No reference provided' }}
                    </div>
                    <div style="font-size: 10px; color: var(--text-muted); text-align: right;">
                        {{ $movement->created_at->diffForHumans() }}
                    </div>
                </div>
            @empty
                <div style="text-align: center; color: var(--text-muted); padding: 24px 0; font-size: 13px;">
                    No stock movements logged yet.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
