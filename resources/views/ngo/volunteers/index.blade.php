@extends('layouts.ngo')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Volunteer Assignment</h3>
    <p class="text-muted small">Connect approved donations with available volunteers for logistics and delivery.</p>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="custom-table-card border-0 shadow-sm bg-white">
            <div class="p-4 border-bottom bg-light rounded-top-4">
                <h6 class="fw-bold mb-0">Pending Assignments</h6>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Request ID</th>
                            <th>Donation</th>
                            <th>Pickup Location</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Assignment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($acceptedDonations as $request)
                        <tr>
                            <td class="ps-4 fw-bold">#REQ-{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <span class="text-capitalize fw-medium">{{ $request->donation->resource_type ?? 'Resource' }}</span>
                                <small class="text-muted d-block">{{ $request->donation->quantity ?? 0 }} units</small>
                            </td>
                            <td><i class="fas fa-map-marker-alt text-muted me-1 small"></i> {{ $request->donation->city ?? 'N/A' }}</td>
                            <td><span class="badge badge-soft-pending rounded-pill px-3">Pending Prep</span></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-soft-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#assignModal{{ $request->id }}">
                                    Assign Volunteer
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-clipboard-check text-muted opacity-25 fs-1 mb-3 d-block"></i>
                                <p class="text-muted">No pending donations to assign.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4">Available Volunteers</h6>
                <div class="d-flex flex-column gap-3">
                    @forelse($volunteers as $volunteer)
                    <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 transition border border-transparent">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($volunteer->user->name) }}&background=7ED6C1&color=fff" class="rounded-circle shadow-sm" width="40">
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $volunteer->user->name }}</h6>
                                <small class="text-muted"><i class="fas fa-check-circle text-success me-1"></i> Available</small>
                            </div>
                        </div>
                        <span class="badge bg-white text-muted border rounded-pill">{{ $volunteer->city ?? 'City' }}</span>
                    </div>
                    @empty
                    <p class="text-muted text-center py-4 small">No volunteers available right now.</p>
                    @endforelse
                </div>
                <div class="mt-4">
                    {{ $volunteers->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@foreach($acceptedDonations as $request)
<!-- Assign Modal -->
<div class="modal fade" id="assignModal{{ $request->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold">Assign Logistics Volunteer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="bg-light p-3 rounded-4 mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted text-uppercase fw-bold">Item</small>
                        <small class="fw-bold text-primary">{{ ucfirst($request->donation->resource_type) }}</small>
                    </div>
                    <div class="d-flex justify-content-between">
                        <small class="text-muted text-uppercase fw-bold">Pickup</small>
                        <small class="fw-bold">{{ $request->donation->pickup_address }}</small>
                    </div>
                </div>
                
                <form action="{{ route('ngo.volunteers.assign') }}" method="POST">
                    @csrf
                    <input type="hidden" name="request_id" value="{{ $request->id }}">
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Select Volunteer</label>
                        <select name="volunteer_id" class="form-select border-0 bg-light py-2 rounded-3">
                            <option value="">Choose an available volunteer...</option>
                            @foreach($volunteers as $v)
                                <option value="{{ $v->id }}">{{ $v->user->name }} ({{ $v->city ?? 'Any city' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Notes / Instructions</label>
                        <textarea class="form-control border-0 bg-light rounded-3" rows="3" placeholder="Add pickup instructions..."></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary py-3 rounded-pill fw-bold">Confirm Assignment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

<style>
.transition:hover {
    border-color: var(--ngo-primary) !important;
    background: #fff !important;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}
.btn-soft-primary {
    background: #E8F0FE;
    color: var(--ngo-primary);
    border: none;
}
.btn-soft-primary:hover {
    background: var(--ngo-primary);
    color: #fff;
}
</style>
@endsection
