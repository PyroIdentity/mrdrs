/* ════════ DATA ════════ */
const PERM_KEYS = ['perm-requests', 'perm-users', 'perm-docs', 'perm-managers'];
const PERM_LABELS = { 'perm-requests': 'Manage Requests', 'perm-users': 'Manage Users', 'perm-docs': 'Manage Documents', 'perm-managers': 'Manage Managers' };

const AVATAR_COLORS = ['#7c3aed', '#1a3a7c', '#16a34a', '#d4860a', '#0891b2', '#b91c1c'];

let managers = [
    { id: 'MGR001', lastname: 'Santos', firstname: 'Jose', middle: 'R.', username: 'jsantos', email: 'jsantos@taytayrizal.gov.ph', contact: '09171234567', role: 'Admin', dept: 'IT Office', status: 'Active', twofa: true, online: 'Online', lastLogin: 'Today, 8:34 AM', perms: ['perm-requests', 'perm-users', 'perm-docs', 'perm-reports', 'perm-announce', 'perm-managers'], created: '2023-01-15' },
    { id: 'MGR002', lastname: 'Reyes', firstname: 'Maria', middle: 'C.', username: 'mreyes', email: 'mreyes@taytayrizal.gov.ph', contact: '09281234321', role: 'Admin', dept: 'Records Section', status: 'Active', twofa: true, online: 'Online', lastLogin: 'Today, 7:52 AM', perms: ['perm-requests', 'perm-docs', 'perm-reports', 'perm-announce'], created: '2023-03-20' },
    { id: 'MGR003', lastname: 'Paglinawan', firstname: 'Juan', middle: 'D.', username: 'jpaglinawan', email: 'jpaglinawan@taytayrizal.gov.ph', contact: '09351112233', role: 'Staff', dept: 'Records Section', status: 'Active', twofa: false, online: 'Away', lastLogin: 'Today, 9:01 AM', perms: ['perm-requests', 'perm-docs'], created: '2024-06-10' },
    { id: 'MGR004', lastname: 'Villanueva', firstname: 'Ana', middle: 'M.', username: 'avillanueva', email: 'avillanueva@taytayrizal.gov.ph', contact: '09451234789', role: 'Admin', dept: 'Civil Registry', status: 'Active', twofa: true, online: 'Offline', lastLogin: 'Yesterday, 5:10 PM', perms: ['perm-requests', 'perm-users', 'perm-docs', 'perm-reports'], created: '2023-08-05' },
    { id: 'MGR005', lastname: 'Espino', firstname: 'Carlos', middle: 'A.', username: 'cespino', email: 'cespino@taytayrizal.gov.ph', contact: '09561239876', role: 'Staff', dept: 'Business Permits', status: 'Active', twofa: false, online: 'Offline', lastLogin: 'Mar 31, 4:20 PM', perms: ['perm-requests', 'perm-docs'], created: '2024-09-12' },
    { id: 'MGR006', lastname: 'Dela Cruz', firstname: 'Roberto', middle: 'T.', username: 'rdelacruz', email: 'rdelacruz@taytayrizal.gov.ph', contact: '09671239012', role: 'Viewer', dept: 'Mayor\'s Office', status: 'Inactive', twofa: false, online: 'Offline', lastLogin: 'Feb 10, 2026', perms: ['perm-reports'], created: '2024-11-01' },
    { id: 'MGR007', lastname: 'Lim', firstname: 'Patricia', middle: 'S.', username: 'plim', email: 'plim@taytayrizal.gov.ph', contact: '09781239012', role: 'Staff', dept: 'Civil Registry', status: 'Suspended', twofa: true, online: 'Offline', lastLogin: 'Jan 15, 2026', perms: ['perm-requests'], created: '2024-02-28' },
    { id: 'MGR008', lastname: 'Garcia', firstname: 'Marco', middle: 'V.', username: 'mgarcia', email: 'mgarcia@taytayrizal.gov.ph', contact: '09891234500', role: 'Admin', dept: 'Records Section', status: 'Active', twofa: true, online: 'Offline', lastLogin: 'Apr 2, 2026, 10:05 AM', perms: ['perm-requests', 'perm-users', 'perm-docs', 'perm-announce'], created: '2023-12-01' },
];

