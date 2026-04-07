@extends('layouts.donor')

@section('content')
    <!-- Header Section -->
    <div class="mb-5 d-flex align-items-center gap-3">
        <div class="bg-soul-coral p-2 rounded-3 text-white">
            <i class="fas fa-bell fs-4"></i>
        </div>
        <div>
            <h2 class="fw-800 mb-1 text-soul-deep ls-tight">Ripples of <span class="text-soul-coral">Gratitude</span></h2>
            <p class="text-soul-muted mb-0 fw-500">Follow the path of your generosity as it transforms into real-world change.</p>
        </div>
    </div>

    <!-- Notifications Container -->
    <div class="soul-card border-0 shadow-sm overflow-hidden mb-5">
        <div class="p-0">
            <div class="list-group list-group-flush">
                @forelse($notifications as $notification)
                <div class="list-group-item p-4 p-md-5 border-0 border-bottom soul-notification-item {{ $notification->is_read ? 'opacity-75' : 'active-soul' }}">
                    <div class="d-flex gap-4">
                        <div class="flex-shrink-0">
                            @php
                                $nColor = 'var(--soul-deep)';
                                $nBg = 'var(--soul-beige)';
                                $nIcon = 'fa-bell';
                                if($notification->type == 'success') { $nColor = '#059669'; $nBg = '#ECFDF5'; $nIcon = 'fa-hand-holding-heart'; }
                                if($notification->type == 'warning') { $nColor = '#D97706'; $nBg = '#FFFBEB'; $nIcon = 'fa-circle-exclamation'; }
                                if($notification->type == 'error') { $nColor = '#DC2626'; $nBg = '#FEF2F2'; $nIcon = 'fa-circle-xmark'; }
                            @endphp
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 54px; height: 54px; background: {{ $nBg }}; color: {{ $nColor }};">
                                <i class="fas {{ $nIcon }} fs-5"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="fw-bold mb-0 text-soul-deep lh-base">
                                    {{ $notification->message }}
                                </h6>
                                <span class="text-soul-muted small fw-500">{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-soul-muted small mb-0">
                                {{ $notification->type == 'success' ? 'Your seed of kindness has found its fertile ground. Thank you for caring.' : 'We are keeping you updated on the resonance of your contribution.' }}
                            </p>
                        </div>
                        @if(!$notification->is_read)
                        <div class="flex-shrink-0">
                            <div class="pulse-soul rounded-circle" style="width: 10px; height: 10px; background: var(--soul-coral);"></div>
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="p-5 text-center">
                    <div class="mb-4 opacity-25">
                        <i class="fas fa-bell-slash fa-5x text-soul-beige"></i>
                    </div>
                    <h5 class="fw-bold text-soul-deep">Peaceful Stillness</h5>
                    <p class="text-soul-muted mx-auto" style="max-width: 400px;">Your notifications are currently at rest. We'll alert you the moment your generosity makes a move.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

<style>
    .soul-notification-item { transition: background 0.3s ease; }
    .soul-notification-item.active-soul { background: rgba(235, 126, 92, 0.02); }
    .soul-notification-item:hover { background: var(--soul-peach); }
</style>
@endsection
