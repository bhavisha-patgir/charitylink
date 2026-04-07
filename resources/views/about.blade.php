@extends('layouts.app')

@section('content')
<!-- Section 1: Soulful About Hero -->
<section class="fluid-section position-relative d-flex align-items-center overflow-hidden" style="min-height: 70vh; background: var(--soul-gradient-morning);">
    <!-- Abstract Decorative Blobs with Images -->
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none">
        <!-- Left Organic Image Blob -->
        <div class="position-absolute d-none d-lg-block" style="width: 600px; height: 600px; top: -100px; left: -150px; z-index: 0;">
            <div class="w-100 h-100 overflow-hidden shadow-warm" style="border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;">
                <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&q=80&w=800" 
                     class="w-100 h-100 object-fit-cover opacity-20 contrast-125" alt="Nature and Hope">
            </div>
        </div>

        <!-- Right Tilted Glass Image Card -->
        <div class="position-absolute d-none d-lg-block soul-reveal active" style="width: 400px; height: 500px; top: 10%; right: 5%; transform: rotate(12deg); z-index: 1; transition-delay: 0.4s;">
            <div class="soul-card w-100 h-100 overflow-hidden p-2 bg-white bg-opacity-40 backdrop-blur-md border border-white border-opacity-40 shadow-premium">
                <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&q=80&w=800" 
                     class="w-100 h-100 object-fit-cover rounded-4" alt="Human Connection">
            </div>
        </div>
        
        <!-- Subtle Glows -->
        <div class="position-absolute bg-soul-peach opacity-30 blur-3xl rounded-circle" style="width: 400px; height: 400px; bottom: -100px; right: -100px;"></div>
    </div>

    <div class="container position-relative z-3 pt-5">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10 soul-reveal active">
                <div class="pill-tag mb-4 shadow-none px-4 py-2 ls-1" style="opacity: 1; color: #333; z-index: 5; position: relative; font-size: 0.95rem; background-color: var(--soul-lavender); font-weight: 800;">A VISION OF KINDNESS</div>
                <h1 class="display-1 fw-800 mb-4 ls-tight text-soul-deep drop-shadow-sm">Technology with a <br><span class="text-soul-coral">Heart of Gold</span>.</h1>
                <p class="lead fs-3 text-soul-muted mb-5 fw-600 opacity-100 mx-auto" style="max-width: 800px;">Bridging the gap between abundance and need through the timeless language of human compassion.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="#story" class="btn btn-soul px-5 py-3 shadow-warm bg-soul-deep text-white border-0">EXPLORE OUR STORY</a>
                    <a href="{{ route('register') }}" class="btn btn-soul-outline px-5 py-3 border-2 border-soul-deep text-soul-deep">JOIN THE MOVEMENT</a>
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

<!-- Section 2: Who We Are - Emotional Connection -->
<section id="story" class="fluid-section py-6" style="background: var(--soul-beige);">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 soul-reveal">
                <div class="about-img-frame">
                    <img src="https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?auto=format&fit=crop&q=80&w=800" 
                         class="img-fluid about-main-img shadow-lg" alt="Community Support">
                </div>
            </div>
            <div class="col-lg-6 soul-reveal" style="transition-delay: 0.2s;">
                <h2 class="display-5 fw-bold mb-4">A Movement of <span class="text-soul-gold">Kindness</span>.</h2>
                <p class="text-soul-muted fs-5 mb-4">
                    CharityLink is more than code and databases. It is a digital bridge for the human spirit. We believe that abundance should never go to waste when a neighbor is in need.
                </p>
                <p class="text-soul-muted fs-5 mb-5">
                    Our platform empowers donors to give with dignity, NGOs to request with clarity, and volunteers to serve with purpose. Every click is a step towards a more compassionate world.
                </p>
                
                <div class="soul-stats-row d-flex gap-5">
                    <div>
                        <div class="h2 fw-800 text-soul-coral mb-0">100%</div>
                        <div class="small fw-600 text-soul-muted">Transparency</div>
                    </div>
                    <div>
                        <div class="h2 fw-800 text-soul-gold mb-0">Zero</div>
                        <div class="small fw-600 text-soul-muted">Waste</div>
                    </div>
                    <div>
                        <div class="h2 fw-800 text-soul-text-deep mb-0">Global</div>
                        <div class="small fw-600 text-soul-muted">Vision</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 3: The Problem – Human Centered -->
