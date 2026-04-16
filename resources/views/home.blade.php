<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/home.css')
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
    <a href="{{asset('#')}}" class="hn-link active">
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
    <div class="u-avatar">
    {{ $user && $user->firstname && $user->lastname 
    ? strtoupper($user->firstname[0] . $user->lastname[0]) 
    : '?' }}
  </div>
  <div class="u-name">
    {{ $user->firstname ?? 'Guest' }} {{ $user->lastname ?? '' }}
  </div>
  </a>

  <!-- Logout -->
  <button class="btn-logout" id="logOut-btn">
    <span class="lo-text">Log Out</span>
    <form id="logoutForm" method="POST" action="/logout">@csrf</form>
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
      <div class="sb-avatar">{{ $user && $user->firstname && $user->lastname 
    ? strtoupper($user->firstname[0] . $user->lastname[0]) 
    : '?' }}</div>
      <div class="sb-user-info">
        <div class="sb-name">{{ $user->firstname ?? 'Guest' }} {{ $user->lastname ?? '' }}</div>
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

    <a href="{{asset('/User-FAQs')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-purple">❓</div>
      <div class="sni-text">
        <span class="sni-label">FAQs</span>
        <span class="sni-desc">Frequently asked questions</span>
      </div>
    </a>

    <a href="{{asset('/User-Contact-Support')}}" class="sb-nav-item">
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
      <form id="logoutForm2" method="POST" action="/logout">@csrf</form>
    </div>
    <div class="sb-version">Municipality of Taytay MRDRS · v1.3.0 · Group A</div>
  </div>

</aside>

<!-- ── HERO ── -->
<div class="hero">
  <div class="hero-orb hero-orb-1"></div>
  <div class="hero-orb hero-orb-2"></div>
  <div class="hero-inner">
    <div>
      <div class="greeting-time" id="timeGreeting">Good day</div>
      <h1>Good Day, <span>Juan.</span></h1>
      <p class="hero-sub">Welcome back to the Municipality of Taytay's Document Request System. What can we help you with today?</p>
      <div class="hero-date" id="liveDate">Loading date…</div>
    </div>

    <div class="profile-card">
      <div class="profile-avatar-lg">{{ $user && $user->firstname && $user->lastname 
    ? strtoupper($user->firstname[0] . $user->lastname[0]) 
    : '?' }}</div>
      <div class="profile-name">{{ $user->firstname ?? 'Guest' }} {{ $user->lastname ?? '' }}</div>
      <div class="profile-status">Verified Account</div>
    </div>
  </div>
</div>

