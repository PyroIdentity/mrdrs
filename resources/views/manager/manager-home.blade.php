<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Manager Dashboard — Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/manager/manager-home.css')
</head>
<body>
<div class="bg-layer"></div>
<div class="bg-grid"></div>
<div class="bg-orb orb-1"></div>
<div class="bg-orb orb-2"></div>

<!-- HEADER -->
<header>
  <div class="h-seal">
    <div class="h-seal">
    <div class="mrdrs-logo"></div>
  </div>
  </div>
  <div class="h-titles">
    <span class="ht-top">Municipality of Taytay — Document Request System</span>
    <span class="ht-bot">Dashboard</span>
  </div>
  <div class="h-spacer"></div>
  <button class="h-notif-btn" onclick="window.location.href='#'"><span>🏠</span></button>
  <div class="h-divider"></div>
  <div class="mgr-pill">
    <div class="mgr-av">{{ strtoupper(substr(session('manager_username'), 0, 2)) }}</div>
    <div class="mgr-name">{{ session('manager_username') }}</div>
  </div>
  <div class="h-divider"></div>
  <button class="btn-logout" id="logOut-btn">Log Out</button>
</header>

<div class="page-body">

  <!-- TOP ROW: Welcome + Stats -->
  <div class="top-row">

    <!-- Welcome card -->
    <div class="welcome-card">
      <div class="wc-inner">
        <div class="wc-greeting" id="greetText">Welcome, {{ session('manager_username') }}!</div>
        <p class="wc-sub">What do you want to do today?</p>
      </div>
    </div>

    

  </div><!-- end top-row -->

  <!-- MAIN REQUESTS TABLE -->
  <div class="main-section" id="pendingSection">

    <!-- Section header -->
    <div class="section-header">
      <div class="sh-text">
        <h3>Document Requests Overview</h3>
        <p>Review and process all resident document requests.</p>
      </div>
      <div class="sh-spacer"></div>
      <!-- Filter tabs -->
      <div class="filter-tabs">
        <button class="ftab ftab-total active"  data-f="all">All <span class="fc" id="fc-all">0</span></button>
        <button class="ftab ftab-pending"        data-f="Pending">Pending <span class="fc" id="fc-pending">0</span></button>
        <button class="ftab ftab-approved"       data-f="Approved">Approved <span class="fc" id="fc-approved">0</span></button>
        <button class="ftab ftab-ready"          data-f="Ready">Ready <span class="fc" id="fc-ready">0</span></button>
        <button class="ftab ftab-rejected"       data-f="Rejected">Rejected <span class="fc" id="fc-rejected">0</span></button>
      </div>
    </div>

    <!-- Toolbar -->
    <div class="toolbar">
      <div class="search-box">
        <span></span>
        <input type="text" id="searchInput" placeholder="Search" />
        <span class="search-clear" id="clearBtn">✕</span>
      </div>
      <select class="filter-sel" id="filterDoc">
        <option class="filter-value" value="">All Document Types</option>
        <option class="filter-value">Barangay Clearance</option>
        <option class="filter-value">Certificate of Residency</option>
        <option class="filter-value">Certificate of Indigency</option>
        <option class="filter-value">Birth Certificate</option>
        <option class="filter-value">Marriage Certificate</option>
        <option class="filter-value">Death Certificate</option>
        <option class="filter-value">Business Clearance</option>
        <option class="filter-value">Barangay ID</option>
      </select>
      <select class="filter-sel" id="sortBy">
        <option class="filter-value" value="date-new">Newest First</option>
        <option class="filter-value" value="date-old">Oldest First</option>
        <option class="filter-value" value="name-az">Name A–Z</option>
        <option class="filter-value" value="release">Release Date Soon</option>
      </select>
      <div class="toolbar-right">
        <span class="results-info">Showing <strong id="resultCount">0</strong> of <strong id="totalCount">0</strong></span>
        <button class="btn-outline" id="csv-Btn">Export CSV</button>
      </div>
    </div>

    <!-- Table -->
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Request ID</th>
            <th>Name</th>
            <th>Qty</th>
            <th>File Type</th>
            <th>Filed Date</th>
            <th>Preferred Date</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="tableBody"></tbody>
      </table>
      <div class="empty-state" id="emptyState" style="display:none">
        <h3>No requests found</h3>
        <p>Try adjusting your search or filter settings.</p>
      </div>
    </div>

    <div class="table-footer">
      <div class="tf-left">Showing <strong id="pageInfo">—</strong></div>
      <div class="pagination" id="pagination"></div>
      <div class="pg-per-page">Rows: <select id="perPageSel"><option class="filter-value" value="10" selected>10</option><option class="filter-value" value="20">20</option><option class="filter-value" value="50">50</option></select></div>
    </div>

  </div><!-- end main-section -->

</div><!-- end page-body -->

<!-- VIEW MODAL -->
<div class="modal-overlay" id="viewModal">
  <div class="modal">
    <div class="modal-head">
      <div><h3>Request Details</h3><p id="viewSub">Full document request information</p></div>
      <button class="modal-close" id="closeMdl3">✕</button>
    </div>
    <div class="modal-body">
      <div class="vd-hdr">
        <div class="vd-init" id="viewInit"></div>
        <div><div class="vd-name" id="viewName"></div><div class="vd-sub" id="viewSubLine"></div></div>
        <div class="vd-badges" id="viewBadges"></div>
      </div>
      <div class="view-grid" id="viewGrid"></div>
      <div style="margin-top:1rem">
        <div style="font-size:.6rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.28);margin-bottom:.5rem">Request Progress</div>
        <div class="req-stepper" id="viewStepper"></div>
      </div>
      <div style="margin-top:1rem">
        <div style="font-size:.6rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.28);margin-bottom:.4rem">Remark / Staff Note</div>
        <textarea class="modal-textarea" id="viewNote" placeholder="Add a remark for this request…"></textarea>
      </div>
    </div>
    <div class="modal-footer" id="viewFooter"></div>
  </div>
</div>

<!-- CONFIRM ACTION MODAL -->
<div class="modal-overlay" id="confirmModal">
  <div class="modal sm">
    <div class="modal-head">
      <div><h3 id="confTitle">Confirm Action</h3><p id="confSub">Update request status</p></div>
      <button class="modal-close" id="closeMdl4">✕</button>
    </div>
    <div class="modal-body">
      <p style="font-size:.82rem;color:rgba(255,255,255,.5);line-height:1.6;margin-bottom:.85rem" id="confMsg"></p>
      <div class="conf-target" id="confTarget"></div>
      <div style="margin-top:.85rem">
        <div style="font-size:.72rem;color:rgba(255,255,255,.38);margin-bottom:.28rem;font-weight:600">Reason / Remark</div>
        <textarea class="modal-textarea" id="confNote" placeholder="Optional note…" style="min-height:58px"></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="mf-btn mf-cancel" id="closeMdl5">Cancel</button>
      <button class="mf-btn" id="confActionBtn">Confirm</button>
    </div>
  </div>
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
      Are you sure you want to log out of the Manager Dashboard? Any unsaved work will be lost.
    </div>
    <div class="modal-actions">
      <button class="modal-btn modal-btn-cancel" id="closeMdl2">Cancel</button>
      <button class="modal-btn modal-btn-confirm" onclick="window.location.href='/manager/logout'">Log Out</button>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast">
  <div><strong id="toastTitle"></strong><span id="toastMsg"></span></div>
</div>
<script>
    const managerName = "{{ session('manager_username') }}";
</script>
@vite('resources/js/manager/manager-home.js')
</body>
</html>