<section class="fluid-section py-6" style="background: var(--soul-white);">
    <div class="container py-5">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8 soul-reveal">
                <h2 class="display-5 fw-bold mb-4">The Context of Our <span class="text-soul-coral">Mission</span></h2>
                <p class="text-soul-muted fs-5">Behind every statistic is a human story. We solve logistical gaps because kindness shouldn't be hard.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6 soul-reveal">
                <div class="soul-card p-5 h-100 border-start-warm">
                    <h4 class="fw-bold text-soul-deep mb-3">Resource Wastage</h4>
                    <p class="text-soul-muted fs-5 mb-0">Usable resources often end up in landfills while families struggle. We believe surplus is an opportunity for connection, not waste.</p>
                </div>
            </div>
            <div class="col-lg-6 soul-reveal" style="transition-delay: 0.1s;">
                <div class="soul-card p-5 h-100 border-start-gold">
                    <h4 class="fw-bold text-soul-deep mb-3">Logistical Gaps</h4>
                    <p class="text-soul-muted fs-5 mb-0">Even when hearts are willing, the distance can be too far. CharityLink bridges that last mile with a soulful network of volunteers.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 4: Our Vision & Mission -->
<section class="fluid-section py-6" style="background: var(--soul-beige);">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 soul-reveal">
                <div class="mission-box soul-glass p-5 h-100">
                    <div class="pill-tag mb-4 shadow-none">Our Mission</div>
                    <h3 class="fw-bold mb-4 text-soul-coral">To simplify kindness.</h3>
                    <p class="fs-5 text-soul-muted mb-4">We are dedicated to reducing waste by creating an effortless pathway for shared resources. We aim to inspire a generation of youth to lead with compassion.</p>
                    <ul class="list-unstyled d-flex flex-column gap-3">
                        <li class="d-flex align-items-center small fw-600"><i class="fas fa-heart text-soul-coral me-3"></i> Dignified Donation Flows</li>
                        <li class="d-flex align-items-center small fw-600"><i class="fas fa-heart text-soul-coral me-3"></i> Verified NGO Partnerships</li>
                        <li class="d-flex align-items-center small fw-600"><i class="fas fa-heart text-soul-coral me-3"></i> Credit-Based Impact Tracking</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 soul-reveal" style="transition-delay: 0.2s;">
                <div class="mission-box p-5 h-100" style="background: var(--soul-white);">
                    <div class="pill-tag mb-4 shadow-none" style="background: var(--soul-gold-soft); color: var(--soul-gold);">Our Vision</div>
                    <h3 class="fw-bold mb-4 text-soul-gold">A world that never wastes hope.</h3>
                    <p class="fs-4 lh-base text-soul-text-deep opacity-80">
                        To create a sustainable, transparent, and soulful donation ecosystem where technology eliminates hunger and ensures that no heart ever feels forgotten.
                    </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 5: Call to Action -->
<section class="fluid-section py-6" style="background: var(--soul-white);">
    <div class="container text-center">
        <div class="soul-reveal">
            <h2 class="display-5 fw-bold mb-4">Be Part of the <span class="text-soul-coral">Movement</span></h2>
            <p class="lead text-soul-muted mb-5 mx-auto" style="max-width: 700px;">Every act of kindness starts with a single decision. Join CharityLink today and help us write a story of hope.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('register') }}" class="btn btn-soul-primary btn-lg">Register Now</a>
                <a href="{{ route('home') }}" class="btn btn-soul-outline btn-lg">Back to Home</a>
            </div>
        </div>
    </div>
</section>

<style>
    /* About Page Specific Styles */
    .about-main-img {
        border-radius: var(--soul-radius-lg);
        transform: rotate(3deg);
        transition: all 0.6s ease;
    }
    
    .about-main-img:hover {
        transform: rotate(0) scale(1.02);
    }
    
    .about-img-frame {
        position: relative;
        padding: 30px;
    }
    
    .about-img-frame::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100px;
        height: 100px;
        background: var(--soul-gold-soft);
        border-radius: 50%;
        z-index: -1;
        opacity: 0.5;
    }
    
    .border-start-warm { border-left: 6px solid var(--soul-coral) !important; }
    .border-start-gold { border-left: 6px solid var(--soul-gold) !important; }
    
    .mission-box {
        border-radius: var(--soul-radius-lg);
        display: flex;
        flex-direction: column;
    }
    
    @media (max-width: 991px) {
        .about-main-img { border-radius: var(--soul-radius-md); transform: none; }
    }

    /* Visual Reset for Hero Heading Ornaments */
    h1.display-1, h1.display-1::before, h1.display-1::after {
        content: none !important;
        background: none !important;
        border: none !important;
        box-shadow: none !important;
    }
</style>
@endsection
