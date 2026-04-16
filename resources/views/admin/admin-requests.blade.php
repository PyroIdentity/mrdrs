<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Document Requests — Admin · Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/admin/admin-requests.css')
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
    <span class="ht-bot">Document Requests Overview</span>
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
        <h1>Document Requests Overview</h1>
        <p>Review, approve, reject, and track all resident document requests.</p>
      </div>
    </div>
    <div class="pt-right">
      <button class="btn-outline" id="csv-Btn">Export CSV</button>
      <button class="btn-outline" data-action="print">Print</button>
    </div>
  </div>

  <!-- Stats -->
  <div class="stats-strip">
    <div class="ss-card ss-total">
      <div><div class="ss-num" id="st-total">0</div><div class="ss-lbl">Total Requests</div></div>
    </div>
    <div class="ss-card ss-pending">
      <div><div class="ss-num" id="st-pending">0</div><div class="ss-lbl">Pending</div></div>
    </div>
    <div class="ss-card ss-processing">
      <div><div class="ss-num" id="st-processing">0</div><div class="ss-lbl">Processing</div></div>
    </div>
    <div class="ss-card ss-approved">
      <div><div class="ss-num" id="st-approved">0</div><div class="ss-lbl">Approved / Ready</div></div>
    </div>
    <div class="ss-card ss-rejected">
      <div><div class="ss-num" id="st-rejected">0</div><div class="ss-lbl">Rejected</div></div>
    </div>
    <div class="ss-card ss-complete">
      <div><div class="ss-num" id="st-completed">0</div><div class="ss-lbl">Completed</div></div>
    </div>
  </div>

  <!-- Filter tabs -->
  <div class="filter-tabs-row">
    <button class="ftab ftab-total active" data-filter="all">All Requests <span class="fc" id="fc-all">0</span></button>
    <button class="ftab ftab-pending"      data-filter="Pending">Pending <span class="fc" id="fc-pending">0</span></button>
    <button class="ftab ftab-processing"   data-filter="Processing">Processing <span class="fc" id="fc-processing">0</span></button>
    <button class="ftab ftab-approved"     data-filter="Approved">Approved <span class="fc" id="fc-approved">0</span></button>
    <button class="ftab ftab-ready"        data-filter="Ready">Ready to Claim <span class="fc" id="fc-ready">0</span></button>
    <button class="ftab ftab-rejected"     data-filter="Rejected">Rejected <span class="fc" id="fc-rejected">0</span></button>
    <button class="ftab ftab-completed"    data-filter="Completed">Completed <span class="fc" id="fc-completed">0</span></button>
  </div>

  <!-- Bulk bar -->
  <div class="bulk-bar" id="bulkBar">
    <span class="bulk-info" id="bulkInfo">0 selected</span>
    <div class="bulk-btns">
      <button class="bulk-btn bulk-export"  data-action="csv">Export</button>
      <button class="bulk-btn bulk-approve" id="approveAllBulk-Btn">Approve All</button>
      <button class="bulk-btn bulk-reject"  id="rejectAllBulk-Btn">Reject All</button>
      <button class="bulk-btn bulk-del"     id="deleteBulk-Btn">Delete</button>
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
      <select class="filter-sel" id="filterDocType">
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
      <select class="filter-sel" id="filterFormat">
        <option class="filter-value" value="">All Formats</option>
        <option class="filter-value" value="Printed">Printed</option>
        <option class="filter-value" value="Online / Soft Copy">Online / Soft Copy</option>
      </select>
      <select class="filter-sel" id="sortBy">
        <option class="filter-value" value="date-new">Newest First</option>
        <option class="filter-value" value="date-old">Oldest First</option>
        <option class="filter-value" value="name-az">Name A–Z</option>
        <option class="filter-value" value="release-soon">Release Date Soon</option>
        <option class="filter-value" value="id-asc">Request ID ↑</option>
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
            <th id="tableCol1">Request ID <span class="si">↕</span></th>
            <th id="tableCol2">Resident Name <span class="si">↕</span></th>
            <th>Quantity</th>
            <th>Document Type</th>
            <th>Format</th>
            <th id="tableCol3">Filed Date <span class="si">↕</span></th>
            <th id="tableCol4">Preferred Date <span class="si">↕</span></th>
            <th>Contact</th>
            <th>Email</th>
            <th>Amount</th>
            <th id="tableCol5">Status <span class="si">↕</span></th>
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
  </div>

</div><!-- end page-body -->

<!-- VIEW REQUEST MODAL -->
<div class="modal-overlay" id="viewModal">
  <div class="modal">
    <div class="modal-head">
      <div><h3>Request Details</h3><p id="viewModalSub">Full document request information</p></div>
      <button class="modal-close" id="closeMdl3">✕</button>
    </div>
    <div class="modal-body">
      <div class="vd-header">
        <div class="vd-init" id="viewInit"></div>
        <div>
          <div class="vd-name" id="viewName"></div>
          <div class="vd-sub"  id="viewSubLine"></div>
        </div>
        <div class="vd-badges" id="viewBadges"></div>
      </div>
      <div class="view-grid" id="viewGrid"></div>
      <div style="margin-top:1rem">
        <div style="font-size:.62rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.3);margin-bottom:.55rem">Request Progress</div>
        <div class="req-timeline" id="viewTimeline"></div>
      </div>
      <div style="margin-top:1rem">
        <div style="font-size:.62rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.3);margin-bottom:.45rem">Staff Note / Remarks</div>
        <textarea class="modal-textarea" id="viewNote" placeholder="Add a remark or note for this request…"></textarea>
      </div>
    </div>
    <div class="modal-footer" id="viewFooter"></div>
  </div>
</div>

<!-- CONFIRM ACTION MODAL -->
<div class="modal-overlay" id="confirmModal">
  <div class="modal sm">
    <div class="modal-head">
      <div><h3 id="confirmTitle">Confirm Action</h3><p id="confirmSub">This will update the request status.</p></div>
      <button class="modal-close" id="closeMdl4">✕</button>
    </div>
    <div class="modal-body">
      <p style="font-size:.83rem;color:rgba(255,255,255,.55);line-height:1.6;margin-bottom:.9rem" id="confirmMsg"></p>
      <div style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:.75rem 1rem;font-size:.83rem;font-weight:700;color:rgba(255,255,255,.75);text-align:center" id="confirmTarget"></div>
      <div style="margin-top:.85rem">
        <div style="font-size:.72rem;color:rgba(255,255,255,.4);margin-bottom:.3rem;font-weight:600">Reason / Remark (optional)</div>
        <textarea class="modal-textarea" id="confirmNote" placeholder="Enter reason or remark…" style="min-height:60px"></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="mf-btn mf-cancel" id="closeMdl5">Cancel</button>
      <button class="mf-btn" id="confirmActionBtn">Confirm</button>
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
@vite('resources/js/admin/admin-requests.js')
</body>
</html>