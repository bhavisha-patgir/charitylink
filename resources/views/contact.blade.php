@extends('layouts.app')

@section('content')
<!-- Section 1: Soulful Contact Hero -->
<section class="fluid-section position-relative d-flex align-items-center overflow-hidden" style="min-height: 60vh; background: var(--soul-gradient-morning);">
    <!-- Abstract Decorative Elements - "Floating Collage" -->
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none">
        
        <!-- Left Tilted Glass Image Card (Image 1) -->
        <div class="position-absolute d-none d-lg-block soul-reveal active" style="width: 320px; height: 400px; top: 12%; left: 5%; transform: rotate(-8deg); z-index: 1; transition-delay: 0.2s;">
            <div class="soul-card w-100 h-100 overflow-hidden p-2 bg-white bg-opacity-40 backdrop-blur-md border border-white border-opacity-40 shadow-premium">
                <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&q=80&w=800" 
                     class="w-100 h-100 object-fit-cover rounded-4" alt="Listening and Hope">
            </div>
        </div>

        <!-- Right Tilted Glass Image Card (Image 2) -->
        <div class="position-absolute d-none d-lg-block soul-reveal active" style="width: 280px; height: 350px; top: 15%; right: 5%; transform: rotate(8deg); z-index: 2; transition-delay: 0.5s;">
            <div class="soul-card w-100 h-100 overflow-hidden p-2 bg-white bg-opacity-40 backdrop-blur-md border border-white border-opacity-40 shadow-premium">
                <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&q=80&w=800" 
                     class="w-100 h-100 object-fit-cover rounded-4" alt="Direct Aid">
            </div>
        </div>

        <!-- Subtle Supportive Accents -->
        <div class="position-absolute bg-soul-peach opacity-30 blur-3xl rounded-circle" style="width: 600px; height: 600px; top: -100px; right: -200px; z-index: 0;"></div>
        <div class="position-absolute bg-soul-lavender opacity-30 blur-3xl rounded-circle" style="width: 400px; height: 400px; bottom: -100px; left: -100px; z-index: 0;"></div>
    </div>

    <div class="container position-relative z-2 pt-5">
        <div class="row justify-content-center text-center">
            <div class="col-lg-9 soul-reveal active">
                <div class="pill-tag px-4 py-2 mb-4 shadow-none ls-1" style="opacity: 1; color: #333; z-index: 5; position: relative; font-size: 0.95rem; background-color: var(--soul-lavender); font-weight: 800;">SEAMLESS CONNECTION</div>
                <h1 class="display-2 fw-800 mb-4 ls-tight text-soul-deep drop-shadow-sm">We are here to <span class="text-soul-coral">listen</span>.</h1>
                <p class="lead fs-3 text-soul-muted opacity-90 mb-0 fw-600 mx-auto" style="max-width: 800px;">Whether you seek support, partnership, or a way to help—your voice is the rhythm of our mission.</p>
            </div>
        </div>
    </div>

    <!-- Decorative Wave Divider -->
    <div class="position-absolute bottom-0 start-0 w-100 overflow-hidden" style="line-height: 0; transform: translateY(1px);">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none" style="width: calc(100% + 1.3px); height: 60px; fill: var(--soul-beige);">
            <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"></path>
        </svg>
    </div>
</section>

