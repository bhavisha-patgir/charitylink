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
                            <i class="fas fa-rotate fa-4x text-gradient-cipher"></i>
                        </div>
                        <h2 class="display-6 fw-black text-white">RESET <span class="text-gradient-cipher">CIPHER.</span></h2>
                        <p class="text-ghost letter-spacing-1">UPDATING ACCESS CREDENTIALS...</p>
                    </div>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-4">
                            <label for="email" class="noir-label">COMM-CHANNEL (EMAIL)</label>
                            <input type="email" id="email" name="email" class="form-control noir-input noir-input-cipher @error('email') is-invalid @enderror" 
                                   placeholder="IDENTITY@CHARITYLINK.ORG" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="noir-label">NEW ACCESS KEY</label>
                            <input type="password" id="password" name="password" class="form-control noir-input noir-input-cipher @error('password') is-invalid @enderror" 
                                   placeholder="••••••••••••" required autocomplete="new-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="noir-label">CONFIRM NEW KEY</label>
                            <input type="password" id="password-confirm" name="password_confirmation" class="form-control noir-input noir-input-cipher" 
                                   placeholder="••••••••••••" required autocomplete="new-password">
                        </div>

                        <div class="mt-5">
                            <button type="submit" class="btn-cipher-gold w-100">
                                SYNC CREDENTIALS <i class="fas fa-sync ms-2"></i>
                            </button>
                        </div>
                    </form>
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
