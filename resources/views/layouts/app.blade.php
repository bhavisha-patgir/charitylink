<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CharityLink') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/soulful.css') }}">

    <style>
        /* Global Navigation & Transitions */
        .navbar-soul {
            background: rgba(255, 255, 255, 0.6) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            padding: 1.2rem 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .navbar-soul.scrolled {
            padding: 0.8rem 0;
            background: rgba(255, 255, 255, 0.85) !important;
            box-shadow: var(--soul-shadow-soft);
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--soul-text-deep) !important;
            font-size: 1.6rem;
            letter-spacing: -0.8px;
            display: flex;
            align-items: center;
        }

        .brand-heart {
            color: var(--soul-coral);
            margin-right: 8px;
            filter: drop-shadow(0 2px 4px rgba(255, 142, 126, 0.3));
        }

        .nav-link {
            font-weight: 600;
            color: var(--soul-text-muted) !important;
            margin: 0 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--soul-coral);
            transition: all 0.3s ease;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .nav-link:hover::after, .nav-link.active::after {
            width: 20px;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--soul-text-deep) !important;
        }

        /* Footer Redesign */
        .footer-soul {
            background-color: var(--soul-white);
            border-top: 1px solid var(--soul-peach);
            padding: 100px 0 40px;
            color: var(--soul-text-muted);
            position: relative;
        }

        .footer-soul::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: var(--soul-beige);
            border-bottom-left-radius: 100%;
            border-bottom-right-radius: 100%;
            transform: translateY(-99%);
        }

        .footer-title {
            font-weight: 800;
            color: var(--soul-text-deep);
            margin-bottom: 1.8rem;
            font-size: 1.2rem;
        }

        .footer-link {
            color: var(--soul-text-muted);
            text-decoration: none;
            display: block;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .footer-link:hover {
            color: var(--soul-coral);
            transform: translateX(5px);
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--soul-beige);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--soul-text-deep);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-link:hover {
            background: var(--soul-coral);
            color: white;
            transform: translateY(-3px);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-soul fixed-top">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="fas fa-heart-circle-bolt brand-heart"></i>CharityLink
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('about') ? 'active' : '' }}" href="{{ url('/about') }}">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a>
                        </li>
                    </ul>
                    
                    <ul class="navbar-nav ms-lg-4 align-items-center">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Sign In</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link btn-soul-primary ms-2" href="{{ route('register') }}">Join Movement</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle fw-bold text-soul-deep" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-2 soul-glass" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item rounded-3 px-3 py-2" href="{{ route('dashboard') }}">
                                        <i class="fas fa-gauge me-2 text-soul-coral"></i> Dashboard
                                    </a>
                                    <hr class="dropdown-divider">
                                    <a class="dropdown-item rounded-3 px-3 py-2 text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main style="padding-top: 100px;">
            @yield('content')
        </main>

        <footer class="footer-soul mt-auto">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-4">
                        <h5 class="footer-title">CharityLink</h5>
                        <p class="mb-4">
                            Kindness is the language which the deaf can hear and the blind can see. We bridge the gap between hearts.
                        </p>
                        <div class="d-flex gap-3">
                            <a href="https://twitter.com" target="_blank" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="https://facebook.com" target="_blank" class="social-link"><i class="fab fa-facebook"></i></a>
                            <a href="https://instagram.com" target="_blank" class="social-link"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <h5 class="footer-title">Platform</h5>
                        <a href="{{ url('/') }}" class="footer-link">Home</a>
                        <a href="{{ url('/about') }}" class="footer-link">About Us</a>
                        <a href="{{ url('/contact') }}" class="footer-link">Contact</a>
                    </div>
                    <div class="col-lg-2 col-6">
                        <h5 class="footer-title">Community</h5>
                        <a href="{{ route('register') }}?role=donor" class="footer-link">Donors</a>
                        <a href="{{ route('register') }}?role=ngo" class="footer-link">NGO Partners</a>
                        <a href="{{ route('register') }}?role=volunteer" class="footer-link">Volunteers</a>
                    </div>
                    <div class="col-lg-4">
                        <h5 class="footer-title">Impact Newsletter</h5>
                        <p class="small text-soul-muted">Receive stories of hope and kindness every week.</p>
                        <form id="newsletterForm" class="input-group">
                            @csrf
                            <input type="email" name="email" id="newsletterEmail" class="form-control border-0 bg-light rounded-start-pill px-4" placeholder="Email address" required>
                            <button class="btn btn-soul-primary rounded-pill rounded-start-0 px-4" type="submit">Join</button>
                        </form>
                        <div id="newsletterMessage" class="small mt-2 fw-600" style="display: none;"></div>
                    </div>
                </div>
                <div class="text-center pt-5 mt-5 border-top border-light-subtle">
                    <p class="small mb-0 text-soul-muted">&copy; {{ date('Y') }} CharityLink. Made with ♥ for humanity.</p>
                </div>
            </div>
        </footer>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Newsletter Subscription Handler
        document.getElementById('newsletterForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const email = document.getElementById('newsletterEmail').value;
            const msgDiv = document.getElementById('newsletterMessage');
            const submitBtn = form.querySelector('button');

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            fetch("{{ route('newsletter.subscribe') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ email: email })
            })
            .then(response => response.json())
            .then(data => {
                msgDiv.style.display = 'block';
                if (data.message) {
                    msgDiv.className = 'small mt-2 fw-700 text-success';
                    msgDiv.innerHTML = '<i class="fas fa-check-circle me-1"></i> ' + data.message;
                    form.reset();
                } else {
                    msgDiv.className = 'small mt-2 fw-700 text-danger';
                    msgDiv.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> Error occurred.';
                }
            })
            .catch(error => {
                msgDiv.style.display = 'block';
                msgDiv.className = 'small mt-2 fw-700 text-danger';
                msgDiv.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> Already subscribed or invalid email.';
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerText = 'Join';
                setTimeout(() => { msgDiv.style.display = 'none'; }, 5000);
            });
        });

        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-soul');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Simple Reveal Observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.soul-reveal').forEach(el => observer.observe(el));
    </script>
</body>
</html>

</html>
