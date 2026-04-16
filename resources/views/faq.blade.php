<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FAQs — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  @vite('resources/css/faq.css')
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

    <a href="{{asset('')}}" class="sb-nav-item">
      <div class="sni-icon-wrap sni-bg-gold">🏠</div>
      <div class="sni-text">
        <span class="sni-label">Home</span>
        <span class="sni-desc">System overview & information</span>
      </div>
    </a>

    <a href="{{asset('#')}}" class="sb-nav-item active">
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
        <span class="sni-label">Barangay ID</span>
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

<!-- HERO -->
<div class="hero">
  <h1>Frequently Asked <span>Questions</span></h1>
  <p>Find quick answers to the most common questions about the Municipality of Taytay Document Request System.</p>
  <div class="search-wrap">
    <input type="text" id="searchInput" placeholder="Search a question…" id="faqSearchBtn"/>
    <button id="faqSearchBtn"">Search</button>
  </div>
</div>

<!-- CATEGORY PILLS -->
<div class="categories">
  <div class="cat-pill active" data-cat="all"> All Topics</div>
  <div class="cat-pill" data-cat="general"> General</div>
  <div class="cat-pill" data-cat="account"> Account</div>
  <div class="cat-pill" data-cat="documents"> Documents</div>
  <div class="cat-pill" data-cat="payments"> Payments</div>
  <div class="cat-pill" data-cat="privacy"> Privacy & Security</div>
  <div class="cat-pill" data-cat="technical"> Technical</div>
</div>

<!-- MAIN -->
<main>

  <!-- No results -->
  <div id="noResults">
    <h3>No results found</h3>
    <p>Try a different keyword or browse by category above.</p>
