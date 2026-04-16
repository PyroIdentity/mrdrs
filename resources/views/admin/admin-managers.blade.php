<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Managers — Admin · Municipality of Taytay</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @vite('resources/css/admin/admin-managers.css')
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
    <span class="ht-bot">Manager Accounts</span>
  </div>
  <div class="h-spacer"></div>
  <button class="h-notif-btn" onclick="window.location.href='/Admin/Home'"><span>🏠</span></button>
  <div class="h-divider"></div>
  <div class="h-admin-pill">
    <div class="h-avatar">{{ strtoupper(substr(session('admin_username'), 0, 2)) }}</div>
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
        <h1>Staffs</h1>
        <p>Manage municipal staff accounts.</p>
      </div>
    </div>
    <div class="pt-right">
      <button class="btn-outline" id="csv-Btn">Export CSV</button>
      <button class="btn-outline" data-action="print">Print</button>
      <button class="btn-primary" id="addMan-Btn">＋ Add Staff</button>
    </div>
  </div>

  <!-- Stats -->
  <div class="stats-strip">
    <div class="ss-card ss-total">
      <div><div class="ss-num" id="st-total">0</div><div class="ss-lbl">Total Staffs</div></div>
    </div>
    <div class="ss-card ss-active">
      <div><div class="ss-num" id="st-active">0</div><div class="ss-lbl">Active</div></div>
    </div>
    <div class="ss-card ss-inactive">
      <div><div class="ss-num" id="st-inactive">0</div><div class="ss-lbl">Inactive / Suspended</div></div>
    </div>
    <div class="ss-card ss-online">
      <div><div class="ss-num" id="st-online">0</div><div class="ss-lbl">Currently Online</div></div>
    </div>
  </div>

  <!-- Bulk bar -->
  <div class="bulk-bar" id="bulkBar">
    <span class="bulk-info" id="bulkInfo">0 staffs selected</span>
    <div class="bulk-btns">
      <button class="bulk-btn bulk-btn-export" data-action="csv">Export Selected</button>
      <button class="bulk-btn bulk-btn-deact" id="suspendBulk-Btn">Deactivate</button>
      <button class="bulk-btn bulk-btn-del"   id="deleteBulk-Btn">Delete</button>
    </div>
    <span class="bulk-clear" id="clearSel-Btn">✕ Clear Selection</span>
  </div>

  <!-- Toolbar -->
  <div class="toolbar">
    <div class="search-box">
      <span></span>
      <input type="text" id="searchInput" placeholder="Search" />
      <span class="search-clear" id="clearBtn">✕</span>
    </div>
    <div class="filter-group">
      <select class="filter-sel" id="filterStatus">
        <option class="filter-value" value="">All Status</option>
        <option class="filter-value" value="Active">Active</option>
        <option class="filter-value" value="Inactive">Inactive</option>
        <option class="filter-value" value="Suspended">Suspended</option>
      </select>
      <select class="filter-sel" id="filterRole">
        <option class="filter-value" value="">All Roles</option>
        <option class="filter-value" value="Admin">Admin</option>
        <option class="filter-value" value="Staff">Staff</option>
        <option class="filter-value" value="Viewer">Viewer</option>
      </select>
      <select class="filter-sel" id="filterDept">
        <option class="filter-value" value="">All Departments</option>
        <option class="filter-value">Records Section</option>
        <option class="filter-value">Civil Registry</option>
        <option class="filter-value">IT Office</option>
        <option class="filter-value">Mayor's Office</option>
        <option class="filter-value">Business Permits</option>
      </select>
      <select class="filter-sel" id="sortBy">
        <option class="filter-value" value="name-az">Name A–Z</option>
        <option class="filter-value" value="name-za">Name Z–A</option>
        <option class="filter-value" value="id-asc">ID Ascending</option>
        <option class="filter-value" value="id-desc">ID Descending</option>
        <option class="filter-value" value="date-new">Newest First</option>
        <option class="filter-value" value="date-old">Oldest First</option>
        <option class="filter-value" value="role">By Role</option>
      </select>
    </div>
    <div class="toolbar-right">
      <span class="results-info">Showing <strong id="resultCount">0</strong> of <strong id="totalCount">0</strong></span>
    </div>
  </div>

  <!-- Table -->
  <div class="table-card">
    <div class="table-wrap">
      <table id="managersTable">
        <thead>
          <tr>
            <th class="col-check"><input type="checkbox" class="row-checkbox" id="selectAll" data-action="select-all" /></th>
            <th data-sort="id">Staff ID <span class="sort-icon" id="sort-id">↕</span></th>
            <th data-sort="name">Full Name <span class="sort-icon" id="sort-name">↕</span></th>
            <th data-sort="role">Role <span class="sort-icon" id="sort-role">↕</span></th>
            <th>Department</th>
            <th>Contact</th>
            <th>Last Login</th>
            <th>2FA</th>
            <th>Online</th>
            <th>Password</th>
            <th data-sort="status">Status <span class="sort-icon" id="sort-status">↕</span></th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="tableBody"></tbody>
      </table>
      <div class="empty-state" id="emptyState" style="display:none">
        <div class="es-icon"></div>
        <h3>No staffs found</h3>
        <p>Try adjusting your search or filter criteria.</p>
      </div>
    </div>
    <div class="table-footer">
      <div class="tf-left">Showing <strong id="pageInfo">—</strong></div>
      <div class="pagination" id="pagination"></div>
      <div class="pg-per-page">Rows: <select id="perPageSel">
          <option class="filter-value" value="10" selected>10</option>
          <option class="filter-value" value="20">20</option>
          <option class="filter-value" value="50">50</option>
        </select>
    </div>
  </div>
