@extends('layouts.donor')

@section('donor_content')
<!-- DONOR HUB: MISSION OVERVIEW -->
<div class="row g-4 animate__animated animate__fadeIn">
    <div class="col-12 mb-4">
        <div class="glass-card p-5 border-0 shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, rgba(251, 191, 36, 0.1) 0%, rgba(15,2,4,0.4) 100%);">
            <div class="position-relative z-index-1">
                <h6 class="text-cipher-gold fw-bold text-uppercase letter-spacing-2 mb-2">Authenticated Identity: {{ Auth::user()->name }}</h6>
                <h1 class="display-4 fw-black text-white mb-3">IMPACT <span class="text-gradient-cipher">DASHBOARD</span></h1>
                <p class="text-ghost fs-5 mb-0 max-w-600">Your contributions are bridging the gap. Monitor your resources and the lives they touch.</p>
            </div>
            <!-- Background Icon -->
            <i class="fas fa-hand-holding-heart position-absolute bottom-0 end-0 opacity-10 mb-n4 me-n4" style="font-size: 20rem; transform: rotate(-15deg);"></i>
        </div>
    </div>

    <!-- IMPACT STATS -->
    <div class="col-md-3">
        <div class="glass-card p-4 border-0 h-100 shadow-hover">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-cipher-gold bg-opacity-10 p-3 rounded-3 me-3">
                    <i class="fas fa-heart text-cipher-gold fs-4"></i>
                </div>
                <div>
                    <h6 class="text-ghost mb-0 small fw-bold">TOTAL CONTRIBUTIONS</h6>
                    <h2 class="text-white mb-0 fw-black">{{ $stats['total'] ?? 0 }}</h2>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('donor.donations.create') }}" class="btn btn-outline-neon w-100">POST DONATION</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass-card p-4 border-0 h-100 shadow-hover border-start border-neon-cyan border-opacity-20">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-neon-cyan bg-opacity-10 p-3 rounded-3 me-3">
                    <i class="fas fa-hourglass-half text-neon-cyan fs-4"></i>
                </div>
                <div>
                    <h6 class="text-ghost mb-0 small fw-bold">ACTIVE MISSIONS</h6>
                    <h2 class="text-white mb-0 fw-black">{{ $stats['active'] ?? 0 }}</h2>
                </div>
            </div>
            <p class="text-muted small mb-0">Currently in deployment</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass-card p-4 border-0 h-100 shadow-hover border-start border-neon-lime border-opacity-20">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-neon-lime bg-opacity-10 p-3 rounded-3 me-3">
                    <i class="fas fa-check-circle text-neon-lime fs-4"></i>
                </div>
                <div>
                    <h6 class="text-ghost mb-0 small fw-bold">REACHED TARGET</h6>
                    <h2 class="text-white mb-0 fw-black">{{ $stats['completed'] ?? 0 }}</h2>
                </div>
            </div>
            <p class="text-muted small mb-0">Successfully delivered</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass-card p-4 border-0 h-100 shadow-hover bg-gradient-cipher text-white">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-white bg-opacity-20 p-3 rounded-3 me-3">
                    <i class="fas fa-users text-white fs-4"></i>
                </div>
                <div>
                    <h6 class="text-white text-opacity-75 mb-0 small fw-bold">PEOPLE HELPED</h6>
                    <h2 class="text-white mb-0 fw-black">{{ $stats['impact'] ?? 0 }}</h2>
                </div>
            </div>
            <div class="small"><i class="fas fa-certificate text-cipher-gold me-1"></i> ELITE BENEFACTOR</div>
        </div>
    </div>

    <!-- RECENT TRANSACTIONS -->
    <div class="col-lg-8">
        <div class="glass-card border-0 shadow-lg mb-4">
            <div class="card-header bg-transparent border-bottom border-secondary border-opacity-10 py-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="text-white mb-0 fw-bold">RECENT CONTRIBUTIONS</h5>
                <a href="{{ route('donor.donations.list') }}" class="btn btn-outline-neon btn-sm">HISTORY LOG</a>
            </div>
            <div class="table-responsive">
                <table class="table table-noir mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">RESOURCE</th>
                            <th>QUANTITY</th>
                            <th>STATUS</th>
                            <th class="text-end pe-4">INFO</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDonations ?? [] as $donation)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-noir-slate p-2 rounded-3 me-3">
                                        <i class="fas {{ $donation->resource_type == 'food' ? 'fa-bowl-food' : ($donation->resource_type == 'clothes' ? 'fa-shirt' : 'fa-box') }} text-cipher-gold"></i>
                                    </div>
                                    <div>
                                        <div class="text-white fw-bold text-capitalize">{{ $donation->resource_type }}</div>
                                        <div class="text-muted small">{{ $donation->created_at->format('d M, Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-white fw-bold">{{ $donation->quantity }}</span>
                                <small class="text-muted">UNITS</small>
                            </td>
                            <td>
                                <span class="badge bg-{{ $donation->donation_status == 'completed' ? 'success' : 'warning' }} rounded-pill p-2">
                                    {{ strtoupper($donation->donation_status) }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('donor.donations.show', $donation) }}" class="btn btn-sm btn-stellar">DETAILS</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-ghost">
                                <i class="fas fa-box-open fa-3x mb-3 opacity-20"></i>
                                <p>NO ACTIVE DATA NODES FOUND</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- SYSTEM ALERTS -->
    <div class="col-lg-4">
        <div class="glass-card border-0 shadow-lg p-4">
            <h5 class="text-white mb-4 fw-bold">SECURITY ALERTS</h5>
            <div class="notification-feed">
                @forelse($notifications ?? [] as $notification)
                <div class="d-flex mb-4 gap-3">
                    <div class="bg-noir-slate p-2 rounded-circle border border-secondary border-opacity-20 flex-shrink-0" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-bell text-cipher-gold small"></i>
                    </div>
                    <div>
                        <p class="text-white small mb-1">{{ $notification->message }}</p>
                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                @empty
                <div class="text-center py-5 text-ghost">
                    <p class="small mb-0">MONITORING CHANNELS...</p>
                    <small>NO ANOMALIES DETECTED</small>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient-cipher {
        background: linear-gradient(135deg, var(--stellar-purple) 0%, var(--noir-midnight) 100%);
    }
    .text-gradient-cipher {
        background: linear-gradient(90deg, var(--stellar-purple), var(--cipher-gold));
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .max-w-600 { max-width: 600px; }
    .letter-spacing-2 { letter-spacing: 2px; }
    .table-noir thead th {
        background: rgba(15, 2, 4, 0.3);
        color: var(--text-ghost);
        border: none;
        font-size: 0.75rem;
        letter-spacing: 1px;
    }
    .table-noir tbody td {
        background: transparent;
        border-color: rgba(255, 255, 255, 0.05);
        color: var(--text-ghost);
        vertical-align: middle;
        padding: 1.25rem 0.75rem;
    }
</style>
@endsection
