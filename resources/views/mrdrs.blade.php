<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Municipal Residents Document Request System — Taytay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Source+Sans+3:wght@300;400;500;600&display=swap"
        rel="stylesheet" />

    @vite('resources/css/index.css')
</head>

<body>
    <!-- TOP BAR -->
    <div class="topbar">
        <span><span class="flag">🇵🇭</span>
            <span class="brand-text">Republic of the Philippines · Province of Rizal · Municipality of
                Taytay</span></span>
        <div class="topbar-actions">
            <a href="{{asset('/Login')}}" class="btn-topbar">Log In</a>
            <a href="{{asset('/Registration')}}" class="btn-topbar primary">Register</a>
        </div>
    </div>

    <!-- HEADER -->
    <header>
        <div class="logo-seal">
            <span class="logo-seal-inner">🏛️</span>
        </div>
        <div class="header-text">
            <h1>Municipality of Taytay</h1>
            <p>Document Request System</p>
        </div>
        <div class="header-right">
            <nav>
                <a href="#" class="active">Home</a>
                <a href="#request">Request</a>
                <a href="#about">About</a>
                <a href="#how">How It Works</a>
                <a href="#contact">Contact</a>
            </nav>
        </div>
        <button class="hamburger" id="menuBtn" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>
    </header>

    <!-- MOBILE NAV -->
    <div class="mobile-nav" id="mobileNav">
        <div class="mobile-nav-overlay" id="navOverlay"></div>
        <div class="mobile-nav-drawer">
            <div class="drawer-header">
                <h3>Navigation</h3>
                <button class="close-btn" id="closeNav">✕</button>
            </div>
            <div class="mobile-nav-links">
                <a href="#">🏠 Home</a>
                <a href="#request">📄 Request Documents</a>
                <a href="#about">ℹ️ About</a>
                <a href="#how">📋 How It Works</a>
                <a href="#features">⚡ Features</a>
                <a href="#contact">📞 Contact</a>
            </div>
            <div class="mobile-nav-actions">
                <a href="#" class="btn btn-navy">Log In</a>
                <a href="#" class="btn btn-gold">Register Now</a>
            </div>
        </div>
    </div>

    <!-- HERO -->
    <div class="hero">
        <div class="hero-badge">
            <span>✦</span> Official Portal — Taytay, Rizal
        </div>
        <h2>Request <em>Official</em><br />Documents Online</h2>
        <p>
            A fast, transparent, and secure platform for residents of Taytay to
            request civil registry documents — without the long queues.
        </p>
        <div class="hero-cta">
            <a href="#request" class="btn btn-gold">📄 Request a Document</a>
            <a href="#how" class="btn btn-outline-white">How It Works</a>
        </div>
    </div>

    <!-- DOCUMENT REQUEST SECTION -->
    <section id="request">
        <div class="container">
            <div class="reveal">
                <span class="section-label"><span class="dot"></span>Documents</span>
                <h2 class="section-title">What Do You Need?</h2>
                <p class="section-sub">
                    Select the official document you want to request. All requests are
                    processed and tracked online.
                </p>
            </div>
            <div class="docs-grid">
                <a href="{{asset('/Registration')}}">
                    <div class="doc-card reveal">
                    <div class="doc-icon">📋</div>
                    <h3>Birth Certificate</h3>
                    <p>
                        Certified copy of live birth registered with the civil registry.
                    </p>
                    <span class="doc-arrow">Request
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                            <path d="M3 7h8M7 3l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg></span>
                </div>
                </a>
                <a href="{{asset('/Registration')}}">
                    <div class="doc-card reveal">
                    <div class="doc-icon">💒</div>
                    <h3>Marriage Certificate</h3>
                    <p>
                        Official record of marriage registered at the municipal civil
                        registry.
                    </p>
                    <span class="doc-arrow">Request
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                            <path d="M3 7h8M7 3l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg></span>
                </div>
                </a>
                <a href="{{asset('/Registration')}}">
                    <div class="doc-card reveal">
                    <div class="doc-icon">🕊️</div>
                    <h3>Death Certificate</h3>
                    <p>
                        Certified true copy of a death record filed in the civil registry.
                    </p>
                    <span class="doc-arrow">Request
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                            <path d="M3 7h8M7 3l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg></span>
                    </div>
                </a>
                <a href="{{asset('/Registration')}}">
                    <div class="doc-card reveal">
                    <div class="doc-icon">📜</div>
                    <h3>CENODEATH</h3>
                    <p>
                        Certificate of No Death — attests that no death record is on file
                        for an individual.
                    </p>
                    <span class="doc-arrow">Request
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                            <path d="M3 7h8M7 3l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg></span>
                    </div>
                </a>
                <a href="{{asset('/Registration')}}">
                    <div class="doc-card reveal">
                    <div class="doc-icon">🔖</div>
                    <h3>CENOMAR</h3>
                    <p>
                        Certificate of No Marriage — proof that a person has no record of
                        marriage on file.
                    </p>
                    <span class="doc-arrow">Request
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                            <path d="M3 7h8M7 3l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg></span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- ABOUT / OBJECTIVES -->
    <section id="about">
        <div class="container">
            <div class="about-grid">
                <div class="reveal">
                    <span class="section-label"><span class="dot"></span>About the System</span>
                    <h2 class="section-title">Why This Platform?</h2>
                    <p class="section-sub" style="margin-bottom: 1.2rem">
                        This system was built to modernize how residents of Taytay access
                        civil registry documents — reducing paperwork, in-person visits,
                        and waiting time.
                    </p>
                    <a href="#how" class="btn btn-gold" style="font-size: 0.82rem; padding: 0.6rem 1.4rem">See How It
                        Works →</a>
                </div>
                <div class="reveal">
                    <p style="
                font-size: 0.8rem;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                font-weight: 700;
                color: var(--muted);
                margin-bottom: 0.8rem;
              ">
                        Our Objectives
                    </p>
                    <ul class="objectives-list">
                        <li>
                            <span class="obj-num">01</span>Simplify the document request
                            process for every resident.
                        </li>
                        <li>
                            <span class="obj-num">02</span>Reduce processing time and
                            minimize in-person visits to the municipal hall.
                        </li>
                        <li>
                            <span class="obj-num">03</span>Enhance record management for
                            municipal employees.
                        </li>
                        <li>
                            <span class="obj-num">04</span>Ensure full transparency in
                            request tracking and status updates.
                        </li>
                        <li>
                            <span class="obj-num">05</span>Provide a secure online platform
                            for managing all document requests.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- KEY FEATURES -->
    <section id="features">
        <div class="container">
            <div class="reveal">
                <span class="section-label"><span class="dot"></span>Features</span>
                <h2 class="section-title">Everything You Need</h2>
                <p class="section-sub">
                    Built with residents and municipal staff in mind — here's what
                    powers the system.
                </p>
            </div>
            <div class="features-grid" style="margin-top: 2rem">
                <div class="feature-card reveal">
                    <span class="feat-icon">📝</span>
                    <h4>Online Request Form</h4>
                    <p>
                        Fill out and submit your document request entirely online — no
                        paper forms needed.
                    </p>
                </div>
                <div class="feature-card reveal">
                    <span class="feat-icon">📡</span>
                    <h4>Real-Time Tracking</h4>
                    <p>
                        Track your request status from submission to release through your
                        personal dashboard.
                    </p>
                </div>
                <div class="feature-card reveal">
                    <span class="feat-icon">🔔</span>
                    <h4>Email & SMS Alerts</h4>
                    <p>
                        Get notified instantly when your request status changes — via
                        email or SMS.
                    </p>
                </div>
                <div class="feature-card reveal">
                    <span class="feat-icon">🔐</span>
                    <h4>Secure Login</h4>
                    <p>
                        Protected user registration and login to keep your documents and
                        data safe.
                    </p>
                </div>
                <div class="feature-card reveal">
                    <span class="feat-icon">🖥️</span>
                    <h4>Admin Dashboard</h4>
                    <p>
                        Municipal staff can review, verify, approve, or reject requests
                        from a central panel.
                    </p>
                </div>
                <div class="feature-card reveal">
                    <span class="feat-icon">📥</span>
                    <h4>Downloadable Docs</h4>
                    <p>
                        Download or print your approved documents directly from the
                        portal.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section id="how">
        <div class="container">
            <div class="reveal">
                <span class="section-label"><span class="dot"></span>Process</span>
                <h2 class="section-title">How It Works</h2>
                <p class="section-sub">
                    Four simple steps to get your document — from anywhere, anytime.
                </p>
            </div>
            <div class="steps-row">
                <div class="step reveal">
                    <div class="step-icon">👤</div>
                    <h4>Create Account</h4>
                    <p>
                        Register with your name, contact number, and valid ID to get
                        started.
                    </p>
                </div>
                <div class="step reveal">
                    <div class="step-icon">📄</div>
                    <h4>Submit Request</h4>
                    <p>
                        Choose your document type, fill in the details, and submit the
                        form online.
                    </p>
                </div>
                <div class="step reveal">
                    <div class="step-icon">⏳</div>
                    <h4>Track Status</h4>
                    <p>
                        Monitor your request in real time and receive notifications at
                        every update.
                    </p>
                </div>
                <div class="step reveal">
                    <div class="step-icon">✅</div>
                    <h4>Receive Document</h4>
                    <p>
                        Pick up or download your certified document once approved by the
                        office.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="contact">
        <div class="footer-inner">
            <div class="footer-brand">
                <h3>Municipality of Taytay</h3>
                <p>
                    Official document request portal for residents of Taytay, Rizal.
                    Powered by Group A - ACLC Taytay.
                </p>
                <p style="
              margin-top: 0.8rem;
              font-size: 0.78rem;
              color: rgba(255, 255, 255, 0.45);
            ">
                    Version 1.3.0 · Updated March 2026
                </p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#request">Request Documents</a></li>
                    <li><a href="#about">About the System</a></li>
                    <li><a href="#how">How It Works</a></li>
                    <li><a href="{{asset('/FAQs')}}">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Contact Us</h4>
                <ul>
                    <li><a href="#">📍 Taytay Municipal Hall, Rizal</a></li>
                    <li><a href="#">📞 (02) 8XXX-XXXX</a></li>
                    <li><a href="#">📧 civilregistry@taytay.gov.ph</a></li>
                    <li><a href="#">⏰ Mon–Fri, 8:00 AM – 5:00 PM</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 Municipality of Taytay · All Rights Reserved · Powered by Group A.</span>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Use</a>
                <a href="{{asset('/Contact-Support')}}">Contact Support</a>
            </div>
        </div>
    </footer>
    @vite('resources/js/index.js')
</body>
</html>