let filtered = [...managers];
let currentPage = 1;
let perPage = 10;
let sortCol = 'id';
let editTarget = null;
let deleteTarget = null;
let resetTarget = null;

window.addEventListener('DOMContentLoaded', () => { updateStats(); applyFilters(); });

function updateStats() {
    const active = managers.filter(m => m.status === 'Active').length;
    const inactive = managers.filter(m => m.status !== 'Active').length;
    const online = managers.filter(m => m.online === 'Online').length;
    document.getElementById('st-total').textContent = managers.length;
    document.getElementById('st-active').textContent = active;
    document.getElementById('st-inactive').textContent = inactive;
    document.getElementById('st-online').textContent = online;
}

function applyFilters() {
    const q = document.getElementById('searchInput').value.toLowerCase().trim();
    const sts = document.getElementById('filterStatus').value;
    const role = document.getElementById('filterRole').value;
    const dept = document.getElementById('filterDept').value;
    const sort = document.getElementById('sortBy').value;
    document.getElementById('clearBtn').style.display = q ? 'block' : 'none';

    filtered = managers.filter(m => {
        const name = `${m.lastname} ${m.firstname} ${m.username}`.toLowerCase();
        if (q && !name.includes(q) && !m.id.toLowerCase().includes(q) && !m.email.toLowerCase().includes(q) && !m.dept.toLowerCase().includes(q) && !m.role.toLowerCase().includes(q)) return false;
        if (sts && m.status !== sts) return false;
        if (role && m.role !== role) return false;
        if (dept && m.dept !== dept) return false;
        return true;
    });

    filtered.sort((a, b) => {
        let av, bv, dir = 1;
        switch (sort) {
            case 'name-az': av = a.lastname; bv = b.lastname; break;
            case 'name-za': av = a.lastname; bv = b.lastname; dir = -1; break;
            case 'id-asc': av = a.id; bv = b.id; break;
            case 'id-desc': av = a.id; bv = b.id; dir = -1; break;
            case 'date-new': av = new Date(a.created); bv = new Date(b.created); dir = -1; break;
            case 'date-old': av = new Date(a.created); bv = new Date(b.created); break;
            case 'role': av = a.role; bv = b.role; break;
            default: av = a.lastname; bv = b.lastname;
        }
        return av < bv ? -dir : av > bv ? dir : 0;
    });

    document.getElementById('resultCount').textContent = filtered.length;
    document.getElementById('totalCount').textContent = managers.length;
    currentPage = 1;
    renderTable();
}

function setSortCol(col) {sortCol = col; applyFilters(); }
function clearSearch() { document.getElementById('searchInput').value = ''; applyFilters(); }

const pagEl = document.getElementById("pagination");