</div>

  <!-- ═══════════════════════════════════════════ -->
  <!--  SECTION 1 — GENERAL                        -->
  <!-- ═══════════════════════════════════════════ -->
  <div class="faq-section" data-section="general">
    <div class="faq-section-head">
      <h2>General Information</h2>
      <span class="sec-count">5 questions</span>
    </div>
    <div class="faq-list">

      <div class="faq-item" data-cat="general">
        <button class="faq-q">
          <div class="faq-q-icon">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          </div>
          <span class="faq-q-text">What is the Municipal Residents Document Request System?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            The Municipality of Taytay Document Request System is an official online portal that allows registered residents to request, track, and receive barangay and municipal documents — without having to visit the municipal hall in person. It is designed to make government services faster, more accessible, and more convenient for every Taytay resident.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="general">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
          <span class="faq-q-text">Who can use this system?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Any registered resident of the Municipality of Taytay, Rizal may use this system. You must first create a free account using a valid government-issued ID. Municipal staff can also use the system to manage and process incoming requests.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="general">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
          <span class="faq-q-text">What are the operating hours of the Document Request System?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            The online portal is available <strong>24 hours a day, 7 days a week</strong> for submitting requests. However, document processing is handled by municipal staff during official working hours:
            <ul>
              <li>Monday to Friday: 8:00 AM – 5:00 PM</li>
              <li>Closed on weekends and public holidays</li>
            </ul>
            Requests submitted outside office hours will be processed on the next business day.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="general">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></div>
          <span class="faq-q-text">How long does document processing take?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Processing times vary by document type:
            <ul>
              <li><strong>Barangay Clearance / Certificate of Residency:</strong> 1–2 business days</li>
              <li><strong>Certificate of Indigency</strong> 1 business day</li>
              <li><strong>Barangay ID:</strong> 3–7 business days</li>
              <li><strong>Business Clearance:</strong> 3–5 business days</li>
            </ul>
            You will be notified via Email or SMS once your document is ready for pick-up.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="general">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
          <span class="faq-q-text">Where do I pick up my requested documents?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            All printed documents are available for pick-up at the <strong>Municipal Hall of Taytay</strong>, specifically at the Document Services Window (Ground Floor). You may also choose the Online/Soft Copy format for eligible documents, which will be sent directly to your registered email address.
            <br><br>
            <strong>Address:</strong> Taytay Municipal Hall, Taytay, Rizal, Philippines
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ═══════════════════════════════════════════ -->
  <!--  SECTION 2 — ACCOUNT                        -->
  <!-- ═══════════════════════════════════════════ -->
  <div class="faq-section" data-section="account">
    <div class="faq-section-head">
      <h2>Account & Registration</h2>
      <span class="sec-count">5 questions</span>
    </div>
    <div class="faq-list">

      <div class="faq-item" data-cat="account">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <span class="faq-q-text">How do I create an account?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Creating an account is free and takes only a few minutes:
            <ol>
              <li>Click <strong>"Register for Free"</strong> on the login page.</li>
              <li>Fill in your personal details (name, birth date, gender, address).</li>
              <li>Provide your email address and contact number.</li>
              <li>Upload a valid government-issued ID for verification.</li>
              <li>Set a secure password and submit your registration.</li>
              <li>Check your email or SMS for a verification link.</li>
            </ol>
            <span class="tag tag-tip">Tip</span> Use an active email address — all notifications will be sent there.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="account">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
          <span class="faq-q-text">I forgot my password. How do I reset it?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            On the Login page, click <strong>"Forgot Password?"</strong> and enter your registered email address or contact number. You will receive a password reset link within a few minutes. The link expires after <strong>30 minutes</strong>, so make sure to use it promptly.
            <br><br>
            If you no longer have access to your registered email or phone, please visit the Municipal Hall in person with a valid ID to request a manual reset.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="account">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></div>
          <span class="faq-q-text">Can I update my personal information after registration?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Yes. You can update most of your profile details (contact number, address, email, password) from your <strong>Account Settings</strong> page. However, changes to your full name, birth date, and government ID must be verified by municipal staff to prevent fraud — this may require an in-person visit.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="account">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg></div>
          <span class="faq-q-text">Can I delete my account?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Yes, you may request account deletion by contacting the Municipal IT Office or Document Services Division. Please note that deleting your account will remove your request history and personal data from the system in compliance with the <strong>Data Privacy Act of 2012 (RA 10173)</strong>. Pending document requests must be completed or cancelled before deletion.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="account">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg></div>
          <span class="faq-q-text">Can I use one account for multiple family members?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Each account is tied to one individual resident and their government-issued ID. To request documents on behalf of a family member, you must use their own registered account, or provide a <strong>Special Power of Attorney (SPA)</strong> when picking up documents. Shared accounts are not allowed as they compromise data integrity and security.
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ═══════════════════════════════════════════ -->
  <!--  SECTION 3 — DOCUMENTS                      -->
  <!-- ═══════════════════════════════════════════ -->
  <div class="faq-section" data-section="documents">
    <div class="faq-section-head">
      <h2>Document Requests</h2>
      <span class="sec-count">6 questions</span>
    </div>
    <div class="faq-list">

      <div class="faq-item" data-cat="documents">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg></div>
          <span class="faq-q-text">What types of documents can I request?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            The system currently supports the following document types:
            <ul>
              <li>Barangay Clearance</li>
              <li>Certificate of Residency</li>
              <li>Certificate of Indigency <span class="tag tag-free">Free</span></li>
              <li>Barangay ID</li>
              <li>Barangay Business Clearance</li>
            </ul>
            More document types may be added in future updates.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="documents">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
          <span class="faq-q-text">How do I submit a document request?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            <ol>
              <li>Log in to your account.</li>
              <li>Go to <strong>"Request a Document"</strong> from your dashboard.</li>
              <li>Select the document type, number of copies, and your preferred format (Printed or Online).</li>
              <li>Choose your preferred pick-up date and time slot.</li>
              <li>Select the purpose of your request.</li>
              <li>Upload supporting documents (Valid ID is required).</li>
              <li>Choose how you want to receive updates (Email / SMS).</li>
              <li>Review the total fees and click <strong>"Submit Document Request"</strong>.</li>
            </ol>
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="documents">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg></div>
          <span class="faq-q-text">How will I know if my request has been approved?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Once your request is processed and approved, you will be notified through:
            <ul>
              <li><strong>Email</strong> — if you opted in during your request</li>
              <li><strong>SMS</strong> — if you opted in during your request</li>
              <li><strong>Dashboard</strong> — your request status will be updated automatically</li>
            </ul>
            The notification will include your reference number, the document name, and the ready-for-pick-up date.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="documents">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></div>
          <span class="faq-q-text">Can I download my document online?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Yes — for eligible documents, you may choose <strong>"Online / Soft Copy"</strong> as your preferred format during the request. Once approved, the document will be emailed to your registered email address as a PDF file with an official digital signature and QR verification code.
            <br><br>
            <span class="tag tag-tip">Note</span> Some documents (e.g., Barangay ID, PSA certificates) are only available in printed form and require physical pick-up.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="documents">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
          <span class="faq-q-text">What if I entered wrong information in my request?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            If your request has not yet been processed, you may cancel it from your <strong>Request History</strong> dashboard and submit a new one with the correct details. If it is already being processed, please contact the Document Services Division immediately through the <strong>Contact Support</strong> section to request a correction.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="documents">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div>
          <span class="faq-q-text">Can I request multiple documents at once?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Currently, each submission handles one document type at a time, but you can specify the <strong>number of copies</strong> (up to 20) per request. To request different document types (e.g., Barangay Clearance and Certificate of Residency), simply submit separate requests for each. All your requests will be visible and trackable from your dashboard.
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ═══════════════════════════════════════════ -->
  <!--  SECTION 4 — PAYMENTS                       -->
  <!-- ═══════════════════════════════════════════ -->
  <div class="faq-section" data-section="payments">
    <div class="faq-section-head">
      <h2>Fees & Payments</h2>
      <span class="sec-count">4 questions</span>
    </div>
    <div class="faq-list">

      <div class="faq-item" data-cat="payments">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
          <span class="faq-q-text">Are there fees for requesting documents?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Yes, most documents have a corresponding fee per copy plus a fixed ₱30.00 processing fee per request. Some documents are free:
            <ul>
              <li>Barangay Clearance — <strong>₱50.00/copy</strong></li>
              <li>Certificate of Residency — <strong>₱50.00/copy</strong></li>
              <li>Barangay ID — <strong>₱100.00</strong></li>
              <li>Business Clearance — <strong>₱200.00/copy</strong></li>
              <li>PSA Certificates — <strong>₱155.00/copy</strong></li>
              <li>Certificate of Indigency — <span class="tag tag-free">Free</span></li>
              <li>Solo Parent / Senior Citizen ID — <span class="tag tag-free">Free</span></li>
              <li>+ Processing Fee — <strong>₱30.00 per request</strong> <span class="tag tag-fee">Always Applied</span></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="payments">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></div>
          <span class="faq-q-text">How and when do I pay?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Payment is currently collected upon pick-up at the Municipal Hall. Accepted payment methods include:
            <ul>
              <li>Cash — at the Document Services Window</li>
              <li>GCash — scan the QR code at the payment counter</li>
              <li>Maya (PayMaya) — scan the QR code at the payment counter</li>
            </ul>
            Online payment integration is being developed and will be available in a future update.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="payments">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg></div>
          <span class="faq-q-text">Can I get a refund if my request is denied?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Since payment is collected only upon pick-up, no advance payment is made — so refunds are generally not applicable. If your request is denied due to incomplete or incorrect information, you will be notified and given the opportunity to correct and resubmit your request at no additional processing fee (within 7 days of the denial notice).
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="payments">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></div>
          <span class="faq-q-text">Are there fee exemptions for senior citizens, PWDs, or indigent residents?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Yes. The following residents may be eligible for fee waivers or discounts:
            <ul>
              <li><strong>Senior Citizens (60+)</strong> — 20% discount on applicable fees under RA 9994</li>
              <li><strong>Persons with Disabilities (PWD)</strong> — 20% discount under RA 10754</li>
              <li><strong>Indigent Residents</strong> — Certificates of Indigency are free of charge</li>
            </ul>
            Please present your Senior Citizen ID, PWD ID, or Indigency Certificate upon pick-up to avail of the discount.
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ═══════════════════════════════════════════ -->
  <!--  SECTION 5 — PRIVACY                        -->
  <!-- ═══════════════════════════════════════════ -->
  <div class="faq-section" data-section="privacy">
    <div class="faq-section-head">
      <h2>Privacy & Security</h2>
      <span class="sec-count">2 questions</span>
    </div>
    <div class="faq-list">

      <div class="faq-item" data-cat="privacy">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
          <span class="faq-q-text">Is my personal information safe?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Yes. The Municipality of Taytay takes data privacy seriously. The system complies with the <strong>Data Privacy Act of 2012 (RA 10173)</strong> and implements the following security measures:
            <ul>
              <li>SSL/TLS encryption for all data in transit</li>
              <li>Encrypted storage for sensitive personal information</li>
              <li>Secure login with password hashing</li>
              <li>Regular security audits by the Municipal IT Office</li>
            </ul>
            Your data will never be shared with third parties without your consent.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="privacy">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
          <span class="faq-q-text">What should I do if I suspect unauthorized access to my account?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Immediately:
            <ol>
              <li>Change your password via the <strong>Account Settings</strong> page or the Forgot Password option.</li>
              <li>Check your request history for any unauthorized submissions.</li>
              <li>Contact the Municipal IT Office through the <strong>Contact Support</strong> section to report the incident.</li>
            </ol>
            We recommend using a strong, unique password and never sharing your credentials with anyone.
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ═══════════════════════════════════════════ -->
  <!--  SECTION 6 — TECHNICAL                      -->
  <!-- ═══════════════════════════════════════════ -->
  <div class="faq-section" data-section="technical">
    <div class="faq-section-head">
      <h2>Technical Support</h2>
      <span class="sec-count">2 questions</span>
    </div>
    <div class="faq-list">

      <div class="faq-item" data-cat="technical">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></div>
          <span class="faq-q-text">What browsers and devices are supported?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            The system is fully responsive and works on all modern devices and browsers:
            <ul>
              <li><strong>Browsers:</strong> Google Chrome (recommended), Mozilla Firefox, Microsoft Edge, Safari</li>
              <li><strong>Devices:</strong> Desktop, Laptop, Tablet, Smartphone</li>
            </ul>
            For the best experience, make sure your browser is up to date. Internet Explorer is not supported.
          </div>
        </div>
      </div>

      <div class="faq-item" data-cat="technical">
        <button class="faq-q" >
          <div class="faq-q-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
          <span class="faq-q-text">I'm experiencing an error or the page won't load. What should I do?</span>
          <span class="faq-toggle">+</span>
        </button>
        <div class="faq-a">
          <div class="faq-a-inner">
            Try these steps in order:
            <ol>
              <li>Refresh the page (Ctrl + R or Cmd + R).</li>
              <li>Clear your browser's cache and cookies.</li>
              <li>Try a different browser or device.</li>
              <li>Check your internet connection.</li>
              <li>If the problem persists, contact us via <strong>Contact Support</strong> and describe the issue, including the page name and any error message displayed.</li>
            </ol>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ── CONTACT STRIP ── -->
  <div class="contact-strip">
    <div class="contact-strip-text">
      <h3>Still have a question?</h3>
      <p>Reach out to the Municipal IT Office or Document Services Division. Our team is ready to assist you on weekdays, 8:00 AM – 5:00 PM.</p>
    </div>
    <div class="contact-strip-actions">
      <a href="{{asset('/Contact-Support')}}" class="btn-contact btn-contact-primary">Call Support</a>
      <a href="{{asset('/Contact-Support')}}" class="btn-contact btn-contact-outline">Send Email</a>
    </div>
  </div>

</main>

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
@vite('resources/js/faq.js')
@vite('resources/js/landingpage.js')
</body>
</html>