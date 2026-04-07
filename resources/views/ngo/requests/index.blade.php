@extends('layouts.ngo')

@section('content')
<div class="soul-reveal active">
    <!-- Header Section -->
    <div class="mb-5 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
        <div>
            <h2 class="fw-800 mb-1 text-soul-deep ls-tight">Your <span class="text-soul-coral">Missions</span></h2>
            <p class="text-soul-muted mb-0 fw-500">Track and manage the needs your organization has shared with our community.</p>
        </div>
        <a href="{{ route('ngo.requests.create') }}" class="btn btn-soul px-4 shadow-sm">
            <i class="fas fa-plus me-2"></i> POST A NEED
        </a>
    </div>

    <!-- Table Container -->
    <div class="soul-card border-0 shadow-sm overflow-hidden mb-5">
        <div class="p-4 p-md-5">
            <div class="table-responsive">
                <table class="table soul-table align-middle">
                    <thead>
                        <tr class="text-soul-muted small fw-700 text-uppercase letter-spacing-1">
                            <th class="ps-0">Reference</th>
                            <th>Resource Need</th>
                            <th>Volume</th>
                            <th>Intensity</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end pe-0">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $request)
                        <tr>
                            <td class="ps-0 fw-bold text-soul-deep">#REQ-{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: var(--soul-beige); color: var(--soul-coral);">
                                        <i class="fas {{ $request->category == 'food' ? 'fa-bowl-food' : 
                                            ($request->category == 'clothes' ? 'fa-shirt' : 
                                            ($request->category == 'medicine' ? 'fa-prescription-bottle-medical' : 
                                            ($request->category == 'books' ? 'fa-book-open' : 'fa-hand-holding-heart'))) }}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-soul-deep">{{ $request->title }}</div>
                                        <div class="text-soul-muted small text-capitalize">{{ $request->city }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="fw-600 text-soul-deep">{{ $request->quantity_needed }}</span> <span class="text-soul-muted small">units</span></td>
                            <td>
                                @php
                                    $pColor = '#0D9488';
                                    $pBg = 'rgba(13, 148, 136, 0.1)';
                                    if($request->priority == 'high') { $pColor = '#E11D48'; $pBg = 'rgba(225, 29, 72, 0.1)'; }
                                    if($request->priority == 'medium') { $pColor = '#D97706'; $pBg = 'rgba(217, 119, 6, 0.1)'; }
                                @endphp
                                <span class="badge px-3 py-2 rounded-pill" style="background: {{ $pBg }}; color: {{ $pColor }}; font-size: 0.7rem; font-weight: 700;">
                                    {{ strtoupper($request->priority) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $sColor = '#B45309';
                                    $sBg = '#FEF3C7';
                                    if($request->status == 'fulfilled') { $sColor = '#047857'; $sBg = '#D1FAE5'; }
                                @endphp
                                <span class="badge px-3 py-2 rounded-pill" style="background: {{ $sBg }}; color: {{ $sColor }}; font-size: 0.7rem; font-weight: 700;">
                                    {{ strtoupper($request->status) }}
                                </span>
                            </td>
                            <td><span class="text-soul-muted small">{{ $request->created_at->format('M d, Y') }}</span></td>
                            <td class="text-end pe-0">
                                @if($request->status == 'pending')
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="#" class="btn-soul-icon" title="Edit Need"><i class="fas fa-edit"></i></a>
                                    <form action="#" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-soul-icon text-danger" title="Cancel" onclick="return confirm('Withdraw this request?')">
                                            <i class="fas fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                                @else
                                <span class="text-soul-muted small fw-bold"><i class="fas fa-check-circle me-1"></i> Fulfilled</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="mb-4">
                                    <i class="fas fa-scroll fa-4x text-soul-beige"></i>
                                </div>
                                <h5 class="fw-bold text-soul-deep">Peaceful & Quiet</h5>
                                <p class="text-soul-muted px-md-5 mx-auto" style="max-width: 400px;">Your organization hasn't posted any urgent needs yet. If there's something the community can help with, don't hesitate to share.</p>
                                <a href="{{ route('ngo.requests.create') }}" class="btn btn-soul-outline mt-3">Post a New Need</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