function renderTable() {
    const tbody = document.getElementById('tableBody');
    const empty = document.getElementById('emptyState');
    const pagEl = document.getElementById('pagination');
    const total = filtered.length;

    if (total === 0) {
        tbody.innerHTML = ''; empty.style.display = 'flex'; empty.style.flexDirection = 'column'; empty.style.alignItems = 'center';
        pagEl.innerHTML = ''; document.getElementById('pageInfo').textContent = '0 results';
        return;
    }
    empty.style.display = 'none';

    const totalPages = Math.ceil(total / perPage);
    if (currentPage > totalPages) currentPage = totalPages;
    const start = (currentPage - 1) * perPage;
    const paged = filtered.slice(start, start + perPage);

    tbody.innerHTML = paged.map((m, i) => {
        const clr = AVATAR_COLORS[parseInt(m.id.replace('MGR', '')) % AVATAR_COLORS.length];
        const init = (m.firstname[0] + m.lastname[0]).toUpperCase();
        const rbCls = roleBadgeCls(m.role);
        const sbCls = statusBadgeCls(m.status);
        const odCls = onlineCls(m.online);

        return `
    <tr data-id="${m.id}">
      <td class="col-check"><input type="checkbox" class="row-checkbox row-cb" /></td>
      <td><span class="mid-tag">${m.id}</span></td>
      <td>
        <div class="mgr-cell">
          <div class="mgr-initials" style="background:${clr}">${init}</div>
          <div>
            <div class="mgr-name">${m.lastname}, ${m.firstname}${m.middle ? ' ' + m.middle : ''}</div>
            <div class="mgr-email">${m.username} · ${m.email}</div>
          </div>
        </div>
      </td>
      <td><span class="role-badge ${rbCls}">${m.role}</span></td>
      <td style="font-size:.76rem;color:rgba(255,255,255,.55)">${m.dept}</td>
      <td style="font-size:.76rem">${m.contact || '—'}</td>
      <td style="font-size:.72rem;color:rgba(255,255,255,.4)">${m.lastLogin}</td>
      <td><span class="twofa-badge ${m.twofa ? 'twofa-on' : 'twofa-off'}">${m.twofa ? 'ON' : 'OFF'}</span></td>
      <td><span class="online-dot ${odCls}">${m.online}</span></td>
      <td><span class="pw-dots">••••••••</span></td>
      <td><span class="status-badge ${sbCls}">${m.status}</span></td>
      <td>
        <div class="act-btns">
          <button class="act-btn view-btn"    title="View"          data-action="view"  data-id="${m.id}">👁️</button>
          <button class="act-btn edit-btn"    title="Edit"          data-action="edit"  data-id="${m.id}">✏️</button>
          <button class="act-btn key-btn"     title="Reset Password" data-action="reset"  data-id="${m.id}">🔑</button>
          <button class="act-btn suspend-btn" title="Toggle Status"  data-action="toggle-status"  data-id="${m.id}">⏸</button>
          <button class="act-btn del-btn"     title="Delete"         data-action="delete"  data-id="${m.id}">🗑️</button>
        </div>
      </td>
    </tr>`;
    }).join('');

    document.getElementById('pageInfo').textContent = `${start + 1}–${Math.min(start + perPage, total)} of ${total}`;

    let pgHtml = `<button class="pg-btn" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>‹</button>`;

    const maxPg = Math.min(totalPages, 7);
    let s = Math.max(1, currentPage - 3),
        e = Math.min(totalPages, s + maxPg - 1);

    if (s > 1) {
        pgHtml += `
    <button class="pg-btn" data-page="1">1</button>
    <span class="pg-dots">…</span>
  `;
    }

    for (let i = s; i <= e; i++) {
        pgHtml += `
    <button class="pg-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">
      ${i}
    </button>
  `;
    }

    if (e < totalPages) {
        pgHtml += `
    <span class="pg-dots">…</span>
    <button class="pg-btn" data-page="${totalPages}">
      ${totalPages}
    </button>
  `;
    }

    pgHtml += `
  <button class="pg-btn" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>
    ›
  </button>
`;

    pagEl.innerHTML = pgHtml;
}

pagEl.addEventListener("click", function (e) {
  const btn = e.target.closest(".pg-btn");
  if (!btn || btn.disabled) return;

  const page = parseInt(btn.dataset.page);
  if (!page) return;

  goPage(page);
});

function goPage(p) { currentPage = p; renderTable(); window.scrollTo({ top: 0, behavior: 'smooth' }); }
function setPerPage(v) { perPage = parseInt(v); currentPage = 1; renderTable(); }

