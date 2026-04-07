@extends('layouts.volunteer')

@section('content')
<div class="soul-reveal active">
    <!-- Header Section -->
    <div class="mb-5">
        <h2 class="fw-bold mb-1 text-soul-deep">Kindness <span class="text-soul-coral">Legacy</span></h2>
        <p class="text-soul-muted mb-0">A curated log of the paths you've walked and the lives you've touched.</p>
    </div>

    <!-- History Container -->
    <div class="soul-card border-0 shadow-sm overflow-hidden mb-5">
        <div class="p-4 p-md-5">
            <div class="table-responsive">
                <table class="table soul-table align-middle">
                    <thead>
                        <tr class="text-soul-muted small fw-700 text-uppercase letter-spacing-1">
                            <th class="ps-0">Moment</th>
                            <th>Mission</th>
                            <th>Impact Point</th>
                            <th>Recognition</th>
                            <th class="text-end pe-0">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                        <tr>
                            <td class="ps-0">
                                <div class="fw-bold text-soul-deep">{{ $task->completed_date ? $task->completed_date->format('d M, Y') : 'N/A' }}</div>
                                <div class="small text-soul-muted">{{ $task->completed_date ? $task->completed_date->format('h:i A') : '' }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-soul-deep text-capitalize">{{ $task->donation->resource_type ?? 'Goods' }}</div>
                                <div class="small text-soul-muted italic">{{ Str::limit($task->donation->description ?? '', 30) }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background: var(--soul-beige); color: var(--soul-coral);">
                                        <i class="fas fa-location-dot small"></i>
                                    </div>
                                    <span class="small text-soul-deep fw-medium">{{ $task->donation->city ?? 'Local' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge px-3 py-2 rounded-pill" style="background: rgba(4, 120, 87, 0.1); color: #047857; font-size: 0.65rem; font-weight: 700;">
                                    +50 SOUL POINTS
                                </span>
                            </td>
                            <td class="text-end pe-0">
                                <span class="badge px-3 py-2 rounded-pill" style="background: #ECFDF5; color: #059669; font-size: 0.65rem; font-weight: 700;">
                                    <i class="fas fa-heart me-1"></i> FULFILLED
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="mb-4 opacity-25">
                                    <i class="fas fa-scroll fa-5x text-soul-beige"></i>
                                </div>
                                <h5 class="fw-bold text-soul-deep">A New Page Awaits</h5>
                                <p class="text-soul-muted mx-auto" style="max-width: 400px;">Your history is currently a blank canvas. Complete your first mission to begin your legacy of kindness.</p>
                                <a href="{{ route('volunteer.tasks') }}" class="btn btn-soul-primary btn-sm mt-3">Discover Missions</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-center">
        <p class="text-soul-muted small">Seeking a formal recognition of your service? <a href="#" class="text-soul-coral fw-700 text-decoration-none">Inquire with Community Support</a></p>
    </div>
</div>

<style>
    .soul-table { border-collapse: separate; border-spacing: 0 10px; }
    .soul-table thead th { border: none; }
    .soul-table tbody td { border: none; padding-top: 15px; padding-bottom: 15px; }
</style>
@endsection
