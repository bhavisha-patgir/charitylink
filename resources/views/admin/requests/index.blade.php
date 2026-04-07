@extends('layouts.admin')

@section('page_title', 'Request Processing')

@section('content')
<div class="mb-5 soul-reveal">
    <div class="d-flex align-items-center gap-3 mb-2">
        <div class="bg-soul-lavender p-2 rounded-3 text-primary">
            <i class="fas fa-building-circle-check fs-4"></i>
        </div>
        <div>
            <h3 class="fw-800 mb-0 ls-tight">Foundation Approval</h3>
            <p class="text-soul-muted small fw-500 mb-0">Reviewing and validating the needs of our frontline community partners.</p>
        </div>
    </div>
</div>

<div class="soul-card overflow-hidden border-0">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-soul-beige bg-opacity-30">
        <h6 class="fw-800 mb-0">Pending Foundation Claims</h6>
        <div class="search-box">
             <form action="{{ route('admin.requests') }}" method="GET">
                 <div class="input-group" style="width: 250px;">
                    <span class="input-group-text bg-white border-0 ps-3 pe-0"><i class="fas fa-search text-soul-muted small"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm border-0 bg-white py-2" placeholder="Search partner...">
                 </div>
             </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-soul-beige bg-opacity-10">
                <tr>
                    <th class="ps-4 text-soul-muted small fw-700 text-uppercase ls-1">Foundation Partner</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Resource Essence</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Divine Priority</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Timeline</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Current State</th>
                    <th class="text-end pe-4 text-soul-muted small fw-700 text-uppercase ls-1">Authority</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($requests as $req)
                <tr class="hover-bg-soul-peach transition-all">
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-soul-lavender p-2 rounded-circle text-primary d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i class="fas fa-building small"></i>
                            </div>
                            <span class="fw-800 text-soul-deep lh-1">{{ $req->ngo->ngoProfile->organization_name ?? $req->ngo->name }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                             <span class="badge bg-soul-peach text-soul-coral rounded-pill px-3 py-2 fw-700 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                {{ $req->donation->resource_type }}
                             </span>
                             <span class="small fw-800 text-soul-muted">× {{ $req->donation->quantity }}</span>
                        </div>
                    </td>
                    <td>
                        @php
                            $p_style = 'background: #E8F0FE; color: #1A73E8;'; // info
                            if($req->priority == 'emergency') $p_style = 'background: #FFF0ED; color: #FF8E7E;'; // coral
                            if($req->priority == 'urgent') $p_style = 'background: #FFF9E6; color: #D4A017;'; // gold
                        @endphp
                        <span class="badge rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px; {{ $p_style }}">
                            {{ $req->priority }}
                        </span>
                    </td>
                    <td><small class="text-soul-muted fw-600">{{ $req->created_at->format('M d, H:i') }}</small></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-{{ $req->request_status == 'requested' ? 'soul-gold' : 'success' }} bg-opacity-20 text-{{ $req->request_status == 'requested' ? 'soul-gold' : 'success' }} rounded-circle p-1" style="width: 8px; height: 8px;"></div>
                            <span class="small fw-700 text-{{ $req->request_status == 'requested' ? 'soul-gold' : 'success' }}">
                                {{ ucfirst($req->request_status) }}
                            </span>
                        </div>
                    </td>
                    <td class="text-end pe-4">
                        @if($req->request_status == 'requested')
                            <div class="d-flex justify-content-end gap-2">
                                <form action="{{ route('admin.requests.update', $req->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="approved">
                                    <button class="btn btn-soul-outline py-2 px-3 fw-800" style="font-size: 0.75rem;">APPROVE CLAIM</button>
                                </form>
                                <form action="{{ route('admin.requests.update', $req->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button class="btn btn-link text-soul-muted text-decoration-none small fw-700" onclick="return confirm('Deny this claim?')">DECLINE</button>
                                </form>
                            </div>
                        @else
                            <div class="d-flex align-items-center justify-content-end gap-2 text-success">
                                <span class="small fw-800 text-uppercase ls-1" style="font-size: 0.65rem;">PROCESSED</span>
                                <i class="fas fa-circle-check fs-5"></i>
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="opacity-30 mb-3"><i class="fas fa-file-circle-question fs-1"></i></div>
                        <p class="text-soul-muted fw-600">No active foundation claims are awaiting processing.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-top bg-soul-beige bg-opacity-20">
        {{ $requests->links() }}
    </div>
</div>

<style>
.fw-800 { font-weight: 800; }
.ls-1 { letter-spacing: 1px; }
.hover-bg-soul-peach:hover { background-color: var(--soul-peach); }
.transition-all { transition: all 0.3s ease; }
.text-soul-gold { color: #D4A017; }
</style>
@endsection