/* SELECTION */
function onRowCheck() {
    const checked = document.querySelectorAll('.row-cb:checked').length;
    document.getElementById('bulkBar').classList.toggle('show', checked > 0);
    document.getElementById('bulkInfo').textContent = checked + ' manager' + (checked !== 1 ? 's' : '') + ' selected';
    document.getElementById('selectAll').indeterminate = checked > 0 && checked < document.querySelectorAll('.row-cb').length;
    document.getElementById('selectAll').checked = checked === document.querySelectorAll('.row-cb').length && checked > 0;
}
function toggleSelectAll(cb) { document.querySelectorAll('.row-cb').forEach(c => c.checked = cb.checked); onRowCheck(); }
function clearSelection() { document.querySelectorAll('.row-cb').forEach(c => c.checked = false); document.getElementById('selectAll').checked = false; document.getElementById('bulkBar').classList.remove('show'); }

/* VIEW */
function openView(id) {
    const m = managers.find(x => x.id === id); if (!m) return;
    editTarget = id;
    const clr = AVATAR_COLORS[parseInt(m.id.replace('MGR', '')) % AVATAR_COLORS.length];
    document.getElementById('viewAvatar').style.background = clr;
    document.getElementById('viewAvatar').textContent = (m.firstname[0] + m.lastname[0]).toUpperCase();
    document.getElementById('viewFullName').textContent = `${m.lastname}, ${m.firstname}${m.middle ? ' ' + m.middle : ''}`;
    document.getElementById('viewIdBadge').textContent = m.id + ' · @' + m.username;
    document.getElementById('viewBadges').innerHTML = `<span class="role-badge ${roleBadgeCls(m.role)}">${m.role}</span><span class="status-badge ${statusBadgeCls(m.status)}">${m.status}</span>`;
    const permLabels = m.perms.map(p => `<span class="view-perm-tag">${PERM_LABELS[p] || p}</span>`).join('');
    document.getElementById('viewGrid').innerHTML = [
        ['Manager ID', m.id], ['Username', '@' + m.username], ['Email', m.email], ['Contact', m.contact || '—'],
        ['Department', m.dept], ['Role', m.role], ['Status', m.status], ['2FA Enabled', m.twofa ? 'Yes' : 'No'],
        ['Last Login', m.lastLogin], ['Created', new Date(m.created).toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' })],
    ].map(([k, v]) => `<div class="vg-item"><strong>${k}</strong><span>${v}</span></div>`).join('')
        + `<div class="vg-item vg-full"><strong>Permissions</strong><div class="view-perms">${permLabels || '<span style="color:rgba(255,255,255,.3);font-size:.75rem">None assigned</span>'}</div></div>`;
    document.getElementById('viewModal').classList.add('open');
}
function openEditFromView() { closeModals(); openEdit(editTarget); }

/* ADD/EDIT */
function openAddManager() {
    editTarget = null;
    document.getElementById('editModalTitle').textContent = 'Add New Manager';
    document.getElementById('editModalSub').textContent = 'Fill in the staff account details';
    ['ef-lastname', 'ef-firstname', 'ef-middle', 'ef-username', 'ef-email', 'ef-contact', 'ef-password'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('ef-role').value = '';
    document.getElementById('ef-dept').value = '';
    document.getElementById('ef-status').value = 'Active';
    document.getElementById('ef-twofa').value = 'false';
    PERM_KEYS.forEach(k => document.getElementById(k).checked = false);
    document.getElementById('editModal').classList.add('open');
}

function openEdit(id) {
    const m = managers.find(x => x.id === id); if (!m) return;
    editTarget = id;
    document.getElementById('editModalTitle').textContent = 'Edit Manager — ' + m.id;
    document.getElementById('editModalSub').textContent = 'Update staff account details';
    document.getElementById('ef-lastname').value = m.lastname;
    document.getElementById('ef-firstname').value = m.firstname;
    document.getElementById('ef-middle').value = m.middle;
    document.getElementById('ef-username').value = m.username;
    document.getElementById('ef-email').value = m.email;
    document.getElementById('ef-contact').value = m.contact;
    document.getElementById('ef-role').value = m.role;
    document.getElementById('ef-dept').value = m.dept;
    document.getElementById('ef-status').value = m.status;
    document.getElementById('ef-twofa').value = String(m.twofa);
    document.getElementById('ef-password').value = '';
    PERM_KEYS.forEach(k => document.getElementById(k).checked = m.perms.includes(k));
    document.getElementById('editModal').classList.add('open');
}

function saveManager() {
    const fn = document.getElementById('ef-firstname').value.trim();
    const ln = document.getElementById('ef-lastname').value.trim();
    const un = document.getElementById('ef-username').value.trim();
    const em = document.getElementById('ef-email').value.trim();
    const rl = document.getElementById('ef-role').value;
    if (!fn || !ln || !un || !em || !rl) { showToast('Missing Fields', 'Fill in all required fields.', ''); return; }
    const perms = PERM_KEYS.filter(k => document.getElementById(k).checked);
    if (editTarget) {
        const m = managers.find(x => x.id === editTarget);
        m.lastname = ln; m.firstname = fn; m.middle = document.getElementById('ef-middle').value.trim();
        m.username = un; m.email = em; m.contact = document.getElementById('ef-contact').value.trim();
        m.role = rl; m.dept = document.getElementById('ef-dept').value; m.status = document.getElementById('ef-status').value;
        m.twofa = document.getElementById('ef-twofa').value === 'true'; m.perms = perms;
        showToast('Manager Updated', ln + ', ' + fn + ' updated.', 't-green');
    } else {
        const newId = 'MGR' + String(managers.length + 1).padStart(3, '0');
        managers.push({
            id: newId, lastname: ln, firstname: fn, middle: document.getElementById('ef-middle').value.trim(),
            username: un, email: em, contact: document.getElementById('ef-contact').value.trim(),
            role: rl, dept: document.getElementById('ef-dept').value, status: document.getElementById('ef-status').value,
            twofa: document.getElementById('ef-twofa').value === 'true', online: 'Offline',
            lastLogin: 'Never', perms, created: new Date().toISOString().slice(0, 10)
        });
        showToast('Manager Added', ln + ', ' + fn + ' (' + newId + ') added.', 't-green');
    }
    closeModals(); updateStats(); applyFilters();
}

/* RESET PW */
function openReset(id) {
    const m = managers.find(x => x.id === id); if (!m) return;
    resetTarget = id;
    document.getElementById('resetSubtitle').textContent = 'Reset password for @' + m.username;
    document.getElementById('reset-pw1').value = '';
    document.getElementById('reset-pw2').value = '';
    document.getElementById('resetModal').classList.add('open');
}
function confirmReset() {
    const p1 = document.getElementById('reset-pw1').value;
    const p2 = document.getElementById('reset-pw2').value;
    if (!p1 || p1.length < 8) { showToast('Too Short', 'Password must be at least 8 characters.', ''); return; }
    if (p1 !== p2) { showToast('Mismatch', 'Passwords do not match.', ''); return; }
    closeModals();
    showToast('Password Reset', 'Password updated successfully.', 't-gold');
}

/* TOGGLE STATUS */
function toggleStatus(id) {
    const m = managers.find(x => x.id === id); if (!m) return;
    m.status = m.status === 'Active' ? 'Inactive' : 'Active';
    updateStats(); applyFilters();
    showToast('Status Updated', '@' + m.username + ' is now ' + m.status + '.', '');
}

/* DELETE */
function openDelete(id) {
    const m = managers.find(x => x.id === id); if (!m) return;
    deleteTarget = id;
    document.getElementById('deleteTargetName').textContent = m.id + ' · ' + m.lastname + ', ' + m.firstname + ' (@' + m.username + ')';
    document.getElementById('deleteModal').classList.add('open');
}
function confirmDelete() {
    if (!deleteTarget) return;
    const m = managers.find(x => x.id === deleteTarget);
    managers = managers.filter(x => x.id !== deleteTarget);
    closeModals(); updateStats(); applyFilters();
    showToast('Manager Deleted', '@' + m.username + ' removed.', 't-red');
    deleteTarget = null;
}

/* BULK */
function bulkDelete() {
    const ids = [...document.querySelectorAll('.row-cb:checked')].map(cb => cb.closest('tr').dataset.id);
    managers = managers.filter(m => !ids.includes(m.id));
    clearSelection(); updateStats(); applyFilters();
    showToast('Bulk Delete', ids.length + ' manager(s) removed.', 't-red');
}
function bulkSuspend() {
    const ids = [...document.querySelectorAll('.row-cb:checked')].map(cb => cb.closest('tr').dataset.id);
    ids.forEach(id => { const m = managers.find(x => x.id === id); if (m) m.status = 'Suspended'; });
    clearSelection(); updateStats(); applyFilters();
    showToast('Bulk Suspend', ids.length + ' manager(s) suspended.', '');
}

/* EXPORT */
function exportCSV() {
    const h = ['Manager ID', 'Last Name', 'First Name', 'Middle', 'Username', 'Email', 'Contact', 'Role', 'Department', 'Status', '2FA', 'Online', 'Last Login', 'Created'];
    const rows = filtered.map(m => [m.id, m.lastname, m.firstname, m.middle, m.username, m.email, m.contact, m.role, m.dept, m.status, m.twofa ? 'Yes' : 'No', m.online, m.lastLogin, m.created].join(','));
    const csv = [h.join(','), ...rows].join('\n');
    const a = document.createElement('a');
    a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    a.download = 'taytay_managers_' + new Date().toISOString().slice(0, 10) + '.csv';
    a.click();
    showToast('CSV Exported', 'Manager data saved.', '');
}

/* PW STRENGTH */
const pwColors = ['#dc2626', '#f59e0b', '#16a34a', '#0d2657'];
const pwLabels = ['Weak — add symbols', 'Fair — add numbers', 'Good — almost there!', 'Strong ✓'];
function checkPwStrength(v) { const s = calcStrength(v); for (let i = 1; i <= 4; i++) document.getElementById('pb' + i).style.background = i <= s ? pwColors[s - 1] : 'rgba(255,255,255,.1)'; document.getElementById('pw-hint').textContent = v.length === 0 ? 'Enter a strong password.' : pwLabels[s - 1] || 'Too short'; }
function checkPwStrength2(v) { const s = calcStrength(v); for (let i = 1; i <= 4; i++) document.getElementById('rpb' + i).style.background = i <= s ? pwColors[s - 1] : 'rgba(255,255,255,.1)'; document.getElementById('rpw-hint').textContent = v.length === 0 ? 'Enter a strong password.' : pwLabels[s - 1] || 'Too short'; }
function calcStrength(v) { let s = 0; if (v.length >= 8) s++; if (/[A-Z]/.test(v)) s++; if (/[0-9]/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++; return s; }

/* HELPERS */
function roleBadgeCls(r) { return r === 'Admin' ? 'rb-admin' : r === 'Viewer' ? 'rb-viewer' : 'rb-staff'; }
function statusBadgeCls(s) { return s === 'Active' ? 'sb-active' : s === 'Suspended' ? 'sb-suspended' : 'sb-inactive'; }
function onlineCls(o) { return o === 'Online' ? 'od-online' : o === 'Away' ? 'od-away' : 'od-offline'; }

/* MODALS */
function closeModals() { ['viewModal', 'editModal', 'resetModal', 'deleteModal'].forEach(id => document.getElementById(id).classList.remove('open')); }
document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => { if (e.target === o) closeModals(); }));
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModals(); });

