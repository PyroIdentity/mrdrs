<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Log In — Municipal Residents Document Request System — Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  @vite('resources/css/login.css')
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
  <h1>Log Into Your Account</h1>
  <p>Access your resident dashboard to request and track municipal documents online.</p>
</div>

<!-- MAIN -->
<main>
  <div class="card">

    <!-- Card Header -->
    <div class="card-header">
      <div class="card-header-text">
        <h2>Resident Sign In</h2>
        <p>Enter your registered credentials to continue.</p>
      </div>
    </div>

    <!-- Form Body -->
    <div class="form-body">

      <!-- Error Alert -->
      <div class="alert" id="loginAlert">
        <span id="alertMsg">Invalid email/contact number or password. Please try again.</span>
      </div>

      <div class="section-label">Account Credentials</div>

      <form id="loginForm" novalidate>

        <!-- Email / Contact -->
        <div class="field">
          <label for="identifier">Email Address or Contact Number <span class="req">*</span></label>
          <div class="input-wrap">
            <input
              type="text"
              id="identifier"
              placeholder="you@example.com or 09XXXXXXXXX"
              autocomplete="username"
              required
            />
          </div>
          <div class="err-msg" id="identErr">Please enter your email address or contact number.</div>
        </div>

        <!-- Password -->
        <div class="field">
          <label for="password">Password <span class="req">*</span></label>
          <div class="input-wrap">
            <input
              type="password"
              id="password"
              placeholder="Enter your password"
              autocomplete="current-password"
              required
            />
            <button type="button" class="eye-btn" id="eyeBtn" title="Show/Hide password" aria-label="Toggle password visibility">👁</button>
          </div>
          <div class="err-msg" id="passErr">Please enter your password.</div>
        </div>

        <!-- Forgot Password -->
        <div class="forgot-row">
          <a href="#" id="forgotLink">Forgot Password?</a>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn-primary" id="loginBtn">
          <span class="spinner" id="spinner"></span>
          <span id="btnText">&nbsp;Log In</span>
        </button>

      </form>

      <!-- Divider -->
      <div class="or-divider">or</div>

      <!-- Register -->
       <a href="{{asset('/Registration')}}">
        <button class="btn-secondary">
         Don't have an account? &nbsp;<strong>Register for free</strong>
        </button>
       </a>
    </div>

    <!-- Info Strip -->
    <div class="info-strip">
      <span class="info-strip-icon"></span>
      Your information is protected under RA 10173 — Data Privacy Act of 2012.
    </div>

  </div>
</main>

<!-- FORGOT PASSWORD MODAL -->
<div class="modal-overlay" id="forgotModal">
  <div class="modal">
    <div class="modal-head">
      <div>
        <h3>Reset Your Password</h3>
        <p>We'll send a reset link to your registered email.</p>
      </div>
      <button class="modal-close" id="closeModal">✕</button>
    </div>
    <div class="modal-body">

      <!-- Form state -->
      <div id="forgotForm">
        <p>Enter the email address or contact number linked to your account and we'll send you a password reset link.</p>
        <div class="field">
          <label for="resetIdent">Email Address or Contact Number <span class="req">*</span></label>
          <div class="input-wrap">
            <span class="input-icon"></span>
            <input type="text" id="resetIdent" placeholder="you@example.com or 09XXXXXXXXX" />
          </div>
          <div class="err-msg" id="resetErr">Please enter your email or contact number.</div>
        </div>
        <button type="button" class="btn-primary" id="sendResetBtn" style="margin-top:.3rem">
          <span class="spinner" id="resetSpinner"></span>
          <span id="resetBtnText">Send Reset Link</span>
        </button>
      </div>

      <!-- Success state -->
      <div class="modal-success" id="resetSuccess">
        <h4>Reset Link Sent!</h4>
        <p>Check your email or SMS inbox for the password reset link. It will expire in 30 minutes.</p>
        <button class="btn-secondary" style="margin-top:1.2rem" id="closeFPWindow">Close</button>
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
@vite('resources/js/login.js')
@vite('resources/js/landingpage.js')
</body>
</html>