@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center p-4" style="background: var(--soul-gradient-soft);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-11">
                <div class="soul-card overflow-hidden soul-reveal active">
                    <div class="row g-0">
                        <!-- Left Side: Welcome Panel -->
                        <div class="col-lg-5 d-none d-lg-flex flex-column p-5 text-white position-relative overflow-hidden" 
                             style="background: var(--soul-gradient-warm); min-height: 700px;">
                            
                            <div class="z-1">
                                <span class="pill-tag" style="background: rgba(255,255,255,0.2); color: white;">Coming Together</span>
                                <h1 class="display-5 fw-bold mb-4">Join a Community that <span class="text-soul-gold-soft">Cares</span></h1>
                                <p class="fs-5 opacity-90 lh-base mb-5">
                                    Every great journey starts with a single act of kindness. By joining CharityLink, you're not just creating an account—you're becoming part of a global heartbeat.
                                </p>

                                <div class="soul-glass p-4 rounded-4 mb-4" style="background: rgba(255,255,255,0.1);">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="bg-white rounded-circle p-2 text-soul-coral">
                                            <i class="fas fa-heart fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-1">Authentic Connection</h6>
                                            <p class="small opacity-80 mb-0">Directly connect with those who need your help the most.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="soul-glass p-4 rounded-4" style="background: rgba(255,255,255,0.1);">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="bg-white rounded-circle p-2 text-soul-coral">
                                            <i class="fas fa-shield-halved fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-1">Trusted Platform</h6>
                                            <p class="small opacity-80 mb-0">Verified partners and transparent tracking for every donation.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Floating shapes -->
                            <div class="position-absolute opacity-10" style="bottom: -50px; right: -50px; width: 200px; height: 200px; background: white; border-radius: 50%; filter: blur(40px);"></div>
                        </div>

                        <!-- Right Side: Register Form -->
                        <div class="col-lg-7 bg-white">
                            <div class="p-4 p-md-5 h-100 d-flex flex-column justify-content-center">
                                <div class="mb-5">
                                    <h2 class="fw-bold text-soul-deep mb-1">Welcome to Kindness</h2>
                                    <p class="text-soul-muted">Fill in your details to begin your journey with us.</p>
                                </div>

                                <form method="POST" action="{{ route('register') }}" class="soul-auth-form">
                                    @csrf

                                    <div class="row g-4">
                                        <!-- Name Field -->
                                        <div class="col-md-12">
                                            <label for="name" class="form-label soul-label">Full Name</label>
                                            <div class="soul-input-group">
                                                <i class="fas fa-user text-soul-muted"></i>
                                                <input id="name" type="text" class="form-control soul-input shadow-none @error('name') is-invalid @enderror" 
                                                       name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="What should we call you?">
                                            </div>
                                            @error('name')
                                                <div class="soul-error-msg mt-2"><i class="fas fa-info-circle me-1"></i> {{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Email Field -->
                                        <div class="col-md-12">
                                            <label for="email" class="form-label soul-label">Email Address</label>
                                            <div class="soul-input-group">
                                                <i class="fas fa-envelope text-soul-muted"></i>
                                                <input id="email" type="email" class="form-control soul-input shadow-none @error('email') is-invalid @enderror" 
                                                       name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="your@email.com">
                                            </div>
                                            @error('email')
                                                <div class="soul-error-msg mt-2"><i class="fas fa-info-circle me-1"></i> {{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Role Field -->
                                        <div class="col-md-12">
                                            <label for="role" class="form-label soul-label">I want to join as</label>
                                            <div class="soul-input-group">
                                                <i class="fas fa-users text-soul-muted"></i>
                                                <select id="role" name="role" class="form-select soul-input shadow-none text-soul-deep" required>
                                                    <option value="" disabled selected>Select your path...</option>
                                                    <option value="donor" {{ old('role') == 'donor' || request('role') == 'donor' ? 'selected' : '' }}>Donor (Share Kindness)</option>
                                                    <option value="ngo" {{ old('role') == 'ngo' || request('role') == 'ngo' ? 'selected' : '' }}>NGO (Bridge of Hope)</option>
                                                    <option value="volunteer" {{ old('role') == 'volunteer' || request('role') == 'volunteer' ? 'selected' : '' }}>Volunteer (Hands of Help)</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Password Field -->
                                        <div class="col-md-6">
                                            <label for="password" class="form-label soul-label">Create Password</label>
                                            <div class="soul-input-group">
                                                <i class="fas fa-lock text-soul-muted"></i>
                                                <input id="password" type="password" class="form-control soul-input shadow-none @error('password') is-invalid @enderror" 
                                                       name="password" required autocomplete="new-password" placeholder="••••••••">
                                            </div>
                                            @error('password')
                                                <div class="soul-error-msg mt-2"><i class="fas fa-info-circle me-1"></i> {{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Confirm Password Field -->
                                        <div class="col-md-6">
                                            <label for="password-confirm" class="form-label soul-label">Confirm Password</label>
                                            <div class="soul-input-group">
                                                <i class="fas fa-check-double text-soul-muted"></i>
                                                <input id="password-confirm" type="password" class="form-control soul-input shadow-none" 
                                                       name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-5">
                                        <button type="submit" class="btn btn-soul-primary w-100 py-3 shadow-warm pulse-soul">
                                            Begin My Journey of Giving <i class="fas fa-heart ms-2 mt-1"></i>
                                        </button>
                                    </div>

                                    <div class="text-center mt-5">
                                        <p class="text-soul-muted mb-0">Already have an account? 
                                            <a href="{{ route('login') }}" class="text-soul-coral fw-bold text-decoration-none ms-1">
                                                Sign In Back
                                            </a>
                                        </p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .soul-auth-form .soul-label {
        font-weight: 600;
        color: var(--soul-text-deep);
        font-size: 0.85rem;
        margin-left: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .soul-input-group {
        position: relative;
        display: flex;
        align-items: center;
    }
    
    .soul-input-group i {
        position: absolute;
        left: 20px;
        z-index: 5;
    }
    
    .soul-input {
        background: var(--soul-beige) !important;
        border: 2px solid transparent !important;
        border-radius: var(--soul-radius-md) !important;
        padding: 16px 20px 16px 50px !important;
        transition: all 0.3s ease !important;
        font-weight: 500;
    }
    
    .soul-input:focus {
        background: var(--soul-white) !important;
        border-color: var(--soul-lavender) !important;
        box-shadow: 0 0 0 4px rgba(243, 237, 255, 0.5) !important;
    }
    
    .soul-error-msg {
        color: var(--soul-coral);
        font-size: 0.8rem;
        font-weight: 500;
        padding-left: 5px;
    }
</style>
@endsection
