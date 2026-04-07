@extends('layouts.ngo')

@section('content')
<div class="soul-reveal active">
    <!-- Header Section -->
    <div class="mb-5 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
        <div>
            <h2 class="fw-800 mb-1 text-soul-deep ls-tight">Resource <span class="text-soul-coral">Sanctuary</span></h2>
            <p class="text-soul-muted mb-0 fw-500">Track and manage the precious contributions stored within your organization's care.</p>
        </div>
        <button class="btn btn-soul px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addItemModal">
            <i class="fas fa-plus-circle me-2"></i> REGISTER NEW ITEM
        </button>
    </div>

    <!-- Inventory Overview Cards (Optional/Future) -->

    <!-- Table Container -->
    <div class="soul-card border-0 shadow-sm overflow-hidden mb-5">
        <div class="p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row gap-4 align-items-md-center justify-content-between mb-5">
                <div class="soul-input-group m-0 flex-grow-1" style="max-width: 450px;">
                    <i class="fas fa-magnifying-glass text-soul-muted"></i>
                    <input type="text" class="form-control soul-input shadow-none" placeholder="Search your sanctuary...">
                </div>
                <div class="d-flex gap-3">
                    <div class="soul-input-group m-0" style="width: 160px;">
                        <select class="form-select soul-input shadow-none border-0">
                            <option value="">All Categories</option>
                            <option value="food">Food</option>
                            <option value="clothes">Clothes</option>
                            <option value="books">Books</option>
                            <option value="meds">Essentials</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table soul-table align-middle">
                    <thead>
                        <tr class="text-soul-muted small fw-700 text-uppercase letter-spacing-1">
                            <th class="ps-0">Item Name</th>
                            <th>Category</th>
                            <th>In Stock</th>
                            <th>Last Measured</th>
                            <th>Status</th>
                            <th class="text-end pe-0">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventory as $item)
                        <tr>
                            <td class="ps-0">
                                <span class="fw-bold text-soul-deep d-block">{{ $item->item_name }}</span>
                                <span class="text-soul-muted small">ID: #INV-{{ $item->id }}</span>
                            </td>
                            <td>
                                <span class="badge px-3 py-2 rounded-pill" style="background: var(--soul-beige); color: var(--soul-deep); font-size: 0.65rem; font-weight: 700;">
                                    {{ strtoupper($item->category) }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-soul-deep fs-5">{{ $item->quantity_available }}</span> 
                                <span class="text-soul-muted small">units</span>
                            </td>
                            <td><span class="text-soul-muted small">{{ $item->updated_at->format('M d, Y') }}</span></td>
                            <td>
                                @php
                                    $iStatus = $item->quantity_available > 10 ? ['#059669', '#ECFDF5', 'Ample'] : ($item->quantity_available > 0 ? ['#D97706', '#FFFBEB', 'Low'] : ['#DC2626', '#FEF2F2', 'Out']);
                                @endphp
                                <span class="badge px-3 py-2 rounded-pill" style="background: {{ $iStatus[1] }}; color: {{ $iStatus[0] }}; font-size: 0.65rem; font-weight: 700;">
                                    {{ strtoupper($iStatus[2]) }}
                                </span>
                            </td>
                            <td class="text-end pe-0">
                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-soul-icon" style="width: 32px; height: 32px; background: var(--soul-beige); color: var(--soul-deep);" 
                                        data-bs-toggle="modal" data-bs-target="#editItemModal{{ $item->id }}">
                                        <i class="fas fa-pen-nib small"></i>
                                    </button>
                                    <button class="btn btn-soul-icon" style="width: 32px; height: 32px; background: #FEE2E2; color: #EF4444;"
                                        data-bs-toggle="modal" data-bs-target="#deleteItemModal{{ $item->id }}">
                                        <i class="fas fa-trash-can small"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        @push('modals')
                        <!-- Edit Item Modal -->
                        <div class="modal fade" id="editItemModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
                                    <div class="p-5">
                                        <div class="d-flex justify-content-between align-items-center mb-5">
                                            <h4 class="fw-bold text-soul-deep mb-0">Edit <span class="text-soul-coral">Resource</span></h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        
                                        <form action="{{ route('ngo.inventory.update', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="mb-4">
                                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Item Identity</label>
                                                <div class="soul-input-group m-0 p-1">
                                                    <i class="fas fa-tag text-soul-muted"></i>
                                                    <input type="text" name="item_name" class="form-control soul-input shadow-none border-0" value="{{ $item->item_name }}" required>
                                                </div>
                                            </div>

                                            <div class="row g-4 mb-5">
                                                <div class="col-6">
                                                    <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Category</label>
                                                    <div class="soul-input-group m-0 p-1">
                                                        <select name="category" class="form-select soul-input shadow-none border-0">
                                                            <option value="food" {{ $item->category == 'food' ? 'selected' : '' }}>Food</option>
                                                            <option value="clothes" {{ $item->category == 'clothes' ? 'selected' : '' }}>Clothes</option>
                                                            <option value="books" {{ $item->category == 'books' ? 'selected' : '' }}>Books</option>
                                                            <option value="meds" {{ $item->category == 'meds' ? 'selected' : '' }}>Essentials</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Current Stock</label>
                                                    <div class="soul-input-group m-0 p-1">
                                                        <i class="fas fa-boxes-stacked text-soul-muted"></i>
                                                        <input type="number" name="quantity_available" class="form-control soul-input shadow-none border-0" value="{{ $item->quantity_available }}" min="0">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-grid gap-3">
                                                <button type="submit" class="btn btn-soul py-3">UPDATE INVENTORY</button>
                                                <button type="button" class="btn btn-soul-outline py-3" data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Delete Confirmation Modal -->
                        <div class="modal fade" id="deleteItemModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
                                    <div class="p-5 text-center">
                                        <div class="icon-box bg-soft-danger text-danger mb-4 mx-auto" style="width: 80px; height: 80px; font-size: 2.5rem; display: flex; align-items: center; justify-content: center; background: #fee2e2; border-radius: 50%;">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                        <h4 class="fw-bold text-soul-deep mb-3">Remove Resource?</h4>
                                        <p class="text-soul-muted mb-5">Are you sure you want to remove <span class="fw-bold text-soul-deep">{{ $item->item_name }}</span> from your sanctuary? This action cannot be undone.</p>
                                        
                                        <form action="{{ route('ngo.inventory.destroy', $item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="d-grid gap-3">
                                                <button type="submit" class="btn btn-danger py-3 rounded-4 fw-bold">YES, PERMANENTLY REMOVE</button>
                                                <button type="button" class="btn btn-soul-outline py-3" data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endpush
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="mb-4 opacity-25">
                                    <i class="fas fa-warehouse fa-5x text-soul-beige"></i>
                                </div>
                                <h5 class="fw-bold text-soul-deep">Warehouse is Quiet</h5>
                                <p class="text-soul-muted mx-auto" style="max-width: 400px;">Your inventory is currently empty. Start registering items or accept donations to fill this space with hope.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($inventory->hasPages())
            <div class="mt-5 soul-pagination">
                {{ $inventory->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

@push('modals')
<!-- Enhanced Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="p-5">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <h4 class="fw-bold text-soul-deep mb-0">Add <span class="text-soul-coral">Resource</span></h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <form action="{{ route('ngo.inventory.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Item Identity</label>
                        <div class="soul-input-group m-0 p-1">
                            <i class="fas fa-tag text-soul-muted"></i>
                            <input type="text" name="item_name" class="form-control soul-input shadow-none border-0" placeholder="e.g. First Aid Kits" required>
                        </div>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-6">
                            <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Category</label>
                            <div class="soul-input-group m-0 p-1">
                                <select name="category" class="form-select soul-input shadow-none border-0">
                                    <option value="food">Food</option>
                                    <option value="clothes">Clothes</option>
                                    <option value="books">Books</option>
                                    <option value="meds">Essentials</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Initial Stock</label>
                            <div class="soul-input-group m-0 p-1">
                                <i class="fas fa-boxes-stacked text-soul-muted"></i>
                                <input type="number" name="quantity_available" class="form-control soul-input shadow-none border-0" value="1" min="1">
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-soul py-3">COMMIT TO INVENTORY</button>
                        <button type="button" class="btn btn-soul-outline py-3" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('register')) {
        const addItemModal = new bootstrap.Modal(document.getElementById('addItemModal'));
        addItemModal.show();
    }
});
</script>
@endpush
@endsection
