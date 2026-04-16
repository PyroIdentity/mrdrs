<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Support — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/support.css')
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

    <a href="{{asset('')}}" class="sb-nav-item">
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

    <a href="{{asset('#')}}" class="sb-nav-item active">
      <div class="sni-icon-wrap sni-bg-green">📞</div>
      <div class="sni-text">
        <span class="sni-label">Contact Support</span>
        <span class="sni-desc">Reach the Records Section</span>
      </div>
    </a>

    <a href="{{asset('#')}}" class="sb-nav-item">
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

<!-- ── HERO ── -->
<div class="hero">
  <h1>Contact <span>Support</span></h1>
  <p>We're here to help. Reach the Municipal Records & Document Section through any of the channels below.</p>
  <div class="hours-bar">
    <div class="hours-item"><div class="hours-dot open"></div> Mon – Fri &nbsp;·&nbsp; 8:00 AM – 5:00 PM</div>
    <div class="hours-item"><div class="hours-dot close"></div> Closed on Weekends & Holidays</div>
  </div>
</div>

<main>

  <!-- ── CONTACT CHANNEL CARDS ── -->
  <div class="channels">

    <!-- Visit -->
    <div class="channel-card">
      <div class="channel-icon-wrap icon-bg-blue">
        🏛️
      </div>
      <div class="channel-label">In-Person Visit</div>
      <div class="channel-title">Municipal Hall</div>
      <div class="channel-detail">Walk in during office hours. Bring a valid ID and your reference number.</div>
      <span class="channel-value">Records & Document Section</span>
      <span class="channel-sub">Ground Floor, Taytay Municipal Hall<br>Taytay, Rizal, Philippines</span>
      <br>
      <a href="https://maps.google.com/?q=Taytay+Municipal+Hall+Rizal" target="_blank" class="channel-action">
        Get Directions
      </a>
    </div>

    <!-- Email -->
    <div class="channel-card featured">
      <div class="channel-icon-wrap icon-bg-gold">
        📧
      </div>
      <div class="channel-label">Email Support</div>
      <div class="channel-title">Send a Message</div>
      <div class="channel-detail">For non-urgent concerns and document-related inquiries. We respond within 1–2 business days.</div>
      <span class="channel-value">docsupport@taytayrizal.gov.ph</span>
      <span class="channel-sub">Official government email — replies in 1–2 business days</span>
      <br>
      <a href="mailto:docsupport@taytayrizal.gov.ph" class="channel-action gold-btn">
        Send Email
      </a>
    </div>

    <!-- Telephone -->
    <div class="channel-card">
      <div class="channel-icon-wrap icon-bg-green" style="position:relative">
        📞
        <div class="channel-badge-live"></div>
      </div>
      <div class="channel-label">Telephone Hotline</div>
      <div class="channel-title">Call Us</div>
      <div class="channel-detail">Speak directly with a staff member for urgent concerns and real-time request status.</div>
      <span class="channel-value">(02) 8 284-1234</span>
      <span class="channel-sub">Mon–Fri · 8:00 AM – 5:00 PM<br>Local 101 – Document Services</span>
      <br>
      <a href="tel:+6282841234" class="channel-action">
        Call Now
      </a>
    </div>

    <!-- SMS / Viber -->
    <div class="channel-card">
      <div class="channel-icon-wrap icon-bg-purple">
        💬
      </div>
      <div class="channel-label">SMS / Viber</div>
      <div class="channel-title">Text or Viber</div>
      <div class="channel-detail">Send a text or Viber message for quick questions. Include your reference number for faster assistance.</div>
      <span class="channel-value">+63 917 123 4567</span>
      <span class="channel-sub">Viber-enabled · Mon–Fri, 8 AM – 5 PM</span>
      <br>
      <a href="viber://chat?number=639171234567" class="channel-action">
        Open Viber
      </a>
    </div>

    <!-- Facebook -->
    <div class="channel-card">
      <div class="channel-icon-wrap icon-bg-blue">
        🌐
      </div>
      <div class="channel-label">Social Media</div>
      <div class="channel-title">Facebook Page</div>
      <div class="channel-detail">Follow our official Facebook page for announcements, holiday notices, and service updates.</div>
      <span class="channel-value">@MunicipalityOfTaytay</span>
      <span class="channel-sub">Official page · Replies may vary</span>
      <br>
      <a href="https://facebook.com/taytaypublicinfo" target="_blank" class="channel-action">
        Visit Page
      </a>
    </div>

    <!-- IT Office -->
    <div class="channel-card">
      <div class="channel-icon-wrap icon-bg-red">
        🛠️
      </div>
      <div class="channel-label">Technical Issues</div>
      <div class="channel-title">IT Support</div>
      <div class="channel-detail">Experiencing login problems, page errors, or system issues? Reach the Municipal IT Office directly.</div>
      <span class="channel-value">itsupport@taytayrizal.gov.ph</span>
      <span class="channel-sub">System bugs · Account issues · Technical errors</span>
      <br>
      <a href="mailto:itsupport@taytayrizal.gov.ph" class="channel-action">
        Email IT Office
      </a>
    </div>

  </div>

  <!-- ── TWO COL: FORM + SIDEBAR ── -->
  <div class="two-col">

    <!-- MESSAGE FORM -->
    <div>
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.2rem;display:flex;align-items:center;gap:.5rem;">
          <span style="display:inline-block;width:4px;height:1.1rem;background:var(--gold);border-radius:2px;"></span>
          Send Us a Message
        </h2>
      </div>
      <div class="card">
        <div class="card-head">
          <div>
            <h3>Online Inquiry Form</h3>
            <p>We'll respond within 1–2 business days via your registered email.</p>
          </div>
        </div>

        <div class="form-body" id="contactFormWrap">
          <div class="grid-2">
            <div class="field">
              <label>Full Name <span class="req">*</span></label>
              <div class="input-wrap">
                <input type="text" id="f-name" placeholder="Juan Dela Cruz" />
              </div>
            </div>
            <div class="field">
              <label>Email Address <span class="req">*</span></label>
              <div class="input-wrap">
                <input type="email" id="f-email" placeholder="you@example.com" />
              </div>
            </div>
          </div>

          <div class="grid-2">
            <div class="field">
              <label>Contact Number</label>
              <div class="input-wrap">
                <input type="tel" id="f-tel" placeholder="+63 9XX XXX XXXX" />
              </div>
            </div>
            <div class="field">
              <label>Concern Type <span class="req">*</span></label>
              <div class="input-wrap">
                <span class="input-icon"></span>
                <select id="f-type">
                  <option value="" disabled selected>Select concern</option>
                  <option>Document Request Status</option>
                  <option>Payment Inquiry</option>
                  <option>Account / Registration Issue</option>
                  <option>Document Correction</option>
                  <option>Pick-up / Scheduling</option>
                  <option>Technical / System Issue</option>
                  <option>Feedback & Suggestions</option>
                  <option>Other</option>
                </select>
              </div>
            </div>
          </div>

          <div class="field">
            <label>Reference Number <span style="color:var(--muted);font-weight:400">(if applicable)</span></label>
            <div class="input-wrap">
              <input type="text" id="f-ref" placeholder="e.g. TYT-583921" />
            </div>
          </div>

          <div class="field">
            <label>Subject <span class="req">*</span></label>
            <div class="input-wrap">
              <input type="text" id="f-subject" placeholder="Brief description of your concern" />
            </div>
          </div>

          <div class="field">
            <label>Message <span class="req">*</span></label>
            <textarea id="f-message" placeholder="Please provide as much detail as possible so we can assist you promptly…" maxlength="800"></textarea>
            <div class="char-count"><span id="charCount">0</span> / 800 characters</div>
          </div>

          <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:1rem;font-size:.78rem;color:var(--muted);">
            <input type="checkbox" id="copyMe" style="width:16px;height:16px;accent-color:var(--navy);cursor:pointer;" />
            <label for="copyMe" style="font-weight:400;cursor:pointer;color:var(--muted);">Send a copy of this message to my email</label>
          </div>

          <button class="btn-submit" id="sendBtn">
            <span class="spinner" id="sendSpinner"></span>
            <span id="sendBtnText">&nbsp;Send Message</span>
          </button>
        </div>

        <!-- Success State -->
        <div class="success-panel" id="successPanel">
          <h3>Message Sent!</h3>
          <p>Your inquiry has been submitted. Our team at the Records & Document Section will respond to <strong>juan@example.com</strong> within 1–2 business days.</p>
          <div class="sp-ref" id="ticketNum">Ticket #: —</div>
          <br>
          <button class="btn-reset" id="resetBtnForm">Submit Another Message</button>
        </div>
      </div>
    </div>

    <!-- SIDEBAR -->
    <div class="side-stack">

      <!-- Office Hours -->
      <div class="card">
        <div class="card-head">
          <div>
            <h3>Office Hours</h3>
            <p>Records & Document Section</p>
          </div>
        </div>
        <div class="hours-list">
          <div class="hours-row">
            <span class="day">Monday</span>
            <span class="time">8:00 AM – 5:00 PM</span>
            <span class="open-tag">Open</span>
          </div>
          <div class="hours-row">
            <span class="day">Tuesday</span>
            <span class="time">8:00 AM – 5:00 PM</span>
            <span class="open-tag">Open</span>
          </div>
          <div class="hours-row">
            <span class="day">Wednesday</span>
            <span class="time">8:00 AM – 5:00 PM</span>
            <span class="open-tag">Open</span>
          </div>
          <div class="hours-row">
            <span class="day">Thursday</span>
            <span class="time">8:00 AM – 5:00 PM</span>
            <span class="open-tag">Open</span>
          </div>
          <div class="hours-row">
            <span class="day">Friday</span>
            <span class="time">8:00 AM – 5:00 PM</span>
            <span class="open-tag">Open</span>
          </div>
          <hr class="hours-divider" />
          <div class="hours-row">
            <span class="day">Saturday</span>
            <span class="closed">Closed</span>
          </div>
          <div class="hours-row">
            <span class="day">Sunday</span>
            <span class="closed">Closed</span>
          </div>
          <div class="hours-row">
            <span class="day">Public Holidays</span>
            <span class="closed">Closed</span>
          </div>
        </div>
      </div>

      <!-- Location -->
      <div class="card" style="overflow:hidden">
        <div class="card-head">
          <div>
            <h3>Our Location</h3>
            <p>Taytay Municipal Hall, Rizal</p>
          </div>
        </div>
        <div class="map-placeholder">
          <div class="map-pin">📍</div>
          <span>Municipality of Taytay</span>
          <small>Taytay, Rizal, Philippines</small>
        </div>
        <div class="location-details">
          <div class="loc-row">
            <div class="loc-text">
              <strong>Municipal Hall</strong>
              <span>Taytay Municipal Hall, Manila East Rd,<br>Taytay, 1920 Rizal, Philippines</span>
            </div>
          </div>
          <div class="loc-row">
            <div class="loc-text">
              <strong>How to Get There</strong>
              <span>Jeepney routes from Pasig, Cainta, or Angono. Tricycle from Taytay Market.</span>
            </div>
          </div>
          <div class="loc-row">
            <div class="loc-text">
              <strong>Parking</strong>
              <span>Free parking available inside the municipal compound.</span>
            </div>
          </div>
          <a href="https://maps.google.com/?q=Taytay+Municipal+Hall+Rizal" target="_blank"
            style="display:flex;align-items:center;justify-content:center;gap:.4rem;margin-top:.4rem;padding:.6rem;background:var(--soft);border:1px solid var(--border);border-radius:8px;font-size:.78rem;font-weight:600;color:var(--navy);text-decoration:none;transition:background .2s;"
            onmouseover="this.style.background='#dce6f5'" onmouseout="this.style.background='var(--soft)'">
            Open in Google Maps
          </a>
        </div>
      </div>

      <!-- Department Directory -->
      <div class="card">
        <div class="card-head">
          <div>
            <h3>Department Directory</h3>
            <p>Direct extensions for other offices.</p>
          </div>
        </div>
        <div class="dept-list">
          <div class="dept-item">
            <div class="dept-info">
              <div class="dept-name">Records & Document Section</div>
              <div class="dept-tel">(02) 8 284-1234</div>
            </div>
            <span class="dept-ext">Loc. 101</span>
          </div>
          <div class="dept-item">
            <div class="dept-info">
              <div class="dept-name">Municipal IT Office</div>
              <div class="dept-tel">(02) 8 284-1234</div>
            </div>
            <span class="dept-ext">Loc. 102</span>
          </div>
          <div class="dept-item">
            <div class="dept-info">
              <div class="dept-name">Cashier / Payment Office</div>
              <div class="dept-tel">(02) 8 284-1234</div>
            </div>
            <span class="dept-ext">Loc. 103</span>
          </div>
          <div class="dept-item">
            <div class="dept-info">
              <div class="dept-name">Civil Registrar's Office</div>
              <div class="dept-tel">(02) 8 284-1234</div>
            </div>
            <span class="dept-ext">Loc. 104</span>
          </div>
          <div class="dept-item">
            <div class="dept-info">
              <div class="dept-name">Business Permits & Licensing</div>
              <div class="dept-tel">(02) 8 284-1234</div>
            </div>
            <span class="dept-ext">Loc. 105</span>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- FAQ CTA -->
  <div class="faq-cta">
    <div class="faq-cta-text">
      <h3>Looking for a quick answer?</h3>
      <p>Check our Frequently Asked Questions page — it covers processing times, fees, document types, payment options, and more.</p>
    </div>
    <a href="{{asset('/FAQs')}}" class="faq-cta-btn">Browse FAQs →</a>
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

<!-- TOAST -->
<div class="toast" id="toast">
  <span>📨</span>
  <div>
    <strong>Message Received!</strong>
    Our team will reply within 1–2 business days.
  </div>
</div>
@vite('resources/js/support.js')
@vite('resources/js/landingpage.js')
</body>
</html>