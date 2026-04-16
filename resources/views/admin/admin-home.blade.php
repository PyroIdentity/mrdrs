<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Mayor Dashboard — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/admin/admin-home.css')
</head>
<body>

<div class="bg-layer"></div>
<div class="bg-grid"></div>
<div class="bg-orb orb-1"></div>
<div class="bg-orb orb-2"></div>
<div class="bg-orb orb-3"></div>

<!-- ════════════════════════════════════════
     HEADER
════════════════════════════════════════ -->
<header>
  <div class="h-seal">
    <div class="mrdrs-logo"></div>
  </div>
  <div class="h-titles">
    <span class="ht-top">Municipality of Taytay — Document Request System</span>
    <span class="ht-bot">Captain Panel</span>
  </div>

  <div class="h-spacer"></div>
  <button class="h-notif-btn" onclick="window.location.href='#'"><span>🏠</span></button>
  <div class="h-divider"></div>
  <!-- Admin pill -->
  <div class="h-admin-pill">
    <div class="h-avatar">{{ strtoupper(substr(session('admin_username'), 0, 2)) }}</div>
    <div class="h-admin-info">
      <span class="h-admin-name">{{ session('admin_username') }}</span>
    </div>
  </div>

  <div class="h-divider"></div>

  <button class="btn-logout" id="logOut-btn">Log Out</button>
</header>

<!-- ════════════════════════════════════════
     PAGE BODY
════════════════════════════════════════ -->
<div class="page-body">

  <!-- ── WELCOME CARD ── -->
  <div class="welcome-card">
    <div class="wc-inner">
      <div class="wc-badge">System Online</div>
      <div class="wc-greeting">Welcome back,<br><span>{{ session('admin_username') }}</span></div>
      <p class="wc-sub">What do you want to manage today?</p>
      <div class="wc-divider"></div>
      <div class="wc-quick">
        <a href="{{asset('/Admin/Document-Requests-Overview')}}" class="wc-quick-item"><div class="wci-icon wci-bg-amber">📋</div><div class="wci-text"><strong>Review Pending Requests</strong><span>Requests need action</span></div><span class="wci-arrow">›</span></a>
        <a href="{{asset('/Admin/User-Management')}}" class="wc-quick-item"><div class="wci-icon wci-bg-blue">👥</div><div class="wci-text"><strong>Manage Residents</strong><span>View registered residents</span></div><span class="wci-arrow">›</span></a>
        <a href="{{asset('/Admin/Document-Types-Requirements')}}" class="wc-quick-item"><div class="wci-icon wci-bg-green">📄</div><div class="wci-text"><strong>Document Types</strong><span>Configure documents & fees</span></div><span class="wci-arrow">›</span></a>
      </div>
    </div>
  </div>

  <!-- ── CALENDAR ── -->
  <div class="calendar-card">
    <div class="cal-header">
      <span class="cal-month" id="calMonthLabel">APRIL 2026</span>
      <div class="cal-nav">
        <button class="cal-nav-btn" data-dir="-1">‹</button>
        <button class="cal-nav-btn" data-dir="1">›</button>
      </div>
    </div>
    <div class="cal-grid" id="calGrid"></div>
  </div>

  <!-- ── RIGHT COLUMN ── -->
  <div class="right-col">

    <!-- MANAGE section -->
    <div class="manage-card">
      <div class="mc-head">
        <div>
          <h3>Manage</h3>
          <p>Mayor control panels and system tools.</p>
        </div>
      </div>
      <div class="manage-grid">

        <a href="{{asset('/Admin/User-Management')}}" class="manage-btn">
          <div class="mb-icon">👥</div>
          <div class="mb-label">Residents</div>
          <div class="mb-desc">Manage resident accounts & verifications</div>
        </a>

        <a href="{{asset('/Admin/Manager-Management')}}" class="manage-btn">
          <div class="mb-icon">💼</div>
          <div class="mb-label">Staffs</div>
          <div class="mb-desc">Add, edit or remove municipal staff accounts</div>
        </a>

        <a href="{{asset('/Admin/Document-Types-Requirements')}}" class="manage-btn">
          <div class="mb-icon">📄</div>
          <div class="mb-label">Document Types</div>
          <div class="mb-desc">Configure available documents & fees</div>
        </a>

        <a href="{{asset('/Admin/Document-Requests-Overview')}}" class="manage-btn">
          <div class="mb-icon">📋</div>
          <div class="mb-label">Requests</div>
          <div class="mb-desc">Review & process all document requests</div>
        </a>
      </div>
    </div>

    <!-- Activity log + Requests overview -->
    <div class="bottom-row">

      <!-- Activity log -->
      <div class="panel-card">
        <div class="pc-head">
          <div><h4>Activity Log</h4><p>Recent system events</p></div>
          <a href="#" class="pc-view-all" onclick="window.location.href='/Admin/Activity-Log'">View All</a>
        </div>
        <div class="activity-list">
          <div class="act-item"><div class="act-dot dot-green"></div><div class="act-text"><strong>Request #TYT-583921 approved</strong><span>Today, 9:14 AM · Jose Santos</span></div></div>
          <div class="act-item"><div class="act-dot dot-blue"></div><div class="act-text"><strong>New resident registered: Maria Reyes</strong><span>Today, 8:52 AM · System</span></div></div>
          <div class="act-item"><div class="act-dot dot-amber"></div><div class="act-text"><strong>Document fee updated: Business Clearance → ₱220</strong><span>Today, 8:30 AM · Jose Santos</span></div></div>
          <div class="act-item"><div class="act-dot dot-red"></div><div class="act-text"><strong>Request #TYT-546217 rejected</strong><span>Yesterday, 4:45 PM · Jose Santos</span></div></div>
          <div class="act-item"><div class="act-dot dot-purple"></div><div class="act-text"><strong>Announcement sent: Holy Week Holiday Notice</strong><span>Mar 30, 2:15 PM · Jose Santos</span></div></div>
          <div class="act-item"><div class="act-dot dot-green"></div><div class="act-text"><strong>Request #TYT-572044 marked as Ready</strong><span>Mar 29, 11:20 AM · Jose Santos</span></div></div>
          <div class="act-item"><div class="act-dot dot-grey"></div><div class="act-text"><strong>Admin login: Jose Santos</strong><span>Mar 29, 8:02 AM · 192.168.1.5</span></div></div>
          <div class="act-item"><div class="act-dot dot-blue"></div><div class="act-text"><strong>New resident registered: Pedro Cruz</strong><span>Mar 28, 3:44 PM · System</span></div></div>
        </div>
      </div>

      <!-- Requests overview -->
      <div class="panel-card">
        <div class="pc-head">
          <div><h4>Document Requests Overview</h4><p>This month's breakdown</p></div>
        </div>
        <div class="req-overview" id="reqOverview">
          <!-- injected by JS -->
        </div>
      </div>

    </div>
  </div><!-- end right-col -->

