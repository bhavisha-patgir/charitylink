@extends('layouts.donor')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        <!-- Header -->
        <div class="mb-5 d-flex align-items-center soul-reveal active">
            <a href="{{ route('donor.donations.index') }}" class="btn-soul-icon rounded-circle me-3 p-0 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="fw-800 mb-0 ls-tight">Edit Your <span class="text-soul-gold">Donation</span></h2>
                <p class="text-soul-muted mb-0 fw-500">Update your contribution details before processing begins.</p>
            </div>
        </div>

        <div class="soul-card overflow-hidden shadow-sm border-0 soul-reveal" style="transition-delay: 0.1s;">
            <div class="row g-0">
                <!-- Left Info Panel -->
                <div class="col-md-4 d-none d-md-flex flex-column p-5 text-white" 
                     style="background: var(--soul-gradient-warm); border-radius: var(--soul-radius-md) 0 0 var(--soul-radius-md);">
                    <div class="mb-5">
                        <div class="soul-glass bg-opacity-20 rounded-4 d-inline-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px;">
                            <i class="fas fa-edit fs-3 text-white"></i>
                        </div>
                        <h3 class="fw-800 mb-3 ls-tight">Refining Hope</h3>
                        <p class="opacity-90 fs-5 lh-base fw-500">Need to change something? No problem. Accuracy ensures your donation reaches those in need more efficiently.</p>
                    </div>

                    <div class="mt-auto">
                        <div class="d-flex align-items-start gap-3 mb-4">
                            <i class="fas fa-sync-alt mt-1 opacity-75"></i>
                            <div>
                                <h6 class="fw-800 mb-1 ls-tight">Stay Updated</h6>
                                <p class="small opacity-80 mb-0 fw-500">Changes are reflected immediately in our volunteer network.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <i class="fas fa-info-circle mt-1 opacity-75"></i>
                            <div>
                                <h6 class="fw-800 mb-1 ls-tight">Status Note</h6>
                                <p class="small opacity-80 mb-0 fw-500">You can only edit details while the status is still "Pending".</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Panel -->
                <div class="col-md-8 p-4 p-md-5" style="background: var(--soul-white);">
                    <form action="{{ route('donor.donations.update', $donation) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Resource Type</label>
                                    <div class="soul-input-group m-0 p-1">
                                        <i class="fas fa-hand-holding text-soul-muted ms-2"></i>
                                        <select name="resource_type" class="form-select soul-input shadow-none border-0" required>
                                            <option value="food" {{ $donation->resource_type == 'food' ? 'selected' : '' }}>🍱 Food Items</option>
                                            <option value="clothes" {{ $donation->resource_type == 'clothes' ? 'selected' : '' }}>👕 Clothing</option>
                                            <option value="books" {{ $donation->resource_type == 'books' ? 'selected' : '' }}>📚 Educational Materials</option>
                                            <option value="essentials" {{ $donation->resource_type == 'essentials' ? 'selected' : '' }}>🧼 Daily Essentials</option>
                                        </select>
                                    </div>
                                    @error('resource_type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Quantity / Units</label>
                                    <div class="soul-input-group m-0 p-1">
                                        <i class="fas fa-boxes-stacked text-soul-muted ms-2"></i>
                                        <input type="number" name="quantity" class="form-control soul-input shadow-none border-0" value="{{ old('quantity', $donation->quantity) }}" required>
                                    </div>
                                    @error('quantity') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="mb-4">
                                    <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Description</label>
                                    <div class="soul-input-group m-0 p-1 align-items-start">
                                        <i class="fas fa-pen-nib text-soul-muted ms-2 mt-2"></i>
                                        <textarea name="description" class="form-control soul-input shadow-none border-0" rows="3" required>{{ old('description', $donation->description) }}</textarea>
                                    </div>
                                    @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-md-12 mt-4">
                                <h6 class="fw-800 mb-0 ls-tight text-soul-deep">Pickup Logistics</h6>
                                <hr class="opacity-10">
                            </div>

                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">City</label>
                                    <div class="soul-input-group m-0 p-1">
                                        <i class="fas fa-city text-soul-muted ms-2"></i>
                                        <input type="text" name="city" class="form-control soul-input shadow-none border-0" value="{{ old('city', $donation->city) }}" required>
                                    </div>
                                    @error('city') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Pickup Date</label>
                                    <div class="soul-input-group m-0 p-1">
                                        <i class="far fa-calendar-check text-soul-muted ms-2"></i>
                                        <input type="date" name="preferred_pickup_date" class="form-control soul-input shadow-none border-0" value="{{ old('preferred_pickup_date', $donation->preferred_pickup_date) }}" min="{{ date('Y-m-d') }}">
                                    </div>
                                    @error('preferred_pickup_date') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="mb-4">
                                    <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Pickup Address</label>
                                    <div class="soul-input-group m-0 p-1">
                                        <i class="fas fa-location-dot text-soul-muted ms-2"></i>
                                        <input type="text" name="pickup_address" class="form-control soul-input shadow-none border-0" value="{{ old('pickup_address', $donation->pickup_address) }}" required>
                                    </div>
                                    @error('pickup_address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-4 d-flex gap-3">
                                <button type="submit" class="btn btn-soul px-5 py-3 shadow-warm flex-grow-1">
                                    <i class="fas fa-save me-2"></i> SAVE CHANGES
                                </button>
                                <a href="{{ route('donor.donations.index') }}" class="btn btn-soul-icon px-5 py-3 flex-grow-1 text-center d-flex align-items-center justify-content-center">
                                    CANCEL
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
