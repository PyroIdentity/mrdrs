<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Activity Log — Admin · Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/admin/admin-activity.css')
</head>
<body>

<div class="bg-layer"></div>
<div class="bg-grid"></div>

<!-- HEADER -->
<header>
  <div class="h-seal">
    <div class="mrdrs-logo"></div>
  </div>
  <div class="h-titles">
    <span class="ht-top">Municipality of Taytay — Document Request System</span>
    <span class="ht-bot">Activity Log</span>
  </div>
  <div class="h-spacer"></div>
  <button class="h-notif" onclick="window.location.href='/Admin/Home'"><span>🏠</span></button>
  <div class="h-divider"></div>
  <div class="h-admin-pill">
    <div class="h-av">JS</div>
    <div class="h-admin-info">
      <span class="h-admin-name">Jose Santos</span>
      <span class="h-admin-role">System Administrator</span>
    </div>
  </div>
  <div class="h-divider"></div>
  <button class="btn-logout" id="logOut-btn">Log Out</button>
</header>

<div class="page-body">

  <!-- Title bar -->
  <div class="page-titlebar">
    <div class="pt-left">
      <div class="pt-text">
        <h1>Activity Log</h1>
        <p>Real-time audit trail of all system events, user actions, and admin operations.</p>
      </div>
    </div>
    <div class="pt-right">
      <button class="btn-outline" id="csv-Btn">Export CSV</button>
      <button class="btn-outline" data-action="print">Print</button>
      <button class="btn-danger"  id="clearLog-Btn">Clear Log</button>
    </div>
  </div>

  <!-- Stats -->
  <div class="stats-strip">
    <div class="ss-card ss-total">
      <div><div class="ss-num" id="st-total">0</div><div class="ss-lbl">Total Events</div></div>
    </div>
    <div class="ss-card ss-login">
      <div><div class="ss-num" id="st-login">0</div><div class="ss-lbl">Logins</div></div>
    </div>
    <div class="ss-card ss-logout">
      <div><div class="ss-num" id="st-logout">0</div><div class="ss-lbl">Logouts</div></div>
    </div>
    <div class="ss-card ss-request">
      <div><div class="ss-num" id="st-request">0</div><div class="ss-lbl">Request Events</div></div>
    </div>
    <div class="ss-card ss-admin">
      <div><div class="ss-num" id="st-admin">0</div><div class="ss-lbl">Admin Actions</div></div>
    </div>
    <div class="ss-card ss-error">
      <div><div class="ss-num" id="st-error">0</div><div class="ss-lbl">Errors / Alerts</div></div>
    </div>
  </div>

  <!-- Filter tabs -->
  <div class="filter-tabs-row">
    <button class="ftab ftab-all active"     data-filter="all"      >All Events <span class="fc" id="fc-all">0</span></button>
    <button class="ftab ftab-login"          data-filter="Login"    >Login <span class="fc" id="fc-login">0</span></button>
    <button class="ftab ftab-logout"         data-filter="Logout"   >Logout <span class="fc" id="fc-logout">0</span></button>
    <button class="ftab ftab-request"        data-filter="Request"  >Requests <span class="fc" id="fc-request">0</span></button>
    <button class="ftab ftab-admin"          data-filter="Admin"    >Admin <span class="fc" id="fc-admin">0</span></button>
    <button class="ftab ftab-nav"            data-filter="Nav"      >Navigation <span class="fc" id="fc-nav">0</span></button>
    <button class="ftab ftab-error"          data-filter="Error"    >Errors <span class="fc" id="fc-error">0</span></button>
  </div>

  <!-- Bulk bar -->
  <div class="bulk-bar" id="bulkBar">
    <span class="bulk-info" id="bulkInfo">0 events selected</span>
    <div class="bulk-btns">
      <button class="bulk-btn bulk-export" data-action="csv">Export Selected</button>
      <button class="bulk-btn bulk-del"    id="deleteBulk-Btn">Delete Selected</button>
    </div>
    <span class="bulk-clear" id="clearSel-Btn">✕ Clear</span>
  </div>

  <!-- Toolbar -->
  <div class="toolbar">
    <div class="search-box">
      <span></span>
      <input type="text" id="searchInput" placeholder="Search" />
      <span class="search-clear" id="clearBtn">✕</span>
    </div>
    <div class="filter-group">
      <select class="filter-sel" id="filterUser">
        <option class="filter-value" value="">All Users</option>
        <option class="filter-value" value="USR">Users (USR)</option>
        <option class="filter-value" value="MGR">Managers (MGR)</option>
        <option class="filter-value" value="SYS">System (SYS)</option>
      </select>
      <input type="date" class="date-input" id="dateFrom" title="From date" />
      <input type="date" class="date-input" id="dateTo" title="To date" />
      <select class="filter-sel" id="sortBy">
        <option class="filter-value" value="newest">Newest First</option>
        <option class="filter-value" value="oldest">Oldest First</option>
        <option class="filter-value" value="user-az">User ID A–Z</option>
      </select>
    </div>
    <div class="toolbar-right">
      <span class="results-info">Showing <strong id="resultCount">0</strong> of <strong id="totalCount">0</strong></span>
    </div>
  </div>

  <!-- Table -->
  <div class="table-card">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th class="col-check"><input type="checkbox" class="row-checkbox" id="selectAll" data-action="select-all" /></th>
            <th>#</th>
            <th id="tableCol1">User ID <span class="si">↕</span></th>
            <th id="tableCol2">Activity <span class="si">↕</span></th>
            <th>Category</th>
            <th>IP Address</th>
            <th>Device / Browser</th>
            <th id="tableCol3">Date & Time <span class="si">↕</span></th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="tableBody"></tbody>
      </table>
      <div class="empty-state" id="emptyState" style="display:none">
        <h3>No log entries found</h3>
        <p>Try adjusting your search, date range, or filters.</p>
      </div>
    </div>
    <div class="table-footer">
      <div class="tf-left">Showing <strong id="pageInfo">—</strong></div>
      <div class="pagination" id="pagination"></div>
      <div class="pg-per-page">Rows: <select id="perPageSel"><option class="filter-value" value="15" selected>15</option><option class="filter-value" value="25">25</option><option class="filter-value" value="50">50</option></select></div>
    </div>
  </div>

