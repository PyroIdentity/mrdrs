<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Layout Test — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/usermenu.css')
</head>
<body>

<!-- ════════════════════════════════════════
     HEADER
════════════════════════════════════════ -->
<header>

  <!-- Sidebar toggle -->
  <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
    <span></span>
    <span></span>
    <span></span>
  </button>

  <!-- Logos -->
  <div class="logos-group">

    <!-- Navy municipal seal -->
    <div class="seal-navy">
      <div class="seal-navy-mrdrs"></div>
    </div>

    <!-- PH Seal (gold border) -->
    <div class="seal-ph" title="Republika ng Pilipinas — Pamahalaang Bayan ng Taytay, Lalawigan ng Rizal">
      <div class="ph-logo"></div>
    </div>

    <div class="logo-vdivider"></div>

    <!-- Text titles -->
    <div class="header-titles">
      <div class="ht-top">Republic of the Philippines</div>
      <div class="ht-mid">Province of Rizal</div>
      <div class="ht-bot">Municipality of Taytay</div>
    </div>

  </div>

  <div class="header-spacer"></div>

  <!-- Nav links -->
  <nav class="header-nav">
    <a href="{{asset('/Home')}}" class="hn-link active">
      <span class="hn-icon">🏠</span>
      <span class="hn-label">Home</span>
    </a>
    <a href="{{asset('/Request-Document')}}" class="hn-link">
      <span class="hn-icon">📄</span>
      <span class="hn-label">Request</span>
    </a>
    <a href="{{asset('/My-Requests')}}" class="hn-link">
      <span class="hn-icon">📋</span>
      <span class="hn-label">My Requests</span>
    </a>
  </nav>

  <div class="h-vdivider"></div>

  <!-- User chip → profile -->
  <a href="{{asset('/Profile')}}" class="user-chip" title="View Profile">
    <div class="u-avatar">JD</div>
    <div class="u-name">
      Juan Dela Cruz
    </div>
  </a>

  <!-- Logout -->
  <button class="btn-logout" id="logOut-btn">
    <span class="lo-text">Log Out</span>
  </button>

</header>


<!-- ════════════════════════════════════════
     SIDEBAR OVERLAY
════════════════════════════════════════ -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ════════════════════════════════════════
     SIDEBAR
════════════════════════════════════════ -->
<aside class="sidebar" id="sidebar">

  <!-- Spacer so content clears the fixed header -->
  <div class="sb-spacer"></div>

  <!-- Profile block -->
  <div class="sb-header">
    <div class="sb-profile-wrap">
      <div class="sb-avatar">JD</div>
      <div class="sb-user-info">
        <div class="sb-name">Juan Dela Cruz</div>
        <div class="sb-verified">Verified</div>
      </div>
    </div>
  </div>

  <!-- Scrollable body -->
  <div class="sb-body">

    <!-- Main Navigation -->
    <div class="sb-sec-label">Main Navigation</div>

    <a href="#" class="sb-nav-item active">
      <div class="sni-icon-wrap sni-bg-gold">🏠</div>
      <div class="sni-text">
        <span class="sni-label">Home</span>
        <span class="sni-desc">Dashboard overview</span>
      </div>
    </a>

    <a href="{{asset('/Request-Document')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-blue">📄</div>
      <div class="sni-text">
        <span class="sni-label">Request a Document</span>
        <span class="sni-desc">Submit a new request</span>
      </div>
    </a>

    <a href="{{asset('/My-Requests')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-blue">📋</div>
      <div class="sni-text">
        <span class="sni-label">My Requests</span>
        <span class="sni-desc">Active & pending requests</span>
      </div>
    </a>

    <a href="{{asset('/History-Requests')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-grey">🕓</div>
      <div class="sni-text">
        <span class="sni-label">Request History</span>
        <span class="sni-desc">Past completed records</span>
      </div>
    </a>

    <div class="sb-divider"></div>

    <!-- Account -->
    <div class="sb-sec-label">My Account</div>

    <a href="{{asset('/Profile')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-teal">👤</div>
      <div class="sni-text">
        <span class="sni-label">My Profile</span>
        <span class="sni-desc">Edit personal information</span>
      </div>
    </a>

    <div class="sb-divider"></div>

    <!-- Help -->
    <div class="sb-sec-label">Help & Support</div>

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

    <a href="#" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-grey">ℹ️</div>
      <div class="sni-text">
        <span class="sni-label">About</span>
        <span class="sni-desc">System information & credits</span>
      </div>
    </a>

    <div style="height:.5rem"></div>

  </div>

  <!-- Sidebar footer -->
  <div class="sb-footer">
    <div class="sb-footer-row logout" id="logOut-sdBtn">
      <span class="sf-text">Log Out</span>
    </div>
    <div class="sb-version">Municipality of Taytay MRDRS · v1.3.0 · Group A</div>
  </div>

