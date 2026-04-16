<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mayor Login — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/admin/admin-login.css')
</head>
<body>

<!-- Background layers -->
<div class="bg-layer"></div>
<div class="bg-grid"></div>
<div class="bg-orb orb-1"></div>
<div class="bg-orb orb-2"></div>
<div class="bg-orb orb-3"></div>

<div class="page-wrap">

  
  <!-- ════════════════════════════════════════
       RIGHT PANEL — LOGIN CARD
  ════════════════════════════════════════ -->
  <div class="right-panel">

    <div class="login-card">
      <div class="card-accent"></div>

      <div class="card-header">
        <h2>Mayor Login</h2>
        <p>Authorized personnel only. All access attempts are monitored and logged.</p>
      </div>

      <div class="card-body">

        <!-- Error/success alert -->
        <div class="alert-banner" id="alertBanner">
          <span id="alertMsg">Invalid username or password. Please try again.</span>
        </div>

        <!-- Attempts bar -->
        <div class="attempts-wrap" id="attemptsWrap">
          <div class="attempts-label">
            <span>Failed login attempts</span>
            <strong id="attemptsText">0 / 5</strong>
          </div>
          <div class="attempts-bar">
            <div class="attempts-fill" id="attemptsFill" style="width:0%"></div>
          </div>
        </div>

        <!-- Username -->
        <div class="field">
          <label for="username">Username <span class="req">*</span></label>
          <div class="input-wrap">
            <input type="text" id="username" placeholder="Enter mayor username"
              autocomplete="username" />
          </div>
          <div class="err-text" id="userErr">Please enter your username.</div>
        </div>

        <!-- Password -->
        <div class="field">
          <label for="password">Password <span class="req">*</span></label>
          <div class="input-wrap">
            <input type="password" id="password" placeholder="Enter your password"
              autocomplete="current-password" />
            <button type="button" class="eye-btn" id="eyeBtn" title="Show/hide password">👁</button>
          </div>
          <div class="err-text" id="passErr">Please enter your password.</div>
        </div>

        <!-- Remember + Forgot -->
        <div class="remember-row">
          <label class="remember-check">
            <input type="checkbox" id="rememberMe" />
            <div class="check-box"></div>
            <span class="remember-label">Remember this device</span>
          </label>
          <a href="{{asset('/Contact-Support')}}" class="forgot-link">Forgot password?</a>
        </div>

        <!-- Submit -->
        <button class="btn-submit" id="loginBtn">
          <span class="spinner" id="spinner"></span>
          <span id="btnText">&nbsp;Sign In to Admin</span>
        </button>

        <!-- Back to resident -->
        <div class="back-link">
          Not an admin? &nbsp;<a href="{{asset('/Login')}}">← Back to Resident Login</a>
        </div>

      </div>

      <div class="card-footer">
        <span class="cf-text">
          <strong>Secure Connection</strong> — This portal is for authorized municipal staff only.
          Unauthorized access is a violation of RA 10175 (Cybercrime Prevention Act).
        </span>
      </div>
    </div>

    <div style="margin-top:1.2rem;font-size:.65rem;color:rgba(255,255,255,.18);letter-spacing:.05em;text-align:center;">
      © 2026 Municipality of Taytay  ·  All Rights Reserved  ·  Powered by Group A
    </div>
  </div>
</div>
@vite('resources/js/admin/admin-login.js')
</body>
</html>