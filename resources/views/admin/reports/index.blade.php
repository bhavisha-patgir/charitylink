@extends('layouts.admin')

@section('page_title', 'Analytics & Reports')

@section('content')
<div class="reports-intelligence-hub soul-reveal active">
    <!-- Header with Action -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-800 mb-0 ls-tight">Intelligence Hub</h3>
            <p class="text-soul-muted small fw-500 mb-0">Deciphering the patterns of kindness to amplify our mission.</p>
        </div>
        <button onclick="window.print()" class="btn btn-soul-outline py-2 px-4 shadow-none border-1" style="font-size: 0.8rem; font-weight: 800;">
            <i class="fas fa-file-export me-2 opacity-50"></i>GENERATE INTEL DIGEST
        </button>
    </div>

    <!-- Header KPI Strip -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="soul-card p-4 border-0 d-flex align-items-center gap-3 glass-card">
                <div class="bg-soul-lavender p-3 rounded-4 text-primary shadow-sm">
                    <i class="fas fa-heart-pulse fs-4"></i>
                </div>
                <div>
                    <h6 class="text-soul-muted fw-700 small text-uppercase ls-1 mb-1">Total Impact</h6>
                    <h3 class="fw-800 mb-0">{{ number_format($kpis['total_impact']) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="soul-card p-4 border-0 d-flex align-items-center gap-3 glass-card">
                <div class="bg-soul-peach p-3 rounded-4 text-soul-coral shadow-sm">
                    <i class="fas fa-handshake fs-4"></i>
                </div>
                <div>
                    <h6 class="text-soul-muted fw-700 small text-uppercase ls-1 mb-1">Active Partners</h6>
                    <h3 class="fw-800 mb-0">{{ number_format($kpis['active_partners']) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="soul-card p-4 border-0 d-flex align-items-center gap-3 glass-card">
                <div class="bg-soul-green-soft p-3 rounded-4 text-success shadow-sm" style="background: #E8F5E9;">
                    <i class="fas fa-check-double fs-4"></i>
                </div>
                <div>
                    <h6 class="text-soul-muted fw-700 small text-uppercase ls-1 mb-1">Mission Success</h6>
                    <h3 class="fw-800 mb-0">{{ number_format($kpis['mission_success']) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="soul-card p-4 border-0 d-flex align-items-center gap-3 glass-card">
                <div class="bg-soul-gold-soft p-3 rounded-4 text-soul-gold shadow-sm">
                    <i class="fas fa-users-rays fs-4"></i>
                </div>
                <div>
                    <h6 class="text-soul-muted fw-700 small text-uppercase ls-1 mb-1">Community Reach</h6>
                    <h3 class="fw-800 mb-0">{{ number_format($kpis['community_reach']) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Trend Visualization -->
    <div class="soul-card p-4 border-0 mb-5 glass-card overflow-hidden">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-800 text-soul-deep mb-1">Impact Velocity</h5>
                <p class="text-soul-muted small fw-600 mb-0">Donation frequency trends across the current year</p>
            </div>
            <div class="badge bg-soul-beige text-primary px-3 py-2 fw-800">2026 INTELLIGENCE</div>
        </div>
        <div style="height: 380px;">
            <canvas id="impactTrendChart"></canvas>
        </div>
    </div>

    <!-- Secondary Intelligence Grid -->
    <div class="row g-4 mb-5">
        <!-- Categories -->
        <div class="col-lg-6">
            <div class="soul-card p-4 h-100 border-0 glass-card">
                <h6 class="fw-800 text-soul-deep mb-4">Vital Category Distribution</h6>
                <div style="height: 300px;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
        <!-- Status -->
        <div class="col-lg-6">
            <div class="soul-card p-4 h-100 border-0 glass-card">
                <h6 class="fw-800 text-soul-deep mb-4">Institutional Fulfillment Status</h6>
                <div class="d-flex align-items-center justify-content-center h-100" style="min-height: 250px;">
                    <div style="width: 250px; height: 250px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Performers Row -->
    <div class="row g-4">
        <!-- Top NGOs -->
        <div class="col-md-6">
            <div class="soul-card border-0 overflow-hidden glass-card">
                <div class="p-4 border-bottom bg-soul-beige bg-opacity-30">
                    <h6 class="fw-800 mb-0">Luminous Partners (Top NGOs)</h6>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 text-nowrap">
                        <tbody class="border-top-0">
                            @forelse($topNgos as $ngo)
                            <tr class="hover-bg-soul-peach transition-all border-0">
                                <td class="ps-4 border-0">
                                    <div class="fw-800 text-soul-deep small">{{ $ngo->ngo->name ?? 'Arcane Guardian' }}</div>
                                    <small class="text-soul-muted fw-600 ls-1" style="font-size: 0.65rem;">VERIFIED INSTITUTION</small>
                                </td>
                                <td class="text-end pe-4 border-0">
                                    <span class="badge bg-soul-lavender text-primary rounded-pill px-3 py-2 fw-800" style="font-size: 0.7rem;">{{ $ngo->requests }} REQUESTS</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="text-center py-4 text-soul-muted small fw-600">No partner data available</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Top Volunteers -->
        <div class="col-md-6">
            <div class="soul-card border-0 overflow-hidden glass-card">
                <div class="p-4 border-bottom bg-soul-peach bg-opacity-30">
                    <h6 class="fw-800 mb-0">Sanctuary Champions (Volunteers)</h6>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 text-nowrap">
                        <tbody class="border-top-0">
                            @forelse($activeVolunteers as $vol)
                            <tr class="hover-bg-soul-peach transition-all border-0">
                                <td class="ps-4 border-0">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-soul-gold-soft text-soul-gold rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 0.7rem;">
                                            <i class="fas fa-medal"></i>
                                        </div>
                                        <div>
                                            <div class="fw-800 text-soul-deep small">{{ $vol->volunteer->user->name ?? 'Silent Hero' }}</div>
                                            <small class="text-soul-muted fw-600" style="font-size: 0.65rem;">MISSION EXPERT</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end pe-4 border-0">
                                    <span class="badge bg-soul-gold-soft text-soul-gold rounded-pill px-3 py-2 fw-800" style="font-size: 0.7rem;">{{ $vol->tasks }} MISSIONS</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="text-center py-4 text-soul-muted small fw-600">No guardian data available</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.reports-page-mode .content-area {
    padding: 30px !important;
    margin-left: 0 !important;
    max-width: none !important;
}

.reports-page-mode .soul-reveal {
    width: 100% !important;
    transform: none !important;
    padding: 0 !important;
    margin: 0 !important;
}

.glass-card {
    background: rgba(255, 255, 255, 0.8) !important;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.5) !important;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03) !important;
}

.fw-800 { font-weight: 800; }
.ls-1 { letter-spacing: 1px; }
.text-soul-gold { color: #D4A017; }
.bg-soul-gold-soft { background-color: #FFF9E6; }
.hover-bg-soul-peach:hover { background-color: var(--soul-peach); }
.transition-all { transition: all 0.3s ease; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const trendData = @json($monthlyTrend);
        const typeData = @json($donationsByType);
        const statusData = @json($donationsByStatus);

        // Gradient for Trend Chart
        const ctx = document.getElementById('impactTrendChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(255, 142, 126, 0.2)');
        gradient.addColorStop(1, 'rgba(255, 142, 126, 0)');

        // Impact Trend Area Chart
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: trendData.map(d => d.month),
                datasets: [{
                    label: 'Donations',
                    data: trendData.map(d => d.total),
                    borderColor: '#FF8E7E',
                    borderWidth: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#FF8E7E',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 9,
                    tension: 0.4,
                    fill: true,
                    backgroundColor: gradient
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.03)' }, ticks: { font: { family: 'Outfit', weight: '700' } } },
                    x: { grid: { display: false }, ticks: { font: { family: 'Outfit', weight: '700' } } }
                }
            }
        });

        // Category Bar Chart
        new Chart(document.getElementById('categoryChart'), {
            type: 'bar',
            data: {
                labels: typeData.map(d => d.resource_type.toUpperCase()),
                datasets: [{
                    data: typeData.map(d => d.total),
                    backgroundColor: '#6C8AE4',
                    borderRadius: 12,
                    barThickness: 25
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { display: false },
                    x: { grid: { display: false }, ticks: { font: { family: 'Outfit', weight: '700', size: 10 } } }
                }
            }
        });

        // Status Doughnut
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: statusData.map(d => d.donation_status.toUpperCase()),
                datasets: [{
                    data: statusData.map(d => d.total),
                    backgroundColor: ['#FFB800', '#7ED6C1', '#FF8E7E', '#6C8AE4'],
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: {
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, font: { family: 'Outfit', weight: '700', size: 10 } } }
                }
            }
        });
    });
</script>
@endsection
