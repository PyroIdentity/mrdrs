<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Request a Document — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  @vite('resources/css/requestdoc.css')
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
    <a href="{{asset('/Request-Document')}}" class="hn-link active">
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

    <a href="{{asset('/Home')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-gold">🏠</div>
      <div class="sni-text">
        <span class="sni-label">Home</span>
        <span class="sni-desc">Dashboard overview</span>
      </div>
    </a>

    <a href="{{asset('#')}}" class="sb-nav-item active">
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

<!-- HERO -->
<div class="hero">
  <h1>Request a Document</h1>
  <p>Submit your document request online. Processing takes 1–3 business days for most certificates.</p>
</div>

<!-- MAIN LAYOUT -->
<main>

  <!-- ── LEFT: FORM ── -->
  <div>
    <div class="card" style="animation-delay:.05s">
      <div class="card-head">
        <div class="card-head-text">
          <h2>Document Request Form</h2>
          <p>Fill in all required fields to submit your request.</p>
        </div>
      </div>
      <div class="card-body">

        <!-- Document Selection -->
        <div class="sec-label">Document Details</div>

        <div class="field">
          <label for="docType">Type of Document <span class="req">*</span></label>
          <select id="docType">
            <option value="" disabled selected>Select a document</option>
            <option value="barangay_clearance" data-price="50">Barangay Clearance</option>
              <option value="certificate_residency" data-price="50">Certificate of Residency</option>
              <option value="certificate_indigency" data-price="0">Certificate of Indigency</option>
              <option value="barangay_id" data-price="100">Barangay ID</option>
              <option value="business_clearance" data-price="200">Barangay Business Clearance</option>
              <option value="birth_certificate" data-price="155">Birth Certificate</option>
              <option value="death_certificate" data-price="155">Death Certificate</option>
              <option value="marriage_certificate" data-price="155">Marriage Certificate</option>
              <option value="cenomar" data-price="155">CENOMAR</option>
          </select>
        </div>

        <div class="grid-2">
          <div class="field">
            <label>Number of Copies <span class="req">*</span></label>
            <div class="qty-wrap">
              <button type="button" id="qty-btn1" class="qty-btn">−</button>
              <input type="number" class="qty-input" id="quantity" value="1" min="1" max="20"/>
              <button type="button" id="qty-btn2" class="qty-btn">+</button>
            </div>
          </div>
          <div class="field">
            <label>Document Format <span class="req">*</span></label>
            <!-- inline for grid -->
            <div style="display:flex;gap:.5rem;">
              <label style="flex:1;margin:0;font-weight:400;cursor:pointer;display:flex;align-items:center;gap:.4rem;padding:.6rem .7rem;border:1.5px solid var(--border);border-radius:var(--radius);background:#fafbfd;font-size:.8rem;transition:all .2s;" id="lbl-print">
                <input type="radio" name="docFormat" value="printed" id="dcformat1" style="display:none" checked />
                <span></span> Printed
              </label>
              <label style="flex:1;margin:0;font-weight:400;cursor:pointer;display:flex;align-items:center;gap:.4rem;padding:.6rem .7rem;border:1.5px solid var(--border);border-radius:var(--radius);background:#fafbfd;font-size:.8rem;transition:all .2s;" id="lbl-online">
                <input type="radio" name="docFormat" value="online" id="dcformat2" style="display:none" />
                <span></span> Online / Soft Copy
              </label>
            </div>
          </div>
        </div>

        <!-- Schedule -->
        <div class="sec-label">Preferred Schedule</div>
        <div class="grid-2">
          <div class="field">
            <label for="schedDate">Preferred Date <span class="req">*</span></label>
            <input type="date" id="schedDate" min="" />
          </div>
          <div class="field">
            <label for="schedTime">Preferred Time <span class="req">*</span></label>
            <select id="schedTime">
              <option value="" disabled selected>Select time slot</option>
              <option>8:00 AM – 9:00 AM</option>
              <option>9:00 AM – 10:00 AM</option>
              <option>10:00 AM – 11:00 AM</option>
              <option>11:00 AM – 12:00 PM</option>
              <option>1:00 PM – 2:00 PM</option>
              <option>2:00 PM – 3:00 PM</option>
              <option>3:00 PM – 4:00 PM</option>
            </select>
          </div>
        </div>

        <!-- Purpose -->
        <div class="sec-label">Purpose of Request</div>
        <div class="field">
          <label for="purpose">Purpose <span class="req">*</span></label>
          <select id="purpose">
            <option value="" disabled selected>Select purpose</option>
            <option>Employment / Job Application</option>
            <option>Scholarship Application</option>
            <option>Bank / Loan Application</option>
            <option>Travel / Visa Application</option>
            <option>School Enrollment</option>
            <option>Government Benefit / Assistance</option>
            <option>Business Registration</option>
            <option>Legal / Court Requirement</option>
            <option>Personal Use / Record Keeping</option>
            <option>Other</option>
          </select>
        </div>
        <div class="field" id="otherPurposeWrap" style="display:none">
          <label for="otherPurpose">Please specify</label>
          <input type="text" id="otherPurpose" placeholder="Describe the purpose of your request…" />
        </div>

        <button type="button" class="btn-primary" id="submitDoc">
           &nbsp;Submit Document Request
        </button>

      </div>
    </div>
  </div>

  <!-- ── RIGHT: SIDEBAR ── -->
  <div class="docsidebar">

    <!-- Order Summary -->
    <div class="card">
      <div class="card-head">
        <div class="card-head-text">
          <h2>Order Summary</h2>
          <p>Estimated charges for your request.</p>
        </div>
      </div>
      <div class="card-body">
        <div class="summary-rows">
          <div class="summary-row">
            <span class="s-label">Document</span>
            <span class="s-val" id="sum-doc">—</span>
          </div>
          <div class="summary-row">
            <span class="s-label">Format</span>
            <span class="s-val" id="sum-format">Printed</span>
          </div>
          <div class="summary-row">
            <span class="s-label">Copies</span>
            <span class="s-val" id="sum-copies">1</span>
          </div>
          <div class="summary-row">
            <span class="s-label">Unit Price</span>
            <span class="s-val" id="sum-unit">—</span>
          </div>
          <div class="summary-row">
            <span class="s-label">Processing Fee</span>
            <span class="s-val">₱ 30.00</span>
          </div>
          <div class="summary-row total">
            <span class="s-label">Total Payment</span>
            <span class="s-val" id="sum-total">₱ 0.00</span>
          </div>
        </div>
        <div class="payment-note" style="margin-top:1rem">
          <span>Once Staff has approved your request, payment is collected upon pick-up or via GCash on their note. You can check "My Requests" to see more details.</span>
        </div>
      </div>
    </div>

    <!-- Fee Reference -->
    <div class="card">
      <div class="card-head">
        <div class="card-head-text">
          <h2>Document Fees</h2>
          <p>Standard rates per copy (2026)</p>
        </div>
      </div>
      <div class="card-body" style="padding-top:1rem">
        <div class="doc-prices">
          <div class="doc-price-row"><span class="doc-name">Barangay Clearance</span><span class="doc-price">₱ 50</span></div>
          <div class="doc-price-row"><span class="doc-name">Certificate of Residency</span><span class="doc-price">₱ 50</span></div>
          <div class="doc-price-row"><span class="doc-name">Certificate of Indigency</span><span class="doc-price">Free</span></div>
          <div class="doc-price-row"><span class="doc-name">Barangay ID</span><span class="doc-price">₱ 100</span></div>
          <div class="doc-price-row"><span class="doc-name">Business Clearance</span><span class="doc-price">₱ 200</span></div>
          <div class="doc-price-row"><span class="doc-name">Birth Certificate</span><span class="doc-price">₱ 155</span></div>
          <div class="doc-price-row"><span class="doc-name">Death Certificate</span><span class="doc-price">₱ 155</span></div>
          <div class="doc-price-row"><span class="doc-name">Marriage Certificate</span><span class="doc-price">₱ 155</span></div>
          <div class="doc-price-row"><span class="doc-name">CENOMAR</span><span class="doc-price">₱ 155</span></div>
          <div style="border-top:1px dashed var(--border);margin:.4rem 0;"></div>
          <div class="doc-price-row"><span class="doc-name" style="color:var(--muted)">+ Processing Fee</span><span class="doc-price">₱ 30</span></div>
        </div>
      </div>
    </div>

  </div>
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

<!-- TOAST -->
<div class="toast" id="toast">
  <span class="toast-icon"></span>
  <div>
    <strong>Request Submitted!</strong>
    Your document request has been received. Reference #TYT-<span id="refNum"></span>. You will be notified once it's ready.
  </div>
</div>
@vite('resources/js/requestdoc.js')
@vite('resources/js/usermenu.js')
</body>
</html>