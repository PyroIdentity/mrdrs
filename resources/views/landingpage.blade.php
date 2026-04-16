<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Welcome — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/landingpage.css')
</head>
<body>

<!-- ════════════════════════════════════════
     HEADER
════════════════════════════════════════ -->
<header>

  <!-- Sidebar toggle -->
  <button class="sidebar-toggle" id="sidebarToggle" aria-label="Open menu">
    <span></span><span></span><span></span>
  </button>

  <!-- Logos -->
  <div class="logos-group">
    <div class="seal-navy">
      <div class="mrdrs-logo"></div>
    </div>

    <div class="seal-ph" title="Republika ng Pilipinas — Pamahalaang Bayan ng Taytay, Lalawigan ng Rizal">
      <div class="ph-logo"></div>
    </div>

    <div class="logo-vdivider"></div>

    <div class="header-titles">
      <div class="ht-top">Republic of the Philippines</div>
      <div class="ht-mid">Province of Rizal</div>
      <div class="ht-bot">Municipality of Taytay</div>
    </div>
  </div>

  <div class="header-spacer"></div>

  <!-- Auth buttons -->
  <div class="auth-btns">
    <a href="{{asset('/Login')}}" class="btn-login">
      <span class="bl-text">Log In</span>
    </a>
    <a href="{{asset('/Registration')}}" class="btn-register">
      Register
    </a>
  </div>

</header>


<!-- ════════════════════════════════════════
     SIDEBAR OVERLAY
════════════════════════════════════════ -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>


<!-- ════════════════════════════════════════
     SIDEBAR
