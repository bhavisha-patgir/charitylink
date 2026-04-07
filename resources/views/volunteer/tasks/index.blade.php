@extends('layouts.volunteer')

@section('content')
<div class="soul-reveal active">
    <!-- Header Section -->
    <div class="mb-5 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
        <div>
            <h2 class="fw-bold mb-1 text-soul-deep">{{ $type === 'available' ? 'Missions of' : 'Your' }} <span class="text-soul-coral">{{ $type === 'available' ? 'Opportunity' : 'Journey' }}</span></h2>
            <p class="text-soul-muted mb-0">
                {{ $type === 'available' ? 'Find a path to help. Discover unassigned requests waiting for a hero in your area.' : 'Manage your active contributions and ensure hope reaches its destination.' }}
            </p>
        </div>
        <div class="d-flex gap-3">
            @if($type === 'available')
                <a href="{{ route('volunteer.tasks', ['type' => 'assigned']) }}" class="btn btn-soul-outline px-4 btn-sm">
                    <i class="fas fa-hand-holding-heart me-2"></i>My Pickups
                </a>
            @else
                <a href="{{ route('volunteer.tasks', ['type' => 'available']) }}" class="btn btn-soul-primary px-4 btn-sm">
                    <i class="fas fa-search-location me-2"></i>Find Missions
                </a>
            @endif
        </div>
    </div>

    @php
        $items = ($type === 'available') ? $donations : $tasks;
    @endphp

    <div class="row g-4 mb-5" id="mission-container">
        @forelse($items as $item)
            @php
                $task = ($type === 'available') ? null : $item;
                $donation = ($type === 'available') ? $item : $item->donation;
            @endphp
            <div class="col-lg-6 mission-card">
                <div class="soul-card border-0 shadow-sm h-100 overflow-hidden d-flex flex-column">
                    <div class="p-4 p-md-5 flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            @if($type === 'available')
                                <span class="badge px-3 py-2 rounded-pill" style="background: rgba(4, 120, 87, 0.1); color: #047857; font-size: 0.7rem; font-weight: 700;">
                                    <i class="fas fa-star me-2"></i>AVAILABLE
                                </span>
                            @else
                                @php
                                    $tColor = ($task->task_status == 'assigned') ? '#3B82F6' : '#D97706';
                                    $tBg = ($task->task_status == 'assigned') ? '#EFF6FF' : '#FFFBEB';
                                @endphp
                                <span class="badge px-3 py-2 rounded-pill" style="background: {{ $tBg }}; color: {{ $tColor }}; font-size: 0.7rem; font-weight: 700;">
                                    <i class="fas {{ $task->task_status == 'assigned' ? 'fa-thumbtack' : 'fa-person-running' }} me-2"></i>
                                    {{ strtoupper(str_replace('_', ' ', $task?->task_status)) }}
                                </span>
                            @endif
                            <span class="text-soul-muted small fw-700">#REF-{{ $donation?->id }}</span>
                        </div>

                        <h4 class="fw-bold text-soul-deep mb-4 d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: var(--soul-beige); color: var(--soul-coral);">
                                <i class="fas {{ ($donation?->resource_type == 'food') ? 'fa-apple-alt' : 'fa-box-open' }} fs-5"></i>
                            </div>
                            <span class="searchable-resource">{{ $donation?->resource_type ?? 'Impact Resource' }}</span>
                            <span class="fs-6 fw-500 text-soul-muted">({{ $donation?->quantity ?? '1' }} unit)</span>
                        </h4>

                        <div class="p-4 rounded-4 mb-4" style="background: var(--soul-white); border: 1px solid var(--soul-beige);">
                            <div class="mb-4">
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Starting Point</label>
                                <div class="d-flex align-items-start gap-2">
                                    <i class="fas fa-location-arrow text-soul-coral mt-1"></i>
                                    <span class="text-soul-deep fw-medium small searchable-location">{{ $donation?->pickup_address ?? $donation?->pickup_location ?? 'Coordinating location...' }}</span>
                                </div>
                            </div>
                            
                            <div>
                                <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">End Destination</label>
                                <div class="d-flex align-items-start gap-2">
                                    <i class="fas fa-house-chimney-heart text-soul-coral mt-1"></i>
                                    <span class="text-soul-deep fw-medium small">
                                        @if($donation?->ngoRequest?->ngo)
                                            <strong class="searchable-recipient">{{ $donation->ngoRequest->ngo->ngoProfile?->organization_name ?? $donation->ngoRequest->ngo->name }}</strong>
                                            <div class="opacity-75">{{ $donation->ngoRequest->ngo->ngoProfile?->address ?? 'Coordinating address...' }}</div>
                                        @else
                                            <strong class="searchable-recipient">Community Support Hub</strong>
                                            <div class="opacity-75">Specific delivery details shared on focus.</div>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <button class="btn btn-soul-outline btn-sm flex-grow-1 mission-intel-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#missionBriefModal"
                                    data-resource="{{ $donation?->resource_type ?? 'Resource' }}"
                                    data-quantity="{{ $donation?->quantity ?? '1' }}"
                                    data-description="{{ $donation?->description ?? 'No specific instructions.' }}"
                                    data-pickup="{{ $donation?->pickup_address ?? $donation?->pickup_location ?? 'Coordinating location...' }}"
                                    data-donor="{{ $donation?->donor?->name ?? 'A Fellow Hero' }}"
                                    data-recipient="{{ $donation?->ngoRequest?->ngo?->ngoProfile?->organization_name ?? $donation?->ngoRequest?->ngo?->name ?? 'Community Hub' }}"
                                    data-recipient-address="{{ $donation?->ngoRequest?->ngo?->ngoProfile?->address ?? 'Coordinating address...' }}"
                                    data-claim-url="{{ route('volunteer.tasks.claim', $donation) }}"
                                    data-type="{{ $type }}">
                                <i class="fas fa-circle-info me-2"></i> Mission Intel
                            </button>
                            
                            @if($type === 'available')
                                <form action="{{ route('volunteer.tasks.claim', $donation) }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    <button type="submit" class="btn btn-soul-primary btn-sm w-100">Step Up</button>
                                </form>
                            @else
                                @if($task->task_status == 'assigned')
                                    <form action="{{ route('volunteer.tasks.update', $task) }}" method="POST" class="flex-grow-1">
                                        @csrf
                                        <input type="hidden" name="status" value="in_progress">
                                        <button type="submit" class="btn btn-soul-primary btn-sm w-100">I'm on My Way</button>
                                    </form>
                                @elseif($task->task_status == 'in_progress')
                                    <form action="{{ route('volunteer.tasks.update', $task) }}" method="POST" class="flex-grow-1">
                                        @csrf
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="btn btn-soul-primary btn-sm w-100" style="background: #059669 !important; border-color: #059669 !important;">Mission Accomplished</button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </div>
                    <div class="p-4 bg-light border-top border-light d-flex justify-content-between align-items-center">
                        <span class="text-soul-muted small">
                            <i class="far fa-heart me-1"></i> 
                            {{ ($type === 'available') ? 'Waiting ' . ($donation?->created_at?->diffForHumans() ?? 'recently') : 'Joined ' . ($task?->created_at?->diffForHumans() ?? 'recently') }}
                        </span>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($donation?->pickup_address ?? $donation?->pickup_location ?? '') }}" target="_blank" class="text-decoration-none small text-soul-coral fw-700">
                            <i class="fas fa-map-location-dot me-1"></i> Navigation
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center">
                <div class="mb-5 opacity-25">
                    <i class="fas fa-feather fa-5x text-soul-coral"></i>
                </div>
                <h3 class="fw-bold text-soul-deep">The Sky is Clear</h3>
                <p class="text-soul-muted mx-auto" style="max-width: 450px;">
                    {{ $type === 'available' ? 'There are currently no missions calling for a hero in your vicinity. Peace and quiet rule for now.' : 'Your mission log is empty. Why not discover a new opportunity to make a difference?' }}
                </p>
                @if($type !== 'available')
                    <a href="{{ route('volunteer.tasks', ['type' => 'available']) }}" class="btn btn-soul-primary mt-4">Browse Missions</a>
                @endif
            </div>
        @endforelse
    </div>

    <!-- No results message -->
    <div id="no-missions-found" class="col-12 py-5 text-center d-none">
        <div class="mb-5 opacity-25">
            <i class="fas fa-search fa-5x text-soul-coral"></i>
        </div>
        <h3 class="fw-bold text-soul-deep">No Matches Found</h3>
        <p class="text-soul-muted mx-auto" style="max-width: 450px;">
            We couldn't find any missions matching your search criteria. Try a different term!
        </p>
    </div>
