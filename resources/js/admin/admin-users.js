/* ════════ DATA ════════ */
let users = [
];

const AVATAR_COLORS = ['#d4860a', '#1a3a7c', '#16a34a', '#7c3aed', '#0891b2', '#b91c1c', '#0369a1'];
let filtered = [...users];
let currentPage = 1;
let perPage = 10;
let sortCol = 'id';
let sortDir = 'asc';
let editTarget = null;
let deleteTarget = null;

/* ════════ INIT ════════ */
window.addEventListener('DOMContentLoaded', loadUsers);

async function loadUsers() {
    const res = await fetch('/admin/users');
    const data = await res.json();

    users = data.map(u => ({
        id: Number(u.id),
        lastname: u.lastname,
        firstname: u.firstname,
        middle: u.middlename,
        birthdate: u.dateofbirth,
        gender: u.gender,
        contact: u.contact,
        email: u.email,
        status: 'Active',
        inactiveDetail: '',
        registered: u.created_at.slice(0, 10)
    }));

    updateStats();
    applyFilters();
}

window.addEventListener('DOMContentLoaded', loadUsers);

function formatUserId(id) {
    return 'USR' + String(id).padStart(3, '0');
}

function updateStats() {
    const active = users.filter(u => u.status === 'Active').length;
    const inactive = users.filter(u => u.status === 'Inactive').length;
    const pending = users.filter(u => u.status === 'Pending').length;
    const now = new Date();
    const newThisMonth = users.filter(u => {
        const d = new Date(u.registered);
        return d.getFullYear() === now.getFullYear() && d.getMonth() === now.getMonth();
    }).length;
    document.getElementById('st-total').textContent = users.length;
    document.getElementById('st-active').textContent = active;
    document.getElementById('st-inactive').textContent = inactive;
    document.getElementById('st-pending').textContent = pending;
    document.getElementById('st-today').textContent = newThisMonth;
}

/* ════════ FILTERS + SORT ════════ */
function applyFilters() {
    const q = document.getElementById('searchInput').value.toLowerCase().trim();
    const status = document.getElementById('filterStatus').value;
    const gender = document.getElementById('filterGender').value;
    document.getElementById('clearBtn').style.display = q ? 'block' : 'none';

    filtered = users.filter(u => {
        const name = `${u.lastname} ${u.firstname} ${u.middle}`.toLowerCase();
        if (q && !name.includes(q) && !u.id.toLowerCase().includes(q) && !u.email.toLowerCase().includes(q)) return false;
        if (status && u.status !== status) return false;
        if (gender && u.gender !== gender) return false;
        return true;
    });

    filtered.sort((a, b) => {
        let av = a[sortCol];
        let bv = b[sortCol];

        if (sortCol === 'age') {
            av = calcAge(a.birthdate);
            bv = calcAge(b.birthdate);
        }

        if (sortCol === 'birthdate') {
            av = new Date(a.birthdate);
            bv = new Date(b.birthdate);
        }

        if (av < bv) return sortDir === 'asc' ? -1 : 1;
        if (av > bv) return sortDir === 'asc' ? 1 : -1;
        return 0;
    });

    document.getElementById('resultCount').textContent = filtered.length;
    document.getElementById('totalCount').textContent = users.length;
    currentPage = 1;
    renderTable();
}

function setSortCol(col) {
    sortCol = col; applyFilters();
}

function clearSearch() {
    document.getElementById('searchInput').value = '';
    applyFilters();
}

const pagEl = document.getElementById("pagination");

