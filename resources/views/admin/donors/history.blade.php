@extends('layouts.admin')

@section('page_title', 'Donor History')

@section('content')
<div class="mb-5 soul-reveal">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-soul-lavender p-2 rounded-3 text-primary">
                <i class="fas fa-history fs-4"></i>
            </div>
            <div>
                <h3 class="fw-800 mb-0 ls-tight">{{ $user->name }}'s History</h3>
                <p class="text-soul-muted small fw-500 mb-0">Tracking the impact of this generous soul.</p>
            </div>
        </div>
        <a href="{{ route('admin.donors') }}" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm text-soul-muted">
            <i class="fas fa-arrow-left me-2"></i> Back to Donors
        </a>
    </div>
</div>

<div class="soul-card overflow-hidden border-0">
    <div class="p-4 border-bottom bg-soul-beige bg-opacity-30">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="fw-700 mb-0 text-soul-deep">Donation Records</h5>
            <span class="badge bg-soul-lavender text-primary rounded-pill px-3 py-2 fw-700">
                Total: {{ $donations->total() }}
            </span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-soul-beige bg-opacity-10">
                <tr>
                    <th class="ps-4 text-soul-muted small fw-700 text-uppercase ls-1">Donation ID</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Item / Description</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Quantity</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Status</th>
                    <th class="text-end pe-4 text-soul-muted small fw-700 text-uppercase ls-1">Date</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($donations as $donation)
                <tr class="hover-bg-soul-peach transition-all">
                    <td class="ps-4 fw-600">#{{ $donation->id }}</td>
                    <td>
                        <span class="fw-bold text-soul-deep">{{ $donation->item_name ?? 'Donation' }}</span>
                        @if($donation->description)
                            <div class="small text-soul-muted">{{ Str::limit($donation->description, 30) }}</div>
                        @endif
                    </td>
                    <td class="fw-600">{{ $donation->quantity ?? 1 }}</td>
                    <td>
                        @php
                            $statusClass = match($donation->donation_status) {
                                'approved', 'completed' => 'success',
                                'pending' => 'warning',
                                'rejected', 'cancelled' => 'danger',
                                default => 'secondary',
                            };
                        @endphp
                        <span class="badge bg-{{ $statusClass }} bg-opacity-10 text-{{ $statusClass }} rounded-pill px-3 py-1 fw-700 text-uppercase" style="font-size: 0.65rem;">
                            {{ $donation->donation_status }}
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <small class="text-soul-muted fw-600">
                            {{ $donation->created_at?->format('M d, Y, h:i A') ?? 'N/A' }}
                        </small>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="opacity-30 mb-3"><i class="fas fa-box-open fs-1"></i></div>
                        <p class="text-soul-muted fw-600">No donation history found for this user.</p>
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
@endsection
