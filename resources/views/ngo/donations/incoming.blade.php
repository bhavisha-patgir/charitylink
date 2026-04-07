@extends('layouts.ngo')

@section('content')
<div class="soul-reveal active">
    <!-- Header Section -->
    <div class="mb-5">
        <h2 class="fw-800 mb-1 text-soul-deep ls-tight">Kindness <span class="text-soul-coral">Inbound</span></h2>
        <p class="text-soul-muted fw-500">Track the contributions travelling from donors to your organization through our hero volunteers.</p>
    </div>

    <!-- Table Container -->
    <div class="soul-card border-0 shadow-sm overflow-hidden mb-5">
        <div class="p-4 p-md-5">
            <div class="table-responsive">
                <table class="table soul-table align-middle">
                    <thead>
                        <tr class="text-soul-muted small fw-700 text-uppercase letter-spacing-1">
                            <th class="ps-0">ID</th>
                            <th>Resource</th>
                            <th>Donor</th>
                            <th>Hero Volunteer</th>
                            <th>Est. Arrival</th>
                            <th>Progress</th>
                            <th class="text-end pe-0">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $incoming = \App\Models\NgoRequest::where('ngo_id', Auth::id())
                                        ->whereIn('request_status', ['requested', 'approved', 'fulfilled'])
                                        ->with(['donation.donor', 'donation.task.volunteer'])
                                        ->latest()
                                        ->get();
                        @endphp
                        @forelse($incoming as $req)
                        <tr>
                            <td class="ps-0 fw-bold text-soul-deep">#DON-{{ str_pad($req->donation->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: var(--soul-beige); color: var(--soul-coral);">
                                        <i class="fas {{ $req->donation->resource_type == 'food' ? 'fa-apple-alt' : 'fa-box' }} small"></i>
                                    </div>
                                    <span class="fw-medium text-capitalize text-soul-deep">{{ $req->donation->resource_type }}</span>
                                </div>
                                <div class="text-soul-muted small ps-5">{{ $req->donation->quantity }} units</div>
                            </td>
                            <td><span class="text-soul-deep fw-bold">{{ $req->donation->donor->name }}</span></td>
                            <td>
                                @if($req->donation->task && $req->donation->task->volunteer)
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-soul-peach p-1 rounded-circle" style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-person-walking-heart text-soul-coral" style="font-size: 0.7rem;"></i>
                                        </div>
                                        <span class="text-soul-deep fw-medium">{{ $req->donation->task->volunteer->user->name }}</span>
                                    </div>
                                @else
                                    <span class="text-soul-muted small italic">Searching for Hero...</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-soul-muted small">
                                    @if($req->donation->preferred_pickup_date)
                                        <i class="far fa-calendar-check me-1 text-soul-coral"></i> {{ \Carbon\Carbon::parse($req->donation->preferred_pickup_date)->addDays(1)->format('M d, Y') }}
                                    @else
                                        <span class="italic">Coordinating...</span>
                                    @endif
                                </span>
                            </td>
                            <td>
                                @php
                                    $statusMap = [
                                        'requested' => ['#B45309', '#FEF3C7', 'Pending Admin'],
                                        'approved' => ['#3B82F6', '#EFF6FF', 'En Route'],
                                        'fulfilled' => ['#059669', '#ECFDF5', 'Heartily Delivered'],
                                    ];
                                    $st = $statusMap[$req->request_status] ?? ['#6B7280', '#F3F4F6', $req->request_status];
                                @endphp
                                <span class="badge px-3 py-2 rounded-pill" style="background: {{ $st[1] }}; color: {{ $st[0] }}; font-size: 0.7rem; font-weight: 700;">
                                    {{ strtoupper($st[2]) }}
                                </span>
                            </td>
                            <td class="text-end pe-0">
                                <a href="#" class="btn-soul-icon ms-auto" style="width: 35px; height: 35px;"><i class="fas fa-map-location-dot"></i></a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="mb-4">
                                    <i class="fas fa-box-open fa-4x text-soul-beige"></i>
                                </div>
                                <h5 class="fw-bold text-soul-deep">No Incoming Kindness</h5>
                                <p class="text-soul-muted px-md-5 mx-auto" style="max-width: 400px;">When donors contribute and volunteers pick up, your incoming list will bloom here.</p>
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
