@extends('layouts.ngo')

@section('content')
@section('content')
<div class="soul-reveal active">
    <!-- Header Section -->
    <div class="mb-5">
        <h2 class="fw-bold mb-1 text-soul-deep">Identity <span class="text-soul-coral">Sanctuary</span></h2>
        <p class="text-soul-muted mb-0">Refine your organization's presence and define the areas where your kindness resonates.</p>
    </div>

    <div class="row g-5">
        <!-- Profile Sidebar -->
        <div class="col-lg-4">
            <div class="soul-card border-0 shadow-sm overflow-hidden sticky-top" style="top: 2rem;">
                <div class="p-5 text-center">
                    <div class="position-relative d-inline-block mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($profile->organization_name ?? Auth::user()->name) }}&background=eb7e5c&color=fff&size=128" class="rounded-circle shadow-sm border border-4 border-white" width="128">
                    </div>
                    <h4 class="fw-bold text-soul-deep mb-1">{{ $profile->organization_name ?? 'Grace NGO' }}</h4>
                    <p class="text-soul-muted small mb-0">Identity: {{ $profile->registration_number ?? 'Pending Reverence' }}</p>
                    
                    <div class="mt-4 pt-3 border-top" style="border-color: var(--soul-beige) !important;">
                        <span class="badge px-3 py-2 rounded-pill" style="background: #ECFDF5; color: #059669; font-size: 0.7rem; font-weight: 700;">VERIFIED SANCTUARY</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="col-lg-8">
            <div class="soul-card border-0 shadow-sm overflow-hidden">
                <div class="p-4 p-md-5">
                    <h4 class="fw-bold text-soul-deep mb-5">Heart of the <span class="text-soul-coral">Organization</span></h4>
                    
                    <form action="{{ route('ngo.profile.update') }}" method="POST">
                        @csrf
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Sanctuary Name</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-building-ngo text-soul-muted"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" name="organization_name" value="{{ $profile->organization_name }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Registration Seal</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-id-card text-soul-muted"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" name="registration_number" value="{{ $profile->registration_number }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Guardian Name</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-user-shield text-soul-muted"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" name="contact_person" value="{{ $profile->contact_person }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Celestial Email</label>
                                <div class="soul-input-group m-0 p-1 bg-soul-beige opacity-75">
                                    <i class="fas fa-envelope text-soul-muted"></i>
                                    <input type="email" class="form-control soul-input shadow-none border-0" value="{{ Auth::user()->email }}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Voice Line</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-phone-alt text-soul-muted"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" name="phone" value="{{ $profile->phone }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Anchor City</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-location-dot text-soul-muted"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" name="city" value="{{ $profile->city }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Realms of Service</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-hands-holding text-soul-muted"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" name="service_areas" value="{{ $profile->service_areas }}" placeholder="e.g., Nourishment, Wisdom, Vitality">
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Sanctuary Address</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-map text-soul-muted mt-2"></i>
                                    <textarea class="form-control soul-input shadow-none border-0" name="address" rows="3">{{ $profile->address }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-3">
                            <button type="submit" class="btn btn-soul-primary px-5 py-3">Seal My Identity</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
