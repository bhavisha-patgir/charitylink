@extends('layouts.ngo')

@section('content')
<div class="row g-4 mb-5">
    <div class="col-md">
        <a href="{{ route('ngo.donations.index') }}" class="text-decoration-none">
            <div class="card stat-card shadow-sm border-0 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="icon-box bg-soft-info text-primary mb-3">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ number_format($stats['incoming_requests']) }}</h3>
                    <p class="text-muted small mb-0 fw-medium text-uppercase ls-1">Incoming Requests</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md">
        <a href="{{ route('ngo.donations.incoming') }}" class="text-decoration-none">
            <div class="card stat-card shadow-sm border-0 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="icon-box bg-soft-success text-success mb-3">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ number_format($stats['accepted_donations']) }}</h3>
                    <p class="text-muted small mb-0 fw-medium text-uppercase ls-1">Accepted Donations</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md">
        <a href="{{ route('ngo.inventory.index') }}" class="text-decoration-none">
            <div class="card stat-card shadow-sm border-0 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="icon-box bg-soft-warning text-warning mb-3">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ number_format($stats['items_inventory']) }}</h3>
                    <p class="text-muted small mb-0 fw-medium text-uppercase ls-1">Items in Inventory</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md">
        <a href="{{ route('ngo.volunteers.index') }}" class="text-decoration-none">
            <div class="card stat-card shadow-sm border-0 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="icon-box bg-soft-info text-info mb-3">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ number_format($stats['volunteers_connected']) }}</h3>
                    <p class="text-muted small mb-0 fw-medium text-uppercase ls-1">Volunteers Connected</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md">
        <a href="{{ route('ngo.delivery.status') }}" class="text-decoration-none">
            <div class="card stat-card shadow-sm border-0 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="icon-box bg-soft-secondary text-secondary mb-3">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ number_format($stats['distributed_items']) }}</h3>
                    <p class="text-muted small mb-0 fw-medium text-uppercase ls-1">Distributed Items</p>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="custom-table-card border-0 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <div>
                    <h5 class="fw-bold mb-1">New Incoming Donations</h5>
                    <p class="text-muted small mb-0">Browse and accept contributions available for your area.</p>
                </div>
                <a href="{{ route('ngo.donations.index') }}" class="btn btn-primary btn-sm rounded-pill">View All</a>
            </div>
            
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Donation ID</th>
                            <th>Resource</th>
                            <th>Quantity</th>
                            <th>Location</th>
                            <th>Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDonations as $donation)
                        <tr>
                            <td class="fw-bold text-muted">#{{ str_pad($donation->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-light p-2 text-center" style="width: 35px; height: 35px; line-height: 20px;">
                                        <i class="fas {{ $donation->resource_type == 'food' ? 'fa-apple-alt text-danger' : 
                                            ($donation->resource_type == 'clothes' ? 'fa-tshirt text-info' : 
                                            ($donation->resource_type == 'books' ? 'fa-book text-warning' : 'fa-medkit text-success')) }} small"></i>
                                    </div>
                                    <span class="text-capitalize">{{ $donation->resource_type }}</span>
                                </div>
                            </td>
                            <td><span class="fw-semibold">{{ $donation->quantity }}</span> units</td>
                            <td><i class="fas fa-map-marker-alt text-muted me-1 small"></i>{{ $donation->city }}</td>
                            <td>{{ $donation->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <form action="{{ route('ngo.donations.request', $donation) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-soft-primary btn-sm rounded-pill px-3">Accept</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-inbox fs-1 text-muted opacity-25 mb-3 d-block"></i>
                                <p class="text-muted">No new donations available right now.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white overflow-hidden h-100">
            <div class="card-body p-4 d-flex flex-column h-100">
                <div class="mb-4">
                    <span class="badge bg-white bg-opacity-20 rounded-pill px-3 py-2 text-uppercase ls-1 small">Quick Actions</span>
                </div>
                <h4 class="fw-bold mb-3">Manage Your Impact</h4>
                <p class="opacity-75 mb-4">Easily track inventory, assign volunteers, and view distribution reports from your portal.</p>
                
                <div class="mt-auto d-grid gap-2">
                    <a href="{{ route('ngo.inventory.index') }}" class="btn btn-light rounded-3 text-primary fw-bold text-start p-3 border-0 transition">
                        <i class="fas fa-boxes me-2"></i> Update Inventory
                    </a>
                    <a href="{{ route('ngo.volunteers.index') }}" class="btn btn-light rounded-3 text-primary fw-bold text-start p-3 border-0 transition">
                        <i class="fas fa-users me-2"></i> Find Volunteers
                    </a>
                    <a href="{{ route('ngo.inventory.index', ['register' => 1]) }}" class="btn btn-light rounded-3 text-primary fw-bold text-start p-3 border-0 transition mt-2">
                        <i class="fas fa-plus-circle me-2"></i> Register New Resource
                    </a>
                    <a href="{{ route('ngo.reports.index') }}" class="btn btn-light rounded-3 text-primary fw-bold text-start p-3 border-0 transition mt-2">
                        <i class="fas fa-chart-line me-2"></i> View Impact Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.btn-soft-primary {
    background: #E8F0FE;
    color: var(--ngo-primary);
    border: none;
    font-weight: 600;
}
.btn-soft-primary:hover {
    background: var(--ngo-primary);
    color: #fff;
}
.transition { transition: all 0.2s ease; }
.transition:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important; }
</style>
@endsection