</div>

<!-- VIEW MODAL -->
<div class="modal-overlay" id="viewModal">
  <div class="modal wide">
    <div class="modal-head">
      <div><h3>Staff Profile</h3><p>Full account details and permissions</p></div>
      <button class="modal-close" id="closeMdl3">✕</button>
    </div>
    <div class="modal-body">
      <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.2rem;padding-bottom:1rem;border-bottom:1px solid rgba(255,255,255,.08)">
        <div id="viewAvatar" style="width:54px;height:54px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:700;color:#060e24;flex-shrink:0"></div>
        <div>
          <div style="font-family:'Playfair Display',serif;font-size:1.05rem;color:var(--white)" id="viewFullName"></div>
          <div style="font-size:.72rem;color:rgba(255,255,255,.4);margin-top:.2rem" id="viewIdBadge"></div>
        </div>
        <div style="margin-left:auto;display:flex;flex-direction:column;align-items:flex-end;gap:.35rem" id="viewBadges"></div>
      </div>
      <div class="view-grid" id="viewGrid"></div>
    </div>
    <div class="modal-footer">
      <button class="mf-btn mf-cancel" id="closeMdl4">Close</button>
      <button class="mf-btn mf-save" id="oEFV-btn">Edit Staff</button>
    </div>
  </div>
</div>