<!-- Section 2: Contact Methods & Form -->
<section class="fluid-section py-6" style="background: var(--soul-beige);">
    <div class="container">
        <div class="row g-5">
            <!-- Left: Contact Details -->
            <div class="col-lg-4 soul-reveal">
                <div class="contact-info-stack d-flex flex-column gap-4">
                    <div class="soul-card p-4 border-0 shadow-sm">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-circle bg-soul-lavender text-soul-deep">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h6 class="fw-800 mb-0 ls-tight">Visit Us</h6>
                                <p class="small text-soul-muted mb-0 fw-500">CharityLink HQ, Bangalore, India</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="soul-card p-4 border-0 shadow-sm">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-circle bg-soul-peach text-soul-coral">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h6 class="fw-800 mb-0 ls-tight">Call Us</h6>
                                <p class="small text-soul-muted mb-0 fw-500">+91 080 2345 6789</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="soul-card p-4 border-0 shadow-sm">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-circle bg-soul-gold-soft text-soul-gold">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h6 class="fw-800 mb-0 ls-tight">Email Us</h6>
                                <p class="small text-soul-muted mb-0 fw-500">hello@charitylink.org</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Links -->
                    <div class="mt-4 text-center">
                        <h6 class="fw-800 mb-3 text-soul-muted ls-tight opacity-75">Connect Globally</h6>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="https://instagram.com" target="_blank" class="soul-social-icon"><i class="fab fa-instagram"></i></a>
                            <a href="https://linkedin.com" target="_blank" class="soul-social-icon"><i class="fab fa-linkedin-in"></i></a>
                            <a href="https://facebook.com" target="_blank" class="soul-social-icon"><i class="fab fa-facebook-f"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: The Form -->
            <div class="col-lg-8 soul-reveal" style="transition-delay: 0.2s;">
                <div class="soul-card p-4 p-md-5 border-0 shadow-sm">
                    <h3 class="fw-800 mb-4 ls-tight">Send a Message of <span class="text-soul-coral">Hope</span></h3>
                    
                    @if(session('success'))
                        <div class="alert alert-soul-success mb-4 shadow-sm border-0">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="soul-form-group">
                                    <label class="form-label fw-700 text-soul-deep ls-tight">Your Name</label>
                                    <input type="text" name="full_name" class="form-control soul-input shadow-none" placeholder="e.g. Sarah Jenkins" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="soul-form-group">
                                    <label class="form-label fw-700 text-soul-deep ls-tight">Email Address</label>
                                    <input type="email" name="email" class="form-control soul-input shadow-none" placeholder="e.g. sarah@example.com" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="soul-form-group">
                                    <label class="form-label fw-700 text-soul-deep ls-tight">How can we help?</label>
                                    <select name="subject" class="form-select soul-input shadow-none border-0">
                                        <option value="General Inquiry">General Inquiry</option>
                                        <option value="Donation Support">Donation Support</option>
                                        <option value="Volunteer Interest">Volunteer Interest</option>
                                        <option value="Partnership">Partnership Opportunities</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="soul-form-group">
                                    <label class="form-label fw-700 text-soul-deep ls-tight">Your Message</label>
                                    <textarea name="message" class="form-control soul-input shadow-none border-0" rows="5" placeholder="Tell us your story..." required></textarea>
                                </div>
                            </div>
                            <div class="col-12 mt-5">
                                <button type="submit" class="btn btn-soul py-3 w-100 shadow-warm">
                                    SEND MESSAGE <i class="fas fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 3: The Map - Soft Visual -->
<section class="fluid-section pt-0" style="background: var(--soul-beige);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 soul-reveal">
                <div class="map-frame soul-card overflow-hidden" style="height: 400px; border-radius: var(--soul-radius-lg);">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.9890240409044!2d77.59254!3d12.97159!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae1670cdc41887%3A0x6a19f6a738f657!2sBangalore%2C%20Karnataka!5e0!3m2!1sen!2sin!4v1634567890!5m2!1sen!2sin" 
                        width="100%" height="100%" style="border:0; filter: grayscale(0.2) contrast(1.1);" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Contact Page Specific Styles */
    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    
    .soul-social-icon {
        width: 45px;
        height: 45px;
        background: var(--soul-white);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--soul-text-deep);
        box-shadow: var(--soul-shadow-soft);
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .soul-social-icon:hover {
        background: var(--soul-coral);
        color: white;
        transform: translateY(-3px);
    }
    
    .soul-form-group {
        margin-bottom: 0.5rem;
    }
    
    .soul-form-group .form-label {
        font-weight: 600;
        color: var(--soul-text-deep);
        font-size: 0.9rem;
        margin-left: 5px;
        margin-bottom: 8px;
    }
    
    .soul-input {
        background: var(--soul-white);
        border: 2px solid transparent;
        border-radius: var(--soul-radius-md);
        padding: 12px 20px;
        transition: all 0.3s ease;
    }
    
    .soul-input:focus {
        background: var(--soul-white);
        border-color: var(--soul-lavender);
        box-shadow: 0 0 0 4px rgba(243, 237, 255, 0.5);
        outline: none;
    }
    
    .alert-soul-success {
        background: var(--soul-lavender);
        color: var(--soul-text-deep);
        border: none;
        border-radius: var(--soul-radius-md);
        padding: 15px 20px;
        font-weight: 600;
    }
    
    .map-frame {
        border: 8px solid var(--soul-white);
    }

    /* Visual Reset for Hero Heading Ornaments */
    h1.display-2, h1.display-2::before, h1.display-2::after {
        content: none !important;
        background: none !important;
        border: none !important;
        box-shadow: none !important;
    }
</style>
@endsection
