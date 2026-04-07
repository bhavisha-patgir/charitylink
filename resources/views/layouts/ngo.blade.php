<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGO Portal - CharityLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/soulful.css') }}">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: var(--soul-white); color: var(--soul-text-deep); overflow-x: hidden; }
        #wrapper { display: flex; width: 100%; align-items: stretch; }
        
        /* Premium Sidebar */
        .ngo-sidebar { 
            min-width: 280px; max-width: 280px; 
            background: rgba(255, 255, 255, 0.65); /* Semi-transparent */
            backdrop-filter: blur(15px); /* Glass effect */
            border-right: 1px solid rgba(249, 245, 240, 0.8); 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
            height: 100vh; position: sticky; top: 0; z-index: 1000;
            display: flex; flex-direction: column;
            overflow-y: auto;
            scrollbar-width: thin;
        }
        
        .sidebar-brand { 
            padding: 2.5rem 2rem; font-size: 1.6rem; font-weight: 800; 
            color: var(--soul-text-deep); letter-spacing: -0.8px; 
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar-brand i { color: var(--soul-coral); filter: drop-shadow(0 4px 6px rgba(255,142,126,0.2)); }
        
        .sidebar-nav { padding: 0 1.2rem; flex-grow: 1; }
        
        .nav-label {
            font-size: 0.75rem; font-weight: 700; color: var(--soul-text-muted);
            text-transform: uppercase; letter-spacing: 1.5px; margin: 25px 1.5rem 12px;
            opacity: 0.7;
        }

        .nav-link { 
            display: flex; align-items: center; gap: 14px; padding: 14px 1.5rem; 
            color: #4A3E3E; /* High contrast deep text */
            font-weight: 600; border-radius: 20px; 
            margin-bottom: 6px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none; font-size: 0.95rem;
        }
        
        .nav-link i { font-size: 1.15rem; transition: all 0.3s; opacity: 0.8; }
        
        .nav-link:hover { 
            background: var(--soul-sidebar-link-hover); 
            color: var(--soul-coral); 
            transform: translateX(4px);
        }
        .nav-link:hover i { transform: scale(1.1); opacity: 1; }
        
        .nav-link.active { 
            background: var(--soul-coral); 
            color: #FFFFFF !important; 
            font-weight: 700; 
            box-shadow: 0 10px 20px rgba(255, 142, 126, 0.2); 
        }
        .nav-link.active i { color: #FFFFFF !important; opacity: 1; }

        /* Bottom Profile Section */
        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid var(--soul-beige);
            margin-top: auto;
        }
        
        .logout-btn {
            color: #FF5A5A !important;
            opacity: 0.8;
        }
        .logout-btn:hover {
            background: #FFF5F5 !important;
            opacity: 1;
            transform: translateX(0) !important;
        }

        /* Topbar & Content */
        .ngo-topbar { 
            background: rgba(255, 255, 255, 0.8); 
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--soul-beige); 
            padding: 1.25rem 2.5rem; 
            display: flex; align-items: center; justify-content: space-between; 
            position: sticky; top: 0; z-index: 999;
        }
        
        #page-content-wrapper { flex: 1; min-width: 0; background: var(--soul-white); }
        
        @media (max-width: 991.98px) {
            .ngo-sidebar { margin-left: -280px; position: fixed; height: 100vh; }
            .ngo-sidebar.active { margin-left: 0; box-shadow: 20px 0 60px rgba(0,0,0,0.08); }
        }
    </style>
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <aside class="ngo-sidebar" id="sidebar">
            <div class="sidebar-brand">
                <i class="fas fa-hand-holding-heart"></i>
                <span>Charity<span class="text-soul-coral">Link</span></span>
            </div>
            
            <nav class="sidebar-nav">
                <p class="nav-label">Core</p>
                <a href="{{ route('ngo.dashboard') }}" class="nav-link {{ request()->routeIs('ngo.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
                
                <p class="nav-label">Collections</p>
                <a href="{{ route('ngo.donations.index') }}" class="nav-link {{ request()->routeIs('ngo.donations.index') ? 'active' : '' }}">
                    <i class="fas fa-search-location"></i> Browse Impacts
                </a>
                <a href="{{ route('ngo.donations.incoming') }}" class="nav-link {{ request()->routeIs('ngo.donations.incoming') ? 'active' : '' }}">
                    <i class="fas fa-heart-circle-check"></i> Incoming Kindness
                </a>
                
                <p class="nav-label">Resources</p>
                <a href="{{ route('ngo.inventory.index') }}" class="nav-link {{ request()->routeIs('ngo.inventory.index') ? 'active' : '' }}">
                    <i class="fas fa-boxes-stacked"></i> Inventory
                </a>
                <a href="{{ route('ngo.volunteers.index') }}" class="nav-link {{ request()->routeIs('ngo.volunteers.index') ? 'active' : '' }}">
                    <i class="fas fa-user-group"></i> Hero Volunteers
                </a>
                
                <p class="nav-label">Insights</p>
                <a href="{{ route('ngo.delivery.status') }}" class="nav-link {{ request()->routeIs('ngo.delivery.status') ? 'active' : '' }}">
                    <i class="fas fa-map-location-dot"></i> Kindness Journey
                </a>
                <a href="{{ route('ngo.reports.index') }}" class="nav-link {{ request()->routeIs('ngo.reports.index') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Impact Reports
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="{{ route('ngo.profile.edit') }}" class="nav-link mb-3 {{ request()->routeIs('ngo.profile.edit') ? 'active' : '' }}">
                    <i class="fas fa-gear"></i> Settings
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link logout-btn border-0 bg-transparent w-100 text-start">
                        <i class="fas fa-power-off"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main id="page-content-wrapper">
            <header class="ngo-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn-soul-icon d-lg-none" id="menu-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="search-box d-none d-md-block">
                        <div class="input-group" style="width: 300px;">
                            <span class="input-group-text bg-soul-beige border-0 rounded-start-pill ps-4"><i class="fas fa-search text-soul-muted small"></i></span>
                            <input type="text" class="form-control bg-soul-beige border-0 rounded-end-pill py-2" placeholder="Search kindness...">
                        </div>
                    </div>
                </div>
                
                <div class="d-flex align-items-center gap-4">
                    @php
                        $unreadCount = \App\Models\Notification::where('user_id', Auth::id())->where('is_read', false)->count();
                    @endphp
                    <a href="{{ route('ngo.notifications') }}" class="btn-soul-icon position-relative">
                        <i class="far fa-bell"></i>
                        @if($unreadCount > 0)
                            <span class="position-absolute translate-middle badge rounded-pill bg-soul-coral border border-2 border-white" style="top: 10px; right: -5px; font-size: 0.6rem;">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </a>
                    <div class="d-flex align-items-center gap-3 ps-3 border-start" style="border-color: var(--soul-beige) !important;">
                        <div class="text-end d-none d-sm-block">
                            <h6 class="mb-0 fw-bold text-soul-deep">{{ Auth::user()->name }}</h6>
                            <small class="text-soul-muted fw-600" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">NGO Partner</small>
                        </div>
                        <a href="{{ route('ngo.profile.edit') }}" class="text-decoration-none">
                            <div class="position-relative">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=FDF2F0&color=FF8E7E" class="rounded-circle shadow-sm p-1 bg-white border" width="45">
                                <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-2 border-white rounded-circle"></span>
                            </div>
                        </a>
                    </div>
                </div>
            </header>

            <div class="p-4 p-lg-5 soul-reveal active">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-5 animate__animated animate__fadeIn">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("menu-toggle").addEventListener("click", function() {
            document.getElementById("sidebar").classList.toggle("active");
        });
    </script>
    @stack('scripts')
    @stack('modals')
</body>
</html>