<!-- ADD/EDIT MODAL -->
<div class="modal-overlay" id="editModal">
  <div class="modal wide">
    <div class="modal-head">
      <div><h3 id="editModalTitle">Add New Staff</h3><p id="editModalSub">Fill in staff account details</p></div>
      <button class="modal-close" id="closeMdl5">✕</button>
    </div>
    <div class="modal-body">
      <div class="fg-2">
        <div class="field"><label>Last Name *</label><input class="modal-input" id="ef-lastname" placeholder="e.g. Santos" /></div>
        <div class="field"><label>First Name *</label><input class="modal-input" id="ef-firstname" placeholder="e.g. Jose" /></div>
      </div>
      <div class="fg-2">
        <div class="field"><label>Middle Name</label><input class="modal-input" id="ef-middle" placeholder="e.g. Reyes" /></div>
        <div class="field"><label>Username *</label><input class="modal-input" id="ef-username" placeholder="e.g. jsantos" /></div>
      </div>
      <div class="fg-2">
        <div class="field"><label>Email Address *</label><input class="modal-input" type="email" id="ef-email" placeholder="staff@taytayrizal.gov.ph" /></div>
        <div class="field"><label>Contact Number</label><input class="modal-input" id="ef-contact" placeholder="09XXXXXXXXX" /></div>
      </div>
      <div class="fg-3">
        <div class="field"><label>Role *</label>
          <select class="modal-input modal-sel" id="ef-role">
            <option class="filter-value" value="" disabled selected>Select role</option>
            <option class="filter-value">Admin</option><option class="filter-value">Staff</option><option class="filter-value">Viewer</option>
          </select>
        </div>
        <div class="field"><label>Department *</label>
          <select class="modal-input modal-sel" id="ef-dept">
            <option class="filter-value" value="" disabled selected>Select dept.</option>
            <option class="filter-value">Records Section</option><option class="filter-value">Civil Registry</option><option class="filter-value">IT Office</option><option class="filter-value">Mayor's Office</option><option class="filter-value">Business Permits</option>
          </select>
        </div>
        <div class="field"><label>Status *</label>
          <select class="modal-input modal-sel" id="ef-status">
            <option class="filter-value">Active</option><option class="filter-value">Inactive</option><option class="filter-value">Suspended</option>
          </select>
        </div>
      </div>
      <div class="fg-2">
        <div class="field"><label>Password <span style="color:rgba(255,255,255,.3)">(leave blank to keep)</span></label>
          <input class="modal-input" type="password" id="ef-password" placeholder="Min. 8 characters" />
        </div>
        <div class="field"><label>Enable 2FA</label>
          <select class="modal-input modal-sel" id="ef-twofa">
            <option class="filter-value" value="true">Yes — Two-Factor Authentication</option>
            <option class="filter-value" value="false">No</option>
          </select>
        </div>
      </div>
      <div class="field"><label>Permissions</label>
        <div class="perm-grid" id="permGrid">
          <label class="perm-item"><input type="checkbox" id="perm-requests" /><span>Manage Requests</span></label>
          <label class="perm-item"><input type="checkbox" id="perm-users" /><span>Manage Users</span></label>
          <label class="perm-item"><input type="checkbox" id="perm-docs" /><span>Manage Documents</span></label>
          <label class="perm-item"><input type="checkbox" id="perm-managers" /><span>Manage Staffs</span></label>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="mf-btn mf-cancel" id="closeMdl6">Cancel</button>
      <button class="mf-btn mf-save" id="saveManagerBtn">Save Staff</button>
    </div>
  </div>
</div>

<!-- RESET PASSWORD MODAL -->
<div class="modal-overlay" id="resetModal">
  <div class="modal">
    <div class="modal-head">
      <div><h3>Reset Password</h3><p id="resetSubtitle">Set a new password for this staff</p></div>
      <button class="modal-close" id="closeMdl7">✕</button>
    </div>
    <div class="modal-body">
      <div class="field"><label>New Password *</label>
        <input class="modal-input" type="password" id="reset-pw1" placeholder="Min. 8 characters" />
      </div>
      <div class="field"><label>Confirm New Password *</label><input class="modal-input" type="password" id="reset-pw2" placeholder="Repeat password" /></div>
    </div>
    <div class="modal-footer">
      <button class="mf-btn mf-cancel" id="closeMdl8">Cancel</button>
      <button class="mf-btn mf-gold" id="confReset-Btn">Reset Password</button>
    </div>
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal">
    <div class="modal-head">
      <div><h3>Delete Staff</h3><p>This action cannot be undone.</p></div>
      <button class="modal-close" id="closeMdl9">✕</button>
    </div>
    <div class="modal-body">
      <p style="font-size:.83rem;color:rgba(255,255,255,.55);line-height:1.6;margin-bottom:.9rem">You are about to permanently remove the admin account of:</p>
      <div style="background:rgba(220,38,38,.1);border:1px solid rgba(220,38,38,.25);border-radius:10px;padding:.8rem 1rem;font-size:.88rem;font-weight:700;color:#fca5a5;text-align:center" id="deleteTargetName"></div>
      <p style="font-size:.74rem;color:rgba(255,255,255,.35);margin-top:.85rem;line-height:1.5">All activity logs and session data for this account will be archived. This cannot be reversed.</p>
    </div>
    <div class="modal-footer">
      <button class="mf-btn mf-cancel" id="closeMdl10">Cancel</button>
      <button class="mf-btn mf-delete" id="confDlt-Btn">Delete</button>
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
  <span id="toastIcon"></span>
  <div><strong id="toastTitle"></strong><span id="toastMsg"></span></div>
</div>
@vite('resources/js/admin/admin-managers.js')
</body>
</html>