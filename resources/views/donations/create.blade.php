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
                <h2 class="fw-800 mb-0 ls-tight">Share your <span class="text-soul-coral">Surplus</span></h2>
                <p class="text-soul-muted mb-0 fw-500">Your generosity is the heartbeat of our community.</p>
            </div>
        </div>

        <div class="soul-card overflow-hidden shadow-sm border-0 soul-reveal active" style="transition-delay: 0.1s;">
            <div class="row g-0">
                <!-- Left Info Panel - Soulful Gradient -->
                <div class="col-md-4 d-none d-md-flex flex-column p-5 text-white" 
                     style="background: var(--soul-gradient-warm); border-radius: var(--soul-radius-md) 0 0 var(--soul-radius-md);">
                    <div class="mb-5">
                        <div class="soul-glass bg-opacity-20 rounded-4 d-inline-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px;">
                            <i class="fas fa-hand-holding-heart fs-3 text-white"></i>
                        </div>
                        <h3 class="fw-800 mb-3 ls-tight">Giving Hope</h3>
                        <p class="opacity-90 fs-5 lh-base fw-500">When we give, we don't just share resources; we share a piece of our humanity.</p>
                    </div>

                    <div class="mt-auto">
                        <div class="d-flex align-items-start gap-3 mb-4">
                            <i class="fas fa-check-circle mt-1 opacity-75"></i>
                            <div>
                                <h6 class="fw-800 mb-1 ls-tight">Quality of Love</h6>
                                <p class="small opacity-80 mb-0 fw-500">Ensure items are usable and shared with respect.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 mb-4">
                            <i class="fas fa-shield-heart mt-1 opacity-75"></i>
                            <div>
                                <h6 class="fw-800 mb-1 ls-tight">Trusted Hands</h6>
                                <p class="small opacity-80 mb-0 fw-500">Our verified soul-volunteers ensure safe delivery.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <i class="fas fa-star mt-1 opacity-75"></i>
                            <div>
                                <h6 class="fw-800 mb-1 ls-tight">Impact Credits</h6>
                                <p class="small opacity-80 mb-0 fw-500">Earn tokens of appreciation for your kindness.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Panel -->
                <div class="col-md-8 p-4 p-md-5" style="background: var(--soul-white);">
                    <form action="{{ route('donor.donations.store') }}" method="POST" id="donationForm">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Resource Type</label>
                                    <div class="soul-input-group m-0 p-1">
                                        <i class="fas fa-hand-holding text-soul-muted ms-2"></i>
                                        <select name="resource_type" class="form-select soul-input shadow-none border-0" required>
                                            <option value="" disabled selected>What are you sharing?</option>
                                            <option value="food">🍱 Nutritious Food</option>
                                            <option value="clothes">👕 Warm Clothing</option>
                                            <option value="books">📚 Knowledge & Books</option>
                                            <option value="essentials">🧼 Home Essentials</option>
                                        </select>
                                    </div>
                                    @error('resource_type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Quantity</label>
                                    <div class="soul-input-group m-0 p-1">
                                        <i class="fas fa-boxes-stacked text-soul-muted ms-2"></i>
                                        <input type="number" name="quantity" class="form-control soul-input shadow-none border-0" placeholder="e.g. 5 units" min="1" required>
                                    </div>
                                    @error('quantity') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="mb-4">
                                    <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">A Small Note</label>
                                    <div class="soul-input-group m-0 p-1 align-items-start">
                                        <i class="fas fa-pen-nib text-soul-muted ms-2 mt-2"></i>
                                        <textarea name="description" class="form-control soul-input shadow-none border-0" rows="3" placeholder="Tell us more? (expiry, size, or a message for the recipient)" required></textarea>
                                    </div>
                                    @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Pickup City</label>
                                    <div class="soul-input-group m-0 p-1">
                                        <i class="fas fa-city text-soul-muted ms-2"></i>
                                        <input type="text" name="city" class="form-control soul-input shadow-none border-0" placeholder="e.g. Bangalore" required>
                                    </div>
                                    @error('city') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Preferred Date (Optional)</label>
                                    <div class="soul-input-group m-0 p-1">
                                        <i class="far fa-calendar-check text-soul-muted ms-2"></i>
                                        <input type="date" name="preferred_pickup_date" class="form-control soul-input shadow-none border-0" min="{{ date('Y-m-d') }}">
                                    </div>
                                    @error('preferred_pickup_date') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="mb-4">
                                    <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Full Pickup Address</label>
                                    <div class="soul-input-group m-0 p-1">
                                        <i class="fas fa-location-dot text-soul-muted ms-2"></i>
                                        <input type="text" name="pickup_address" class="form-control soul-input shadow-none border-0" placeholder="Where should we meet you?" required>
                                    </div>
                                    @error('pickup_address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-5">
                                <button type="submit" class="btn btn-soul w-100 py-3 shadow-warm pulse-soul">
                                    CONFIRM MY CONTRIBUTION <i class="fas fa-heart ms-2"></i>
                                </button>
                                <p class="text-center text-soul-muted small mt-4 px-md-5 fw-500">
                                    By sharing, you promise that your items are given with love and are in a condition you would accept for yourself.
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
