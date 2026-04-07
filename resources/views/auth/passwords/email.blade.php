@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">

<section class="hero-noir d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 animate__animated animate__fadeIn">
                <div class="cipher-vault">
                    <div class="text-center mb-5">
                        <div class="mb-4">
                            <i class="fas fa-key fa-4x text-gradient-cipher"></i>
                        </div>
                        <h2 class="display-6 fw-black text-white">RECOVER <span class="text-gradient-cipher">KEY.</span></h2>
                        <p class="text-ghost letter-spacing-1">INITIATING SECURITY PROTOCOL...</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success bg-noir-slate border-0 text-neon-lime mb-4" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="email" class="noir-label">COMM-CHANNEL (EMAIL)</label>
                            <input type="email" id="email" name="email" class="form-control noir-input noir-input-cipher @error('email') is-invalid @enderror" 
                                   placeholder="IDENTITY@CHARITYLINK.ORG" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mt-5">
                            <button type="submit" class="btn-cipher-gold w-100">
                                SEND ACCESS LINK <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </form>

                    <div class="mt-5 pt-4 text-center border-top border-secondary border-opacity-10">
                        <a href="{{ route('login') }}" class="text-ghost small text-decoration-none">
                            <i class="fas fa-arrow-left me-2"></i> RETURN TO UPLINK
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .fw-black { font-weight: 950; }
    .letter-spacing-1 { letter-spacing: 1px; }
    .text-gradient-cipher {
        background: linear-gradient(90deg, var(--stellar-purple), var(--cipher-gold));
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
@endsection
