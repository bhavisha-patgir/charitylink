@extends('layouts.admin')

@section('page_title', 'Campaign & Mission Board')

@section('content')
<div class="mb-5 soul-reveal">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-soul-coral p-2 rounded-3 text-white">
                <i class="fas fa-bullhorn fs-4"></i>
            </div>
            <div>
                <h3 class="fw-800 mb-0 ls-tight">Voices of Hope</h3>
                <p class="text-soul-muted small fw-500 mb-0">Rallying the world for causes that matter.</p>
            </div>
        </div>
        <button class="btn btn-soul py-2 px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#createCampaignModal">
            <i class="fas fa-plus-circle me-2"></i>Launch Campaign
        </button>
    </div>
</div>

<div class="row g-4 mb-5">
    @if($campaigns->count() > 0)
    @foreach($campaigns as $campaign)
    <div class="col-md-6 col-lg-4">
        <div class="soul-card h-100 border-0 overflow-hidden d-flex flex-column hover-lift">
            <div class="p-4 flex-grow-1 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="fw-800 text-soul-deep mb-2">{{ $campaign->title }}</h5>
                    <span class="badge rounded-pill px-3 py-2 fw-800 text-uppercase {{ $campaign->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $campaign->status }}
                    </span>
                </div>
                <p class="text-soul-muted small mb-4 flex-grow-1 line-clamp-3">{{ Str::limit($campaign->description, 100) }}</p>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-700 mb-1">
                        <span class="text-soul-coral">₹{{ number_format($campaign->raised_amount) }}</span>
                        <span class="text-soul-muted">of ₹{{ number_format($campaign->target_amount) }}</span>
                    </div>
                    <div class="progress rounded-pill bg-soul-beige" style="height: 8px;">
                        <div class="progress-bar bg-soul-coral rounded-pill" role="progressbar" style="width: {{ min(100, ($campaign->raised_amount / $campaign->target_amount) * 100) }}%"></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <small class="text-soul-muted fw-600"><i class="far fa-clock me-1"></i> {{ $campaign->deadline ? $campaign->deadline->format('M d, Y') : 'No Deadline' }}</small>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light rounded-circle shadow-sm" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v text-soul-muted"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-4">
                            <li><a class="dropdown-item rounded-3 small fw-600" href="#" onclick="editCampaign({{ $campaign->id }})">Edit Details</a></li>
                            <li><hr class="dropdown-divider opacity-50"></li>
                            <li>
                                <form action="{{ route('admin.campaigns.destroy', $campaign) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item rounded-3 small fw-700 text-danger">End Campaign</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    @else
    <div class="col-12 text-center py-5">
        <div class="opacity-30 mb-3"><i class="fas fa-bullhorn fs-1"></i></div>
        <p class="text-soul-muted fw-600">No active campaigns. Launch one to inspire change!</p>
    </div>
    @endif
</div>

<div class="mb-5">
    {{ $campaigns->links() }}
</div>

<!-- Create Modal -->
<div class="modal fade" id="createCampaignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="modal-header border-0 p-4 bg-soul-beige bg-opacity-50">
                <h5 class="modal-title fw-800 text-soul-deep">Ignite a New Cause</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.campaigns.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-800 text-soul-muted text-uppercase ls-1">Campaign Title</label>
                        <input type="text" name="title" class="form-control bg-soul-white border-0 py-2 rounded-4 shadow-none" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-800 text-soul-muted text-uppercase ls-1">Story & Goals</label>
                        <textarea name="description" class="form-control bg-soul-white border-0 py-2 rounded-4 shadow-none" rows="4" required></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-800 text-soul-muted text-uppercase ls-1">Target Amount (₹)</label>
                            <input type="number" name="target_amount" class="form-control bg-soul-white border-0 py-2 rounded-4 shadow-none" required min="1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-800 text-soul-muted text-uppercase ls-1">Deadline (Optional)</label>
                            <input type="date" name="deadline" class="form-control bg-soul-white border-0 py-2 rounded-4 shadow-none">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-link text-soul-muted text-decoration-none fw-700" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-soul py-2 px-4 shadow-sm">Launch Campaign</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.fw-800 { font-weight: 800; }
.ls-1 { letter-spacing: 1px; }
.hover-lift { transition: transform 0.3s ease, box-shadow 0.3s ease; }
.hover-lift:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important; }
.line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.object-fit-cover { object-fit: cover; }
.btn-soul { background: var(--soul-coral); color: white; border: none; border-radius: 20px; font-weight: 700; }
.btn-soul:hover { background: #ff7663; color: white; transform: translateY(-2px); }
</style>

<script>
    function editCampaign(id) {
        // Simple alert for now, in a real app would fetch data and show edit modal
        alert('Edit functionality coming soon for campaign #' + id);
    }
</script>
@endsection