</div>

<!-- DETAIL MODAL -->
<div class="modal-overlay" id="detailModal">
  <div class="modal">
    <div class="modal-head">
      <div><h3>Event Details</h3><p id="detailSub">Full audit log entry</p></div>
      <button class="modal-close" id="closeMdl3">✕</button>
    </div>
    <div class="modal-body">
      <div class="detail-grid" id="detailGrid"></div>
    </div>
    <div class="modal-footer">
      <button class="mf-btn mf-cancel" id="closeMdl4">Close</button>
      <button class="mf-btn mf-del"    id="detailDelBtn">Delete Entry</button>
    </div>
  </div>
</div>

<!-- CLEAR LOG MODAL -->
<div class="modal-overlay" id="clearModal">
  <div class="modal sm">
    <div class="modal-head">
      <div><h3>Clear Activity Log</h3><p>This cannot be undone.</p></div>
      <button class="modal-close" id="closeMdl5">✕</button>
    </div>
    <div class="modal-body">
      <p style="font-size:.83rem;color:rgba(255,255,255,.5);line-height:1.65;margin-bottom:.6rem">You are about to permanently delete <strong style="color:#fca5a5" id="clearCount">all</strong> log entries. This action is irreversible and will erase the full audit trail.</p>
      <p style="font-size:.76rem;color:rgba(255,255,255,.35);margin-bottom:.3rem">Type <strong style="color:#fca5a5">CLEAR LOG</strong> to confirm:</p>
      <input type="text" class="confirm-input" id="clearConfirmInput" placeholder="CLEAR LOG" />
    </div>
    <div class="modal-footer">
      <button class="mf-btn mf-cancel" id="closeMdl6">Cancel</button>
      <button class="mf-btn mf-del" id="clearFinalBtn" style="opacity:.4;cursor:not-allowed">Clear All Logs</button>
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
      Are you sure you want to log out of the Administration Panel? Any unsaved work will be lost.
    </div>
    <div class="modal-actions">
      <button class="modal-btn modal-btn-cancel" id="closeMdl2">Cancel</button>
      <button class="modal-btn modal-btn-confirm" onclick="window.location.href='/Admin/Login'">Log Out</button>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast">
  <div><strong id="toastTitle"></strong><span id="toastMsg"></span></div>
</div>
@vite('resources/js/admin/admin-activity.js')
</body>
</html>