</aside>


<!-- ════════════════════════════════════════
     PAGE BODY (empty demo)
════════════════════════════════════════ -->
<div class="page-body">
  <div class="demo-area">

    <div class="demo-seal">
      <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="50" cy="50" r="46" stroke="#c9a84c" stroke-width="4" fill="#0d2657"/>
        <circle cx="50" cy="50" r="36" stroke="#c9a84c" stroke-width="1.5" fill="none" stroke-dasharray="3 3"/>
        <rect x="30" y="52" width="40" height="22" fill="#c9a84c" rx="1"/>
        <rect x="35" y="44" width="30" height="10" fill="#c9a84c" rx="1"/>
        <polygon points="50,28 38,44 62,44" fill="#e8c96a"/>
        <rect x="34" y="53" width="4" height="20" fill="#0d2657" opacity=".35"/>
        <rect x="42" y="53" width="4" height="20" fill="#0d2657" opacity=".35"/>
        <rect x="54" y="53" width="4" height="20" fill="#0d2657" opacity=".35"/>
        <rect x="62" y="53" width="4" height="20" fill="#0d2657" opacity=".35"/>
        <rect x="44" y="62" width="12" height="12" fill="#0d2657" rx="1"/>
        <circle cx="50" cy="22" r="2.5" fill="#e8c96a"/>
      </svg>
    </div>

    <h1>Municipality of <span>Taytay</span></h1>
    <p>This is a layout test page for the <strong>User Mode</strong> Header, Footer, and Sidebar. Click the <strong>☰ sidebar button</strong> on the top-left to open the navigation drawer. Try resizing the window to test mobile responsiveness.</p>

    <div class="demo-chips">
      <div class="demo-chip">🍔 Sidebar Overlay</div>
      <div class="demo-chip">📌 Fixed Header</div>
      <div class="demo-chip">📎 Fixed Footer</div>
      <div class="demo-chip">📱 Mobile Friendly</div>
      <div class="demo-chip">🔒 Logged In as Juan</div>
      <div class="demo-chip">⚡ Smooth Animations</div>
    </div>

    <div style="margin-top:1.5rem;padding:1.2rem 1.5rem;background:var(--white);border-radius:14px;border:1.5px solid var(--border);box-shadow:var(--shadow);max-width:480px;font-size:.83rem;color:var(--muted);line-height:1.7;text-align:left;">
      <strong style="color:var(--navy);display:block;margin-bottom:.5rem;font-family:'Playfair Display',serif;">Layout Notes</strong>
      • Sidebar slides <strong>over</strong> the page using <code>z-index: 495</code> — no content push<br>
      • Header is <strong>sticky</strong> at <code>z-index: 500</code> — always visible above sidebar<br>
      • Footer is <strong>fixed</strong> at bottom with <code>z-index: 400</code><br>
      • Sidebar has a <strong>scrollable body</strong> for overflow navigation items<br>
      • Clicking the <strong>overlay</strong> or <strong>✕</strong> button closes the sidebar<br>
      • Hamburger icon <strong>animates to ✕</strong> when sidebar is open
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
@vite('resources/js/usermenu.js')
</body>
</html>