</div>

@endsection

@push('modals')
<!-- Refactored Single Modal -->
<div class="modal fade" id="missionBriefModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="true" data-bs-keyboard="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <!-- Modal Header -->
            <div class="modal-header border-0 p-4 p-md-5 pb-0">
                <h4 class="fw-bold text-soul-deep mb-0">Mission <span class="text-soul-coral">Briefing</span></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4 p-md-5">
                <div class="mb-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: var(--soul-peach); color: var(--soul-coral);">
                            <i class="fas fa-circle-nodes"></i>
                        </div>
                        <h6 class="text-soul-deep fw-bold mb-0">Resource Signature</h6>
                    </div>
                    <div class="ps-5">
                        <div id="modal-resource-type" class="fw-bold h5 text-capitalize mb-1 text-soul-deep"></div>
                        <div id="modal-quantity" class="text-soul-muted small mb-2"></div>
                        <p id="modal-description" class="text-soul-muted small lh-relaxed mb-0"></p>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: var(--soul-beige); color: var(--soul-coral);">
                            <i class="fas fa-location-dot"></i>
                        </div>
                        <h6 class="text-soul-deep fw-bold mb-0">Route Intel</h6>
                    </div>
                    <div class="ps-5">
                        <div class="mb-4">
                            <small class="text-soul-muted d-block uppercase ls-1 mb-1">Pickup Point</small>
                            <div id="modal-pickup" class="fw-bold text-soul-deep small"></div>
                        </div>
                        <div>
                            <small class="text-soul-muted d-block uppercase ls-1 mb-1">Destination</small>
                            <div id="modal-recipient-name" class="fw-bold text-soul-deep small"></div>
                            <div id="modal-recipient-address" class="text-soul-muted extra-small"></div>
                        </div>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: var(--soul-beige); color: var(--soul-coral);">
                            <i class="fas fa-people-carry-box"></i>
                        </div>
                        <h6 class="text-soul-deep fw-bold mb-0">Stakeholders</h6>
                    </div>
                    <div class="ps-5">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <small class="text-soul-muted d-block mb-1">Contributor</small>
                                <div id="modal-donor" class="fw-bold text-soul-deep text-truncate"></div>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-soul-muted d-block mb-1">Recipient Partner</small>
                                <div id="modal-recipient-short" class="fw-bold text-soul-deep text-truncate"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert bg-soft-peach border-0 rounded-4 p-4 mb-0" style="background: var(--soul-peach); color: var(--soul-coral);">
                    <div class="d-flex gap-3">
                        <i class="fas fa-shield-heart fs-4 flex-shrink-0"></i>
                        <p id="modal-alert-text" class="small mb-0 fw-medium"></p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer border-0 p-4 p-md-5 pt-0">
                <div class="d-flex gap-3 w-100">
                    <button type="button" class="btn btn-soul-outline w-100 py-3" data-bs-dismiss="modal">Close Briefing</button>
                    <form id="modal-claim-form" method="POST" class="w-100 d-none">
                        @csrf
                        <button type="submit" class="btn btn-soul-primary w-100 py-3">Claim Mission</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('modals')
