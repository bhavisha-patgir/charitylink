@extends('layouts.donor')

@section('content')
<div class="soul-reveal active">
    <!-- Header Section -->
    <div class="mb-5">
        <h2 class="fw-800 mb-1 text-soul-deep ls-tight">Giver <span class="text-soul-coral">Sanctuary</span></h2>
        <p class="text-soul-muted mb-0 fw-500">Refine your identity as a catalyst for community change and manage your personal details.</p>
    </div>

    <div class="row g-5">
        <!-- Profile Sidebar -->
        <div class="col-lg-4">
            <div class="soul-card border-0 shadow-sm overflow-hidden mb-4 sticky-top" style="top: 2rem;">
                <div class="p-5 text-center">
                    <div class="position-relative d-inline-block mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6C8AE4&color=fff&size=128" class="rounded-circle shadow-sm border border-4 border-white" width="128">
                    </div>
                    <h4 class="fw-800 text-soul-deep mb-1 ls-tight">{{ $user->name }}</h4>
                    <p class="text-soul-muted small mb-4 fw-600">Member since {{ $user->created_at->format('M Y') }}</p>
                    
                    <div class="mt-2">
                        <span class="badge px-4 py-2 rounded-pill bg-soul-beige text-soul-deep fw-800" style="font-size: 0.65rem; letter-spacing: 0.5px;">ACTIVE CONTRIBUTOR</span>
                    </div>

                    <div class="mt-5 p-4 rounded-4 bg-soul-peach">
                        <h6 class="text-soul-deep fw-800 mb-2 ls-1 small text-uppercase">Impact Aura</h6>
                        <h4 class="fw-800 text-soul-coral mb-2 ls-tight">Silver Contributor</h4>
                        <p class="text-soul-muted small mb-0 px-2 fw-500 italic">Your resonance is growing. 2 more acts of kindness to reach the Gold tier.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="col-lg-8">
            <div class="soul-card border-0 shadow-sm overflow-hidden mb-5">
                <div class="p-4 p-md-5">
                    <h4 class="fw-800 text-soul-deep mb-5 ls-tight">Donor <span class="text-soul-coral">Identity</span></h4>
                    
                    <form action="{{ route('donor.profile.update') }}" method="POST">
                        @csrf
                        <div class="row g-4 mb-5">
                            <div class="col-12">
                                <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">True Name</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-user-heart text-soul-muted ms-2"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" value="{{ $user->name }}" name="name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Celestial Email</label>
                                <div class="soul-input-group m-0 p-1 bg-soul-beige opacity-75">
                                    <i class="fas fa-envelope text-soul-muted ms-2"></i>
                                    <input type="email" class="form-control soul-input shadow-none border-0" value="{{ $user->email }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Voice Line</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-phone-alt text-soul-muted ms-2"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" name="phone" value="{{ $user->phone }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Home Sanctuary (City)</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-location-dot text-soul-muted ms-2"></i>
                                    <input type="text" class="form-control soul-input shadow-none border-0" name="city" value="{{ $user->donations->last()->city ?? '' }}">
                                </div>
                            </div>
                        </div>

                        <h4 class="fw-800 text-soul-deep mb-5 ls-tight">Seal of <span class="text-soul-coral">Privacy</span></h4>
                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">New Secret (Password)</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-lock text-soul-muted ms-2"></i>
                                    <input type="password" class="form-control soul-input shadow-none border-0" name="password">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-soul-muted small fw-800 text-uppercase d-block mb-2 ls-1" style="font-size: 0.62rem;">Confirm Secret</label>
                                <div class="soul-input-group m-0 p-1">
                                    <i class="fas fa-shield-halved text-soul-muted ms-2"></i>
                                    <input type="password" class="form-control soul-input shadow-none border-0" name="password_confirmation">
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-3">
                            <button type="submit" class="btn btn-soul px-5 py-3">COMMIT UPDATE</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
