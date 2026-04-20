<div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0">Inventory Management</h3>
                    <small class="text-muted">Laravel Livewire Technical Test</small>
                </div>

                <button class="btn btn-primary shadow-sm" wire:click="create">
                    + Add Product
                </button>
            </div>

            <div class="mb-3">
                <input type="text"
                       class="form-control"
                       wire:model.live="search"
                       placeholder="Search product name...">
            </div>

            @if(session()->has('message'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('message') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th width="100">Stock</th>
                            <th width="150">Price</th>
                            <th width="180">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $row)
                        <tr>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->category }}</td>
                            <td>{{ $row->stock }}</td>
                            <td>Rp {{ number_format($row->price,0,',','.') }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning"
                                        wire:click="edit({{ $row->id }})">
                                    Edit
                                </button>

                                <button class="btn btn-sm btn-danger"
                                        onclick="confirm('Delete this product?') || event.stopImmediatePropagation()"
                                        wire:click="delete({{ $row->id }})">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted">
                                        <h5 class="mb-2">📭 No Products Found</h5>
                                        <small>Add your first product or try another keyword.</small>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    @if($isOpen)
    <div class="card shadow mt-4 border-0">
        <div class="card-body">

            <h4 class="mb-4">
                {{ $product_id ? '✏️ Edit Product' : '➕ Add Product' }}
            </h4>

            <div class="mb-3">
                <label>Name</label>
                <input type="text" class="form-control" wire:model="name">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Category</label>
                <input type="text" class="form-control" wire:model="category">
            </div>

            <div class="mb-3">
                <label>Stock</label>
                <input type="number" class="form-control" wire:model="stock">
            </div>

            <div class="mb-3">
                <label>Price</label>
                <input type="number" class="form-control" wire:model="price">
            </div>

            <button class="btn btn-success" wire:click="store">
                Save Product
            </button>

            <button class="btn btn-secondary" wire:click="closeModal">
                Cancel
            </button>

        </div>
    </div>
    @endif

    <div class="text-center mt-4 text-muted small">
        Built with Laravel + Livewire
    </div>

</div>

