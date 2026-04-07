@extends('layouts.ngo')

@section('content')
<div class="soul-reveal active">
    <!-- Print-Only Professional Header -->
    <div class="d-none d-print-block">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-4 mb-5">
            <div>
                <h1 class="fw-800 text-soul-deep mb-1" style="font-size: 2.2rem; letter-spacing: -1px;">CHARITY<span class="text-soul-coral">LINK</span></h1>
                <p class="text-soul-muted small fw-bold mb-0 text-uppercase letter-spacing-2">Official Impact Assessment & Verification</p>
            </div>
            <div class="text-end">
                <h4 class="fw-bold text-soul-deep mb-0">{{ Auth::user()->name }}</h4>
                <p class="text-soul-muted small mb-0 fw-600">Verification ID: CL-NGO-{{ Auth::id() }}</p>
                <p class="text-soul-muted small mb-0">Issued: {{ date('F d, Y') }}</p>
            </div>
        </div>
        
        <div class="text-center my-5 py-4">
            <h2 class="fw-800 text-soul-deep mb-2" style="font-size: 2.5rem;">ANNUAL IMPACT <span class="text-soul-coral">REPORT</span></h2>
            <p class="text-soul-muted">Performance stewardship and resource distribution analysis for the current cycle.</p>
            <div class="mx-auto" style="width: 120px; height: 4px; background: var(--soul-coral); border-radius: 10px;"></div>
        </div>
    </div>

    <!-- Header Section (Screen Only) -->
    <div class="mb-5 d-print-none">
        <h2 class="fw-bold mb-1 text-soul-deep">Impact <span class="text-soul-coral">Echoes</span></h2>
        <p class="text-soul-muted mb-0">Witness the ripple effects of your organization's dedication and resource stewardship.</p>
    </div>

    <!-- Stat Cards / Print Metrics Bar -->
    <div class="row g-4 mb-5 print-metrics-row">
        <div class="col-md-4">
            <div class="soul-card border-0 shadow-sm overflow-hidden h-100 print-stat-box">
                <div class="p-4 p-md-5 text-center">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-4 d-print-none" style="width: 50px; height: 50px; background: rgba(var(--soul-coral-rgb), 0.1); color: var(--soul-coral);">
                        <i class="fas fa-hand-holding-heart fs-4"></i>
                    </div>
                    <h6 class="text-soul-muted small fw-700 text-uppercase mb-2 mb-print-1">Sanctuary Growth</h6>
                    <h2 class="display-6 fw-bold text-soul-deep mb-3 mb-print-0 text-print-primary" style="font-size: 3rem;">{{ $reports['total_received'] }}</h2>
                    <p class="text-soul-muted small mb-0">Total resources received</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="soul-card border-0 shadow-sm overflow-hidden h-100 print-stat-box">
                <div class="p-4 p-md-5 text-center">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-4 d-print-none" style="width: 50px; height: 50px; background: var(--soul-peach); color: var(--soul-deep);">
                        <i class="fas fa-truck-ramp-box fs-4"></i>
                    </div>
                    <h6 class="text-soul-muted small fw-700 text-uppercase mb-2 mb-print-1">Direct Impact</h6>
                    <h2 class="display-6 fw-bold text-soul-deep mb-3 mb-print-0 text-print-primary" style="font-size: 3rem;">{{ $reports['total_distributed'] }}</h2>
                    <p class="text-soul-muted small mb-0">Resources distributed</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="soul-card border-0 shadow-sm overflow-hidden h-100 print-stat-box">
                <div class="p-4 p-md-5 text-center">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-4 d-print-none" style="width: 50px; height: 50px; background: var(--soul-beige); color: var(--soul-coral);">
                        <i class="fas fa-hourglass-half fs-4"></i>
                    </div>
                    <h6 class="text-soul-muted small fw-700 text-uppercase mb-2 mb-print-1">Active Journeys</h6>
                    <h2 class="display-6 fw-bold text-soul-deep mb-3 mb-print-0 text-print-primary" style="font-size: 3rem;">{{ $reports['pending'] }}</h2>
                    <p class="text-soul-muted small mb-0">Pending impact missions</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Summary -->
    <div class="soul-card border-0 shadow-sm overflow-hidden mb-5">
        <div class="p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row gap-4 align-items-md-center justify-content-between mb-5">
                <h4 class="fw-bold text-soul-deep mb-0">Impact Distribution <span class="text-soul-muted small fw-500 ms-2">(Monthly Summary)</span></h4>
                <div class="d-flex gap-3 d-print-none">
                    <div class="soul-input-group m-0" style="width: 140px;">
                        <select class="form-select soul-input shadow-none border-0">
                            <option value="2026">2026</option>
                            <option value="2025">2025</option>
                        </select>
                    </div>
                    <button class="btn btn-soul-outline px-4" onclick="window.print()"><i class="fas fa-file-pdf me-2"></i> Export Portal</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table soul-table align-middle">
                    <thead>
                        <tr class="text-soul-muted small fw-700 text-uppercase letter-spacing-1">
                            <th class="ps-0 border-print-bottom">Moon Cycle</th>
                            <th class="border-print-bottom">Incoming</th>
                            <th class="border-print-bottom">Distributed</th>
                            <th class="border-print-bottom">Efficiency Ratio</th>
                            <th class="text-end pe-0 border-print-bottom">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-0">
                                <span class="fw-bold text-soul-deep">February 2026</span>
                            </td>
                            <td><span class="text-soul-deep fw-medium">24 units</span></td>
                            <td><span class="text-soul-deep fw-medium">18 units</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-3" style="width: 120px;">
                                    <div class="progress flex-grow-1 rounded-pill d-print-none" style="height: 6px; background: var(--soul-beige);">
                                        <div class="progress-bar" style="width: 75%; background: var(--soul-coral); border-radius: 50px;"></div>
                                    </div>
                                    <span class="small fw-700 text-soul-deep">75%</span>
                                </div>
                            </td>
                            <td class="text-end pe-0">
                                <span class="badge px-3 py-2 rounded-pill status-badge-print" style="background: #ECFDF5; color: #059669; font-size: 0.65rem; font-weight: 700;">PROSPERING</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-0">
                                <span class="fw-bold text-soul-muted text-print-deep">January 2026</span>
                            </td>
                            <td><span class="text-soul-muted text-print-deep">42 units</span></td>
                            <td><span class="text-soul-muted text-print-deep">40 units</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-3" style="width: 120px;">
                                    <div class="progress flex-grow-1 rounded-pill d-print-none" style="height: 6px; background: var(--soul-beige);">
                                        <div class="progress-bar" style="width: 95%; background: var(--soul-deep); border-radius: 50px;"></div>
                                    </div>
                                    <span class="small fw-700 text-soul-muted text-print-deep">95%</span>
                                </div>
                            </td>
                            <td class="text-end pe-0">
                                <span class="badge px-3 py-2 rounded-pill status-badge-print" style="background: var(--soul-beige); color: var(--soul-deep); font-size: 0.65rem; font-weight: 700;">HARMONIOUS</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Print Signature Section -->
            <div class="d-none d-print-block mt-5 pt-5">
                <div class="row pt-5 mt-5">
                    <div class="col-6">
                        <div style="border-top: 2.5px solid var(--soul-deep); width: 220px; padding-top: 15px;">
                            <p class="text-soul-muted small fw-bold mb-0 text-uppercase letter-spacing-1">Executive Certification</p>
                            <p class="text-soul-deep fw-800 mb-0" style="font-size: 1.1rem;">{{ Auth::user()->name }}</p>
                        </div>
                    </div>
                    <div class="col-6 text-end">
                        <div class="d-inline-block text-start" style="border-top: 2.5px solid var(--soul-deep); width: 220px; padding-top: 15px;">
                            <p class="text-soul-muted small fw-bold mb-0 text-uppercase letter-spacing-1">Network Validation</p>
                            <p class="text-soul-deep fw-800 mb-0" style="font-size: 1.1rem;">CharityLink Registry</p>
                        </div>
                    </div>
                </div>
                <div class="mt-5 pt-5 text-center">
                    <p class="text-soul-muted small" style="opacity: 0.6;">This report is a certified extract from the CharityLink Impact Ledger. <br> Every heart touched, every life changed.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root { --soul-coral-rgb: 235, 126, 92; }
    .soul-table { border-collapse: separate; border-spacing: 0 10px; }
    .soul-table thead th { border: none; }
    .soul-table tbody td { border: none; padding-top: 15px; padding-bottom: 15px; }

    @media print {
        @page { size: auto; margin: 15mm; }
        body { background: #fff !important; margin: 0; padding: 0; }
        
        /* Aggressive Suppression of Portal UI */
        .ngo-sidebar, .ngo-topbar, #sidebar, .sidebar, .top-navbar, .ngo-topbar, .btn-soul-icon, .search-box, 
        .footer, .btn-soul-outline, .soul-input-group, .d-print-none, #menu-toggle { 
            display: none !important; 
            height: 0 !important;
            width: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        #page-content-wrapper, .main-content { 
            margin: 0 !important; 
            padding: 0 !important; 
            width: 100% !important; 
            background: white !important;
            box-shadow: none !important;
        }

        .soul-reveal { padding: 0 !important; margin: 0 !important; }

        .soul-card { 
            border: 1px solid #e0e0e0 !important; 
            box-shadow: none !important; 
            margin-bottom: 2rem !important;
            background: transparent !important;
        }

        .print-stat-box {
            padding: 1.5rem !important;
        }

        .text-print-primary { color: var(--soul-coral) !important; font-weight: 800 !important; }
        .text-print-deep { color: var(--soul-deep) !important; }
        .border-print-bottom { border-bottom: 2.5px solid #000 !important; }
        .status-badge-print { 
            border: 1.5px solid #000 !important; 
            background: transparent !important; 
            color: #000 !important; 
            text-transform: uppercase !important;
            letter-spacing: 1px !important;
        }
        
        /* Force color display */
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        
        h2 { font-size: 2.2rem !important; }
        .display-6 { font-size: 2.8rem !important; }
    }
</style>
@endsection
