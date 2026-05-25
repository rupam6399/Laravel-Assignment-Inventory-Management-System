@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="split-layout">
    <!-- Categories List Panel -->
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">All Categories</h2>
            <span class="badge badge-secondary">{{ $categories->count() }} Total</span>
        </div>

        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Category Name</th>
                        <th style="text-align: center;">Products Count</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td style="font-weight: 500; color: #fff;">{{ $category->name }}</td>
                            <td style="text-align: center;">
                                <span class="badge {{ $category->products_count > 0 ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <button class="btn btn-secondary btn-sm edit-category-btn" 
                                            data-id="{{ $category->id }}" 
                                            data-name="{{ $category->name }}">
                                        Edit
                                    </button>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete the category &quot;{{ $category->name }}&quot;? This will delete all products under it.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 32px 0;">
                                No categories found. Create your first category on the right.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Category Panel -->
    <div class="panel" style="height: fit-content;">
        <div class="panel-header">
            <h2 class="panel-title">Create Category</h2>
        </div>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Category Name</label>
                <div class="input-wrapper">
                    <input type="text" id="name" name="name" placeholder="e.g. Electronics, Clothing" required value="{{ old('name') }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Add Category</button>
        </form>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal-overlay" id="edit-modal">
    <div class="modal-container">
        <div class="modal-header">
            <h3>Edit Category</h3>
            <button class="modal-close" id="close-modal">&times;</button>
        </div>
        <form id="edit-form" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label for="edit-name">Category Name</label>
                    <div class="input-wrapper">
                        <input type="text" id="edit-name" name="name" required placeholder="Category name">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancel-modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editModal = document.getElementById('edit-modal');
        const editForm = document.getElementById('edit-form');
        const editNameInput = document.getElementById('edit-name');
        const closeModalBtn = document.getElementById('close-modal');
        const cancelModalBtn = document.getElementById('cancel-modal');
        
        // Open Modal when edit button is clicked
        document.querySelectorAll('.edit-category-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                
                // Set form action and input value
                editForm.action = `/categories/${id}`;
                editNameInput.value = name;
                
                // Show modal
                editModal.classList.add('active');
            });
        });
        
        // Close Modal logic
        function hideModal() {
            editModal.classList.remove('active');
        }
        
        closeModalBtn.addEventListener('click', hideModal);
        cancelModalBtn.addEventListener('click', hideModal);
        editModal.addEventListener('click', function(e) {
            if (e.target === editModal) {
                hideModal();
            }
        });
    });
</script>
@endsection
