<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Staff Login — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/manager/manager-login.css')
</head>
<body>

<div class="bg-layer"></div>
<div class="bg-grid"></div>
<div class="bg-orb orb-1"></div>
<div class="bg-orb orb-2"></div>
<div class="bg-orb orb-3"></div>

<div class="page-wrap">

  <!-- ════════════════════════════════════════
       RIGHT PANEL
  ════════════════════════════════════════ -->
  <div class="right-panel">

    <!-- Login Card -->
    <div class="login-card">
      <div class="card-accent"></div>

      <div class="card-header">
        <h2>Municipal Staff Log In</h2>
        <p>Enter your credentials to access the Document Request System.</p>
      </div>

      <div class="card-body">

        <!-- Alert banner -->
        <div class="alert-banner" id="alertBanner">
          <span id="alertMsg">Invalid username or password. Please try again.</span>
        </div>

        <!-- Attempts bar -->
        <div class="attempts-wrap" id="attemptsWrap">
          <div class="attempts-label">
            <span>Failed attempts</span>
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
            <input type="text" id="username" placeholder="Enter your username"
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
            <span class="remember-label">Remember me</span>
          </label>
          <a href="/Contact-Support" class="forgot-link">Forgot Password?</a>
        </div>

        <!-- Submit -->
        <button class="btn-submit" id="loginBtn">
          <span class="spinner" id="spinner"></span>
          <span id="btnText">&nbsp;Log In</span>
        </button>

      </div><!-- end card-body -->

      <div class="card-footer">
        <span class="cf-text">
          <strong>Authorized Personnel Only.</strong>
          This portal is restricted to approved municipal staff. Unauthorized access violates RA 10175.
        </span>
      </div>

    </div><!-- end login-card -->

    <div class="version-tag">© 2026 Municipality of Taytay  ·  All Rights Reserved  ·  Powered by Group A</div>

  </div><!-- end right-panel -->

</div><!-- end page-wrap -->
@vite('resources/js/manager/manager-login.js')
</body>
</html>