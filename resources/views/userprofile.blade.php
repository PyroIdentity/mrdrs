<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>My Profile — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/userprofile.css')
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
  <a href="{{asset('#')}}" class="user-chip" title="View Profile">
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

    <a href="{{asset('#')}}" class="sb-nav-item active">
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

<!-- ── PROFILE HERO ── -->
<div class="profile-hero">
  <div class="hero-inner">
    <!-- Avatar -->
    <div class="avatar-block">
      <div class="avatar-ring" title="Click to change photo">
        <span id="avatarInitials">{{ $user && $user->firstname && $user->lastname 
    ? strtoupper($user->firstname[0] . $user->lastname[0]) 
    : '?' }}</span>
      </div>
    </div>

    <!-- Info -->
    <div class="hero-info">
      <div class="hero-badge">Verified Resident</div>
      <h1>{{ $user->firstname ?? 'Guest' }} {{ $user && $user->middlename? strtoupper($user->middlename[0]) : '?' }}. {{ $user->lastname ?? '' }}</h1>
    </div>
  </div>
</div>

<!-- ── PAGE WRAP ── -->
<div class="page-wrap">

  <!-- ── MAIN SECTIONS ── -->
  <div class="profile-main">

    <!-- 1. PERSONAL INFORMATION -->
    <div class="section-card" id="sec-personal">
      <div class="sc-head">
        <div class="sc-head-text"><h3>Personal Information</h3><p>Update your name, birth date, and gender.</p></div>
      </div>
      <div class="sc-body">
        <div class="field-grid fg-3" style="margin-bottom:1rem">
          <div class="field">
            <label>Last Name <span class="req">*</span></label>
            <input type="text" placeholder="Last Name" id="lastname" value="{{ $user->lastname }}" />
          </div>
          <div class="field">
            <label>First Name <span class="req">*</span></label>
            <input type="text" placeholder="First Name" id="firstname" value="{{ $user->firstname }}" />
          </div>
          <div class="field">
            <label>Middle Name</label>
            <input type="text" id="middleName" placeholder="Middle Name" value="{{ $user->middlename }}" />
          </div>
        </div>
        <div class="field-grid fg-2" style="margin-bottom:1.4rem">
          <div class="field">
            <label>Gender <span class="req">*</span></label>
            <select id="gender" name="gender">
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Prefer not to say">Prefer not to say</option>
            </select>
          </div>
          <div class="field">
            <label>Date of Birth <span class="req">*</span></label>
            <input type="date" id="dateofbirth" name="dateofbirth" value="{{ $user->dateofbirth }}" placeholder="YYYY-MM-DD" />
          </div>
        </div>
      </div>
    </div>

    <!-- 2. CONTACT DETAILS -->
    <div class="section-card" id="sec-contact">
      <div class="sc-head">
        <div class="sc-head-text"><h3>Contact Details</h3><p>Manage your email address and contact number.</p></div>
      </div>
      <div class="sc-body">
        <div class="field-grid fg-2" style="margin-bottom:1.1rem">
          <div class="field">
            <label>Email Address <span class="req">*</span></label>
            <div class="input-wrap">
              <input type="email" id="email" placeholder="juan.delacruz@gmail.com" value="{{ $user->email }}" />
            </div>
          </div>
          <div class="field">
            <label>Contact Number</label>
            <div class="input-wrap">
              <input type="tel" id="phone" placeholder="+63 917 123 4567" value="{{ $user->contact }}" />
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 3. HOME ADDRESS -->
    <div class="section-card" id="sec-address">
      <div class="sc-head">
        <div class="sc-head-text"><h3>Home Address</h3><p>Keep your residential address up to date.</p></div>
      </div>
      <div class="sc-body">
        <div class="field" style="margin-bottom:1.1rem">
            <label>House / Unit No. & Street <span class="req">*</span></label>
            <input type="text" id="address" placeholder="123 Sampaguita St." value="{{ $user->address }}" />
          </div>
      </div>
    </div>

    <!-- 5. CHANGE PASSWORD -->
    <div class="section-card" id="sec-password">
      <div class="sc-head">
        <div class="sc-head-text"><h3>Change Password</h3><p>Use a strong, unique password to protect your account.</p></div>
      </div>
      <div class="sc-body">
        <div class="field" style="margin-bottom:1rem">
          <label>Current Password <span class="req">*</span></label>
          <div class="input-wrap">
            <input type="password" id="pwCurrent" placeholder="Enter your current password"/>
            <button class="eye-btn" type="button" data-target="pwCurrent">👁</button>
          </div>
        </div>
        <div class="field-grid fg-2" style="margin-bottom:.3rem">
          <div class="field">
            <label>New Password <span class="req">*</span></label>
            <div class="input-wrap">
              <input type="password" id="pwNew" placeholder="At least 8 characters" />
              <button class="eye-btn" type="button" data-target="pwNew">👁</button>
            </div>
            <div class="pw-bars"><div class="pw-bar" id="bar1"></div><div class="pw-bar" id="bar2"></div><div class="pw-bar" id="bar3"></div><div class="pw-bar" id="bar4"></div></div>
            <div class="pw-hint" id="pwHint">Min 8 characters with a number and symbol.</div>
          </div>
          <div class="field">
            <label>Confirm New Password <span class="req">*</span></label>
            <div class="input-wrap">
              <input type="password" id="pwConfirm" placeholder="Repeat new password" />
              <button class="eye-btn" type="button" data-target="pwConfirm">👁</button>
            </div>
          </div>
        </div>
        <div style="background:var(--soft);border:1px solid var(--border);border-radius:10px;padding:.7rem 1rem;font-size:.75rem;color:var(--muted);margin-top:.6rem;margin-bottom:1.3rem;line-height:1.5;">
          <strong style="color:var(--navy);display:block;margin-bottom:.25rem;">Password Tips:</strong>
          Use at least 8 characters · Mix uppercase, numbers & symbols · Avoid using your name or birthdate · Don't reuse old passwords
        </div>
        <div class="btn-row">
          <button class="btn-save" id="savePs-btn"><span class="save-spinner" id="sp-password"></span>Update Password</button>
          <button class="btn-cancel-edit" id="discard-btn5">Discard</button>
        </div>
      </div>
    </div>

    <!-- 6. NOTIFICATIONS -->
    <div class="section-card" id="sec-notifs">
      <div class="sc-head">
        <div class="sc-head-text"><h3>Notification Preferences</h3><p>Choose how you receive updates from the municipal office.</p></div>
      </div>
      <div class="sc-body">
        <div class="toggle-row">
  <div class="toggle-info">
    <strong>Notifications via Email</strong>
    <span>Receive municipal service updates to your registered email address.</span>
  </div>
  <label class="toggle-switch">
    <input type="checkbox" id="notif-email" name="alert_email" value="1" {{ $user->alert_email ? 'checked' : '' }} />
    <span class="toggle-slider"></span>
  </label>
