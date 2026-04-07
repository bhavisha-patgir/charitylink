@extends('layouts.admin')

@section('content')
<div class="mb-5 soul-reveal">
    <div class="d-flex align-items-center gap-3 mb-2">
        <div class="bg-soul-peach p-2 rounded-3 text-soul-coral">
            <i class="fas fa-gauge-high fs-4"></i>
        </div>
        <div>
            <h3 class="fw-800 mb-0 ls-tight">Guardian Overview</h3>
            <p class="text-soul-muted small fw-500 mb-0">Directing the flow of kindness and system integrity.</p>
        </div>
    </div>
</div>

<!-- 5 Stats Cards -->
<div class="row g-4 mb-5">
    <!-- Total Donors -->
    <div class="col-md-6 col-lg">
        <div class="soul-card h-100 p-4 border-0">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="bg-soul-lavender p-3 rounded-4 text-primary">
                    <i class="fas fa-hand-holding-dollar fs-4"></i>
                </div>
                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 small fw-700"><i class="fas fa-arrow-up me-1"></i>New</span>
            </div>
            <h6 class="text-soul-muted fw-700 small text-uppercase ls-1">Total Donors</h6>
            <h2 class="fw-800 mb-0">{{ number_format($stats['donors']) }}</h2>
        </div>
    </div>

    <!-- Total NGOs -->
    <div class="col-md-6 col-lg">
        <div class="soul-card h-100 p-4 border-0">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="bg-soul-peach p-3 rounded-4 text-soul-coral">
                    <i class="fas fa-building fs-4"></i>
                </div>
            </div>
            <h6 class="text-soul-muted fw-700 small text-uppercase ls-1">Verified NGOs</h6>
            <h2 class="fw-800 mb-0">{{ number_format($stats['ngos']) }}</h2>
        </div>
    </div>

    <!-- Total Donations -->
    <div class="col-md-6 col-lg">
        <div class="soul-card h-100 p-4 border-0">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="bg-soft-success p-3 rounded-4 text-success" style="background: #E8F5E9;">
                    <i class="fas fa-box-open fs-4"></i>
                </div>
            </div>
            <h6 class="text-soul-muted fw-700 small text-uppercase ls-1">Total Donations</h6>
            <h2 class="fw-800 mb-0">{{ number_format($stats['total_donations']) }}</h2>
        </div>
    </div>

    <!-- Pending Approvals -->
    <div class="col-md-6 col-lg">
        <div class="soul-card h-100 p-4 border-0">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="bg-soul-gold-soft p-3 rounded-4 text-soul-gold">
                    <i class="fas fa-clock fs-4"></i>
                </div>
            </div>
            <h6 class="text-soul-muted fw-700 small text-uppercase ls-1">Pending Actions</h6>
            <h2 class="fw-800 mb-0 text-soul-gold">{{ number_format($stats['pending_approvals']) }}</h2>
        </div>
    </div>

    <!-- Active Campaigns -->
    <div class="col-md-6 col-lg">
        <div class="soul-card h-100 p-4 border-0">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="bg-soul-lavender p-3 rounded-4 text-primary" style="background: #F3E5F5;">
                    <i class="fas fa-bullhorn fs-4"></i>
                </div>
            </div>
            <h6 class="text-soul-muted fw-700 small text-uppercase ls-1">Active Campaigns</h6>
            <h2 class="fw-800 mb-0">{{ number_format($stats['active_campaigns']) }}</h2>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-5">
    <!-- Line Chart: Weekly Donations -->
    <div class="col-lg-8">
        <div class="soul-card p-4 h-100 border-0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h6 class="fw-800 mb-1">Impact Trajectory</h6>
                    <p class="text-soul-muted small mb-0">Donations received in the last 7 days</p>
                </div>
            </div>
            <div style="height: 300px;">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Bar Chart: Monthly Donations -->
    <div class="col-lg-4">
        <div class="soul-card p-4 h-100 border-0">
            <div class="mb-4">
                <h6 class="fw-800 mb-1">Monthly Overview</h6>
                <p class="text-soul-muted small mb-0">Donations this year</p>
            </div>
            <div style="height: 300px;">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row g-4">
    <div class="col-12">
        <div class="soul-card overflow-hidden border-0">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-soul-beige bg-opacity-30">
                <h6 class="fw-800 mb-0">System Heartbeat (Recent Activity)</h6>
                <a href="{{ route('admin.logs') }}" class="btn btn-soul-outline py-2 px-4 shadow-none fw-700" style="font-size: 0.85rem;">View Full Log</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-soul-beige bg-opacity-10">
                        <tr>
                            <th class="ps-4 text-soul-muted small fw-700 text-uppercase ls-1">User</th>
                            <th class="text-soul-muted small fw-700 text-uppercase ls-1">Role</th>
                            <th class="text-soul-muted small fw-700 text-uppercase ls-1">Action</th>
                            <th class="text-end pe-4 text-soul-muted small fw-700 text-uppercase ls-1">Date</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($recentActivity as $activity)
                        <tr class="hover-bg-soul-peach">
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($activity->user->name ?? 'System') }}&background=F3EDFF&color=6C8AE4" class="rounded-circle shadow-sm" width="32">
                                    <span class="fw-700 text-soul-deep">{{ $activity->user->name ?? 'System' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-soul-beige text-soul-muted text-uppercase" style="font-size: 0.7rem;">
                                    {{ $activity->user->role ?? 'System' }}
                                </span>
                            </td>
                            <td class="text-soul-muted small fw-600">{{ $activity->activity ?? 'Action' }}</td>
                            <td class="text-end pe-4 text-soul-muted small">{{ $activity->created_at?->diffForHumans() ?? 'Just now' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-soul-muted fw-600">No recent activity recorded.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Weekly Line Chart
        new Chart(document.getElementById('weeklyChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: @json($weekLabels),
                datasets: [{
                    label: 'Donations (Count)',
                    data: @json($weeklyDonations),
                    borderColor: '#FF8E7E',
                    backgroundColor: 'rgba(255, 142, 126, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#FF8E7E',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5], color: '#F3EDFF', drawBorder: false }, ticks: { font: { family: 'Outfit', size: 11, weight: 600 }, color: '#8E7E7E' } },
                    x: { grid: { display: false }, ticks: { font: { family: 'Outfit', size: 11, weight: 600 }, color: '#8E7E7E' } }
                }
            }
        });

        // Monthly Bar Chart
        new Chart(document.getElementById('monthlyChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Donations (Count)',
                    data: @json($monthlyDonations),
                    backgroundColor: '#6C8AE4',
                    borderRadius: 5,
                    barThickness: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { display: false }, ticks: { display: false } },
                    x: { grid: { display: false }, ticks: { font: { family: 'Outfit', size: 10, weight: 600 }, color: '#8E7E7E' } }
                }
            }
        });
    });
</script>

<style>
.ls-tight { letter-spacing: -0.03em; }
.fw-800 { font-weight: 800; }
.fw-700 { font-weight: 700; }
.fw-600 { font-weight: 600; }
.hover-bg-soul-peach:hover { background-color: var(--soul-peach); }
.ls-1 { letter-spacing: 1px; }
.bg-soft-success { background-color: #E8F5E9; }
.bg-soul-gold-soft { background-color: #FFF9E6; }
</style>
@endsection
