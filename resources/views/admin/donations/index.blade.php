@extends('layouts.admin')

@section('page_title', 'Donation Management')

@section('content')
<div class="mb-5 soul-reveal">
    <div class="d-flex align-items-center gap-3 mb-2">
        <div class="bg-soul-peach p-2 rounded-3 text-soul-coral">
            <i class="fas fa-hand-holding-heart fs-4"></i>
        </div>
        <div>
            <h3 class="fw-800 mb-0 ls-tight">Donation Oversight</h3>
            <p class="text-soul-muted small fw-500 mb-0">Directing the flow of community kindness to where it is needed most.</p>
        </div>
    </div>
</div>

<div class="soul-card overflow-hidden border-0">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-soul-beige bg-opacity-30">
        <h6 class="fw-800 mb-0">Incoming Kindnesses</h6>
        <div class="d-flex gap-2">
            <select class="form-select form-select-sm border-0 bg-white rounded-pill px-3 shadow-none" style="width: 160px; font-size: 0.8rem; font-weight: 600;">
                <option>Filter by State</option>
                <option>Awaiting Approval</option>
                <option>Impact Validated</option>
            </select>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-soul-beige bg-opacity-10">
                <tr>
                    <th class="ps-4 text-soul-muted small fw-700 text-uppercase ls-1">Resource Essence</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Kind Heart</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Origin City</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Timeline</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Current State</th>
                    <th class="text-end pe-4 text-soul-muted small fw-700 text-uppercase ls-1">Command</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($donations as $donation)
                <tr class="hover-bg-soul-peach transition-all">
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-soul-peach p-2 rounded-4 text-center d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                <i class="fas {{ $donation->resource_type == 'food' ? 'fa-apple-alt' : 
                                    ($donation->resource_type == 'clothes' ? 'fa-tshirt' : 
                                    ($donation->resource_type == 'books' ? 'fa-book' : 'fa-medkit')) }} text-soul-coral fs-5"></i>
                            </div>
                            <div>
                                <span class="fw-800 text-soul-deep text-capitalize d-block mb-1">{{ $donation->resource_type }}</span>
                                <small class="text-soul-muted fw-500 d-block lh-sm" style="font-size: 0.75rem;">{{ Str::limit($donation->description, 30) }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="fw-800 text-soul-deep small">{{ $donation->donor->user->name ?? 'Kind Stranger' }}</div>
                        </div>
                        <small class="text-soul-muted fw-500" style="font-size: 0.75rem;">{{ $donation->donor->user->email ?? '' }}</small>
                    </td>
                    <td>
                        <div class="small fw-700 text-soul-deep"><i class="fas fa-location-dot text-soul-coral me-1 opacity-50"></i> {{ $donation->city }}</div>
                    </td>
                    <td><small class="text-soul-muted fw-600">{{ $donation->created_at?->format('M d, Y') ?? 'N/A' }}</small></td>
                    <td>
                        <span class="badge {{ $donation->donation_status == 'pending' ? 'bg-soul-gold-soft text-soul-gold' : ($donation->donation_status == 'approved' ? 'bg-soft-success text-success' : 'bg-soul-peach text-soul-coral') }} rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                            {{ $donation->donation_status }}
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        @if($donation->donation_status == 'pending')
                            <div class="d-flex justify-content-end gap-2">
                                <form action="{{ route('admin.donations.update', $donation) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="approved">
                                    <button class="btn btn-soul-icon bg-white shadow-sm border" title="Validate Kindness">
                                        <i class="fas fa-check text-success"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.donations.update', $donation) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button class="btn btn-soul-icon bg-white shadow-sm border" title="Decline Vessel" onclick="return confirm('Decline this donation?')">
                                        <i class="fas fa-xmark text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="d-flex align-items-center justify-content-end gap-2 text-{{ $donation->donation_status == 'approved' ? 'success' : 'soul-muted' }}">
                                <span class="small fw-800 text-uppercase ls-1" style="font-size: 0.65rem;">{{ $donation->donation_status == 'approved' ? 'Impact Locked' : 'Vessel Closed' }}</span>
                                <i class="fas {{ $donation->donation_status == 'approved' ? 'fa-circle-check' : 'fa-circle-xmark' }} fs-5"></i>
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="opacity-30 mb-3"><i class="fas fa-box-open fs-1"></i></div>
                        <p class="text-soul-muted fw-600">No vessels are currently awaiting oversight.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-top bg-soul-beige bg-opacity-20">
        {{ $donations->links() }}
    </div>
</div>

<style>
.fw-800 { font-weight: 800; }
.ls-1 { letter-spacing: 1px; }
.hover-bg-soul-peach:hover { background-color: var(--soul-peach); }
.transition-all { transition: all 0.3s ease; }
.bg-soul-gold-soft { background-color: #FFF9E6; color: #D4A017; }
.text-soul-gold { color: #D4A017; }
</style>
@endsection
