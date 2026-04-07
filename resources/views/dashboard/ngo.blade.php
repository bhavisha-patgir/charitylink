@extends('layouts.ngo')

@section('content')
<div class="soul-reveal active">
    <!-- Header Section -->
    <div class="mb-5">
        <div class="d-flex align-items-center gap-3 mb-2">
            <div class="bg-soul-peach p-2 rounded-3 text-soul-coral">
                <i class="fas fa-heart-pulse fs-4"></i>
            </div>
            <div>
                <h2 class="fw-800 mb-0 ls-tight">Community Heartbeat</h2>
                <p class="text-soul-muted mb-0 fw-500">Your organization is the vital artery through which kindness reaches its destiny.</p>
            </div>
        </div>
    </div>

    <!-- Stats Matrix -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="soul-card p-4 h-100 border-0 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-soul-peach p-3 rounded-4 text-soul-coral">
                        <i class="fas fa-boxes-stacked fs-4"></i>
                    </div>
                    <span class="badge bg-soul-peach text-soul-coral rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Reserves</span>
                </div>
                <div class="text-soul-muted small fw-800 text-uppercase ls-1 mb-1">Available Potential</div>
                <div class="fw-800 text-soul-deep h1 mb-0">{{ $availableCount }}</div>
                <div class="progress mt-3 shadow-none border-0" style="height: 6px; background: var(--soul-beige); border-radius: 10px;">
                    <div class="progress-bar rounded-pill" style="width: 70%; background: var(--soul-coral);"></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="soul-card p-4 h-100 border-0 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-soul-gold-soft p-3 rounded-4 text-soul-gold">
                        <i class="fas fa-tower-observation fs-4"></i>
                    </div>
                    <span class="badge bg-soul-gold-soft text-soul-gold rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Signals</span>
                </div>
                <div class="text-soul-muted small fw-800 text-uppercase ls-1 mb-1">Kindness Signals</div>
                <div class="fw-800 text-soul-deep h1 mb-0">{{ $requestedCount }}</div>
                <div class="progress mt-3 shadow-none border-0" style="height: 6px; background: var(--soul-beige); border-radius: 10px;">
                    <div class="progress-bar rounded-pill" style="width: 45%; background: #D4A017;"></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="soul-card p-4 h-100 border-0 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-soul-lavender p-3 rounded-4 text-primary">
                        <i class="fas fa-hand-holding-heart fs-4"></i>
                    </div>
                    <span class="badge bg-soul-lavender text-primary rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Impact</span>
                </div>
                <div class="text-soul-muted small fw-800 text-uppercase ls-1 mb-1">Lives Impacted</div>
                <div class="fw-800 text-soul-deep h1 mb-0">{{ $fulfilledCount }}</div>
                <div class="progress mt-3 shadow-none border-0" style="height: 6px; background: var(--soul-beige); border-radius: 10px;">
                    <div class="progress-bar rounded-pill" style="width: 85%; background: #6C5CE7;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Strategic Action Panel -->
    <div class="soul-card p-5 text-center overflow-hidden position-relative border-0 shadow-sm mb-5">
        <!-- Decoration -->
        <div class="position-absolute top-50 start-50 translate-middle opacity-5" style="font-size: 25rem; z-index: 0; color: var(--soul-coral);">
            <i class="fas fa-shield-heart text-soul-coral"></i>
        </div>
        
        <div class="position-relative z-index-1 py-4">
            <div class="mb-4 d-inline-block p-4 rounded-circle bg-soul-beige text-soul-coral shadow-sm">
                <i class="fas fa-globe-asia fa-3x"></i>
            </div>
            <h2 class="fw-800 text-soul-deep mb-3 h1 ls-tight">Enrich the Community</h2>
            <p class="text-soul-muted lead mb-5 mx-auto fw-500" style="max-width: 600px;">
                Browse surplus contributions from our network of generous donors. Connect these essentials to those who rely on your organization.
            </p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="{{ route('ngo.donations.index') }}" class="btn btn-soul py-3 px-5 shadow-sm">
                    DISCOVER OPPORTUNITIES <i class="fas fa-search-heart ms-2"></i>
                </a>
                <a href="{{ route('ngo.requests.create') }}" class="btn btn-soul-outline py-3 px-5 fw-800 border-1 mb-0">
                    REQUEST RESOURCES <i class="fas fa-plus ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.fw-800 { font-weight: 800; }
.ls-tight { letter-spacing: -0.5px; }
.ls-1 { letter-spacing: 1px; }
.bg-soul-gold-soft { background-color: #FFF9E6; }
.text-soul-gold { color: #D4A017; }
.btn-soul-outline { border: 1.5px solid var(--soul-coral); color: var(--soul-coral); border-radius: 20px; transition: all 0.3s; }
.btn-soul-outline:hover { background: var(--soul-coral); color: white; transform: translateY(-1px); }
</style>
@endsection
