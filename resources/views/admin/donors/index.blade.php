@extends('layouts.admin')

@section('page_title', 'Donor Management')

@section('content')
<div class="mb-5 soul-reveal">
    <div class="d-flex align-items-center gap-3 mb-2">
        <div class="bg-soul-lavender p-2 rounded-3 text-primary">
            <i class="fas fa-hand-holding-dollar fs-4"></i>
        </div>
        <div>
            <h3 class="fw-800 mb-0 ls-tight">Donor Guardians</h3>
            <p class="text-soul-muted small fw-500 mb-0">Overseeing the generous souls who power our mission.</p>
        </div>
    </div>
</div>

<!-- Donor Table Content -->
<div class="soul-card overflow-hidden border-0">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-soul-beige bg-opacity-30">
        <div class="search-box">
             <form action="{{ route('admin.donors') }}" method="GET">
                 <div class="input-group" style="width: 300px;">
                    <span class="input-group-text bg-white border-0 ps-3 pe-0"><i class="fas fa-search text-soul-muted small"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm border-0 bg-white py-2" placeholder="Search donors...">
                 </div>
             </form>
        </div>
        <div class="text-soul-muted small fw-600">
            Total Donors: <span class="text-soul-deep fw-800">{{ $donors->total() }}</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-soul-beige bg-opacity-10">
                <tr>
                    <th class="ps-4 text-soul-muted small fw-700 text-uppercase ls-1">Donor Identity</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Contact Info</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Donations Made</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Joined</th>
                    <th class="text-end pe-4 text-soul-muted small fw-700 text-uppercase ls-1">Actions</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($donors as $donor)
                <tr class="hover-bg-soul-peach transition-all">
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="position-relative">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($donor->name) }}&background=F3EDFF&color=6C8AE4" class="rounded-circle shadow-sm border p-1 bg-white" width="45">
                            </div>
                            <div>
                                <div class="fw-800 text-soul-deep lh-1 mb-1">{{ $donor->name }}</div>
                                <span class="badge bg-soul-lavender text-primary rounded-pill px-2 py-1 fw-700" style="font-size: 0.6rem;">DONOR</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <span class="small fw-600 text-soul-deep"><i class="fas fa-envelope me-2 opacity-50"></i>{{ $donor->email }}</span>
                            <span class="small text-soul-muted"><i class="fas fa-phone me-2 opacity-50"></i>{{ $donor->phone ?? 'N/A' }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-soul-gold-soft p-1 rounded-circle text-soul-gold d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                                <i class="fas fa-box-open" style="font-size: 0.7rem;"></i>
                            </div>
                            <span class="fw-800 text-soul-deep">{{ $donor->donations_count ?? 0 }} Donations</span>
                        </div>
                    </td>
                    <td><small class="text-soul-muted fw-600">{{ $donor->created_at?->format('M d, Y') ?? 'N/A' }}</small></td>
                    <td class="text-end pe-4">
                        <a href="{{ route('admin.donors.history', $donor) }}" class="btn btn-sm btn-light rounded-pill px-3 fw-bold small shadow-sm text-soul-muted">
                            <i class="fas fa-history me-1"></i> History
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="opacity-30 mb-3"><i class="fas fa-search fs-1"></i></div>
                        <p class="text-soul-muted fw-600">No donors found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-top bg-soul-beige bg-opacity-20">
        {{ $donors->links() }}
    </div>
</div>

<style>
.fw-800 { font-weight: 800; }
.ls-1 { letter-spacing: 1px; }
.hover-bg-soul-peach:hover { background-color: var(--soul-peach); }
.transition-all { transition: all 0.3s ease; }
.bg-soul-gold-soft { background-color: #FFF9E6; }
.text-soul-gold { color: #D4A017; }
</style>
@endsection