════════════════════════════════════════ -->
<aside class="sidebar" id="sidebar">
  <div class="sb-spacer"></div>

  <!-- Guest hero in sidebar -->
  <div class="sb-guest-hero">
    <div class="sb-guest-greeting">
      <h3>Welcome, Guest!</h3>
      <p>Sign in or create a free account to request municipal documents online.</p>
      <div class="sb-auth-btns">
        <a href="{{asset('/Login')}}" class="sb-btn-login">Log In</a>
        <a href="{{asset('/Registration')}}" class="sb-btn-register">Register</a>
      </div>
    </div>
  </div>

  <!-- Scrollable body -->
  <div class="sb-body">

    <!-- Public pages -->
    <div class="sb-sec-label">Browse</div>

    <a href="{{asset('')}}" class="sb-nav-item active">
      <div class="sni-icon-wrap sni-bg-gold">🏠</div>
      <div class="sni-text">
        <span class="sni-label">Home</span>
        <span class="sni-desc">System overview & information</span>
      </div>
    </a>

    <a href="{{asset('/FAQs')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-purple">❓</div>
      <div class="sni-text">
        <span class="sni-label">FAQs</span>
        <span class="sni-desc">Frequently asked questions</span>
      </div>
    </a>

    <a href="{{asset('/Contact-Support')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-green">📞</div>
      <div class="sni-text">
        <span class="sni-label">Contact Support</span>
        <span class="sni-desc">Reach the Records Section</span>
      </div>
    </a>

    <a href="{{asset('/Contact-Support')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-grey">ℹ️</div>
      <div class="sni-text">
        <span class="sni-label">About the System</span>
        <span class="sni-desc">What is this portal?</span>
      </div>
    </a>

    <div class="sb-divider"></div>

    <!-- Available documents (info only) -->
    <div class="sb-sec-label">Available Documents</div>

    <a href="{{asset('/Registration')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-blue">📜</div>
      <div class="sni-text">
        <span class="sni-label">Barangay Clearance</span>
        <span class="sni-desc">₱50 · 1–2 business days</span>
      </div>
    </a>

    <a href="{{asset('/Registration')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-blue">🆔</div>
      <div class="sni-text">
        <span class="sni-label">Birth Certificate</span>
        <span class="sni-desc">₱100 · 3–5 business days</span>
      </div>
    </a>

    <a href="{{asset('/Registration')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-blue">🏠</div>
      <div class="sni-text">
        <span class="sni-label">Certificate of Residency</span>
        <span class="sni-desc">₱50 · 1–2 business days</span>
      </div>
    </a>

    <a href="{{asset('/Registration')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-blue">🤝</div>
      <div class="sni-text">
        <span class="sni-label">Certificate of Indigency</span>
        <span class="sni-desc">Free · 1 business day</span>
      </div>
    </a>

    <a href="{{asset('/Registration')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-blue">🏢</div>
      <div class="sni-text">
        <span class="sni-label">Business Clearance</span>
        <span class="sni-desc">₱200 · 3–5 business days</span>
      </div>
    </a>

    <div class="sb-divider"></div>

    <!-- login prompt hint -->
    <div class="sb-login-prompt">
      <div class="lp-icon">🔒</div>
      <div class="lp-text">
        <strong>Sign in to access these features</strong>
        Create a free account to request documents, track requests, and manage your profile.
      </div>
    </div>

    <div class="sb-nav-item locked">
      <div class="sni-icon-wrap sni-bg-blue">📄</div>
      <div class="sni-text">
        <span class="sni-label">Request a Document</span>
        <span class="sni-desc">Login required</span>
      </div>
      <span class="sni-lock">🔒</span>
    </div>

    <div class="sb-nav-item locked">
      <div class="sni-icon-wrap sni-bg-blue">📋</div>
      <div class="sni-text">
        <span class="sni-label">My Requests</span>
        <span class="sni-desc">Login required</span>
      </div>
      <span class="sni-lock">🔒</span>
    </div>

    <div class="sb-nav-item locked">
      <div class="sni-icon-wrap sni-bg-grey">🕓</div>
      <div class="sni-text">
        <span class="sni-label">Request History</span>
        <span class="sni-desc">Login required</span>
      </div>
      <span class="sni-lock">🔒</span>
    </div>

    <div class="sb-nav-item locked">
      <div class="sni-icon-wrap sni-bg-teal">👤</div>
      <div class="sni-text">
        <span class="sni-label">My Profile</span>
        <span class="sni-desc">Login required</span>
      </div>
      <span class="sni-lock">🔒</span>
    </div>

    <div style="height:.5rem"></div>
  </div>

  <!-- Sidebar footer -->
  <div class="sb-footer">
    <div class="sb-version">Municipality of Taytay MRDRS · v1.3.0 · Group A</div>
  </div>
</aside>


<!-- ════════════════════════════════════════
     PAGE BODY
