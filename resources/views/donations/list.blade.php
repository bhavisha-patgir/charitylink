@extends('layouts.donor')

@section('content')
<div class="row g-4">
    <div class="col-12 mb-2">
        <h4 class="fw-bold mb-1">Donation History</h4>
        <p class="text-muted small mb-0">Review all your past and current contributions.</p>
    </div>

    <div class="col-12">
        <div class="custom-table border-0 shadow-sm bg-white p-4">
            <div class="table-responsive">
                <table class="table text-nowrap">
                    <thead>
                        <tr>
                            <th>Donation ID</th>
                            <th>Resource Type</th>
                            <th>Quantity</th>
                            <th>City</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $donation)
                        <tr>
                            <td class="fw-bold">#{{ str_pad($donation->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="text-capitalize">
                                <i class="fas {{ $donation->resource_type == 'food' ? 'fa-apple-alt text-danger' : 
                                    ($donation->resource_type == 'clothes' ? 'fa-tshirt text-info' : 
                                    ($donation->resource_type == 'books' ? 'fa-book text-warning' : 'fa-medkit text-success')) }} me-2"></i>
                                {{ $donation->resource_type }}
                            </td>
                            <td>{{ $donation->quantity }}</td>
                            <td>{{ $donation->city }}</td>
                            <td>
                                @php
                                    $badgeClass = 'badge-soft-pending';
                                    if($donation->donation_status == 'approved' || $donation->donation_status == 'assigned') $badgeClass = 'badge-soft-approved';
                                    if($donation->donation_status == 'completed') $badgeClass = 'badge-soft-completed';
                                @endphp
                                <span class="badge {{ $badgeClass }} px-3 py-2 rounded-pill text-uppercase" style="font-size: 0.65rem;">
                                    {{ $donation->donation_status }}
                                </span>
                            </td>
                            <td>{{ $donation->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('donor.donations.show', $donation) }}" class="btn btn-light btn-sm rounded-circle"><i class="fas fa-eye text-primary"></i></a>
                                    @if($donation->donation_status == 'pending')
                                        <a href="{{ route('donor.donations.edit', $donation) }}" class="btn btn-light btn-sm rounded-circle"><i class="fas fa-edit text-warning"></i></a>
                                        <form action="{{ route('donor.donations.destroy', $donation) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-light btn-sm rounded-circle" onclick="return confirm('Delete this donation?')"><i class="fas fa-trash text-danger"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <p class="text-muted">You haven't made any donations yet.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($donations->hasPages())
            <div class="mt-4">
                {{ $donations->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
