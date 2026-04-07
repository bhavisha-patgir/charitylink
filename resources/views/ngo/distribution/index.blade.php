@extends('layouts.ngo')

@section('content')
<div class="soul-reveal active">
    <!-- Header Section -->
    <div class="mb-5 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
        <div>
            <h2 class="fw-bold mb-1 text-soul-deep">Kindness <span class="text-soul-coral">Journeys</span></h2>
            <p class="text-soul-muted mb-0">Track and commemorate the final steps of each resource as it reaches those in need.</p>
        </div>
        <button class="btn btn-soul-primary px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#logDistributionModal">
            <i class="fas fa-plus-circle me-2"></i> Log New Journey
        </button>
    </div>

    <!-- Table Container -->
    <div class="soul-card border-0 shadow-sm overflow-hidden mb-5">
        <div class="p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row gap-4 align-items-md-center justify-content-between mb-5">
                <div class="soul-input-group m-0 flex-grow-1" style="max-width: 450px;">
                    <i class="fas fa-magnifying-glass text-soul-muted"></i>
                    <input type="text" class="form-control soul-input shadow-none" placeholder="Search the journeys...">
                </div>
                <div class="d-flex gap-3">
                    <div class="soul-input-group m-0" style="width: 180px;">
                        <input type="date" class="form-control soul-input shadow-none border-0">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table soul-table align-middle">
                    <thead>
                        <tr class="text-soul-muted small fw-700 text-uppercase letter-spacing-1">
                            <th class="ps-0">Journey ID</th>
                            <th>Resource</th>
                            <th>Quantum</th>
                            <th>Destined For</th>
                            <th>Moment</th>
                            <th class="text-end pe-0">Evidence</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($history as $log)
                        <tr>
                            <td class="ps-0 fw-bold text-soul-deep">#JOURNEY-{{ str_pad($log->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: var(--soul-beige); color: var(--soul-coral);">
                                        <i class="fas fa-box-open small"></i>
                                    </div>
                                    <span class="fw-bold text-soul-deep text-capitalize">{{ $log->item_name }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-soul-deep">{{ $log->quantity }}</span> 
                                <span class="text-soul-muted small">units</span>
                            </td>
                            <td>
                                <div class="fw-bold text-soul-deep">{{ $log->distributed_to }}</div>
                                <span class="text-soul-muted small italic">Direct Handover</span>
                            </td>
                            <td><span class="text-soul-muted small">{{ $log->distribution_date->format('M d, Y') }}</span></td>
                            <td class="text-end pe-0">
                                <button class="btn btn-soul-icon shadow-none" title="View Impact Proof" 
                                    style="width: 36px; height: 36px; background: var(--soul-peach); color: var(--soul-coral);"
                                    data-bs-toggle="modal" data-bs-target="#evidenceModal{{ $log->id }}">
                                    <i class="fas fa-file-signature small"></i>
                                </button>
                            </td>
                        </tr>

                        @push('modals')
                        <!-- Impact Evidence Certificate Modal -->
                        <div class="modal fade" id="evidenceModal{{ $log->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 shadow-premium rounded-5 overflow-hidden">
                                    <div class="certificate-container p-5 position-relative bg-white" style="border: 15px solid var(--soul-beige);">
                                        <div class="certificate-border" style="border: 2px solid var(--soul-coral); padding: 40px; border-radius: 20px;">
                                            <div class="text-center mb-5">
                                                <div class="soul-brand-icon mb-4">
                                                    <i class="fas fa-hand-holding-heart fa-3x text-soul-coral"></i>
                                                </div>
                                                <h1 class="fw-800 text-soul-deep mb-2 ls-tight">CERTIFICATE of <span class="text-soul-coral">KINDNESS</span></h1>
                                                <p class="text-soul-muted fw-600 text-uppercase letter-spacing-2">Impact Verification • #{{ str_pad($log->id, 5, '0', STR_PAD_LEFT) }}</p>
                                            </div>

                                            <div class="certificate-body text-center mb-5 mt-5">
                                                <p class="fs-5 text-soul-deep mb-4">This digital certificate commemorates a moment of significant impact.</p>
                                                
                                                <h2 class="fw-bold text-soul-deep mb-4">
                                                    {{ $log->quantity }} Units of {{ strtoupper($log->item_name) }}
                                                </h2>
                                                
                                                <p class="fs-5 text-soul-deep">were successfully delivered with care to</p>
                                                <h3 class="fw-bold text-soul-coral mb-5">{{ $log->distributed_to }}</h3>
                                                
                                                <p class="text-soul-muted small">Distributed on {{ $log->distribution_date->format('F d, Y') }}</p>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-end mt-5 pt-4">
                                                <div class="signature-box text-center" style="width: 150px;">
                                                    <div class="signature-line mb-2" style="border-top: 2px solid var(--soul-beige);"></div>
                                                    <p class="text-soul-muted small fw-bold mb-0">Authorized NGO</p>
                                                    <p class="text-soul-deep fw-600 small">{{ Auth::user()->name }}</p>
                                                </div>
                                                <div class="seal-box">
                                                    <div class="impact-seal rounded-circle border-0 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: var(--soul-peach); color: var(--soul-coral);">
                                                        <i class="fas fa-certificate fa-3x opacity-50"></i>
                                                        <span class="position-absolute fw-800 small text-uppercase" style="font-size: 0.6rem;">Verified</span>
                                                    </div>
                                                </div>
                                                <div class="signature-box text-center" style="width: 150px;">
                                                    <div class="signature-line mb-2" style="border-top: 2px solid var(--soul-beige);"></div>
                                                    <p class="text-soul-muted small fw-bold mb-0">CharityLink Network</p>
                                                    <img src="{{ asset('img/logo-small.png') }}" alt="" width="60" class="opacity-50">
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 m-4" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-footer border-0 p-4 bg-light d-flex justify-content-center">
                                        <button class="btn btn-soul px-5" onclick="window.print()"><i class="fas fa-print me-2"></i> Download / Print Impact Report</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endpush
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="mb-4 opacity-25">
                                    <i class="fas fa-map-location-dot fa-5x text-soul-beige"></i>
                                </div>
                                <h5 class="fw-bold text-soul-deep">A Journey Unbegun</h5>
                                <p class="text-soul-muted mx-auto" style="max-width: 400px;">No distribution logs have been recorded yet. Every small step counts towards a larger change.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($history->hasPages())
            <div class="mt-5 soul-pagination">
                {{ $history->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

@push('modals')
<!-- Enhanced Log Distribution Modal -->
<div class="modal fade" id="logDistributionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="p-5">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <h4 class="fw-bold text-soul-deep mb-0">Log <span class="text-soul-coral">Impact</span></h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <form action="{{ route('ngo.distribution.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Source Sanctuary Item</label>
                        <div class="soul-input-group m-0 p-1">
                            <select name="item_name" class="form-select soul-input shadow-none border-0">
                                <option value="">Choose your contribution...</option>
                                <option value="rice">Rice (120 units available)</option>
                                <option value="wheat">Wheat (45 units available)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Destined For</label>
                        <div class="soul-input-group m-0 p-1">
                            <i class="fas fa-location-dot text-soul-muted"></i>
                            <input type="text" name="distributed_to" class="form-control soul-input shadow-none border-0" placeholder="e.g. Hope Community Shelter" required>
                        </div>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-6">
                            <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Quantum</label>
                            <div class="soul-input-group m-0 p-1">
                                <i class="fas fa-cubes text-soul-muted"></i>
                                <input type="number" name="quantity" class="form-control soul-input shadow-none border-0" value="1" min="1">
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="text-soul-muted small fw-700 text-uppercase d-block mb-2" style="font-size: 0.65rem;">Moment</label>
                            <div class="soul-input-group m-0 p-1">
                                <i class="fas fa-calendar-alt text-soul-muted"></i>
                                <input type="date" name="distribution_date" class="form-control soul-input shadow-none border-0" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-soul-primary py-3">Commit Journey to Records</button>
                        <button type="button" class="btn btn-soul-outline py-3" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endpush

<style>
    .soul-table { border-collapse: separate; border-spacing: 0 10px; }
    .soul-table thead th { border: none; }
    .soul-table tbody td { border: none; padding-top: 15px; padding-bottom: 15px; }
    .btn-soul-icon {
        width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;
        border-radius: 12px; transition: all 0.3s ease;
        text-decoration: none; border: none;
    }
    .btn-soul-icon:hover { transform: translateY(-3px); }

    @media print {
        body * { visibility: hidden; }
        .modal.show, .modal.show * { visibility: visible; }
        .modal.show { position: absolute; left: 0; top: 0; width: 100%; }
        .btn-close, .modal-footer { display: none !important; }
        .modal-content { border: none !important; box-shadow: none !important; }
        .certificate-container { 
            -webkit-print-color-adjust: exact !important; 
            print-color-adjust: exact !important;
            border: 15px solid #F9F5F0 !important; /* Hardcoded beige for print */
        }
        .certificate-border {
            border: 2px solid #FF8E7E !important; /* Hardcoded coral for print */
        }
        .text-soul-coral { color: #FF8E7E !important; }
    }
</style>
@endsection