════════════════════════════════════════ -->
<div class="page-body">

  <!-- Landing Hero -->
  <div class="landing-hero">
    <div class="lh-inner">
      <div class="lh-seal">
        <div class="lh-mrdrs"></div>
      </div>
      <h1>Welcome to <span>Municipal Residents Document Request System</span></h1>
      <p>A web-based system designed to make it easier and faster for residents to request official documents from the municipal office.</p>
      <div class="lh-cta">
        <a href="{{asset('/Registration')}}" class="cta-primary">Register for Free</a>
        <a href="{{asset('/Login')}}"    class="cta-secondary">Log In</a>
      </div>
    </div>
  </div>

  <!-- Features -->
  <div class="features-section">
    <h2>What You Can Do</h2>
    <div class="feat-grid">
      <div class="feat-card">
        <div class="feat-icon">📄</div>
        <div class="feat-title">Request Documents</div>
        <div class="feat-desc">Submit requests for barangay clearances, certificates, and PSA documents online.</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon">📊</div>
        <div class="feat-title">Track Status</div>
        <div class="feat-desc">Monitor real-time status from submission to ready-for-pickup — no need to call.</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon">🔔</div>
        <div class="feat-title">Get Notified</div>
        <div class="feat-desc">Receive updates via Email or SMS when your document is approved and ready.</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon">💾</div>
        <div class="feat-title">Save History</div>
        <div class="feat-desc">Keep a complete archive of all your past requests, receipts, and amounts paid.</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon">🛡️</div>
        <div class="feat-title">Secure & Private</div>
        <div class="feat-desc">Your data is protected under the Data Privacy Act of 2012 (RA 10173).</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon">🆓</div>
        <div class="feat-title">Free Registration</div>
        <div class="feat-desc">Creating an account is completely free. All you need is a valid government ID.</div>
      </div>
    </div>
  </div>

  <div class="features-section">
    <h2>What You Can Request</h2>
    <div class="feat-grid">
      <div class="feat-card">
        <div class="feat-icon">📜</div>
        <div class="feat-title">Barangay Clearance</div>
        <div class="feat-desc">Barangay Certificate</div>
        <span class="sni-badge badge-gold">₱50</span>
        <span class="sni-badge badge-gold">⏱ 1-2 days</span>
      </div>
      <div class="feat-card">
        <div class="feat-icon">🆔</div>
        <div class="feat-title">Barangay ID</div>
        <div class="feat-desc">Barangay Identification</div>
        <span class="sni-badge badge-gold">₱100</span>
        <span class="sni-badge badge-gold">⏱ 3-5 days</span>
      </div>
      <div class="feat-card">
        <div class="feat-icon">🏠</div>
        <div class="feat-title">Certificate of Residency</div>
        <div class="feat-desc">Barangay Certificate</div>
        <span class="sni-badge badge-gold">₱50</span>
        <span class="sni-badge badge-gold">⏱ 1-2 days</span>
      </div>
      <div class="feat-card">
        <div class="feat-icon">🤝</div>
        <div class="feat-title">Certificate of Indigency</div>
        <div class="feat-desc">Barangay / Municipal</div>
        <span class="sni-badge badge-green">Free</span>
        <span class="sni-badge badge-green">⏱ 1 day</span>
      </div>
      <div class="feat-card">
        <div class="feat-icon">🏢</div>
        <div class="feat-title">Business Clearance</div>
        <div class="feat-desc">Barangay Business Permit</div>
        <span class="sni-badge badge-gold">₱200</span>
        <span class="sni-badge badge-gold">⏱ 3-5 days</span>
      </div>
      <div class="feat-card">
        <div class="feat-icon">👶</div>
        <div class="feat-title">Birth Certificate</div>
        <div class="feat-desc">Local Civil Registrar</div>
        <span class="sni-badge badge-gold">155</span>
        <span class="sni-badge badge-gold">⏱ 3-5 days</span>
      </div>
    </div>
  </div>

  <!-- Guest CTA strip -->
  <div style="padding:0 1.5rem 2rem;max-width:900px;margin:0 auto">
    <div class="guest-cta-strip">
      <div class="gcs-text">
        <h3>Ready to request your first document?</h3>
        <p>Create a free account in minutes. All you need is a valid government-issued ID and an email address.</p>
      </div>
      <div class="gcs-btns">
        <a href="{{asset('/Registration')}}" class="gcs-btn-primary">Create Free Account</a>
        <a href="{{asset('/Login')}}"    class="gcs-btn-outline">I Already Have an Account</a>
      </div>
    </div>
  </div>

</div>


<!-- ════════════════════════════════════════
     FOOTER
════════════════════════════════════════ -->
<footer>
  <div class="footer-left">
    <a href="{{asset('/FAQs')}}"    class="footer-link"><span class="fl-icon">❓</span> FAQ's</a>
    <a href="{{asset('/Contact-Support')}}" class="footer-link"><span class="fl-icon">📞</span> Contact Support</a>
    <a href="#"            class="footer-link"><span class="fl-icon">ℹ️</span> About</a>
  </div>
 
  <div class="footer-right">
    &copy; 2026 Municipality of Taytay &nbsp;·&nbsp; All Rights Reserved &nbsp;·&nbsp; Powered by <span class="group-tag">Group A</span>
  </div>
</footer>
@vite('resources/js/landingpage.js')
</body>
</html>