/* ════════ RENDER TABLE ════════ */
function renderTable() {
    const tbody = document.getElementById('tableBody');
    const empty = document.getElementById('emptyState');
    const pagEl = document.getElementById("pagination");
    const total = filtered.length;

    if (total === 0) {
        tbody.innerHTML = ''; empty.style.display = 'flex';
        empty.style.flexDirection = 'column'; empty.style.alignItems = 'center';
        pagEl.innerHTML = ''; document.getElementById('pageInfo').textContent = '0 results';
        return;
    }
    empty.style.display = 'none';

    const totalPages = Math.ceil(total / perPage);
    if (currentPage > totalPages) currentPage = totalPages;
    const start = (currentPage - 1) * perPage;
    const paged = filtered.slice(start, start + perPage);

    tbody.innerHTML = paged.map((u, i) => {
        const age = calcAge(u.birthdate);
        const init = (u.firstname[0] + u.lastname[0]).toUpperCase();
        const clr = AVATAR_COLORS[(Number(u.id) % AVATAR_COLORS.length)];
        const sbCls = statusBadgeClass(u);
        const sbLbl = statusLabel(u);

        return `
    <tr data-id="${formatUserId(u.id)}">
      <td class="col-check"><input type="checkbox" class="row-checkbox row-cb" /></td>
      <td><span class="uid-tag">${formatUserId(u.id)}</span></td>
      <td>
        <div class="user-cell">
          <div class="user-initials" style="background:${clr}">${init}</div>
          <div>
            <div class="user-name">${u.lastname}, ${u.firstname}${u.middle ? ' ' + u.middle : ''}</div>
            <div class="user-email">${u.email}</div>
          </div>
        </div>
      </td>
      <td>${fmtDate(u.birthdate)}</td>
      <td>${age}</td>
      <td>${u.gender}</td>
      <td>${u.contact || '—'}</td>
      <td><span class="pw-dots">••••••••</span></td>
      <td><span class="status-badge ${sbCls}">${sbLbl}</span></td>
      <td>
        <div class="act-btns">
          <button class="act-btn view-btn"  title="View"  data-action="view"  data-id="${formatUserId(u.id)}">👁️</button>
          <button class="act-btn edit-btn"  title="Edit"  data-action="edit"  data-id="${formatUserId(u.id)}">✏️</button>
          <button class="act-btn block-btn" title="Toggle Status" data-action="toggle-status" data-id="${formatUserId(u.id)}">⏸</button>
          <button class="act-btn del-btn"   title="Delete" data-action="delete" data-id="${formatUserId(u.id)}">🗑️</button>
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

/* ════════ SELECTION ════════ */
function onRowCheck() {
    const checked = document.querySelectorAll('.row-cb:checked').length;
    document.getElementById('bulkBar').classList.toggle('show', checked > 0);
    document.getElementById('bulkInfo').textContent = checked + ' user' + (checked !== 1 ? 's' : '') + ' selected';
    document.getElementById('selectAll').indeterminate = checked > 0 && checked < document.querySelectorAll('.row-cb').length;
    document.getElementById('selectAll').checked = checked === document.querySelectorAll('.row-cb').length && checked > 0;
}
function toggleSelectAll(cb) {
    document.querySelectorAll('.row-cb').forEach(c => c.checked = cb.checked);
    onRowCheck();
}
function clearSelection() {
    document.querySelectorAll('.row-cb').forEach(c => c.checked = false);
    document.getElementById('selectAll').checked = false;
    document.getElementById('bulkBar').classList.remove('show');
}

/* ════════ VIEW ════════ */
function openView(id) {
    const u = users.find(x => x.id === id);
    if (!u) return;
    editTarget = id;
    const clr = AVATAR_COLORS[(u.id.charCodeAt(3) + u.id.charCodeAt(4)) % AVATAR_COLORS.length];
    const init = (u.firstname[0] + u.lastname[0]).toUpperCase();
    document.getElementById('viewAvatar').style.background = clr;
    document.getElementById('viewAvatar').textContent = init;
    document.getElementById('viewFullName').textContent = `${u.lastname}, ${u.firstname}${u.middle ? ' ' + u.middle : ''}`;
    document.getElementById('viewIdBadge').textContent = u.id + ' · Registered ' + fmtDate(u.registered);
    document.getElementById('viewStatusBadge').innerHTML = `<span class="status-badge ${statusBadgeClass(u)}">${statusLabel(u)}</span>`;
    document.getElementById('viewGrid').innerHTML = [
        ['User ID', u.id], ['Birthdate', fmtDate(u.birthdate)],
        ['Age', calcAge(u.birthdate) + ' years old'], ['Gender', u.gender],
        ['Contact Number', u.contact || '—'],
        ['Email Address', u.email], ['Status', statusLabel(u)],
        ['Registered', fmtDate(u.registered)], ['Password', '••••••••••'],
    ].map(([k, v], i) => `<div class="vg-item${i >= 8 ? ' vg-full' : ''}"><strong>${k}</strong><span>${v}</span></div>`).join('');
    document.getElementById('viewModal').classList.add('open');
}
function openEditFromView() { closeModals(); openEdit(editTarget); }

/* ════════ ADD / EDIT ════════ */
function openAddUser() {
    editTarget = null;
    document.getElementById('editModalTitle').textContent = 'Add New User';
    document.getElementById('editModalSub').textContent = 'Fill in the resident details below';
    ['ef-lastname', 'ef-firstname', 'ef-middlename', 'ef-contact', 'ef-email', 'ef-password'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('ef-birthdate').value = '';
    document.getElementById('ef-gender').value = '';
    document.getElementById('ef-status').value = 'Active';
    document.getElementById('editModal').classList.add('open');
}

function openEdit(id) {
    const u = users.find(x => x.id === id);
    if (!u) return;
    editTarget = id;
    document.getElementById('editModalTitle').textContent = 'Edit User — ' + u.id;
    document.getElementById('editModalSub').textContent = 'Update resident information';
    document.getElementById('ef-lastname').value = u.lastname;
    document.getElementById('ef-firstname').value = u.firstname;
    document.getElementById('ef-middlename').value = u.middle;
    document.getElementById('ef-birthdate').value = u.birthdate;
    document.getElementById('ef-gender').value = u.gender;
    document.getElementById('ef-contact').value = u.contact;
    document.getElementById('ef-email').value = u.email;
    document.getElementById('ef-status').value = u.status;
    document.getElementById('ef-password').value = '';
    document.getElementById('editModal').classList.add('open');
}

function saveUser() {
    const fn = document.getElementById('ef-firstname').value.trim();
    const ln = document.getElementById('ef-lastname').value.trim();
    const em = document.getElementById('ef-email').value.trim();
    if (!fn || !ln || !em) { showToast('', 'Missing Fields', 'Please fill in all required fields.', ''); return; }
    if (editTarget) {
        const u = users.find(x => x.id === editTarget);
        u.lastname = ln; u.firstname = fn; u.middle = document.getElementById('ef-middlename').value.trim();
        u.birthdate = document.getElementById('ef-birthdate').value;
        u.gender = document.getElementById('ef-gender').value;
        u.contact = document.getElementById('ef-contact').value.trim();
        u.email = em;
        u.status = document.getElementById('ef-status').value;
        showToast('', 'User Updated', ln + ', ' + fn + ' has been updated.', 't-green');
    } else {
        const newId = 'USR' + String(Math.floor(100 + Math.random() * 900));
        users.push({
            id: newId, lastname: ln, firstname: fn, middle: document.getElementById('ef-middlename').value.trim(),
            birthdate: document.getElementById('ef-birthdate').value, gender: document.getElementById('ef-gender').value,
            contact: document.getElementById('ef-contact').value.trim(), email: em,
            status: document.getElementById('ef-status').value, inactiveDetail: '', registered: new Date().toISOString().slice(0, 10)
        });
        showToast('', 'User Added', ln + ', ' + fn + ' (' + newId + ') added.', 't-green');
    }
    closeModals(); updateStats(); applyFilters();
}

/* ════════ DELETE ════════ */
function openDelete(id) {
    const u = users.find(x => x.id === id);
    if (!u) return;
    deleteTarget = id;
    document.getElementById('deleteTargetName').textContent = u.id + ' · ' + u.lastname + ', ' + u.firstname;
    document.getElementById('deleteModal').classList.add('open');
}
function confirmDelete() {
    if (!deleteTarget) return;
    const u = users.find(x => x.id === deleteTarget);
    users = users.filter(x => x.id !== deleteTarget);
    closeModals(); updateStats(); applyFilters();
    showToast('', 'User Deleted', u.lastname + ', ' + u.firstname + ' removed.', 't-red');
    deleteTarget = null;
}

/* ════════ TOGGLE STATUS ════════ */
function toggleStatus(id) {
    const u = users.find(x => x.id === id);
    if (!u) return;
    u.status = u.status === 'Active' ? 'Inactive' : 'Active';
    u.inactiveDetail = '';
    updateStats(); applyFilters();
    showToast('', 'Status Updated', u.lastname + ', ' + u.firstname + ' is now ' + u.status + '.', '');
}

/* ════════ BULK ════════ */
function bulkDelete() {
    const checked = [...document.querySelectorAll('.row-cb:checked')];
    const ids = checked.map(cb => cb.closest('tr').dataset.id);
    users = users.filter(u => !ids.includes(u.id));
    clearSelection(); updateStats(); applyFilters();
    showToast('', 'Bulk Delete', ids.length + ' user(s) removed.', 't-red');
}
function bulkDeactivate() {
    const ids = [...document.querySelectorAll('.row-cb:checked')].map(cb => cb.closest('tr').dataset.id);
    ids.forEach(id => { const u = users.find(x => x.id === id); if (u) u.status = 'Inactive'; });
    clearSelection(); updateStats(); applyFilters();
    showToast('', 'Deactivated', ids.length + ' user(s) deactivated.', '');
}

/* ════════ EXPORT ════════ */
function exportCSV() {
    const headers = ['User ID', 'Last Name', 'First Name', 'Middle', 'Birthdate', 'Age', 'Gender', 'Contact', 'Email', 'Status', 'Registered'];
    const rows = filtered.map(u => [u.id, u.lastname, u.firstname, u.middle, u.birthdate, calcAge(u.birthdate), u.gender, u.contact, u.email, u.status, u.registered].join(','));
    const csv = [headers.join(','), ...rows].join('\n');
    const a = document.createElement('a');
    a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    a.download = 'taytay_users_' + new Date().toISOString().slice(0, 10) + '.csv';
    a.click();
    showToast('', 'CSV Exported', 'User data saved as CSV file.', '');
}

/* ════════ MODALS ════════ */
function closeModals() {
    ['viewModal', 'editModal', 'deleteModal'].forEach(id => document.getElementById(id).classList.remove('open'));
}
document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => { if (e.target === o) closeModals(); }));
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModals(); });

/* ════════ HELPERS ════════ */
function calcAge(bd) {
    const d = new Date(bd), n = new Date();
    let a = n.getFullYear() - d.getFullYear();
    if (n.getMonth() < d.getMonth() || (n.getMonth() === d.getMonth() && n.getDate() < d.getDate())) a--;
    return a;
}
function fmtDate(s) {
    if (!s) return '—';
    const d = new Date(s);
    return (d.getMonth() + 1).toString().padStart(2, '0') + '/' + d.getDate().toString().padStart(2, '0') + '/' + d.getFullYear();
}
function statusBadgeClass(u) {
    if (u.status === 'Active') return 'sb-active';
    if (u.status === 'Pending') return 'sb-pending';
    if (u.inactiveDetail.includes('year')) return 'sb-inactive-1y';
    if (u.inactiveDetail.includes('month')) return 'sb-inactive-6m';
    return 'sb-inactive-oth';
}
function statusLabel(u) {
    if (u.status === 'Active') return 'Active';
    if (u.status === 'Pending') return 'Pending';
    if (u.inactiveDetail) return 'Inactive · ' + u.inactiveDetail;
    return 'Inactive';
}

/* ─── LOGOUT ─── */
function confirmLogout() { document.getElementById('logoutModal').classList.add('open'); }
function closeModal() { document.getElementById('logoutModal').classList.remove('open'); }
function openActLog(e) { e.preventDefault(); document.getElementById('actModal').classList.add('open'); }

/* ════════ TOAST ════════ */
function showToast(icon, title, msg, cls) {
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

    showToast('', 'Print Ready', 'Opening print preview…', '');

    setTimeout(() => window.print(), 400);
});

document.addEventListener('click', function (e) {

    const btn = e.target.closest('[data-action="csv"]');
    if (!btn) return;

    showToast('', 'Exported', 'Selected residents exported to CSV.', '')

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

    if (sortCol === col) {
        sortDir = sortDir === 'asc' ? 'desc' : 'asc';
    } else {
        sortCol = col;
        sortDir = 'asc';
    }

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
document.querySelector('#csv-Btn').addEventListener('click', exportCSV)
document.querySelector('#deactBulk-Btn').addEventListener('click', bulkDeactivate)
document.querySelector('#deleteBulk-Btn').addEventListener('click', bulkDelete)
document.querySelector('#clearSel-Btn').addEventListener('click', clearSelection)
document.querySelector('#searchInput').addEventListener('input', applyFilters)
document.querySelector('#clearBtn').addEventListener('click', clearSearch)
document.querySelector('#filterStatus').addEventListener('change', applyFilters)
document.querySelector('#filterGender').addEventListener('change', applyFilters)
document.querySelector('#oEFV-btn').addEventListener('click', openEditFromView)
document.querySelector('#saveUserBtn').addEventListener('click', saveUser)
document.querySelector('#confDlt-Btn').addEventListener('click', confirmDelete)