<style>
    .extra-small { font-size: 0.65rem; }
    .ls-1 { letter-spacing: 0.5px; }
    .uppercase { text-transform: uppercase; }
    
    #missionBriefModal {
        position: fixed !important;
        z-index: 99999 !important;
        pointer-events: auto !important;
        backdrop-filter: blur(10px);
        background: rgba(0,0,0,0.35);
    }

    #missionBriefModal .modal-dialog, 
    #missionBriefModal .modal-content {
        z-index: 99999 !important;
        pointer-events: auto !important;
    }

    .modal-backdrop {
        background: rgba(0,0,0,0.35) !important;
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
        z-index: 99990 !important;
    }

    .modal.fade .modal-dialog {
        transform: scale(0.95);
        transition: all 0.3s ease;
    }

    .modal.show .modal-dialog {
        transform: scale(1);
    }
    
    .modal-dialog-centered.modal-dialog-scrollable .modal-content {
        max-height: 90vh;
    }

    body.modal-open {
        overflow: hidden !important;
        width: 100%;
    }
</style>
@endpush
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal logic
    const missionBriefModal = document.getElementById('missionBriefModal');
    if (missionBriefModal) {
        const bsModal = new bootstrap.Modal(missionBriefModal);

        document.querySelectorAll('.mission-intel-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const data = this.dataset;
                
                document.getElementById('modal-resource-type').textContent = data.resource;
                document.getElementById('modal-quantity').textContent = `Quantity: ${data.quantity} units`;
                document.getElementById('modal-description').textContent = data.description;
                document.getElementById('modal-pickup').textContent = data.pickup;
                document.getElementById('modal-recipient-name').textContent = data.recipient;
                document.getElementById('modal-recipient-address').textContent = data.recipientAddress;
                document.getElementById('modal-donor').textContent = data.donor;
                document.getElementById('modal-recipient-short').textContent = data.recipient;
                
                const alertText = data.type === 'available' 
                    ? 'Accepting this mission confirms your availability for the journey. The donor will be notified of your kind decision.' 
                    : 'Please ensure you respect the donor\'s privacy and the recipient\'s dignity throughout the mission.';
                document.getElementById('modal-alert-text').textContent = alertText;

                const claimForm = document.getElementById('modal-claim-form');
                if (data.type === 'available') {
                    claimForm.action = data.claimUrl;
                    claimForm.classList.remove('d-none');
                } else {
                    claimForm.classList.add('d-none');
                }

                bsModal.show();
            });
        });

        document.querySelectorAll('[data-bs-dismiss="modal"]').forEach(btn => {
            btn.addEventListener('click', () => {
                const instance = bootstrap.Modal.getInstance(missionBriefModal);
                if (instance) { instance.hide(); }
            });
        });

        missionBriefModal.addEventListener('shown.bs.modal', function () {
            this.style.zIndex = "99999";
            this.style.pointerEvents = "auto";
            document.querySelectorAll('.modal-backdrop').forEach(b => {
                b.style.zIndex = "99990";
            });
        });

        missionBriefModal.addEventListener('hidden.bs.modal', () => {
            document.body.classList.remove('modal-open');
            document.body.style.overflow = 'auto';
            document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
        });
    }

    // Search Logic
    const searchInput = document.getElementById('mission-search');
    const missionCards = document.querySelectorAll('.mission-card');
    const noResults = document.getElementById('no-missions-found');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const keywords = query.split(/\s+/).filter(word => word.length > 0);
            let visibleCount = 0;

            missionCards.forEach(card => {
                const resource = card.querySelector('.searchable-resource')?.textContent.toLowerCase() || '';
                const location = card.querySelector('.searchable-location')?.textContent.toLowerCase() || '';
                const recipient = card.querySelector('.searchable-recipient')?.textContent.toLowerCase() || '';
                
                const combinedContent = `${resource} ${location} ${recipient}`;

                // Check if ALL keywords exist in the combined content
                const matches = keywords.every(kw => combinedContent.includes(kw));

                if (matches || query === '') {
                    card.classList.remove('d-none');
                    visibleCount++;
                } else {
                    card.classList.add('d-none');
                }
            });

            if (visibleCount === 0 && query !== '') {
                noResults.classList.remove('d-none');
            } else {
                noResults.classList.add('d-none');
            }
        });
    }
});
</script>
@endpush