/* ─── LOGOUT ─── */
function confirmLogout() { document.getElementById('logoutModal').classList.add('open'); }
function closeModal() { document.getElementById('logoutModal').classList.remove('open'); }
function openActLog(e) { e.preventDefault(); document.getElementById('actModal').classList.add('open'); }

/* TOAST */
function showToast(title, msg, cls) {
    const t = document.getElementById('toast');
    t.className = 'toast' + (cls ? ' ' + cls : '');
    document.getElementById('toastTitle').textContent = title;
    document.getElementById('toastMsg').textContent = ' ' + msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 4500);
}

document.addEventListener('click', function (e) {

    const btn = e.target.closest('[data-action="print"]');
    if (!btn) return;

    showToast('Print Ready', 'Opening print preview…', '');

    setTimeout(() => window.print(), 400);
});

document.addEventListener('click', function (e) {

    const btn = e.target.closest('[data-action="csv"]');
    if (!btn) return;

    showToast('Exported', 'Selected users exported to CSV.', '')

    setTimeout(() => window.print(), 400);
});

document.addEventListener('change', function (e) {

    const selectAll = e.target.closest('[data-action="select-all"]');
    if (!selectAll) return;

    document.querySelectorAll('.row-cb')
        .forEach(cb => cb.checked = selectAll.checked);

    onRowCheck();
});