<!-- ── PAGE BODY ── -->
<div class="page-body">

  <!-- WHAT DO YOU WANT TO REQUEST -->
  <div class="sec-heading" style="margin-top:.5rem">
    <h2><span class="sh-accent"></span>What Do You Want to Request?</h2>
    <a href="{{asset('/Request-Document')}}">View All Documents →</a>
  </div>

  <div class="doc-grid">

    <div class="doc-card">
      <div class="doc-card-top">
        <div class="doc-card-info">
          <div class="doc-card-name">Barangay Clearance</div>
          <div class="doc-card-full">Barangay Certificate</div>
        </div>
        <div class="doc-card-price">₱50</div>
      </div>
      <div class="doc-card-bottom">
        <span class="doc-card-days">⏱ 1–2 days</span>
        <a href="{{asset('/Request-Document')}}" class="btn-req">+ Request</a>
      </div>
    </div>

    <div class="doc-card">
      <div class="doc-card-top">
        <div class="doc-card-info">
          <div class="doc-card-name">Certificate of Residency</div>
          <div class="doc-card-full">Barangay Certificate</div>
        </div>
        <div class="doc-card-price">₱50</div>
      </div>
      <div class="doc-card-bottom">
        <span class="doc-card-days">⏱ 1–2 days</span>
        <a href="{{asset('/Request-Document')}}" class="btn-req">+ Request</a>
      </div>
    </div>

    <div class="doc-card">
      <div class="doc-card-top">
        <div class="doc-card-info">
          <div class="doc-card-name">Certificate of Indigency</div>
          <div class="doc-card-full">Barangay / Municipal</div>
        </div>
        <div class="doc-card-price" style="color:var(--green)">Free</div>
      </div>
      <div class="doc-card-bottom">
        <span class="doc-card-days">⏱ 1 day</span>
        <a href="{{asset('/Request-Document')}}" class="btn-req">+ Request</a>
      </div>
    </div>

    <div class="doc-card">
      <div class="doc-card-top">
        <div class="doc-card-info">
          <div class="doc-card-name">Barangay ID</div>
          <div class="doc-card-full">Barangay Identification</div>
        </div>
        <div class="doc-card-price">₱100</div>
      </div>
      <div class="doc-card-bottom">
        <span class="doc-card-days">⏱ 3-5 day</span>
        <a href="{{asset('/Request-Document')}}" class="btn-req">+ Request</a>
      </div>
    </div>

    <div class="doc-card">
      <div class="doc-card-top">
        <div class="doc-card-info">
          <div class="doc-card-name">Business Clearance</div>
          <div class="doc-card-full">Barangay Business Permit</div>
        </div>
        <div class="doc-card-price">₱200</div>
      </div>
      <div class="doc-card-bottom">
        <span class="doc-card-days">⏱ 3–5 days</span>
        <a href="{{asset('/Request-Document')}}" class="btn-req">+ Request</a>
      </div>
    </div>

    <div class="doc-card">
      <div class="doc-card-top">
        <div class="doc-card-info">
          <div class="doc-card-name">Birth Certificate</div>
          <div class="doc-card-full">Local Civil Registrar</div>
        </div>
        <div class="doc-card-price">₱155</div>
      </div>
      <div class="doc-card-bottom">
        <span class="doc-card-days">⏱ 3–5 days</span>
        <a href="{{asset('/Request-Document')}}" class="btn-req">+ Request</a>
      </div>
    </div>

    <div class="doc-card">
      <div class="doc-card-top">
        <div class="doc-card-info">
          <div class="doc-card-name">Death Certificate</div>
          <div class="doc-card-full">Local Civil Registrar</div>
        </div>
        <div class="doc-card-price">₱155</div>
      </div>
      <div class="doc-card-bottom">
        <span class="doc-card-days">⏱ 3–5 days</span>
        <a href="{{asset('/Request-Document')}}" class="btn-req">+ Request</a>
      </div>
    </div>

    <div class="doc-card">
      <div class="doc-card-top">
        <div class="doc-card-info">
          <div class="doc-card-name">Marriage Certificate</div>
          <div class="doc-card-full">Local Civil Registrar</div>
        </div>
        <div class="doc-card-price">₱155</div>
      </div>
      <div class="doc-card-bottom">
        <span class="doc-card-days">⏱ 3–5 days</span>
        <a href="{{asset('/Request-Document')}}" class="btn-req">+ Request</a>
      </div>
    </div>

    <div class="doc-card">
      <div class="doc-card-top">
        <div class="doc-card-info">
          <div class="doc-card-name">CENOMAR</div>
          <div class="doc-card-full">Certificate of No Marriage</div>
        </div>
        <div class="doc-card-price">₱155</div>
      </div>
      <div class="doc-card-bottom">
        <span class="doc-card-days">⏱ 3–5 days</span>
        <a href="{{asset('/Request-Document')}}" class="btn-req">+ Request</a>
      </div>
    </div>

  </div>

  

  <!-- KEY FEATURES -->
  <div class="sec-heading">
    <h2><span class="sh-accent"></span>Key Features</h2>
  </div>
  <div class="features-grid">
    <div class="feat-card">
      <div class="feat-icon">📝</div>
      <div class="feat-name">Online Request Form</div>
      <div class="feat-desc">Submit document requests anytime, anywhere — no queuing needed.</div>
    </div>
    <div class="feat-card">
      <div class="feat-icon">📊</div>
      <div class="feat-name">Request Tracking</div>
      <div class="feat-desc">Monitor your document's real-time status from submission to release.</div>
    </div>
    <div class="feat-card">
      <div class="feat-icon">🔔</div>
      <div class="feat-name">Email & SMS Alerts</div>
      <div class="feat-desc">Get instant notifications when your document is ready for pick-up.</div>
    </div>
    <div class="feat-card">
      <div class="feat-icon">🔐</div>
      <div class="feat-name">Secure Login</div>
      <div class="feat-desc">Your data is protected under the Data Privacy Act (RA 10173).</div>
    </div>
    <div class="feat-card">
      <div class="feat-icon">💾</div>
      <div class="feat-name">Document Management</div>
      <div class="feat-desc">Store and access your verified documents safely in your account.</div>
    </div>
    <div class="feat-card">
      <div class="feat-icon">📱</div>
      <div class="feat-name">Mobile Friendly</div>
      <div class="feat-desc">Fully responsive — works seamlessly on phones, tablets, and desktops.</div>
    </div>
    <div class="feat-card">
      <div class="feat-icon">🖨️</div>
      <div class="feat-name">Printable Documents</div>
      <div class="feat-desc">Pick up printed, officially signed copies at the municipal hall.</div>
    </div>
    <div class="feat-card">
      <div class="feat-icon">🛡️</div>
      <div class="feat-name">Admin Monitoring</div>
      <div class="feat-desc">Municipal staff can review, approve, and track all requests efficiently.</div>
    </div>
  </div>

</div>

<!-- ════════════════════════════════════════
     FOOTER
════════════════════════════════════════ -->
<footer>
  <div class="footer-left">
    <a href="{{asset('/User-FAQs')}}"    class="footer-link"><span class="fl-icon">❓</span> FAQ's</a>
    <a href="{{asset('/User-Contact-Support')}}" class="footer-link"><span class="fl-icon">📞</span> Contact Support</a>
    <a href="#"            class="footer-link"><span class="fl-icon">ℹ️</span> About</a>
  </div>
 
  <div class="footer-right">
    &copy; 2026 Municipality of Taytay &nbsp;·&nbsp; All Rights Reserved &nbsp;·&nbsp; Powered by <span class="group-tag">Group A</span>
  </div>
</footer>
<script>
    const loggedInUser = @json($user->firstname);
</script>
@vite('resources/js/home.js')
@vite('resources/js/usermenu.js')
</script>
</body>
</html>