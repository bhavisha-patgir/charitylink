@extends('layouts.volunteer')

@section('content')
<div class="soul-reveal active">
    <!-- Header Section -->
    <div class="mb-5">
        <h2 class="fw-bold mb-1 text-soul-deep">Soul <span class="text-soul-coral">Vault</span></h2>
        <p class="text-soul-muted mb-0">A repository of the recognition you've earned through your dedicated service.</p>
    </div>

    <div class="row g-4 mb-5">
        <!-- Vault Card -->
        <div class="col-lg-4">
            <div class="soul-card border-0 shadow-sm mb-4 overflow-hidden" style="background: var(--soul-coral); background: linear-gradient(135deg, var(--soul-coral) 0%, #D97706 100%); color: white;">
                <div class="p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div class="rounded-4 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2);">
                            <i class="fas fa-heart-pulse fs-4"></i>
                        </div>
                        <span class="badge px-3 py-2 rounded-pill" style="background: rgba(255,255,255,0.2); font-size: 0.65rem; font-weight: 700; color: white;">
                            PRIMARY VAULT
                        </span>
                    </div>
                    <h6 class="opacity-75 small fw-700 text-uppercase mb-2">Total Recognition</h6>
                    <h2 class="display-4 fw-bold mb-5">{{ $wallet->total_credits ?? 0 }} <small class="fs-4 fw-500">souls</small></h2>
                    <div class="pt-4 border-top border-white border-opacity-25 mt-4">
                        <p class="small mb-0 opacity-75 lh-relaxed">These tokens represent the impact you've made in our community.</p>
                    </div>
                </div>
            </div>

            <div class="soul-card border-0 shadow-sm bg-white overflow-hidden">
                <div class="p-4 p-md-5 text-center">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px; background: var(--soul-peach); color: var(--soul-coral);">
                        <i class="fas fa-certificate fs-4"></i>
                    </div>
                    <h5 class="fw-bold text-soul-deep mb-3">Claim Recognition</h5>
                    <p class="text-soul-muted small mb-5">Soon you will be able to exchange your souls for official certificates and community tokens.</p>
                    <button class="btn btn-soul-outline w-100 py-3" disabled>
                        Redemption Opening Soon
                    </button>
                </div>
            </div>
        </div>

        <!-- Transaction Manifest -->
        <div class="col-lg-8">
            <div class="soul-card border-0 shadow-sm bg-white h-100 overflow-hidden">
                <div class="p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <h4 class="fw-bold text-soul-deep mb-0">Impact Manifest</h4>
                        <button class="btn btn-soul-icon shadow-none" style="width: 38px; height: 38px; background: var(--soul-beige); color: var(--soul-coral);">
                            <i class="fas fa-arrow-down-long"></i>
                        </button>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table soul-table align-middle">
                            <thead>
                                <tr class="text-soul-muted small fw-700 text-uppercase letter-spacing-1">
                                    <th class="ps-0">Date</th>
                                    <th>Description</th>
                                    <th>Nature</th>
                                    <th class="text-end pe-0">Quantum</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $tx)
                                <tr>
                                    <td class="ps-0">
                                        <div class="fw-bold text-soul-deep small">{{ $tx->created_at->format('M d, Y') }}</div>
                                        <div class="small text-soul-muted" style="font-size: 0.7rem;">{{ $tx->created_at->format('h:i A') }}</div>
                                    </td>
                                    <td>
                                        <span class="text-soul-deep fw-medium small">{{ $tx->reference_note ?? 'Kindness Manifested' }}</span>
                                    </td>
                                    <td>
                                        @if($tx->transaction_type == 'earned')
                                            <span class="badge px-3 py-2 rounded-pill" style="background: #ECFDF5; color: #059669; font-size: 0.6rem; font-weight: 700;">EARNED</span>
                                        @else
                                            <span class="badge px-3 py-2 rounded-pill" style="background: #FEF2F2; color: #DC2626; font-size: 0.6rem; font-weight: 700;">REDEEMED</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-0">
                                        <span class="fw-bold {{ $tx->transaction_type == 'earned' ? 'text-success' : 'text-danger' }}">
                                            {{ $tx->transaction_type == 'earned' ? '+' : '-' }}{{ $tx->credits }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="mb-4 opacity-25">
                                            <i class="fas fa-heart-circle-xmark fa-4x text-soul-beige"></i>
                                        </div>
                                        <p class="text-soul-muted mb-0">No entries in your manifest yet.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .soul-table { border-collapse: separate; border-spacing: 0 10px; }
    .soul-table thead th { border: none; }
    .soul-table tbody td { border: none; padding-top: 15px; padding-bottom: 15px; }
</style>
@endsection
