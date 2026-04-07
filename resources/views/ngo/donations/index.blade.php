@extends('layouts.ngo')

@section('content')
<div class="soul-reveal active">
    <!-- Header Section -->
    <div class="mb-5">
        <h2 class="fw-800 mb-1 text-soul-deep ls-tight">Discover <span class="text-soul-coral">Opportunities</span></h2>
        <p class="text-soul-muted fw-500">Browse available contributions from our community donors and connect them with those in need.</p>
    </div>

    <!-- Filter Bar -->
    <div class="soul-card border-0 shadow-sm p-4 mb-5" style="background: white;">
        <form class="row g-3 align-items-center" method="GET">
            <div class="col-md-5">
                <div class="soul-input-group m-0">
                    <i class="fas fa-location-dot text-soul-muted"></i>
                    <input type="text" name="city" class="form-control soul-input shadow-none" placeholder="Search by city..." value="{{ request('city') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="soul-input-group m-0">
                    <i class="fas fa-filter text-soul-muted"></i>
                    <select name="type" class="form-select soul-input shadow-none border-0">
                        <option value="">All Categories</option>
                        <option value="food" {{ request('type') == 'food' ? 'selected' : '' }}>Food</option>
                        <option value="clothes" {{ request('type') == 'clothes' ? 'selected' : '' }}>Clothes</option>
                        <option value="books" {{ request('type') == 'books' ? 'selected' : '' }}>Books</option>
                        <option value="essentials" {{ request('type') == 'essentials' ? 'selected' : '' }}>Essentials</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <button class="btn btn-soul w-100 py-2">FILTER JOURNEY</button>
            </div>
        </form>
    </div>

    <!-- Table Container -->
    <div class="soul-card border-0 shadow-sm overflow-hidden mb-5">
        <div class="p-4 p-md-5">
            <div class="table-responsive">
                <table class="table soul-table align-middle">
                    <thead>
                        <tr class="text-soul-muted small fw-700 text-uppercase letter-spacing-1">
                            <th class="ps-0">ID</th>
                            <th>Contributor</th>
                            <th>Resource</th>
                            <th>Quantity</th>
                            <th>Location</th>
                            <th class="text-end pe-0">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $donation)
                        <tr>
                            <td class="ps-0 fw-bold text-soul-deep">#{{ str_pad($donation->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($donation->donor->user->name ?? 'D') }}&background=FDF2F0&color=FF8E7E" class="rounded-circle shadow-sm" width="38">
                                    <span class="fw-bold text-soul-deep">{{ $donation->donor->user->name ?? 'Kind Heart' }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: var(--soul-peach); color: var(--soul-coral);">
                                        <i class="fas {{ $donation->resource_type == 'food' ? 'fa-apple-alt' : 
                                            ($donation->resource_type == 'clothes' ? 'fa-shirt' : 
                                            ($donation->resource_type == 'books' ? 'fa-book-open' : 'fa-medkit')) }} small"></i>
                                    </div>
                                    <span class="fw-medium text-capitalize">{{ $donation->resource_type }}</span>
                                </div>
                            </td>
                            <td><span class="fw-600 text-soul-deep">{{ $donation->quantity }}</span> <span class="text-soul-muted small">units</span></td>
                            <td><span class="text-soul-muted small"><i class="fas fa-location-dot me-1 text-soul-coral opacity-50"></i> {{ $donation->city }}</span></td>
                            <td class="text-end pe-0">
                                <form action="{{ route('ngo.donations.request', $donation) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-soul-outline btn-sm px-4">Accept</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="mb-4">
                                    <i class="fas fa-search-heart fa-4x text-soul-beige"></i>
                                </div>
                                <h5 class="fw-bold text-soul-deep">No Matches Found</h5>
                                <p class="text-soul-muted px-md-5 mx-auto" style="max-width: 400px;">We couldn't find any donations matching your criteria. Try adjusting your search filters.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .soul-table { border-collapse: separate; border-spacing: 0 10px; }
    .soul-table thead th { border: none; }
    .soul-table tbody td { border: none; padding-top: 15px; padding-bottom: 15px; }
</style>
@endsection
