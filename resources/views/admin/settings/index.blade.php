@extends('layouts.admin')

@section('page_title', 'Admin Settings')

@section('content')
<div class="mb-5 soul-reveal">
    <div class="d-flex align-items-center gap-3 mb-2">
        <div class="bg-soul-gold-soft p-2 rounded-3 text-soul-gold">
            <i class="fas fa-shield-heart fs-4"></i>
        </div>
        <div>
            <h3 class="fw-800 mb-0 ls-tight">System Sanctuary</h3>
            <p class="text-soul-muted small fw-500 mb-0">Tuning the core identifiers and protective layers of your administrative presence.</p>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <!-- Profile Settings -->
    <div class="col-lg-6">
        <div class="soul-card h-100 border-0 p-1">
            <div class="p-4 border-bottom bg-soul-beige bg-opacity-30 rounded-top-5">
                <h6 class="fw-800 mb-0">Identity Calibration</h6>
            </div>
            <div class="p-4 p-lg-5">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label small fw-800 text-soul-muted text-uppercase ls-1">Full Identity Name</label>
                        <input type="text" name="name" class="form-control bg-soul-white border-0 py-3 px-4 rounded-4 shadow-none fw-600" value="{{ old('name', $admin->name) }}" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-800 text-soul-muted text-uppercase ls-1">Email Essence</label>
                        <input type="email" name="email" class="form-control bg-soul-white border-0 py-3 px-4 rounded-4 shadow-none fw-600" value="{{ old('email', $admin->email) }}" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-800 text-soul-muted text-uppercase ls-1">Contact Lifeline</label>
                        <input type="text" name="phone" class="form-control bg-soul-white border-0 py-3 px-4 rounded-4 shadow-none fw-600" value="{{ old('phone', $admin->phone) }}">
                    </div>
                    
                    <div class="mt-5">
                        <button type="submit" class="btn btn-soul py-3 px-5 shadow-sm w-100">UPDATE IDENTITY</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Security Settings -->
    <div class="col-lg-6">
        <div class="soul-card h-100 border-0 p-1">
            <div class="p-4 border-bottom bg-soul-peach bg-opacity-30 rounded-top-5">
                <h6 class="fw-800 mb-0">Vault Protection</h6>
            </div>
            <div class="p-4 p-lg-5">
                <form action="{{ route('admin.settings.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label small fw-800 text-soul-muted text-uppercase ls-1">Current Cipher</label>
                        <input type="password" name="current_password" class="form-control bg-soul-white border-0 py-3 px-4 rounded-4 shadow-none fw-600" required>
                        @error('current_password')
                            <small class="text-danger fw-700 mt-2 d-block">{{ $message }}</small>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-800 text-soul-muted text-uppercase ls-1">New Divine Cipher</label>
                        <input type="password" name="new_password" class="form-control bg-soul-white border-0 py-3 px-4 rounded-4 shadow-none fw-600" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-800 text-soul-muted text-uppercase ls-1">Re-validate Cipher</label>
                        <input type="password" name="new_password_confirmation" class="form-control bg-soul-white border-0 py-3 px-4 rounded-4 shadow-none fw-600" required>
                    </div>
                    
                    <div class="mt-5">
                        <button type="submit" class="btn btn-soul py-3 px-5 shadow-sm w-100" style="background: var(--soul-coral) !important;">SECURE VAULT</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.fw-800 { font-weight: 800; }
.ls-1 { letter-spacing: 1px; }
.bg-soul-gold-soft { background-color: #FFF9E6; }
.text-soul-gold { color: #D4A017; }
</style>
@endsection
