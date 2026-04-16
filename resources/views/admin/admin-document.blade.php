<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Document Types & Requirements — Admin · Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/admin/admin-document.css')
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
    <span class="ht-bot">Document Types & Requirements</span>
  </div>
  <div class="h-spacer"></div>
  <button class="h-notif" onclick="window.location.href='/Admin/Home'"><span>🏠</span></button>
  <div class="h-divider"></div>
  <div class="h-admin-pill">
    <div class="h-av">{{ strtoupper(substr(session('admin_username'), 0, 2)) }}</div>
    <div class="h-admin-info">
      <span class="h-admin-name">{{ session('admin_username') }}</span>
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
        <h1>Document Types & Requirements</h1>
        <p>Manage all available document types, fees, and their required submission documents.</p>
      </div>
    </div>
    <div class="pt-right">
      <button class="btn-outline" id="csv-Btn">Export CSV</button>
      <button class="btn-outline" data-action="print">Print</button>
      <button class="btn-primary" id="addDoc-Btn">＋ Add Document Type</button>
    </div>
  </div>

  <!-- Stats -->
  <div class="stats-strip">
    <div class="ss-card ss-total">
      <div><div class="ss-num" id="st-total">0</div><div class="ss-lbl">Total Document Types</div></div>
    </div>
    <div class="ss-card ss-active">
      <div><div class="ss-num" id="st-active">0</div><div class="ss-lbl">Active</div></div>
    </div>
    <div class="ss-card ss-free">
      <div><div class="ss-num" id="st-free">0</div><div class="ss-lbl">Free Documents</div></div>
    </div>
    <div class="ss-card ss-reqs">
      <div><div class="ss-num" id="st-reqs">0</div><div class="ss-lbl">Avg. Requirements</div></div>
    </div>
    <div class="ss-card ss-cats">
      <div><div class="ss-num" id="st-cats">0</div><div class="ss-lbl">Categories</div></div>
    </div>
  </div>

  <!-- Toolbar -->
  <div class="toolbar">
    <div class="search-box">
      <span></span>
      <input type="text" id="searchInput" placeholder="Search" />
      <span class="search-clear" id="clearBtn">✕</span>
    </div>
    <div class="filter-group">
      <select class="filter-sel" id="filterCat">
        <option class="filter-value" value="">All Categories</option>
        <option class="filter-value">Barangay</option>
        <option class="filter-value">Civil Registry</option>
        <option class="filter-value">Business</option>
        <option class="filter-value">Government</option>
        <option class="filter-value">Legal</option>
        <option class="filter-value">Property</option>
      </select>
      <select class="filter-sel" id="filterStatus">
        <option class="filter-value" value="">All Status</option>
        <option class="filter-value" value="Active">Active</option>
        <option class="filter-value" value="Inactive">Inactive</option>
      </select>
      <select class="filter-sel" id="filterFee">
        <option class="filter-value" value="">All Fees</option>
        <option class="filter-value" value="free">Free</option>
        <option class="filter-value" value="paid">Paid</option>
      </select>
      <select class="filter-sel" id="sortBy">
        <option class="filter-value" value="name-az">Name A–Z</option>
        <option class="filter-value" value="name-za">Name Z–A</option>
        <option class="filter-value" value="fee-lo">Fee Low–High</option>
        <option class="filter-value" value="fee-hi">Fee High–Low</option>
        <option class="filter-value" value="reqs-lo">Fewest Requirements</option>
        <option class="filter-value" value="reqs-hi">Most Requirements</option>
      </select>
    </div>
    <div class="toolbar-right">
      <span class="results-info">Showing <strong id="resultCount">0</strong> of <strong id="totalCount">0</strong></span>
      <div class="view-toggle">
        <button class="vbtn active" id="vcard" data-view="card" title="Card view">⊞</button>
        <button class="vbtn"        id="vtable" data-view="table" title="Table view">☰</button>
      </div>
    </div>
  </div>

  <!-- Card Grid View -->
  <div id="docGrid"></div>

  <!-- Table View (hidden by default) -->
  <div id="tableView" style="display:none">
    <div class="table-card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Document</th>
              <th>Request ID</th>
              <th>Category</th>
              <th>Fee</th>
              <th>Processing</th>
              <th>Requirements</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="tableBody"></tbody>
        </table>
      </div>
      <div class="table-footer">
        <div class="tf-left">Showing <strong id="tblPageInfo">—</strong></div>
        <div class="pagination" id="tblPagination"></div>
        <div class="pg-per-page">Rows: <select id="perPageSel"><option class="filter-value" value="10" selected>10</option><option class="filter-value" value="20">20</option></select></div>
      </div>
    </div>
  </div>