</div>

<div class="toggle-row">
  <div class="toggle-info">
    <strong>Notifications via SMS</strong>
    <span>Receive text messages and updates to your registered mobile number.</span>
  </div>
  <label class="toggle-switch">
    <input type="checkbox" id="notif-sms" name="alert_sms" value="1" {{ $user->alert_sms ? 'checked' : '' }} />
    <span class="toggle-slider"></span>
  </label>
</div>
      </div>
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

<!-- ── UNSAVED CHANGES BANNER ── -->
<div class="unsaved-banner" id="unsavedBanner">
  <div class="ub-text"><div class="ub-dot"></div> You have unsaved changes.</div>
  <div class="ub-actions">
    <button class="ub-btn-discard" id="discard-btn7">Discard</button>
    <button class="ub-btn-save" data-action="save-section" data-section="all">Save All Changes</button>
  </div>
</div>

<!-- ── DELETE ACCOUNT MODAL ── -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal">
    <div class="modal-head">
      <div><h3>Delete Account</h3><p>This cannot be undone.</p></div>
      <button class="modal-close" id="closeMdl-btn1">✕</button>
    </div>
    <div class="modal-body">
      <p>To confirm deletion of your account, please type your full name exactly as registered:</p>
      <p id="deleteFullName" style="font-size:.83rem;font-weight:700;color:var(--navy);background:var(--soft);border:1px solid var(--border);border-radius:8px;padding:.5rem .9rem;text-align:center;letter-spacing:.02em;">{{ $user->firstname ?? 'Guest' }} {{ $user->lastname ?? '' }}</p>
      <label class="modal-confirm-label">Type your full name to confirm <span style="color:var(--red)">*</span></label>
      <input type="text" class="modal-confirm-input" id="deleteConfirmInput" placeholder="{{ $user->firstname ?? 'Guest' }} {{ $user->lastname ?? '' }}" />
      <div class="modal-actions">
        <button class="modal-btn modal-btn-cancel" id="closeMdl-btn2">Cancel</button>
        <button class="modal-btn modal-btn-delete" id="deleteFinalBtn">Delete Permanently</button>
      </div>
    </div>
  </div>
</div>

<!-- ── TOAST ── -->
<div class="toast" id="toast">
  <span id="toastIcon"></span>
  <div><strong id="toastTitle"></strong><span id="toastMsg"></span></div>
</div>
<script>
    const fullName = "{{ $user->firstname }} {{ $user->lastname }}";
</script>
@vite('resources/js/userprofile.js')
@vite('resources/js/usermenu.js')
</body>
</html>