document.addEventListener('click', function (e) {

    const th = e.target.closest('[data-sort]');
    if (!th) return;

    const col = th.dataset.sort;
    sortCol = col;

    applyFilters();
});

document.addEventListener('DOMContentLoaded', function () {

    const perPageSel = document.getElementById('perPageSel');
    if (!perPageSel) return;

    perPageSel.addEventListener('change', function () {
        perPage = parseInt(this.value, 10);
        currentPage = 1;
        renderTable();
    });

});

document.addEventListener('click', function (e) {

    const btn = e.target.closest('.act-btn');
    if (!btn) return;

    const id = btn.dataset.id;
    const action = btn.dataset.action;

    if (!id || !action) return;

    switch (action) {
        case 'view':
            openView(id);
            break;

        case 'edit':
            openEdit(id);
            break;
        
        case 'reset':
            openReset(id);
            break;

        case 'toggle-status':
            toggleStatus(id);
            break;

        case 'delete':
            openDelete(id);
            break;
    }
});

document.addEventListener("change", function (e) {
    if (e.target.classList.contains("row-cb")) {
        onRowCheck();
    }
});

document.querySelector('#logOut-btn').addEventListener('click', confirmLogout)
document.querySelector('#closeMdl1').addEventListener('click', closeModal)
document.querySelector('#closeMdl2').addEventListener('click', closeModal)
document.querySelector('#closeMdl3').addEventListener('click', closeModals)
document.querySelector('#closeMdl4').addEventListener('click', closeModals)
document.querySelector('#closeMdl5').addEventListener('click', closeModals)
document.querySelector('#closeMdl6').addEventListener('click', closeModals)
document.querySelector('#closeMdl7').addEventListener('click', closeModals)
document.querySelector('#closeMdl8').addEventListener('click', closeModals)
document.querySelector('#closeMdl9').addEventListener('click', closeModals)
document.querySelector('#closeMdl10').addEventListener('click', closeModals)
document.querySelector('#csv-Btn').addEventListener('click', exportCSV)
document.querySelector('#addMan-Btn').addEventListener('click', openAddManager)
document.querySelector('#suspendBulk-Btn').addEventListener('click', bulkSuspend)
document.querySelector('#deleteBulk-Btn').addEventListener('click', bulkDelete)
document.querySelector('#clearSel-Btn').addEventListener('click', clearSelection)
document.querySelector('#searchInput').addEventListener('input', applyFilters)
document.querySelector('#clearBtn').addEventListener('click', clearSearch)
document.querySelector('#filterStatus').addEventListener('change', applyFilters)
document.querySelector('#filterRole').addEventListener('change', applyFilters)
document.querySelector('#filterDept').addEventListener('change', applyFilters)
document.querySelector('#sortBy').addEventListener('change', applyFilters)
document.querySelector('#oEFV-btn').addEventListener('click', openEditFromView)
document.querySelector('#saveManagerBtn').addEventListener('click', saveManager)
document.querySelector('#confReset-Btn').addEventListener('click', confirmReset)
document.querySelector('#confDlt-Btn').addEventListener('click', confirmDelete)