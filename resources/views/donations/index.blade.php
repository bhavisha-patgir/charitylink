@extends('layouts.donor')

@section('content')
<div class="soul-reveal active">
    <!-- Summary Header -->
    <div class="mb-5 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-soul-peach p-2 rounded-3 text-soul-coral">
                <i class="fas fa-heart-circle-check fs-4"></i>
            </div>
            <div>
                <h2 class="fw-800 mb-0 ls-tight">Sanctuary of Impact</h2>
                <p class="text-soul-muted mb-0 fw-500">Every contribution you share is a seed of hope blossoming in our community.</p>
            </div>
        </div>
        <a href="{{ route('donor.donations.create') }}" class="btn btn-soul py-2 px-4 shadow-sm">
            <i class="fas fa-plus-circle me-2"></i>SHARE SURPLUS
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="soul-card p-4 h-100 border-0 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-soul-lavender p-3 rounded-4 text-primary">
                        <i class="fas fa-box-heart fs-4"></i>
                    </div>
                </div>
                <div class="text-soul-muted small fw-800 text-uppercase ls-1 mb-1">Total Shared</div>
                <div class="fw-800 text-soul-deep h1 mb-0">{{ $stats['total'] }}</div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="soul-card p-4 h-100 border-0 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-soul-gold-soft p-3 rounded-4 text-soul-gold">
                        <i class="fas fa-hourglass-half fs-4"></i>
                    </div>
                    <span class="badge bg-soul-gold-soft text-soul-gold rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 0.6rem; letter-spacing: 0.5px;">Awaiting Review</span>
                </div>
                <div class="text-soul-muted small fw-800 text-uppercase ls-1 mb-1">In Review</div>
                <div class="fw-800 text-soul-deep h1 mb-0">{{ $stats['pending'] }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="soul-card p-4 h-100 border-0 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded-4 text-success">
                        <i class="fas fa-hand-holding-heart fs-4"></i>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 0.6rem; letter-spacing: 0.5px;">Validated</span>
                </div>
                <div class="text-soul-muted small fw-800 text-uppercase ls-1 mb-1">Kindness Accepted</div>
                <div class="fw-800 text-soul-deep h1 mb-0">{{ $stats['accepted'] }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="soul-card p-4 h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #FFEFBA 0%, #FFFFFF 100%);">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-soul-coral p-3 rounded-4 text-white shadow-sm">
                        <i class="fas fa-check-double fs-4"></i>
                    </div>
                    <span class="badge bg-soul-coral text-white rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 0.6rem; letter-spacing: 0.5px; border: none;">Fulfilled</span>
                </div>
                <div class="text-soul-coral small fw-800 text-uppercase ls-1 mb-1">Reached Destiny</div>
                <div class="fw-800 text-soul-deep h1 mb-0">{{ $stats['completed'] }}</div>
            </div>
        </div>
    </div>

    <!-- Data Table Container -->
    <div class="soul-card overflow-hidden mb-5 border-0 shadow-sm">
        <div class="p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-5">
                <div>
                    <h4 class="fw-800 mb-0 text-soul-deep ls-tight">Chronicle of Kindness</h4>
                    <p class="text-soul-muted small mb-0 fw-500">Tracking the sacred movement of your contributions.</p>
                </div>
                <form action="{{ route('donor.donations.index') }}" method="GET" class="d-flex">
                    <div class="soul-input-group w-100" style="min-width: 320px; mb-0;">
                        <i class="fas fa-search text-soul-muted ms-3"></i>
                        <input type="text" name="search" class="form-control soul-input shadow-none border-0" placeholder="Search the chronicle..." value="{{ request('search') }}">
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table soul-table align-middle">
                    <thead class="bg-soul-beige bg-opacity-10">
                        <tr>
                            <th class="ps-4 text-soul-muted small fw-700 text-uppercase ls-1">Record ID</th>
                            <th class="text-soul-muted small fw-700 text-uppercase ls-1">Resource Essence</th>
                            <th class="text-soul-muted small fw-700 text-uppercase ls-1">Volume</th>
                            <th class="text-soul-muted small fw-700 text-uppercase ls-1">Destination City</th>
                            <th class="text-soul-muted small fw-700 text-uppercase ls-1">Journey State</th>
                            <th class="text-soul-muted small fw-700 text-uppercase ls-1">Commanded On</th>
                            <th class="text-end pe-4 text-soul-muted small fw-700 text-uppercase ls-1">Action</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($donations as $donation)
                        <tr class="hover-bg-soul-peach transition-all">
                            <td class="ps-4 fw-800 text-soul-deep small">#{{ str_pad($donation->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-soul-white shadow-sm border" style="width: 32px; height: 32px;">
                                        <i class="fas {{ $donation->resource_type == 'food' ? 'fa-apple-alt text-danger' : 
                                            ($donation->resource_type == 'clothes' ? 'fa-tshirt text-info' : 
                                            ($donation->resource_type == 'books' ? 'fa-book text-warning' : 'fa-medkit text-success')) }} small" style="font-size: 0.75rem;"></i>
                                    </div>
                                    <span class="fw-800 text-soul-deep small text-capitalize">{{ $donation->resource_type }}</span>
                                </div>
                            </td>
                            <td><span class="fw-700 text-soul-muted small">{{ $donation->quantity }}</span></td>
                            <td><span class="text-soul-muted small fw-600 ls-tight"><i class="fas fa-location-pin me-1 text-soul-coral opacity-50"></i> {{ $donation->city }}</span></td>
                            <td>
                                @php
                                    $s_style = 'background: #E8F0FE; color: #1A73E8;'; 
                                    if($donation->donation_status == 'approved' || $donation->donation_status == 'assigned') $s_style = 'background: #E8F5E9; color: #2E7D32;'; 
                                    if($donation->donation_status == 'completed') $s_style = 'background: #F3EDFF; color: #6C5CE7;';
                                @endphp
                                <span class="badge rounded-pill px-3 py-2 fw-800 text-uppercase" 
                                      style="{{ $s_style }}; font-size: 0.65rem; letter-spacing: 0.5px;">
                                    {{ str_replace('_', ' ', $donation->donation_status) }}
                                </span>
                            </td>
                            <td><span class="text-soul-muted small fw-600">{{ $donation->created_at->format('M d, Y') }}</span></td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('donor.donations.show', $donation) }}" class="btn-soul-icon shadow-sm" title="Witness Journey"><i class="fas fa-eye small"></i></a>
                                    @if($donation->donation_status == 'pending')
                                        <a href="{{ route('donor.donations.edit', $donation) }}" class="btn-soul-icon text-soul-gold shadow-sm" title="Edit Intent"><i class="fas fa-pen small"></i></a>
                                        <form action="{{ route('donor.donations.destroy', $donation) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn-soul-icon text-danger shadow-sm border-0 bg-transparent" onclick="return confirm('Wipe this record from the chronicle?')" title="Delete"><i class="fas fa-trash small"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="opacity-20 mb-3"><i class="fas fa-heart-crack fs-1"></i></div>
                                <h5 class="fw-800 text-soul-deep ls-tight">Your chronicle is yet to be written.</h5>
                                <p class="text-soul-muted fw-500 mb-4 mx-auto" style="max-width: 400px;">Every act of kindness counts. Start your journey by sharing something that can help another.</p>
                                <a href="{{ route('donor.donations.create') }}" class="btn btn-soul px-5 py-2 shadow-sm">BEGIN THE JOURNEY</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-5 d-flex justify-content-center">
                {{ $donations->links() }}
            </div>
        </div>
    </div>
</div>

<style>
    .hover-bg-soul-peach:hover { background-color: var(--soul-peach); }
    .transition-all { transition: all 0.3s ease; }
    
    /* Override Pagination */
    .pagination .page-item .page-link {
        border: none;
        background: var(--soul-beige);
        color: var(--soul-text-deep);
        margin: 0 5px;
        border-radius: 12px;
        padding: 10px 18px;
        font-weight: 800;
        transition: all 0.3s ease;
        font-size: 0.8rem;
    }
    
    .pagination .page-item.active .page-link {
        background: var(--soul-coral);
        color: white;
    }
    
    .pagination .page-item .page-link:hover {
        background: var(--soul-peach);
        color: var(--soul-coral);
    }
</style>
@endsection
