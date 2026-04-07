@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center p-4" style="background: var(--soul-gradient-soft);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="soul-card overflow-hidden soul-reveal active">
                    <div class="row g-0">
                        <!-- Left Side: Emotional Illustration -->
                        <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-center align-items-center p-5 text-white position-relative overflow-hidden" 
                             style="background: var(--soul-gradient-warm); min-height: 600px;">
                            
                            <!-- Abstract shapes for extra soul -->
                            <div class="position-absolute opacity-10" style="top: -10%; right: -10%; width: 300px; height: 300px; background: white; border-radius: 50%; filter: blur(80px);"></div>
                            <div class="position-absolute opacity-10" style="bottom: -10%; left: -10%; width: 250px; height: 250px; background: white; border-radius: 50%; filter: blur(60px);"></div>

                            <div class="text-center z-1">
                                <div class="soul-glass rounded-circle d-inline-flex align-items-center justify-content-center mb-5 animate__animated animate__pulse animate__infinite animate__slower" 
                                     style="width: 100px; height: 100px; background: rgba(255,255,255,0.2);">
                                    <i class="fas fa-heart-pulse fs-1"></i>
                                </div>
                                <h1 class="display-5 fw-bold mb-4">Welcome Back to <span class="bg-white text-soul-coral px-3 rounded-3 mt-2 d-inline-block">Kindness</span></h1>
                                <p class="fs-5 opacity-90 lh-base px-lg-4">"The best way to find yourself is to lose yourself in the service of others."</p>
                                
                                <div class="mt-5 pt-4">
                                     <div class="d-flex justify-content-center gap-3 opacity-75">
                                         <i class="fas fa-shield-heart fs-4"></i>
                                         <i class="fas fa-hand-holding-heart fs-4"></i>
                                         <i class="fas fa-hands-holding-child fs-4"></i>
                                     </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side: Login Form -->
                        <div class="col-lg-6 bg-white d-flex align-items-center">
                            <div class="p-4 p-md-5 w-100">
                                <div class="text-center mb-5">
                                    <h2 class="fw-bold text-soul-deep">Join the Movement</h2>
                                    <p class="text-soul-muted">Enter your details to continue your journey of giving.</p>
                                </div>

                                <form method="POST" action="{{ route('login') }}" class="soul-auth-form">
                                    @csrf

                                    <!-- Email Field -->
                                    <div class="mb-4">
                                        <label for="email" class="form-label soul-label">Heartbeat ID (Email)</label>
                                        <div class="soul-input-group">
                                            <i class="fas fa-envelope text-soul-muted"></i>
                                            <input id="email" type="email" class="form-control soul-input shadow-none @error('email') is-invalid @enderror" 
                                                   name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="your@email.com">
                                        </div>
                                        @error('email')
                                            <div class="soul-error-msg mt-2"><i class="fas fa-info-circle me-1"></i> {{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Password Field -->
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label for="password" class="form-label soul-label mb-0">Secret Key (Password)</label>
                                            @if (Route::has('password.request'))
                                                <a class="small text-soul-coral text-decoration-none fw-bold" href="{{ route('password.request') }}">
                                                    Restoring Access?
                                                </a>
                                            @endif
                                        </div>
                                        <div class="soul-input-group">
                                            <i class="fas fa-lock text-soul-muted"></i>
                                            <input id="password" type="password" class="form-control soul-input shadow-none @error('password') is-invalid @enderror" 
                                                   name="password" required autocomplete="current-password" placeholder="••••••••">
                                        </div>
                                        @error('password')
                                            <div class="soul-error-msg mt-2"><i class="fas fa-info-circle me-1"></i> {{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Remember Me -->
                                    <div class="mb-5 d-flex align-items-center">
                                        <div class="soul-checkbox">
                                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label for="remember">Keep my connection warm</label>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <button type="submit" class="btn btn-soul-primary w-100 py-3 mb-4 pulse-soul d-flex align-items-center justify-content-center gap-2">
                                        <span class="ls-tight">Sign In to Kindness</span>
                                        <i class="fas fa-arrow-right" style="font-size: 0.9rem;"></i>
                                    </button>

                                    <!-- Register Link -->
                                    <div class="text-center mt-5">
                                        <p class="text-soul-deep mb-0 fw-600" style="font-size: 0.95rem;">New to our community? 
                                            <a href="{{ route('register') }}" class="text-soul-coral fw-800 text-decoration-none ms-1 hover-underline-soul">
                                                Join the Movement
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
    
    .soul-checkbox {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .soul-checkbox input {
        width: 20px;
        height: 20px;
        accent-color: var(--soul-coral);
        border: 2px solid var(--soul-lavender);
        border-radius: 6px;
        cursor: pointer;
    }
    
    .soul-checkbox label {
        color: var(--soul-text-muted);
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        user-select: none;
    }

    .hover-underline-soul {
        position: relative;
        display: inline-block;
    }

    .hover-underline-soul::after {
        content: '';
        position: absolute;
        width: 100%;
        transform: scaleX(0);
        height: 2px;
        bottom: -2px;
        left: 0;
        background-color: var(--soul-coral);
        transform-origin: bottom right;
        transition: transform 0.3s ease-out;
    }

    .hover-underline-soul:hover::after {
        transform: scaleX(1);
        transform-origin: bottom left;
    }

    .btn-soul-primary {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
    }

    .btn-soul-primary:hover {
        transform: translateY(-2px) scale(1.02) !important;
        box-shadow: var(--soul-shadow-warm) !important;
    }

    .btn-soul-primary i {
        transition: transform 0.3s ease;
    }

    .btn-soul-primary:hover i {
        transform: translateX(4px);
    }
</style>
@endsection
