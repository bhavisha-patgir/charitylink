@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-forest-green"><i class="fas fa-history me-2"></i>Request History</h3>
        <a href="{{ route('ngo.requests.index') }}" class="btn btn-outline-forest-green btn-sm">View Active Requests</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Donation</th>
                            <th>City</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $req->created_at->format('M d, Y H:i') }}</td>
                            <td>
                                <span class="fw-bold text-capitalize">{{ $req->donation->resource_type }}</span>
                                <span class="text-muted">({{ $req->donation->quantity }})</span>
                            </td>
                            <td>{{ $req->donation->city }}</td>
                            <td>
                                @if($req->priority == 'emergency')
                                    <span class="badge bg-danger">Emergency</span>
                                @elseif($req->priority == 'urgent')
                                    <span class="badge bg-warning text-dark">Urgent</span>
                                @else
                                    <span class="badge bg-light text-dark border">Normal</span>
                                @endif
                            </td>
                            <td>
                                @if($req->request_status == 'requested')
                                    <span class="badge bg-warning text-dark">Requested</span>
                                @elseif($req->request_status == 'approved')
                                    <span class="badge bg-primary">Approved</span>
                                @elseif($req->request_status == 'fulfilled')
                                    <span class="badge bg-success">Fulfilled</span>
                                @elseif($req->request_status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @elseif($req->request_status == 'cancelled')
                                    <span class="badge bg-secondary">Cancelled</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($req->request_status == 'requested')
                                    <form action="{{ route('ngo.requests.cancel', $req->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this request?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel Request">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <p>No request history found.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
