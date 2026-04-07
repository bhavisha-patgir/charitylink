@extends('layouts.volunteer')

@section('content')
<div class="soul-reveal active">
    <!-- Header Section -->
    <div class="mb-5">
        <h2 class="fw-bold mb-1 text-soul-deep">Spirit <span class="text-soul-coral">Sanctuary</span></h2>
        <p class="text-soul-muted mb-0">Manage your journey's details and set the rhythm of your availability.</p>
    </div>

    <div class="row g-5">
        <!-- Profile Sidebar -->
        <div class="col-lg-4">
            <div class="soul-card border-0 shadow-sm overflow-hidden mb-4 sticky-top" style="top: 2rem;">
                <div class="p-5 text-center">
                    <div class="position-relative d-inline-block mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=eb7e5c&color=fff&size=128" class="rounded-circle shadow-sm border border-4 border-white" width="128">
                    </div>
                    <h4 class="fw-bold text-soul-deep mb-1">{{ $user->name }}</h4>
                    <p class="text-soul-muted small mb-4">Kindness since {{ $user->created_at->format('M Y') }}</p>
                    
                    <div class="mt-2">
                        <span class="badge px-4 py-2 rounded-pill" style="background: {{ $profile->availability_status == 'available' ? '#ECFDF5' : 'var(--soul-beige)' }}; color: {{ $profile->availability_status == 'available' ? '#059669' : 'var(--soul-deep)' }}; font-size: 0.7rem; font-weight: 700;">
                            {{ strtoupper($profile->availability_status) }}
                        </span>
                    </div>

                    <div class="mt-5 p-4 rounded-4" style="background: var(--soul-peach);">
                        <h6 class="text-soul-deep fw-bold mb-3">Impact Resonance</h6>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-soul-muted small">Deliveries</span>
                            <span class="fw-bold text-soul-deep">{{ $user->volunteer->tasks->where('task_status', 'completed')->count() }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-soul-muted small">Kindness Credits</span>
                            <span class="fw-bold text-soul-deep">{{ $user->creditWallet->total_credits ?? 0 }} ⚖️</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="col-lg-8">
            <div class="soul-card border-0 shadow-sm overflow-hidden mb-5">
                <div class="p-4 p-md-5">
                    <h4 class="fw-bold text-soul-deep mb-5">Guardian <span class="text-soul-coral">Information</span></h4>
                    
                    <form action="{{ route('volunteer.profile.update') }}" method="POST">
                        @csrf
                        <div class="row g-4 mb-5">
                            <div class="col-12">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">True Name</label>
                                <div class="soul-input-group m-0 p-1 bg-soul-beige opacity-75">
                                    <i class="fas fa-user text-soul-muted"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" value="{{ $user->name }}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Celestial Email</label>
                                <div class="soul-input-group m-0 p-1 bg-soul-beige opacity-75">
                                    <i class="fas fa-envelope text-soul-muted"></i>
                                    <input type="email" class="form-control soul-input shadow-none border-0" value="{{ $user->email }}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Voice Line</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-phone-alt text-soul-muted"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" name="phone" value="{{ old('phone', $user->phone) }}" required>
                                </div>
                            </div>
                        </div>

                        <h4 class="fw-bold text-soul-deep mb-5">Service <span class="text-soul-coral">Echoes</span></h4>
                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Sanctuary City</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-city text-soul-muted"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" name="city" value="{{ old('city', $profile->city) }}" placeholder="e.g. Haven City">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Pulse Area</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-location-dot text-soul-muted"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" name="area_of_service" value="{{ old('area_of_service', $profile->area_of_service) }}" placeholder="e.g. Downtown Heart">
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="text-soul-muted small fw-700 text-uppercase d-block mb-4" style="font-size: 0.65rem;">Readiness Preferences</label>
                            
                            <div class="soul-switch-container mb-3">
                                <div class="form-check form-switch soul-switch">
                                    <input class="form-check-input" type="checkbox" name="vehicle_available" id="vehicle" {{ $profile->vehicle_available ? 'checked' : '' }}>
                                    <label class="form-check-label text-soul-deep fw-medium" for="vehicle">I possess a vessel for resource journeys (Private Vehicle)</label>
                                </div>
                            </div>

                            <div class="soul-switch-container">
                                <div class="form-check form-switch soul-switch">
                                    <input class="form-check-input" type="checkbox" name="available" id="available" {{ $profile->availability_status == 'available' ? 'checked' : '' }}>
                                    <label class="form-check-label text-soul-deep fw-medium" for="available">My heart is open for new assignments (Currently Available)</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-3">
                            <button type="submit" class="btn btn-soul-primary px-5 py-3">Seal My Path</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .soul-switch-container {
        padding: 1.2rem;
        background: var(--soul-beige);
        border-radius: 16px;
        transition: all 0.3s ease;
    }
    .soul-switch-container:hover {
        background: var(--soul-peach);
    }
    .soul-switch .form-check-input {
        width: 3rem;
        height: 1.5rem;
        cursor: pointer;
    }
    .soul-switch .form-check-input:checked {
        background-color: var(--soul-coral);
        border-color: var(--soul-coral);
    }
</style>
@endsection
