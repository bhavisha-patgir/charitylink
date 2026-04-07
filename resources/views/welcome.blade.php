@extends('layouts.app')

@section('content')
<!-- Section 1: Soulful Hero Section -->
<section class="fluid-section position-relative d-flex align-items-center overflow-hidden" style="min-height: 95vh; background: var(--soul-gradient-morning);">
    <!-- Abstract Decorative Elements - "Floating Collage" -->
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none">
        <!-- Large Organic Backdrop -->
        <div class="position-absolute bg-soul-peach opacity-40 blur-3xl rounded-circle" style="width: 800px; height: 800px; top: -100px; right: -200px; z-index: 0;"></div>
        
        <!-- Three-Image Collage (The Difference) -->
        <!-- Image 1: Main Organic -->
        <div class="position-absolute d-none d-lg-block soul-reveal active" style="width: 450px; height: 550px; top: 15%; right: 15%; z-index: 1;">
            <div class="w-100 h-100 overflow-hidden shadow-premium" style="border-radius: 40% 60% 70% 30% / 40% 40% 60% 60%;">
                <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&q=80&w=800" 
                     class="w-100 h-100 object-fit-cover" alt="Feeding Hope">
            </div>
        </div>
        
        <!-- Image 2: Tilted Glass -->
        <div class="position-absolute d-none d-lg-block soul-reveal active" style="width: 300px; height: 350px; top: 10%; right: 5%; transform: rotate(8deg); z-index: 2; transition-delay: 0.3s;">
            <div class="soul-card w-100 h-100 overflow-hidden p-2 bg-white bg-opacity-40 backdrop-blur-md border border-white border-opacity-40 shadow-warm">
                <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&q=80&w=800" 
                     class="w-100 h-100 object-fit-cover rounded-4" alt="Direct Aid">
            </div>
        </div>

        <!-- Image 3: Small Floating -->
        <div class="position-absolute d-none d-lg-block soul-reveal active" style="width: 250px; height: 250px; bottom: 15%; right: 10%; transform: rotate(-12deg); z-index: 3; transition-delay: 0.6s;">
            <div class="soul-card w-100 h-100 overflow-hidden p-2 bg-white shadow-premium">
                <img src="https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?auto=format&fit=crop&q=80&w=800" 
                     class="w-100 h-100 object-fit-cover rounded-4" alt="Volunteer Power">
            </div>
        </div>

        <!-- Floating Particles - REMOVED decorative ornaments near heading -->
    </div>

    <div class="container position-relative z-4">
        <div class="row g-5">
            <div class="col-lg-6 soul-reveal active">
                <div class="pill-tag mb-4 shadow-none px-4 py-2 ls-1" style="opacity: 1; color: #333; z-index: 5; position: relative; font-size: 0.95rem; background-color: var(--soul-lavender); font-weight: 800;">KINDNESS TRAVELS FASTER</div>
                <h1 class="display-1 fw-800 mb-4 ls-tight text-soul-deep" style="line-height: 1.1;">
                    Connecting <span class="text-soul-coral">Surplus</span> <br>to Smiles.
                </h1>
                <p class="lead fs-3 text-soul-muted mb-5 fw-500 opacity-90" style="max-width: 550px;">
                    Welcome to a digital sanctuary where your abundance finds its purpose. Join the movement that turns extra into essential.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('donor.donations.create') }}" class="btn btn-soul px-5 py-3 shadow-warm">START SHARING LOVE</a>
                    <a href="{{ url('/about') }}" class="btn btn-soul-outline px-5 py-3">HOW IT WORKS</a>
                </div>
                
                <div class="mt-5 d-flex align-items-center gap-4 text-soul-muted fw-600">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-heart-circle-check text-soul-coral fs-4"></i>
                        <span class="small uppercase ls-1">1.2K+ Hearts Touched</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Decorative Wave Divider -->
    <div class="position-absolute bottom-0 start-0 w-100 overflow-hidden" style="line-height: 0; transform: translateY(1px);">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none" style="width: calc(100% + 1.3px); height: 80px; fill: var(--soul-beige);">
            <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"></path>
        </svg>
    </div>
</section>

<!-- Section 2: The Heart of the Movement -->
<section class="fluid-section" style="background: var(--soul-beige);">
    <div class="container">
        <div class="row text-center mb-5 justify-content-center">
            <div class="col-lg-8 soul-reveal">
                <h2 class="display-5 fw-bold mb-4">Helping People Is <span class="text-soul-coral">Beautiful</span>.</h2>
                <p class="text-soul-muted fs-5">We've simplified kindness. Every interaction on CharityLink is designed to be honest, real, and deeply meaningful.</p>
            </div>
        </div>

        <div class="row align-items-center g-5 py-5">
            <div class="col-lg-6 soul-reveal">
                <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&q=80&w=800" 
                     class="img-fluid rounded-pill-custom shadow-lg" alt="Kindness">
            </div>
            <div class="col-lg-6 soul-reveal" style="transition-delay: 0.2s;">
                <div class="impact-item mb-5">
                    <div class="impact-number">01</div>
                    <h3 class="fw-bold">Donors Share</h3>
                    <p class="text-soul-muted fs-5">List surplus food, clothes, or essentials in seconds. Your abundance is someone else's answered prayer.</p>
                </div>
                <div class="impact-item mb-5">
                    <div class="impact-number">02</div>
                    <h3 class="fw-bold">NGOs Receive</h3>
                    <p class="text-soul-muted fs-5">Verified NGOs claim items they specifically need. No middlemen, no waste, just pure impact.</p>
                </div>
                <div class="impact-item">
                    <div class="impact-number">03</div>
                    <h3 class="fw-bold">Volunteers Bridge</h3>
                    <p class="text-soul-muted fs-5">Nearby souls deliver hope. A simple ride for you, a life-changing meal for them.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 3: Stories of Hope -->
