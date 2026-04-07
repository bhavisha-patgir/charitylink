@extends('layouts.admin')

@section('page_title', 'Credits Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Volunteer</th>
                                <th>Email</th>
                                <th>Area of Service</th>
                                <th>Total Credits</th>
                                <th>Last Updated</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($volunteers as $volunteer)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle p-2 me-2 text-primary">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <span class="fw-bold">{{ $volunteer->user->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $volunteer->user->email }}</td>
                                <td>{{ $volunteer->area_of_service }}</td>
                                <td>
                                    <span class="badge bg-warning text-dark fs-6">
                                        <i class="fas fa-coins me-1"></i> {{ $volunteer->user->wallet->total_credits ?? 0 }}
                                    </span>
                                </td>
                                <td>{{ $volunteer->user->wallet ? $volunteer->user->wallet->updated_at->diffForHumans() : 'Never' }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#creditModal{{ $volunteer->user->id }}">
                                        <i class="fas fa-edit me-1"></i> Adjust
                                    </button>

                                    <!-- Adjust Modal -->
                                    <div class="modal fade" id="creditModal{{ $volunteer->user->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.credits.update') }}" method="POST" class="modal-content">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $volunteer->user->id }}">
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title">Adjust Credits for {{ $volunteer->user->name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Action</label>
                                                        <select name="action" class="form-select" required>
                                                            <option value="add">Add Credits</option>
                                                            <option value="deduct">Deduct Credits</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Amount</label>
                                                        <input type="number" name="amount" class="form-control" min="1" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Reason</label>
                                                        <input type="text" name="reason" class="form-control" placeholder="e.g. Bonus for extra work" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No volunteers found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
