@extends('layouts.admin')

@section('page_title', 'Notifications')

@section('content')
<div class="mb-5 soul-reveal">
    <div class="d-flex align-items-center gap-3 mb-2">
        <div class="bg-soul-coral p-2 rounded-3 text-white">
            <i class="fas fa-bell fs-4"></i>
        </div>
        <div>
            <h3 class="fw-800 mb-0 ls-tight">System Whispers</h3>
            <p class="text-soul-muted small fw-500 mb-0">Updates and alerts from across the platform.</p>
        </div>
    </div>
</div>

<div class="soul-card overflow-hidden border-0">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-soul-beige bg-opacity-30">
        <h6 class="fw-800 mb-0">Recent Alerts</h6>
        <button class="btn btn-sm btn-link text-soul-coral text-decoration-none fw-700">Mark All Read</button>
    </div>
    <div class="list-group list-group-flush">
        <!-- Mock Notifications -->
        <div class="list-group-item p-4 border-bottom bg-soul-white hover-bg-soul-peach transition-all">
            <div class="d-flex gap-3">
                <div class="bg-soul-peach p-3 rounded-circle text-soul-coral d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <h6 class="fw-800 text-soul-deep mb-0">New NGO Registration</h6>
                        <small class="text-soul-muted fw-600">2 mins ago</small>
                    </div>
                    <p class="text-soul-muted small mb-0">"Green Earth Foundation" has submitted their registration documents for verification.</p>
                </div>
            </div>
        </div>
        
        <div class="list-group-item p-4 border-bottom bg-soul-white hover-bg-soul-peach transition-all">
            <div class="d-flex gap-3">
                <div class="bg-soul-lavender p-3 rounded-circle text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <h6 class="fw-800 text-soul-deep mb-0">New Donation Received</h6>
                        <small class="text-soul-muted fw-600">1 hour ago</small>
                    </div>
                    <p class="text-soul-muted small mb-0">Rahul Sharma donated 50kg of Rice. Requires volunteer pickup from Sector 45.</p>
                </div>
            </div>
        </div>

        <div class="list-group-item p-4 border-bottom bg-soul-white hover-bg-soul-peach transition-all">
            <div class="d-flex gap-3">
                <div class="bg-soul-gold-soft p-3 rounded-circle text-soul-gold d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-triangle-exclamation"></i>
                </div>
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <h6 class="fw-800 text-soul-deep mb-0">System Alert</h6>
                        <small class="text-soul-muted fw-600">Yesterday</small>
                    </div>
                    <p class="text-soul-muted small mb-0">Weekly backup completed successfully. Database integrity verified.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="p-4 text-center">
        <button class="btn btn-link text-soul-muted text-decoration-none fw-700">Load Older Notifications</button>
    </div>
</div>

<style>
.fw-800 { font-weight: 800; }
.hover-bg-soul-peach:hover { background-color: var(--soul-peach); cursor: pointer; }
.transition-all { transition: all 0.3s ease; }
</style>
@endsection
