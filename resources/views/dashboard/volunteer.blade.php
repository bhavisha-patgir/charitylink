@extends('layouts.volunteer')

@section('content')
<div class="soul-reveal active">
    <!-- Welcome Header -->
    <div class="mb-5">
        <div class="d-flex align-items-center gap-3 mb-2">
            <div class="bg-soul-lavender p-2 rounded-3 text-primary">
                <i class="fas fa-hand-holding-heart fs-4"></i>
            </div>
            <div>
                <h2 class="fw-800 mb-0 ls-tight">Peace be with you, <span class="text-soul-coral">{{ explode(' ', Auth::user()->name)[0] }}</span></h2>
                <p class="text-soul-muted mb-0 fw-500">Your guardian presence makes a world of difference for our community.</p>
            </div>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="soul-card p-4 h-100 border-0 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-soul-lavender p-3 rounded-4 text-primary">
                        <i class="fas fa-satellite-dish fs-4"></i>
                    </div>
                    <span class="badge bg-soul-lavender text-primary rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Active Status</span>
                </div>
                <div class="text-soul-muted small fw-800 text-uppercase ls-1 mb-1">Current Assignments</div>
                <div class="fw-800 text-soul-deep h1 mb-0">{{ $stats['active_tasks'] ?? 0 }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="soul-card p-4 h-100 border-0 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-soul-beige p-3 rounded-4 text-soul-deep">
                        <i class="fas fa-medal fs-4" style="color: #D4A017;"></i>
                    </div>
                    <span class="badge bg-soul-beige text-soul-deep rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Lifetime Impact</span>
                </div>
                <div class="text-soul-muted small fw-800 text-uppercase ls-1 mb-1">Completed Missions</div>
                <div class="fw-800 text-soul-deep h1 mb-0">{{ $stats['completed_tasks'] ?? 0 }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="soul-card p-4 h-100 border-0 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-soul-gold-soft p-3 rounded-4 text-soul-gold">
                        <i class="fas fa-coins fs-4"></i>
                    </div>
                    <a href="{{ route('volunteer.wallet') }}" class="btn btn-soul py-1 px-3 shadow-none border-1" style="font-size: 0.7rem; font-weight: 800;">REDEEM ENERGY</a>
                </div>
                <div class="text-soul-muted small fw-800 text-uppercase ls-1 mb-1">Available Credits</div>
                <div class="fw-800 text-soul-deep h1 mb-0">{{ Auth::user()->volunteer?->credits ?? 0 }}</div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="soul-card overflow-hidden h-100 border-0 mb-4 shadow-sm">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-soul-beige bg-opacity-30">
                    <h6 class="fw-800 mb-0">Urgent Missions</h6>
                    <a href="{{ route('volunteer.tasks') }}" class="btn btn-soul-outline py-2 px-3 fw-800 shadow-none border-1" style="font-size: 0.75rem;">VIEW ALL MISSIONS</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-soul-beige bg-opacity-10">
                            <tr>
                                <th class="ps-4 text-soul-muted small fw-700 text-uppercase ls-1">Mission ID</th>
                                <th class="text-soul-muted small fw-700 text-uppercase ls-1">Resource Essence</th>
                                <th class="text-soul-muted small fw-700 text-uppercase ls-1">Sanctuary Location</th>
                                <th class="text-soul-muted small fw-700 text-uppercase ls-1">Current State</th>
                                <th class="text-end pe-4 text-soul-muted small fw-700 text-uppercase ls-1">Action</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($recentTasks ?? [] as $task)
                            <tr class="hover-bg-soul-peach transition-all">
                                <td class="ps-4">
                                    <span class="badge bg-soul-beige text-soul-deep rounded-pill px-3 py-1 fw-700" style="font-size: 0.7rem;">#{{ $task->id }}</span>
                                </td>
                                <td>
                                    <div class="fw-800 text-soul-deep small">{{ $task->donation?->resource_type ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <span class="text-soul-muted small fw-600 ls-tight"><i class="fas fa-map-pin me-1 text-soul-coral opacity-50"></i> {{ Str::limit($task->donation?->pickup_address ?? 'Unknown Location', 20) }}</span>
                                </td>
                                <td>
                                    @php
                                        $s_class = ($task->task_status == 'completed') ? 'bg-success bg-opacity-10 text-success' : 'bg-soul-gold-soft text-soul-gold';
                                    @endphp
                                    <span class="badge rounded-pill px-3 py-2 fw-800 text-uppercase {{ $s_class }}" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                        {{ str_replace('_', ' ', $task->task_status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('volunteer.tasks') }}" class="btn btn-soul-outline p-0 rounded-circle shadow-sm d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-width: 1.5px;">
                                        <i class="fas fa-chevron-right small"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="opacity-20 mb-3"><i class="fas fa-satellite-dish fs-1"></i></div>
                                    <p class="text-soul-muted fw-600 mb-4 ls-tight">No active missions found in your sector.</p>
                                    <a href="{{ route('volunteer.tasks') }}" class="btn btn-soul px-4 py-2 shadow-sm">SCAN FOR MISSIONS</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Sidebar / Notifications -->
        <div class="col-lg-4">
            <div class="soul-card overflow-hidden h-100 border-0 shadow-sm">
                <div class="p-4 border-bottom bg-soul-beige bg-opacity-30">
                    <h6 class="fw-800 mb-0">System Echoes</h6>
                </div>
                <div class="p-0">
                    <div class="list-group list-group-flush border-0">
                        @forelse($notifications ?? [] as $notification)
                        <div class="list-group-item border-bottom border-light p-4 hover-bg-soul-peach transition-all bg-transparent">
                            <div class="d-flex gap-3">
                                <div class="bg-soul-lavender p-2 rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="fas fa-bell text-primary" style="font-size: 0.7rem;"></i>
                                </div>
                                <div>
                                    <p class="mb-1 text-soul-deep small fw-700 ls-tight">{{ $notification->message }}</p>
                                    <small class="text-soul-muted fw-600" style="font-size: 0.7rem;">{{ $notification->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5 px-4">
                            <div class="opacity-10 mb-2"><i class="fas fa-bell-slash fs-2"></i></div>
                            <p class="text-soul-muted small fw-600 mb-0">All is quiet. No new echoes.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
                <div class="p-4 bg-soul-beige bg-opacity-10 text-center border-top">
                    <a href="{{ route('volunteer.notifications') }}" class="text-decoration-none small fw-800 text-primary ls-1">VIEW ALL ECHOES</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.fw-800 { font-weight: 800; }
.ls-1 { letter-spacing: 1px; }
.ls-tight { letter-spacing: -0.5px; }
.hover-bg-soul-peach:hover { background-color: var(--soul-peach); }
.transition-all { transition: all 0.3s ease; }
.bg-soul-gold-soft { background-color: #FFF9E6; }
.text-soul-gold { color: #D4A017; }
.btn-soul-outline { border: 1.5px solid var(--soul-coral); color: var(--soul-coral); border-radius: 20px; transition: all 0.3s; }
.btn-soul-outline:hover { background: var(--soul-coral); color: white; transform: translateY(-1px); }
</style>
@endsection
