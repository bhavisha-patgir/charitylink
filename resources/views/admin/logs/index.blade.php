@extends('layouts.admin')

@section('page_title', 'Activity Audit')

@section('content')
<div class="mb-5 soul-reveal">
    <div class="d-flex align-items-center gap-3 mb-2">
        <div class="bg-soul-coral p-2 rounded-3 text-white">
            <i class="fas fa-heart-pulse fs-4"></i>
        </div>
        <div>
            <h3 class="fw-800 mb-0 ls-tight">System Pulse</h3>
            <p class="text-soul-muted small fw-500 mb-0">Observing the continuous heartbeat of kindness and institutional actions.</p>
        </div>
    </div>
</div>

<div class="soul-card overflow-hidden border-0">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-soul-beige bg-opacity-30">
        <h6 class="fw-800 mb-0">Event Registry</h6>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-soul-outline py-2 px-3 fw-800 shadow-none border-1" style="font-size: 0.75rem;"><i class="fas fa-cloud-arrow-down me-2 opacity-50"></i>ARCHIVE EXPORT</button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-soul-beige bg-opacity-10">
                <tr>
                    <th class="ps-4 text-soul-muted small fw-700 text-uppercase ls-1">Temporal Key</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Active Essence (Actor)</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Activity Realm</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Registry Detail</th>
                    <th class="text-end pe-4 text-soul-muted small fw-700 text-uppercase ls-1">integrity</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($logs as $log)
                <tr class="hover-bg-soul-peach transition-all">
                    <td class="ps-4">
                        <div class="fw-800 text-soul-deep small lh-1 mb-1">{{ $log->created_at->format('M d, Y') }}</div>
                        <div class="text-soul-muted fw-500" style="font-size: 0.7rem;">{{ $log->created_at->format('H:i:s') }} UTC</div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-soul-lavender p-1 rounded-circle text-center d-flex align-items-center justify-content-center" style="width: 25px; height: 25px;">
                                <i class="fas fa-user small text-primary" style="font-size: 0.6rem;"></i>
                            </div>
                            <span class="fw-800 text-soul-deep small ls-tight">{{ $log->user->name ?? 'Primal System' }}</span>
                        </div>
                        <small class="text-soul-muted fw-600 d-block ps-4" style="font-size: 0.65rem; margin-top: -2px;">{{ $log->user->role ?? 'Base Entity' }}</small>
                    </td>
                    <td>
                        <span class="badge bg-soul-peach text-soul-coral rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 0.6rem; letter-spacing: 0.5px;">
                            System Event
                        </span>
                    </td>
                    <td>
                        <div class="text-soul-muted small fw-600 ls-tight">{{ Str::limit($log->activity, 70) }}</div>
                    </td>
                    <td class="text-end pe-4">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 20px; height: 20px;">
                            <i class="fas fa-check small" style="font-size: 0.5rem;"></i>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="opacity-30 mb-3"><i class="fas fa-timeline fs-1"></i></div>
                        <p class="text-soul-muted fw-600">The pulse is still. No entries found in the current registry.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-top bg-soul-beige bg-opacity-20">
        {{ $logs->links() }}
    </div>
</div>

<style>
.fw-800 { font-weight: 800; }
.ls-1 { letter-spacing: 1px; }
.hover-bg-soul-peach:hover { background-color: var(--soul-peach); }
.transition-all { transition: all 0.3s ease; }
.btn-soul-outline { border: 1.5px solid var(--soul-coral); color: var(--soul-coral); border-radius: 20px; transition: all 0.3s; }
.btn-soul-outline:hover { background: var(--soul-coral); color: white; transform: translateY(-1px); }
</style>
@endsection
