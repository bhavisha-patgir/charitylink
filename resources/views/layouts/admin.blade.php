<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'CharityLink') }} - Admin Portal</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --soul-white: #FFFFFF;
            --soul-bg: #F9F5F0;
            --soul-beige: #F3EDFF; 
            --soul-text-deep: #2D2D3A;
            --soul-text-muted: #6B7280;
            --soul-coral: #FF8E7E;
            --soul-peach: #FFF0ED;
            --soul-sidebar-gradient: linear-gradient(180deg, #FFFFFF 0%, #FDFBFD 100%);
            --soul-sidebar-link-hover: #FFF0ED;
            --soul-sidebar-active-bg: #FF8E7E;
            --soul-sidebar-active-text: #FFFFFF;
        }

        /* Reset & Base */
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Outfit', sans-serif;
            background-color: var(--soul-bg);
            color: var(--soul-text-deep);
            overflow-x: hidden;
        }

        /* Layout Structure - Flex Container */
        .dashboard-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar - Fixed Position 240px */
        .sidebar {
            width: 240px;
            min-width: 240px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: rgba(255, 255, 255, 0.65); /* Semi-transparent white */
            backdrop-filter: blur(15px); /* Glass effect */
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            scrollbar-width: thin;
        }

        /* Main Content - Starts immediately after 240px */
        .main-content {
            margin-left: 240px; /* Explicit spacing for fixed sidebar */
            flex: 1;
            width: calc(100% - 240px); /* Explicit width calculation */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: var(--soul-bg);
            padding: 0;
            transition: margin-left 0.3s ease, width 0.3s ease;
        }

        /* Topbar & Content Area */
        .admin-topbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 900;
            border-bottom: 1px solid rgba(0, 0, 0, 0.03);
            width: 100%;
        }

        .content-area {
            padding: 30px;
            flex-grow: 1;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
        }

        /* Components */
        .sidebar-brand {
            padding: 2rem 1.5rem;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--soul-text-deep);
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.5px;
            text-decoration: none;
        }

        .sidebar-nav {
            padding: 0 1rem;
            flex-grow: 1;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 1.25rem;
            color: #2D2D3A; /* High contrast deep text */
            font-weight: 600;
            border-radius: 14px;
            margin-bottom: 6px;
            text-decoration: none;
            transition: all 0.2s ease;
            font-size: 0.9rem;
        }

        .admin-nav-link:hover {
            background: var(--soul-sidebar-link-hover);
            color: var(--soul-coral);
            transform: translateX(4px);
        }

        .admin-nav-link.active { 
            background: var(--soul-coral); 
            color: #FFFFFF !important; 
            font-weight: 700; 
            box-shadow: 0 10px 20px rgba(255, 142, 126, 0.2); 
        }
        .admin-nav-link.active i { color: #FFFFFF !important; opacity: 1; }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(0, 0, 0, 0.03);
            margin-top: auto;
        }

        /* Cards & UI */
        .soul-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(116, 116, 116, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.01);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            width: 100%; /* Ensure cards take full available width */
        }
        
        .soul-reveal { animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1); width: 100%;}
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Responsive Behavior */
        @media (max-width: 767.98px) {
            .sidebar {
                transform: translateX(-100%);
                width: 240px;
                left: 0;
            }
            .sidebar.active {
                transform: translateX(0);
                box-shadow: 10px 0 40px rgba(0, 0, 0, 0.1);
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            .admin-topbar {
                padding: 1rem 1.5rem;
            }
            .content-area {
                padding: 20px;
            }
            .d-lg-none {
                display: block !important;
            }
        }

        /* Helpers */
        .text-soul-coral { color: var(--soul-coral); }
        .bg-soul-beige { background-color: var(--soul-beige); }
        .text-soul-muted { color: var(--soul-text-muted); }
        .bg-soul-peach { background-color: var(--soul-peach); }
        .rounded-4 { border-radius: 16px !important; }
        .shadow-sm { box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04) !important; }
        .bg-soul-lavender { background-color: var(--soul-lavender); }
        .bg-soul-coral { background-color: var(--soul-coral) !important; }
        .btn-soul-icon {
            width: 38px; height: 38px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%;
            background: white; border: 1px solid rgba(0, 0, 0, 0.05);
            color: var(--soul-text-muted);
            transition: all 0.2s;
        }
        .btn-soul-icon:hover { background: var(--soul-peach); color: var(--soul-coral); }

        /* Tables & Badges */
        .table thead th {
             background: rgba(243, 237, 255, 0.4);
             color: var(--soul-text-muted);
             font-weight: 700;
             text-transform: uppercase;
             letter-spacing: 0.5px;
             font-size: 0.75rem;
             padding: 1.2rem;
             border: none;
        }
        .table td { padding: 1.2rem; border-bottom: 1px solid rgba(0,0,0,0.03); vertical-align: middle; }
        .badge { padding: 0.6em 1em; border-radius: 10px; font-weight: 700; }
        
        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e0e0e0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #d0d0d0; }


    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <i class="fas fa-shield-halved"></i>
                <span>Charity<span class="text-soul-coral">Link</span></span>
            </div>
            
            <nav class="sidebar-nav mt-3">
                <a class="admin-nav-link {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-chart-pie"></i> Overview
                </a>
                
                <a class="admin-nav-link {{ Request::routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}">
                    <i class="fas fa-users-gear"></i> User Control
                </a>
                
                <a class="admin-nav-link {{ Request::routeIs('admin.requests') ? 'active' : '' }}" href="{{ route('admin.requests') }}">
                    <i class="fas fa-building-circle-check"></i> Foundation Approval
                </a>

                <a class="admin-nav-link {{ Request::routeIs('admin.donors') ? 'active' : '' }}" href="{{ route('admin.donors') }}">
                    <i class="fas fa-hand-holding-dollar"></i> Donor Management
                </a>
                
                <a class="admin-nav-link {{ Request::routeIs('admin.donations') ? 'active' : '' }}" href="{{ route('admin.donations') }}">
                    <i class="fas fa-receipt"></i> Donation Records
                </a>

                <a class="admin-nav-link {{ Request::routeIs('admin.campaigns') ? 'active' : '' }}" href="{{ route('admin.campaigns') }}">
                    <i class="fas fa-bullhorn"></i> Campaign / Mission Board
                </a>
                
                <a class="admin-nav-link {{ Request::routeIs('admin.logs') ? 'active' : '' }}" href="{{ route('admin.logs') }}">
                    <i class="fas fa-stream"></i> Kindness Flow
                </a>

                <a class="admin-nav-link {{ Request::routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
                    <i class="fas fa-chart-line"></i> Reports & Analytics
                </a>

                <a class="admin-nav-link {{ Request::routeIs('admin.notifications') ? 'active' : '' }}" href="{{ route('admin.notifications') }}">
                    <i class="far fa-bell"></i> Notifications
                </a>
                
                <a class="admin-nav-link {{ Request::routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </nav>

            <div class="sidebar-footer">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-nav-link logout-btn border-0 bg-transparent w-100 text-start">
                        <i class="fas fa-power-off"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Page Area -->
        <div class="main-content {{ Request::routeIs('admin.reports') ? 'reports-page-mode' : '' }}">
            <header class="admin-topbar">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn-soul-icon d-md-none" id="sidebarToggle">
                            <i class="fas fa-bars"></i>
                        </button>

                    </div>
                    


                </header>

                <main class="content-area">
                    <div class="soul-reveal active">
                        @if(session('success'))
                            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-5">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-white rounded-circle p-2 text-success shadow-sm">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <span class="fw-bold">{{ session('success') }}</span>
                                </div>
                            </div>
                        @endif
                        
                        @yield('content')
                    </div>
                </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>