</div><!-- end page-body -->

<!-- ADD / EDIT MODAL -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-head">
      <div><h3 id="editTitle">Add Document Type</h3><p id="editSub">Fill in details and requirements</p></div>
      <button class="modal-close" id="closeMdl3">✕</button>
    </div>
    <div class="modal-body">
      <div class="fg-2">
        <div class="field"><label>Document Name *</label><input class="modal-input" id="ef-name" placeholder="e.g. Barangay Clearance" /></div>
        <div class="field"><label>Request ID *</label><input class="modal-input" id="ef-rid" placeholder="e.g. BC001" /></div>
      </div>
      <div class="fg-3">
        <div class="field"><label>Category *</label>
          <select class="modal-input modal-sel" id="ef-cat">
            <option class="filter-value" value="" disabled selected>Select</option>
            <option class="filter-value">Barangay</option><option class="filter-value">Civil Registry</option><option class="filter-value">Business</option><option class="filter-value">Government</option><option class="filter-value">Legal</option><option class="filter-value">Property</option>
          </select>
        </div>
        <div class="field"><label>Fee (₱) — 0 = Free</label><input class="modal-input" type="number" min="0" id="ef-fee" placeholder="50" /></div>
        <div class="field"><label>Processing Days</label><input class="modal-input" type="number" min="1" id="ef-days" placeholder="1" /></div>
      </div>
      <div class="fg-2">
        <div class="field"><label>Status</label>
          <select class="modal-input modal-sel" id="ef-status">
            <option class="filter-value" value="Active">Active</option><option class="filter-value" value="Inactive">Inactive</option>
          </select>
        </div>
      </div>
      <div class="field">
        <label>Description</label>
        <input class="modal-input" id="ef-desc" placeholder="Brief description of this document type…" />
      </div>
      <div class="field">
        <label>Requirements <span style="color:rgba(255,255,255,.3);font-weight:400">(drag to reorder)</span></label>
        <div class="reqs-builder" id="reqsBuilder"></div>
        <button class="btn-add-req" id="addReq-Btn">＋ Add Requirement</button>
      </div>
    </div>
    <div class="modal-footer">
      <button class="mf-btn mf-cancel" id="closeMdl4">Cancel</button>
      <button class="mf-btn mf-save"   id="saveDoc-Btn">Save Document Type</button>
    </div>
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal sm">
    <div class="modal-head">
      <div class="mh-icon mh-red">🗑️</div>
      <div><h3>Delete Document Type</h3><p>This cannot be undone.</p></div>
      <button class="modal-close" id="closeMdl5">✕</button>
    </div>
    <div class="modal-body">
      <p style="font-size:.83rem;color:rgba(255,255,255,.5);line-height:1.65;margin-bottom:.9rem">You are about to permanently delete the document type:</p>
      <div style="background:rgba(220,38,38,.1);border:1px solid rgba(220,38,38,.25);border-radius:10px;padding:.8rem 1rem;font-size:.88rem;font-weight:700;color:#fca5a5;text-align:center" id="deleteTargetName"></div>
      <p style="font-size:.74rem;color:rgba(255,255,255,.32);margin-top:.85rem;line-height:1.5">All associated requirements will also be removed. Active requests for this document type will not be affected.</p>
    </div>
    <div class="modal-footer">
      <button class="mf-btn mf-cancel" id="closeMdl6">Cancel</button>
      <button class="mf-btn mf-del"    id="confirmDelete-Btn">Delete</button>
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
@vite('resources/js/admin/admin-document.js')
</body>
</html>