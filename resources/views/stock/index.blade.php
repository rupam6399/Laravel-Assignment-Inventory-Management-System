@extends('layouts.app')

@section('title', 'Stock Adjustments')

@section('header_actions')
<div style="display: flex; gap: 10px;">
    <button class="btn btn-success adjust-stock-btn" data-type="in">
        Stock In (+)
    </button>
    <button class="btn btn-danger adjust-stock-btn" data-type="out">
        Stock Out (-)
    </button>
</div>
@endsection

@section('content')
<div class="panel">
    <div class="panel-header">
        <h2 class="panel-title">Stock Movement History</h2>
        <span class="badge badge-secondary">{{ $movements->total() }} Records</span>
    </div>

    <!-- History Table -->
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Adjustment Type</th>
                    <th>Quantity Changed</th>
                    <th>Reference / Notes</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>
                            <span style="font-weight: 600; color: #fff;">
                                {{ $movement->product->name ?? 'Deleted Product' }}
                            </span>
                            @if($movement->product && $movement->product->trashed())
                                <span class="badge badge-secondary" style="font-size: 9px; padding: 2px 6px;">Archived</span>
                            @endif
                        </td>
                        <td><code>{{ $movement->product->sku ?? 'N/A' }}</code></td>
                        <td>
                            <span class="badge {{ $movement->type === 'in' ? 'badge-success' : 'badge-danger' }}">
                                Stock {{ ucfirst($movement->type) }}
                            </span>
                        </td>
                        <td style="font-weight: 600;">
                            {{ $movement->type === 'in' ? '+' : '-' }}{{ $movement->quantity }}
                        </td>
                        <td style="color: var(--text-secondary); max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $movement->reference ?? '-' }}
                        </td>
                        <td style="font-size: 13px; color: var(--text-muted);">
                            {{ $movement->created_at->format('M d, Y h:i A') }} 
                            <span style="font-size: 11px;">({{ $movement->created_at->diffForHumans() }})</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 32px 0;">
                            No stock adjustment records found. Use the buttons above to log movements.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($movements->hasPages())
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Showing {{ $movements->firstItem() }} to {{ $movements->lastItem() }} of {{ $movements->total() }} records
            </div>
            <div class="pagination-links">
                @if ($movements->onFirstPage())
                    <span class="disabled">&laquo;</span>
                @else
                    <a href="{{ $movements->previousPageUrl() }}">&laquo;</a>
                @endif

                @foreach ($movements->getUrlRange(1, $movements->lastPage()) as $page => $url)
                    @if ($page == $movements->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($movements->hasMorePages())
                    <a href="{{ $movements->nextPageUrl() }}">&raquo;</a>
                @else
                    <span class="disabled">&raquo;</span>
                @endif
            </div>
        </div>
    @endif
</div>

<!-- Stock Adjustment Modal -->
<div class="modal-overlay" id="adjustment-modal">
    <div class="modal-container">
        <div class="modal-header">
            <h3 id="modal-title">Adjust Stock</h3>
            <button class="modal-close" id="close-modal">&times;</button>
        </div>
        <form id="adjustment-form" method="POST">
            @csrf
            <div class="modal-body">
                <!-- Product -->
                <div class="form-group">
                    <label for="product_id">Select Product *</label>
                    <div class="input-wrapper">
                        <select name="product_id" id="product_id" required>
                            <option value="">Choose product...</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}" {{ old('product_id') == $prod->id ? 'selected' : '' }}>
                                    {{ $prod->name }} (SKU: {{ $prod->sku }} | Current Qty: {{ $prod->quantity }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Quantity -->
                <div class="form-group">
                    <label for="quantity">Quantity *</label>
                    <div class="input-wrapper">
                        <input type="number" id="quantity" name="quantity" min="1" placeholder="Enter quantity (min 1)" required value="{{ old('quantity') }}">
                    </div>
                </div>

                <!-- Reference -->
                <div class="form-group">
                    <label for="reference">Reference / Notes</label>
                    <div class="input-wrapper">
                        <textarea id="reference" name="reference" rows="3" placeholder="e.g. Purchase order ref, customer sale, damage write-off">{{ old('reference') }}</textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancel-modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="submit-modal-btn">Log Transaction</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('adjustment-modal');
        const form = document.getElementById('adjustment-form');
        const modalTitle = document.getElementById('modal-title');
        const submitBtn = document.getElementById('submit-modal-btn');
        const closeModalBtn = document.getElementById('close-modal');
        const cancelModalBtn = document.getElementById('cancel-modal');
        
        // Open Modal and configure for In or Out adjustment
        document.querySelectorAll('.adjust-stock-btn').forEach(button => {
            button.addEventListener('click', function() {
                const type = this.getAttribute('data-type');
                
                if (type === 'in') {
                    form.action = "{{ route('stock.in') }}";
                    modalTitle.innerText = "Stock In (+)";
                    submitBtn.innerText = "Increase Stock";
                    submitBtn.className = "btn btn-success";
                } else {
                    form.action = "{{ route('stock.out') }}";
                    modalTitle.innerText = "Stock Out (-)";
                    submitBtn.innerText = "Decrease Stock";
                    submitBtn.className = "btn btn-danger";
                }
                
                // Show modal
                modal.classList.add('active');
            });
        });
        
        // Close modal logic
        function hideModal() {
            modal.classList.remove('active');
        }
        
        closeModalBtn.addEventListener('click', hideModal);
        cancelModalBtn.addEventListener('click', hideModal);
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                hideModal();
            }
        });
    });
</script>
@endsection