<section class="fluid-section" style="background: var(--soul-white);">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 soul-reveal">
                <h2 class="display-5 fw-bold">Humanity <span class="text-soul-gold">In Action</span>.</h2>
            </div>
            <div class="col-lg-6 soul-reveal text-lg-end">
                <p class="text-soul-muted mb-0">Join 500+ souls already part of the movement.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 soul-reveal">
                <div class="soul-card p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img src="https://ui-avatars.com/api/?name=Sarah+W&background=FF8E7E&color=fff" class="rounded-circle" width="50">
                        <div>
                            <h6 class="fw-800 mb-0">Sarah Wilson</h6>
                            <small class="text-soul-muted">Individual Donor</small>
                        </div>
                    </div>
                    <p class="text-soul-muted fst-italic">"CharityLink changed how I view 'extra'. It's not just stuff anymore; it's a way to send love to a family I've never met."</p>
                </div>
            </div>
            <div class="col-lg-4 soul-reveal" style="transition-delay: 0.1s;">
                <div class="soul-card p-4 h-100" style="background: var(--soul-peach);">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img src="https://ui-avatars.com/api/?name=Roots+NGO&background=D4AF37&color=fff" class="rounded-circle" width="50">
                        <div>
                            <h6 class="fw-800 mb-0">Roots NGO</h6>
                            <small class="text-soul-muted">Partner NGO</small>
                        </div>
                    </div>
                    <p class="text-soul-muted fst-italic">"The transparency is what we love. We know exactly where the help is coming from, and our donors see their impact live."</p>
                </div>
            </div>
            <div class="col-lg-4 soul-reveal" style="transition-delay: 0.2s;">
                <div class="soul-card p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img src="https://ui-avatars.com/api/?name=David+K&background=6C5CE7&color=fff" class="rounded-circle" width="50">
                        <div>
                            <h6 class="fw-800 mb-0">David Kumar</h6>
                            <small class="text-soul-muted">Volunteer Hero</small>
                        </div>
                    </div>
                    <p class="text-soul-muted fst-italic">"Being a bridge of kindness is the most rewarding thing I've done. The platform makes it so incredibly easy to help."</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 4: Join the Movement -->
<section class="fluid-section" style="background: var(--soul-beige);">
    <div class="container">
        <div class="movment-box soul-reveal">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h2 class="display-3 fw-bold mb-4">Ready to <span class="text-soul-coral">Touch a Heart?</span></h2>
                    <p class="lead text-soul-muted mb-5">Your first act of kindness is just a click away. Join our community and let's make the world a warmer place, one donation at a time.</p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('register') }}" class="btn btn-soul-primary btn-lg">Join the Movement</a>
                        <a href="{{ route('contact') }}" class="btn btn-soul-outline btn-lg">Ask a Question</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Homepage Specific Styles */
    .hero-img-stack {
        position: relative;
        padding: 20px;
    }
    
    .hero-main-img {
        border-radius: 60px 20px 60px 20px;
        box-shadow: var(--soul-shadow-warm);
        transform: rotate(-2deg);
        transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    
    .hero-main-img:hover {
        transform: rotate(0) scale(1.02);
    }
    
    .floating-impact-card {
        position: absolute;
        bottom: 40px;
        left: -20px;
        padding: 24px 32px;
        border-radius: var(--soul-radius-md);
        box-shadow: var(--soul-shadow-soft);
        z-index: 5;
    }
    
    .impact-dot {
        width: 12px;
        height: 12px;
        background: var(--soul-coral);
        border-radius: 50%;
        animation: pulse-soul 2s infinite;
    }
    
    .impact-item {
        position: relative;
        padding-left: 80px;
    }
    
    .impact-number {
        position: absolute;
        left: 0;
        top: 0;
        font-size: 2.5rem;
        font-weight: 900;
        color: var(--soul-peach);
        line-height: 1;
        z-index: -1;
    }
    
    .rounded-pill-custom {
        border-radius: 100px 100px 0 100px;
    }
    
    .movment-box {
        background: var(--soul-white);
        padding: 100px 60px;
        border-radius: 60px;
        box-shadow: var(--soul-shadow-soft);
        background-image: radial-gradient(circle at 10% 20%, rgba(255, 142, 126, 0.05) 0%, transparent 40%);
    }

    @keyframes pulse-soul {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 142, 126, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(255, 142, 126, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 142, 126, 0); }
    }

    @media (max-width: 991px) {
        .movment-box { padding: 60px 24px; }
        .hero-main-img { border-radius: 40px; }
    }

    /* Visual Reset for Hero Heading */
    h1.display-1, h1.display-1::before, h1.display-1::after {
        content: none !important;
        background: none !important;
        border: none !important;
        box-shadow: none !important;
    }
</style>
@endsection

