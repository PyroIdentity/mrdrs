<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Request History — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/history.css')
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

    <a href="#" class="sb-nav-item">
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

    <a href="{{asset('#')}}" class="sb-nav-item active">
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
    <div>
      <h1>Request <span>History</span></h1>
      <p>A complete archive of all your past document requests — completed, rejected, cancelled, and expired.</p>
    </div>
    <div class="hero-right">
      <div class="summary-panel">
        <div class="sp-item"><div class="sp-num" style="color:#86efac" id="hs-completed">0</div><div class="sp-lbl">Completed</div></div>
        <div class="sp-item"><div class="sp-num" style="color:#fda4af" id="hs-rejected">0</div><div class="sp-lbl">Rejected</div></div>
        <div class="sp-item"><div class="sp-num" style="color:#94a3b8" id="hs-cancelled">0</div><div class="sp-lbl">Cancelled</div></div>
        <div class="sp-item"><div class="sp-num" style="color:#fcd34d" id="hs-expired">0</div><div class="sp-lbl">Expired</div></div>
      </div>
      <div class="total-spent">
        <span class="ts-lbl">Total Paid:</span>
        <span class="ts-val" id="totalPaid">₱0.00</span>
      </div>
    </div>
  </div>
</div>

<main>

  <!-- ── EXPORT BAR ── -->
  <div class="export-bar">
    <div class="export-bar-left">
       <strong>Export your history</strong> — download a copy of your complete request records.
    </div>
    <div class="export-btns">
      <button class="btn-export" data-export="csv">Export CSV</button>
      <button class="btn-export" data-export="pdf">PDF Report</button>
      <button class="btn-export gold" data-export="print">Print</button>
    </div>
  </div>

  <!-- ── TOOLBAR ── -->
  <div class="toolbar">
    <div class="search-box">
      <span> </span>
      <input type="text" id="searchInput" placeholder="Search"/>
      <span class="search-clear" id="clearBtn" onclick="clearSearch()">✕</span>
    </div>

    <div class="date-range">
      <input type="date" id="dateFrom"/>
      <span>–</span>
      <input type="date" id="dateTo"/>
    </div>

    <div class="filter-tabs">
      <button class="ftab active" data-filter="all"       >All <span class="fc" id="fc-all">0</span></button>
      <button class="ftab"        data-filter="completed" >Completed <span class="fc" id="fc-completed">0</span></button>
      <button class="ftab"        data-filter="rejected"  >Rejected <span class="fc" id="fc-rejected">0</span></button>
      <button class="ftab"        data-filter="cancelled" >Cancelled <span class="fc" id="fc-cancelled">0</span></button>
      <button class="ftab"        data-filter="expired"   >Expired <span class="fc" id="fc-expired">0</span></button>
    </div>

    <div class="toolbar-right">
      <select class="sort-select" id="sortSel">
        <option value="newest">Newest First</option>
        <option value="oldest">Oldest First</option>
        <option value="alpha">A – Z</option>
        <option value="amount-hi">Amount ↑</option>
        <option value="amount-lo">Amount ↓</option>
      </select>
      <div class="view-toggle">
        <button class="vbtn active" id="vlist" data-view="list" title="List view">☰</button>
        <button class="vbtn"        id="vgrid" data-view="grid" title="Grid view">⊞</button>
      </div>
    </div>
  </div>

  <div class="result-info">
    <span>Showing <strong id="resultCount">0</strong> record(s)</span>
    <a href="{{asset('/My-Requests')}}" style="color:var(--navy2);font-weight:600;font-size:.75rem;text-decoration:none;">← Back to Active Requests</a>
  </div>

  <div class="empty-state" id="emptyState">
    <h3>No records found</h3>
    <p>Try a different keyword, date range, or filter tab.</p>
  </div>

  <div id="historyList"></div>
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

<!-- ── RECEIPT MODAL ── -->
<div class="modal-overlay" id="receiptModal">
  <div class="modal">
    <div class="modal-head">
      <div><h3>Official Receipt</h3><p>Municipality of Taytay — Document Services</p></div>
      <button class="modal-close" id="closeMdlBtn1">✕</button>
    </div>
    <div class="modal-body">
      <div class="receipt">
        <div class="receipt-header">
          <h4>Municipality of Taytay</h4>
          <p>Records & Document Section · Taytay, Rizal</p>
        </div>
        <div class="receipt-rows" id="receiptRows"></div>
        <div class="receipt-total">
          <span class="rt-lbl">Total Amount Paid</span>
          <span class="rt-val" id="receiptTotal">₱0.00</span>
        </div>
        <div class="receipt-stamp">
          <span class="rs-badge">&nbsp; Document Claimed</span>
        </div>
      </div>
      <div class="modal-actions">
        <button class="modal-btn modal-btn-outline" id="closeMdlBtn2">Close</button>
        <button class="modal-btn modal-btn-primary" data-action="download-receipt">Download PDF</button>
      </div>
    </div>
  </div>
</div>

<!-- ── TOAST ── -->
<div class="toast" id="toast">
  <div><strong id="toastTitle"></strong><span id="toastMsg"></span></div>
</div>
@vite('resources/js/history.js')
@vite('resources/js/usermenu.js')
</body>
</html>