</div>

<!-- ════════════════════════════════════════
     LOGOUT MODAL
════════════════════════════════════════ -->
<div class="modal-overlay" id="logoutModal">
  <div class="modal">
    <div class="modal-head">
      <h3>Confirm Log Out</h3>
      <button class="modal-close" id="closeMdl1">✕</button>
    </div>
    <div class="modal-body">
      Are you sure you want to log out of the Mayor Panel? Any unsaved work will be lost.
    </div>
    <div class="modal-actions">
      <button class="modal-btn modal-btn-cancel" id="closeMdl2">Cancel</button>
      <button class="modal-btn modal-btn-confirm" id="confirmLogoutBtn">Log Out</button>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════
     ACTIVITY LOG MODAL
════════════════════════════════════════ -->
<div class="modal-overlay" id="actModal">
  <div class="modal" style="max-width:480px">
    <div class="modal-head">
      <h3>Activity Log</h3>
      <button class="modal-close" onclick="document.getElementById('actModal').classList.remove('open')">✕</button>
    </div>
    <div class="modal-body" style="padding-bottom:.5rem">
      <p style="margin-bottom:.9rem">Full activity log page coming soon. This panel shows a preview of recent events.</p>
      <div style="display:flex;flex-direction:column;gap:.5rem;max-height:260px;overflow-y:auto;">
        <div style="background:rgba(255,255,255,.05);border-radius:8px;padding:.6rem .8rem;font-size:.77rem;color:rgba(255,255,255,.65);">✅ Request #TYT-583921 approved — Today 9:14 AM</div>
        <div style="background:rgba(255,255,255,.05);border-radius:8px;padding:.6rem .8rem;font-size:.77rem;color:rgba(255,255,255,.65);">👤 New resident: Maria Reyes registered — Today 8:52 AM</div>
        <div style="background:rgba(255,255,255,.05);border-radius:8px;padding:.6rem .8rem;font-size:.77rem;color:rgba(255,255,255,.65);">💰 Fee updated: Business Clearance → ₱220 — Today 8:30 AM</div>
        <div style="background:rgba(255,255,255,.05);border-radius:8px;padding:.6rem .8rem;font-size:.77ff;color:rgba(255,255,255,.65);">❌ Request #TYT-546217 rejected — Yesterday 4:45 PM</div>
        <div style="background:rgba(255,255,255,.05);border-radius:8px;padding:.6rem .8rem;font-size:.77rem;color:rgba(255,255,255,.65);">📢 Announcement: Holy Week Notice sent — Mar 30</div>
      </div>
    </div>
    <div class="modal-actions">
      <button class="modal-btn modal-btn-cancel" onclick="document.getElementById('actModal').classList.remove('open')">Close</button>
    </div>
  </div>
</div>

<!-- ── TOAST ── -->
<div class="toast" id="toast">
  <span id="toastIcon"></span>
  <div><strong id="toastTitle"></strong><span id="toastMsg"></span></div>
</div>
<script>
    const adminName = "{{ session('admin_username') }}";
</script>
@vite('resources/js/admin/admin-home.js')
</body>
</html>