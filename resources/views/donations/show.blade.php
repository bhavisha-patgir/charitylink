@extends('layouts.donor')

@section('content')
<div class="mb-5 d-flex align-items-center soul-reveal active">
    <a href="{{ route('donor.donations.index') }}" class="btn-soul-icon rounded-circle me-3 p-0 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-800 mb-0 ls-tight">Tracking your <span class="text-soul-gold">Kindness</span></h2>
        <p class="text-soul-muted mb-0 fw-500">Reference ID: #{{ str_pad($donation->id, 5, '0', STR_PAD_LEFT) }}</p>
    </div>
</div>

<div class="row g-4">
    <!-- Main Card -->
    <div class="col-lg-8">
        <div class="soul-card mb-4 border-0 shadow-sm soul-reveal" style="transition-delay: 0.1s;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-800 mb-0 ls-tight text-soul-deep">Donation Details</h5>
                @if($donation->donation_status == 'pending')
                    <div class="dropdown">
                        <button class="btn-soul-icon btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v small"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end soul-glass border-0 shadow-sm mt-2">
                            <li><a class="dropdown-item fw-800 py-2 small ls-1 text-uppercase" href="{{ route('donor.donations.edit', $donation) }}"><i class="fas fa-edit me-2 text-soul-gold"></i>Edit Listing</a></li>
                            <li><hr class="dropdown-divider opacity-10"></li>
                            <li>
                                <form action="{{ route('donor.donations.destroy', $donation) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger fw-800 py-2 small ls-1 text-uppercase" onclick="return confirm('Remove this listing?')"><i class="fas fa-trash me-2"></i>Delete</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endif
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="text-soul-muted small fw-800 text-uppercase d-block mb-1 ls-1" style="font-size: 0.62rem;">Resource Type</label>
                        <p class="fw-800 text-soul-deep text-capitalize fs-5 mb-0">
                            <i class="fas fa-box-heart text-soul-coral me-2"></i>{{ $donation->resource_type }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-soul-muted small fw-800 text-uppercase d-block mb-1 ls-1" style="font-size: 0.62rem;">Quantity</label>
                        <p class="fw-800 text-soul-deep fs-5 mb-0">{{ $donation->quantity }} units shared</p>
                    </div>
                    <div class="col-md-12">
                        <label class="text-soul-muted small fw-800 text-uppercase d-block mb-1 ls-1" style="font-size: 0.62rem;">Pickup Log</label>
                        <div class="soul-glass bg-opacity-50 p-4 rounded-4 mt-1 border-0">
                            <div class="d-flex mb-3 align-items-start">
                                <i class="fas fa-map-marker-alt text-soul-coral me-3 mt-1"></i>
                                <div>
                                    <span class="fw-800 text-soul-deep ls-tight">{{ $donation->pickup_address }}</span><br>
                                    <span class="small text-soul-muted fw-500">{{ $donation->city }}</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <i class="fas fa-calendar-alt text-soul-gold me-3 mt-1"></i>
                                <div>
                                    <span class="fw-800 text-soul-deep ls-tight">{{ $donation->preferred_pickup_date ? \Carbon\Carbon::parse($donation->preferred_pickup_date)->format('M d, Y') : 'Whenever you are ready' }}</span><br>
                                    <span class="small text-soul-muted fw-500">Preferred Pickup</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="text-soul-muted small fw-800 text-uppercase d-block mb-1 ls-1" style="font-size: 0.62rem;">Your Story</label>
                        <p class="text-soul-muted italic mb-0 fw-500">"{{ $donation->description ?? 'A simple act of kindness.' }}"</p>
                    </div>
                </div>
            </div>
        </div>

        @if($donation->task && $donation->task->volunteer)
        <div class="soul-card border-0 shadow-sm soul-reveal" style="transition-delay: 0.2s;">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-800 mb-0 ls-tight text-soul-deep">Your Soul-Volunteer</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($donation->task->volunteer->user->name) }}&background=F3EDFF&color=4A3E3E" 
                         class="rounded-circle shadow-sm" width="60" style="border: 3px solid var(--soul-white);">
                    <div>
                        <h6 class="fw-800 mb-1 fs-5 text-soul-deep">{{ $donation->task->volunteer->user->name }}</h6>
                        <p class="text-soul-muted mb-0 fw-500"><i class="fas fa-phone me-2 text-soul-coral"></i> {{ $donation->task->volunteer->user->phone ?? 'Contact center for info' }}</p>
                        <span class="pill-tag py-1 px-3 mt-2 d-inline-block small" style="background: var(--soul-lavender); margin: 0;">Verified Partner</span>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Tracking Timeline - Soulful Transformation -->
    <div class="col-lg-4">
        <div class="soul-card p-4 h-100 border-0 shadow-sm soul-reveal" style="transition-delay: 0.3s;">
            <h5 class="fw-800 mb-4 ls-tight text-soul-deep">Journey of Giving</h5>
            <div class="soul-tracking-timeline">
                <!-- Step 1: Pending -->
                <div class="soul-timeline-item {{ in_array($donation->donation_status, ['pending', 'approved', 'assigned', 'completed']) ? 'active' : '' }}">
                    <div class="soul-timeline-marker shadow-sm">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    <div class="soul-timeline-content">
                        <h6 class="fw-800 mb-0 ls-tight">Heartbeat Started</h6>
                        <small class="text-soul-muted fw-500">Donation shared with community</small>
                    </div>
                </div>

                <!-- Step 2: Approved -->
                <div class="soul-timeline-item {{ in_array($donation->donation_status, ['approved', 'assigned', 'completed']) ? 'active' : '' }}">
                    <div class="soul-timeline-marker shadow-sm">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <div class="soul-timeline-content">
                        <h6 class="fw-800 mb-0 ls-tight">Kindness Accepted</h6>
                        <small class="text-soul-muted fw-500">An NGO has requested your items</small>
                    </div>
                </div>

                <!-- Step 3: Picked Up -->
                <div class="soul-timeline-item {{ in_array($donation->donation_status, ['assigned', 'completed']) ? 'active' : '' }}">
                    <div class="soul-timeline-marker shadow-sm">
                        <i class="fas fa-route"></i>
                    </div>
                    <div class="soul-timeline-content">
                        <h6 class="fw-800 mb-0 ls-tight">In Transit</h6>
                        <small class="text-soul-muted fw-500">A volunteer is bringing your gift</small>
                    </div>
                </div>

                <!-- Step 4: Delivered -->
                <div class="soul-timeline-item {{ $donation->donation_status == 'completed' ? 'active' : '' }}">
                    <div class="soul-timeline-marker shadow-sm">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <div class="soul-timeline-content">
                        <h6 class="fw-800 mb-0 ls-tight">Joy Delivered</h6>
                        <small class="text-soul-muted fw-500">Your impact is now touching lives</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.soul-tracking-timeline {
    display: flex;
    flex-direction: column;
    gap: 2rem;
    position: relative;
    padding-left: 10px;
}

.soul-tracking-timeline::before {
    content: '';
    position: absolute;
    left: 27px;
    top: 5px;
    bottom: 5px;
    width: 2px;
    background: var(--soul-beige);
    z-index: 1;
}

.soul-timeline-item {
    display: flex;
    align-items: flex-start;
    gap: 1.5rem;
    position: relative;
    z-index: 2;
}

.soul-timeline-marker {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--soul-white);
    border: 2px solid var(--soul-beige);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    color: var(--soul-text-muted);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    flex-shrink: 0;
}

.soul-timeline-item.active .soul-timeline-marker {
    background: var(--soul-coral);
    border-color: var(--soul-coral);
    color: white;
    box-shadow: var(--soul-shadow-warm);
    transform: scale(1.1);
}

.soul-timeline-item.active h6 {
    color: var(--soul-coral);
}

.soul-timeline-content {
    padding-top: 5px;
}
</style>
@endsection
