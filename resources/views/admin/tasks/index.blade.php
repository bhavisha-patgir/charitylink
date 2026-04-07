@extends('layouts.admin')

@section('content')
<div class="mb-5 soul-reveal">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-soul-gold-soft p-2 rounded-3 text-soul-gold">
                <i class="fas fa-list-check fs-4"></i>
            </div>
            <div>
                <h3 class="fw-800 mb-0 ls-tight">Mission Control</h3>
                <p class="text-soul-muted small fw-500 mb-0">Orchestrating the movement of kindness by assigning our brave volunteers.</p>
            </div>
        </div>
        <div>
             <button class="btn btn-soul py-2 px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#assignModal">
                <i class="fas fa-plus-circle me-2"></i>New Assignment
            </button>
        </div>
    </div>
</div>

<!-- Assignments Table -->
<div class="soul-card overflow-hidden border-0 mb-5">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-soul-beige bg-opacity-30">
        <h6 class="fw-800 mb-0">Active Guardianship Log</h6>
        <div class="text-soul-muted small fw-600">
            Total Missions: <span class="text-soul-deep fw-800">{{ $tasks->count() }}</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-soul-beige bg-opacity-10">
                <tr>
                    <th class="ps-4 text-soul-muted small fw-700 text-uppercase ls-1">Mission ID</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Hero Volunteer</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Resource Essence</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Current State</th>
                    <th class="text-end pe-4 text-soul-muted small fw-700 text-uppercase ls-1">Command Date</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($tasks as $task)
                <tr class="hover-bg-soul-peach transition-all">
                    <td class="ps-4">
                        <span class="badge bg-soul-beige text-soul-deep rounded-pill px-3 py-1 fw-700" style="font-size: 0.7rem;">#{{ $task->id }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($task->volunteer->user->name) }}&background=F3EDFF&color=6C8AE4" class="rounded-circle shadow-sm border p-1 bg-white" width="35">
                            <span class="fw-800 text-soul-deep small">{{ $task->volunteer->user->name }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                             <span class="badge bg-soul-peach text-soul-coral rounded-pill px-3 py-2 fw-700 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                {{ $task->donation->resource_type }}
                             </span>
                             <span class="small fw-800 text-soul-muted">({{ $task->donation->quantity }})</span>
                        </div>
                    </td>
                    <td>
                        @php
                            $s_style = 'background: #E8F0FE; color: #1A73E8;'; // assigned -> lavender/blue
                            if($task->task_status == 'in_progress') $s_style = 'background: #FFF9E6; color: #D4A017;'; // gold
                            if($task->task_status == 'completed') $s_style = 'background: #E8F5E9; color: #2E7D32;'; // success
                        @endphp
                        <span class="badge rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px; {{ $s_style }}">
                            {{ str_replace('_', ' ', $task->task_status) }}
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <small class="text-soul-muted fw-600">{{ $task->assigned_date->format('M d, Y') }}</small>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="opacity-30 mb-3"><i class="fas fa-clipboard-list fs-1"></i></div>
                        <p class="text-soul-muted fw-600">No missions have been assigned yet.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-top bg-soul-beige bg-opacity-20">
        {{ $tasks->links() }}
    </div>
</div>

<!-- Assign Modal -->
<div class="modal fade" id="assignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="modal-header border-0 p-4 bg-soul-beige bg-opacity-50">
                <h5 class="modal-title fw-800 text-soul-deep">Command New Mission</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.tasks.assign') }}" method="POST">
                @csrf
                <div class="modal-body p-4 p-lg-5">
                    <div class="mb-4">
                        <label class="form-label small fw-800 text-soul-muted text-uppercase ls-1">Select Vessel (Donation)</label>
                        <select name="donation_id" class="form-select bg-soul-white border-0 py-3 px-4 rounded-4 shadow-none" required>
                            <option value="">Select an available vessel...</option>
                            @foreach($donations as $d)
                                <option value="{{ $d->id }}">#{{ $d->id }} - {{ $d->resource_type }} ({{ $d->quantity }}) at {{ $d->city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-800 text-soul-muted text-uppercase ls-1">Select Guardian (Volunteer)</label>
                        <select name="volunteer_id" class="form-select bg-soul-white border-0 py-3 px-4 rounded-4 shadow-none" required>
                            <option value="">Select a ready guardian...</option>
                            @foreach($volunteers as $v)
                                <option value="{{ $v->id }} text-soul-deep">{{ $v->user->name }} ({{ $v->area_of_service ?? 'Omnipresent' }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-link text-soul-muted text-decoration-none fw-700 px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-soul py-2 px-5 shadow-sm">Assign Mission</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.fw-800 { font-weight: 800; }
.ls-1 { letter-spacing: 1px; }
.hover-bg-soul-peach:hover { background-color: var(--soul-peach); }
.transition-all { transition: all 0.3s ease; }
.text-soul-gold { color: #D4A017; }
.bg-soul-gold-soft { background-color: #FFF9E6; }
.btn-soul-outline { border: 2px solid var(--soul-coral); color: var(--soul-coral); border-radius: 20px; transition: all 0.3s; }
.btn-soul-outline:hover { background: var(--soul-coral); color: white; transform: translateY(-2px); }
</style>
@endsection
