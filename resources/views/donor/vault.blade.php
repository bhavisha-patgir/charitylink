@extends('layouts.donor')

@section('content')
<div class="row g-4">
    <!-- Header -->
    <div class="col-12 mb-2 soul-reveal active">
        <h2 class="fw-800 mb-1 text-soul-deep">Soul <span class="text-soul-gold">Vault</span></h2>
        <p class="text-soul-muted mb-0 fw-500">Your accumulated impact and tokens of shared love.</p>
    </div>

    <!-- Credit Overview Card -->
    <div class="col-lg-12 soul-reveal active" style="transition-delay: 0.1s;">
        <div class="soul-card overflow-hidden border-0 shadow-warm p-0" style="background: var(--soul-gradient-morning); min-height: 280px; display: flex;">
            <div class="row g-0 w-100 h-100">
                <div class="col-md-7 p-5 d-flex flex-column justify-content-center">
                    <div class="pill-tag bg-white bg-opacity-50 text-soul-gold mb-4 border-0">ACTIVE REWARDS</div>
                    <h1 class="display-3 fw-800 text-soul-deep mb-3 ls-tight">{{ number_format($wallet->total_credits) }} <span class="fs-4 text-soul-gold opacity-75">Impact Credits</span></h1>
                    <p class="text-soul-muted fs-5 fw-500 mb-0" style="max-width: 450px;">Every contribution you make earns you credits that celebrate your commitment to a kinder world.</p>
                </div>
                <div class="col-md-5 d-none d-md-flex align-items-center justify-content-center position-relative overflow-hidden">
                    <div class="position-absolute bg-white opacity-20 blur-3xl rounded-circle" style="width: 300px; height: 300px;"></div>
                    <i class="fas fa-coins text-soul-gold opacity-20 position-absolute" style="font-size: 20rem; right: -50px; bottom: -50px; transform: rotate(-15deg);"></i>
                    <div class="soul-glass rounded-circle d-flex align-items-center justify-content-center shadow-lg transform-hover-3d" style="width: 200px; height: 200px; background: rgba(255, 255, 255, 0.4); z-index: 2;">
                        <i class="fas fa-gem fs-1 text-soul-gold"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction History -->
    <div class="col-12 soul-reveal active" style="transition-delay: 0.2s;">
        <div class="soul-card border-0 shadow-sm p-4 p-md-5">
            <h4 class="fw-800 text-soul-deep mb-5">Kindness Transcript <span class="text-soul-muted small fw-500 ms-2">(Recent Ledger)</span></h4>
            
            <div class="table-responsive">
                <table class="table soul-table align-middle">
                    <thead>
                        <tr class="text-soul-muted small fw-700 text-uppercase letter-spacing-1">
                            <th class="ps-0 py-3">Source of Impact</th>
                            <th class="py-3">Flow</th>
                            <th class="py-3">Credits</th>
                            <th class="text-end pe-0 py-3">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $tx)
                        <tr>
                            <td class="ps-0 py-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: {{ $tx->transaction_type == 'earned' ? 'var(--soul-peach)' : 'var(--soul-beige)' }}; color: {{ $tx->transaction_type == 'earned' ? 'var(--soul-coral)' : 'var(--soul-deep)' }};">
                                        <i class="fas {{ $tx->transaction_type == 'earned' ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                                    </div>
                                    <div>
                                        <span class="fw-700 text-soul-deep d-block">{{ $tx->description }}</span>
                                        <span class="small text-soul-muted fw-600 text-uppercase letter-spacing-1">{{ $tx->transaction_type }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge px-3 py-2 rounded-pill {{ $tx->transaction_type == 'earned' ? 'bg-success' : 'bg-secondary' }} bg-opacity-10 {{ $tx->transaction_type == 'earned' ? 'text-success' : 'text-secondary' }} small fw-700">
                                    {{ strtoupper($tx->transaction_type) }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-800 {{ $tx->transaction_type == 'earned' ? 'text-soul-gold' : 'text-soul-deep' }} fs-5">
                                    {{ $tx->transaction_type == 'earned' ? '+' : '-' }}{{ $tx->credits }}
                                </span>
                            </td>
                            <td class="text-end pe-0">
                                <span class="text-soul-muted fw-500">{{ $tx->created_at->format('M d, Y • H:i') }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="mb-3 opacity-20">
                                    <i class="fas fa-coins display-1"></i>
                                </div>
                                <p class="text-soul-muted fs-5 fw-600">Your vault is currently awaiting its first token of kindness.</p>
                                <a href="{{ route('donor.donations.create') }}" class="btn btn-soul mt-3 px-5 py-3 border-0 bg-soul-deep text-white">START YOUR LEGACY</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $transactions->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .soul-table { border-collapse: separate; border-spacing: 0; }
    .soul-table tr { transition: all 0.3s ease; }
    .soul-table tbody tr:hover { background: rgba(var(--soul-coral-rgb), 0.02); transform: scale(1.005); }
    .soul-table td { border-bottom: 1px solid var(--soul-beige) !important; }
</style>
@endsection
