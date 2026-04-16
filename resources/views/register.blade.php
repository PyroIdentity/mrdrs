<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Create Account — Municipal Residents Document Request System — Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  @vite('resources/css/register.css')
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
  <h1>Create Your Account</h1>
  <p>Register to request barangay certificates, clearances, and other municipal documents online — anytime, anywhere.</p>
</div>

<!-- MAIN -->
<main>
  <div class="card">

    <!-- Card Header -->
    <div class="card-header">
      <div class="card-header-text">
        <h2>Resident Registration</h2>
        <p>All information must match your valid government-issued ID.</p>
      </div>
    </div>

    <!-- Form -->
    <form id="registerForm" novalidate>

      <!-- PERSONAL INFORMATION -->
      <div class="section-label">Personal Information</div>
      <div class="grid grid-3">
        <div class="field">
          <label>Last Name <span class="req">*</span></label>
          <input id="lastNameDB" type="text" placeholder="e.g. Dela Cruz" required />
        </div>
        <div class="field">
          <label>First Name <span class="req">*</span></label>
          <input id="firstNameDB" type="text" placeholder="e.g. Juan" required />
        </div>
        <div class="field">
          <label>Middle Name</label>
          <input id="middleNameDB" type="text" placeholder="e.g. Santos" />
        </div>
      </div>

      <div class="grid grid-2">
        <div class="field">
          <label>Gender <span class="req">*</span></label>
          <select id="genderDB" required>
            <option value="" disabled selected>Select gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Prefer not to say</option>
          </select>
        </div>
        <div class="field">
          <label>Date of Birth <span class="req">*</span></label>
          <input id="dateofbirthDB" type="date" required />
        </div>
      </div>

      <!-- CONTACT & ADDRESS -->
      <div class="section-label">Contact & Address</div>
      <div class="grid grid-2">
        <div class="field">
          <label>Email Address <span class="req">*</span></label>
          <input id="emailDB" type="email" placeholder="you@example.com" required />
        </div>
        <div class="field">
          <label>Contact Number <span class="req">*</span></label>
          <input id="contactDB" type="tel" placeholder="+639XXXXXXXXX" required />
        </div>
      </div>
      <div class="grid grid-1" style="margin-bottom:1.5rem">
        <div class="field">
          <label>Home Address <span class="req">*</span></label>
          <input id="addressDB" type="text" placeholder="House No., Street, Barangay, Municipality" required />
        </div>
      </div>

      <!-- PASSWORD -->
      <div class="section-label">Account Security</div>
      <div class="grid grid-2">
        <div class="field">
          <label>New Password <span class="req">*</span></label>
          <div class="pw-wrapper">
            <input type="password" id="passwordDB" placeholder="Create a strong password" required />
            <button type="button" class="toggle-pw">👁</button>
          </div>
          <div class="pw-strength">
            <div class="pw-bar" id="bar1"></div>
            <div class="pw-bar" id="bar2"></div>
            <div class="pw-bar" id="bar3"></div>
            <div class="pw-bar" id="bar4"></div>
          </div>
          <div class="pw-hint" id="pwHint">Min. 8 characters with a number and symbol.</div>
        </div>
        <div class="field">
          <label>Confirm Password <span class="req">*</span></label>
          <div class="pw-wrapper">
            <input type="password" id="pw2" placeholder="Repeat your password" required />
            <button type="button" class="toggle-pw">👁</button>
          </div>
        </div>
      </div>

      <!-- PREFERENCES -->
      <div class="required-note"><span>*</span> Required fields</div>
      <div class="checks">
        <label class="check-row">
          <input id="alert_emailDB" type="checkbox" />
          <span class="checkbox-box"></span>
          Receive Announcements via Email
        </label>
        <label class="check-row">
          <input id="alert_smsDB" type="checkbox" />
          <span class="checkbox-box"></span>
          Receive Announcements via SMS
        </label>
        <label class="check-row">
          <input id="regis_agreement" type="checkbox" required />
          <span class="checkbox-box"></span>
          I agree to the <u>Terms & Conditions</u> and <u>Privacy Policy</u> <span class="req">*</span>
        </label>
      </div>

      <button id="regis-Btn" type="submit" class="btn-primary">&nbsp;Register Account</button>
      <button type="button" class="btn-secondary"><a href="{{asset('/Login')}}">Already have an account? Sign in</a></button>

    </form>
  </div>
</main>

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
@vite('resources/js/register.js')
@vite('resources/js/landingpage.js')
</body>
</html>