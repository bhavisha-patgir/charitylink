@extends('layouts.ngo')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Delivery Tracking</h3>
    <p class="text-muted small">Monitor real-time progress of your incoming resources.</p>
</div>

<div class="row g-4">
    @php
        $deliveries = \App\Models\Task::whereHas('donation.ngoRequest', function($q) {
            $q->where('ngo_id', Auth::id());
        })
        ->with(['donation', 'volunteer.user'])
        ->latest()
        ->get();
    @endphp

    @forelse($deliveries as $task)
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Order #DEL-{{ str_pad($task->id, 4, '0', STR_PAD_LEFT) }}</h5>
                    <span class="badge badge-soft-primary rounded-pill text-capitalize">{{ $task->donation->resource_type }}</span>
                </div>
                <div class="text-end">
                    <div class="small fw-bold text-muted">Estimated Delivery</div>
                    <div class="fw-bold text-primary">{{ \Carbon\Carbon::parse($task->created_at)->addDays(2)->format('M d, H:i') }}</div>
                </div>
            </div>

            <div class="timeline-stepper">
                <div class="stepper-item {{ in_array($task->task_status, ['assigned', 'picked_up', 'completed']) ? 'completed' : '' }}">
                    <div class="stepper-icon"><i class="fas fa-check"></i></div>
                    <div class="ms-2">
                        <div class="fw-bold small">Donation Approved</div>
                        <div class="text-muted extra-small">Request verified by admin</div>
                    </div>
                </div>
                <div class="stepper-item {{ in_array($task->task_status, ['assigned', 'picked_up', 'completed']) ? 'completed' : ($task->task_status == 'pending' ? 'active' : '') }}">
                    <div class="stepper-icon"><i class="fas fa-user"></i></div>
                    <div class="ms-2">
                        <div class="fw-bold small">Volunteer Assigned</div>
                        <div class="text-muted extra-small">{{ $task->volunteer->user->name ?? 'Finding volunteer...' }}</div>
                    </div>
                </div>
                <div class="stepper-item {{ in_array($task->task_status, ['picked_up', 'completed']) ? 'completed' : ($task->task_status == 'assigned' ? 'active' : '') }}">
                    <div class="stepper-icon"><i class="fas fa-box"></i></div>
                    <div class="ms-2">
                        <div class="fw-bold small">Out for Delivery</div>
                        <div class="text-muted extra-small">Resource picked up from donor</div>
                    </div>
                </div>
                <div class="stepper-item {{ $task->task_status == 'completed' ? 'completed' : ($task->task_status == 'picked_up' ? 'active' : '') }}">
                    <div class="stepper-icon"><i class="fas fa-home"></i></div>
                    <div class="ms-2">
                        <div class="fw-bold small">Delivered</div>
                        <div class="text-muted extra-small">Reached NGO premises</div>
                    </div>
                </div>
            </div>

            @if($task->volunteer)
            <div class="mt-3 p-3 bg-light rounded-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($task->volunteer->user->name) }}&background=2d5a27&color=fff" class="rounded-circle me-2" width="30">
                    <div>
                        <div class="fw-bold extra-small">{{ $task->volunteer->user->name }}</div>
                        <div class="text-muted extra-small">Volunteer assigned</div>
                    </div>
                </div>
                <a href="tel:{{ $task->volunteer->user->phone }}" class="btn btn-sm btn-white border rounded-pill px-3 shadow-sm">
                    <i class="fas fa-phone-alt text-primary me-1"></i> Call
                </a>
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <div class="mb-3">
            <i class="fas fa-truck-loading text-muted opacity-25" style="font-size: 4rem;"></i>
        </div>
        <h5 class="fw-bold text-muted">No active deliveries</h5>
        <p class="text-muted small">Your approved donations will appear here once a volunteer is assigned.</p>
    </div>
    @endforelse
</div>

<style>
.extra-small { font-size: 0.75rem; }
.ls-1 { letter-spacing: 0.5px; }
</style>
@endsection
