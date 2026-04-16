<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>My Requests — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/requests.css')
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
    <a href="{{asset('/Home')}}" class="hn-link">
      <span class="hn-icon">🏠</span>
      <span class="hn-label">Home</span>
    </a>
    <a href="{{asset('/Request-Document')}}" class="hn-link">
      <span class="hn-icon">📄</span>
      <span class="hn-label">Request</span>
    </a>
    <a href="{{asset('#')}}" class="hn-link active">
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

    <a href="{{asset('/Home')}}" class="sb-nav-item">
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

    <a href="{{asset('#')}}" class="sb-nav-item active">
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
  <div class="hero-inner">
    <div class="hero-text">
      <h1>My <span>Requests</span></h1>
      <p>Track the status of all your submitted document requests. Click any request to expand its details and progress.</p>
    </div>
    <div class="hero-stats">
      <div class="hero-stat"><div class="hero-stat-num" id="hs-total">6</div><div class="hero-stat-lbl">Total</div></div>
      <div class="hero-stat"><div class="hero-stat-num" id="hs-pending" style="color:#fcd34d">2</div><div class="hero-stat-lbl">Pending</div></div>
      <div class="hero-stat"><div class="hero-stat-num" id="hs-approved" style="color:#86efac">2</div><div class="hero-stat-lbl">Approved</div></div>
      <div class="hero-stat"><div class="hero-stat-num" id="hs-rejected" style="color:#fda4af">1</div><div class="hero-stat-lbl">Rejected</div></div>
      <div class="hero-stat"><div class="hero-stat-num" id="hs-done" style="color:#94a3b8">1</div><div class="hero-stat-lbl">Done</div></div>
    </div>
  </div>
</div>


<main>

  <!-- ── TOOLBAR ── -->
  <div class="toolbar">
    <!-- Search -->
    <div class="search-box">
      <span> </span>
      <input type="text" id="searchInput" placeholder="Search" />
      <span class="search-clear" id="clearBtn">✕</span>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
      <button class="ftab active" data-filter="all"        >All <span class="ftab-count" id="fc-all">6</span></button>
      <button class="ftab"        data-filter="pending"    >Pending <span class="ftab-count" id="fc-pending">2</span></button>
      <button class="ftab"        data-filter="processing" >Processing <span class="ftab-count" id="fc-processing">0</span></button>
      <button class="ftab"        data-filter="approved"   >Approved <span class="ftab-count" id="fc-approved">2</span></button>
      <button class="ftab"        data-filter="ready"      >Ready <span class="ftab-count" id="fc-ready">0</span></button>
      <button class="ftab"        data-filter="rejected"   >Rejected <span class="ftab-count" id="fc-rejected">1</span></button>
      <button class="ftab"        data-filter="completed"  >Done <span class="ftab-count" id="fc-completed">1</span></button>
    </div>

    <!-- Right side -->
    <div class="toolbar-right">
      <select class="sort-select" id="sortBtn">
        <option value="newest">Newest First</option>
        <option value="oldest">Oldest First</option>
        <option value="alpha">A – Z</option>
        <option value="status">By Status</option>
      </select>
      <div class="view-toggle">
        <button class="vbtn active" id="vlist" data-view="list" title="List view">☰</button>
        <button class="vbtn" id="vgrid" data-view="grid" title="Grid view">⊞</button>
      </div>
      <a href="{{asset('/Request-Document')}}" class="btn-new-req">＋ New Request</a>
    </div>
  </div>

  <!-- Result count -->
  <div class="result-info">
    <span>Showing <strong id="resultCount">6</strong> request(s)</span>
    <span id="historyNote" style="color:var(--muted);font-size:.75rem;">Last updated: April 11, 2026</span>
  </div>

  <!-- Empty state -->
  <div class="empty-state" id="emptyState">
    <h3>No requests found</h3>
    <p>No results match your search or filter. Try a different keyword or select a different status tab.</p>
  </div>

  <!-- ── REQUEST LIST ── -->
  <div id="requestList"></div>

  <!-- Pagination -->
  <div class="pagination" id="pagination"></div>

</main>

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

<!-- ── CANCEL MODAL ── -->
<div class="modal-overlay" id="cancelModal">
  <div class="modal">
    <div class="modal-head">
      <div><h3>Cancel Request</h3><p>This action cannot be undone.</p></div>
      <button class="modal-close" id="CloseMdlBtn1">✕</button>
    </div>
    <div class="modal-body">
      <p>Are you sure you want to cancel request <strong id="cancelRef"></strong>? The request will be permanently removed from your active list.</p>
      <div class="modal-actions">
        <button class="modal-btn modal-btn-cancel" id="CloseMdlBtn2">Keep Request</button>
        <button class="modal-btn modal-btn-confirm" id="confirmMdlBtn">Yes, Cancel It</button>
      </div>
    </div>
  </div>
</div>

<!-- ── TOAST ── -->
<div class="toast" id="toast">
  <div><strong id="toastTitle"></strong><span id="toastMsg"></span></div>
</div>
@vite('resources/js/requests.js')
@vite('resources/js/usermenu.js')
</body>
</html>