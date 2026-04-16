/* ════════ DATA ════════ */
const DEVICES = ['Chrome · Windows', 'Firefox · Windows', 'Safari · macOS', 'Chrome · Android', 'Mobile Safari · iOS', 'Edge · Windows', 'Chrome · Linux'];
const IPs = ['192.168.1.5', '192.168.1.12', '192.168.1.44', '10.0.0.8', '10.0.0.15', '172.16.0.3'];

function rnd(arr) { return arr[Math.floor(Math.random() * arr.length)]; }
function rndIP() { return rnd(IPs); }

const rawLogs = [
    { id: 1, uid: 'MNGR002', activity: 'logged in', cat: 'Login', detail: 'Manager account login. 2FA verified.', dt: '2025-10-25T08:02:12' },
    { id: 2, uid: 'USR001', activity: 'submitted request for BC001', cat: 'Request', detail: 'Barangay Clearance request submitted. Qty: 1. Hardcopy.', dt: '2025-10-25T09:21:31' },
    { id: 3, uid: 'USR001', activity: 'logged in', cat: 'Login', detail: 'Resident account login via email & password.', dt: '2025-10-25T10:05:44' },
    { id: 4, uid: 'MGNR001', activity: 'logged out', cat: 'Logout', detail: 'Session ended. Duration: 1h 34m.', dt: '2025-10-25T11:36:56' },
    { id: 5, uid: 'USR356', activity: 'logged out', cat: 'Logout', detail: 'Session ended. Duration: 22m.', dt: '2025-10-25T12:01:21' },
    { id: 6, uid: 'MGNR003', activity: 'logged out', cat: 'Logout', detail: 'Session ended. Duration: 3h 10m.', dt: '2025-10-25T13:02:14' },
    { id: 7, uid: 'USR201', activity: 'logged out', cat: 'Logout', detail: 'Session ended. Duration: 45m.', dt: '2025-10-25T14:21:12' },
    { id: 8, uid: 'USR100', activity: 'opened My Requests', cat: 'Nav', detail: 'User navigated to My Requests dashboard.', dt: '2025-10-25T15:55:14' },
    { id: 9, uid: 'USR100', activity: 'logged in', cat: 'Login', detail: 'Resident account login via email & password.', dt: '2025-10-25T16:11:32' },
    { id: 10, uid: 'USR356', activity: 'opened My Profile', cat: 'Nav', detail: 'User opened profile settings page.', dt: '2025-10-25T17:51:05' },
    { id: 11, uid: 'USR356', activity: 'opened User Dashboard', cat: 'Nav', detail: 'User navigated to main dashboard.', dt: '2025-10-25T18:11:04' },
    { id: 12, uid: 'USR895', activity: 'opened My Requests', cat: 'Nav', detail: 'User navigated to My Requests dashboard.', dt: '2025-10-25T19:29:33' },
    { id: 13, uid: 'USR356', activity: 'logged in', cat: 'Login', detail: 'Resident account login via email & password.', dt: '2025-10-25T20:21:33' },
    { id: 14, uid: 'USR895', activity: 'opened User Dashboard', cat: 'Nav', detail: 'User navigated to main dashboard.', dt: '2025-10-25T21:14:16' },
    { id: 15, uid: 'USR895', activity: 'opened About', cat: 'Nav', detail: 'User viewed the About / System Info page.', dt: '2025-10-25T22:12:12' },
    { id: 16, uid: 'USR895', activity: 'logged in', cat: 'Login', detail: 'Resident account login via email & password.', dt: '2025-10-25T23:04:09' },
    { id: 17, uid: 'MGR001', activity: 'approved request TYT-583921', cat: 'Admin', detail: 'Request for Barangay Clearance approved by Jose Santos.', dt: '2026-04-05T09:14:00' },
    { id: 18, uid: 'MGR001', activity: 'rejected request TYT-546217', cat: 'Admin', detail: 'Request for Good Moral Character rejected. Reason: Incomplete requirements.', dt: '2026-04-04T16:45:22' },
    { id: 19, uid: 'MGR002', activity: 'updated document fee: Business Clearance → ₱220', cat: 'Admin', detail: 'Document fee updated from ₱200 to ₱220.', dt: '2026-04-05T08:30:15' },
    { id: 20, uid: 'MGR001', activity: 'sent announcement: Holy Week Holiday Notice', cat: 'Admin', detail: 'Email & SMS announcement sent to 214 residents.', dt: '2026-03-30T14:15:00' },
    { id: 21, uid: 'USR001', activity: 'failed login attempt', cat: 'Error', detail: 'Invalid password entered. 2 attempts remaining before lockout.', dt: '2025-10-26T07:32:01' },
    { id: 22, uid: 'SYS', activity: 'system backup completed', cat: 'Admin', detail: 'Automated database backup completed successfully. Size: 42MB.', dt: '2026-04-05T03:00:00' },
    { id: 23, uid: 'USR305', activity: 'submitted request for TYT-568430', cat: 'Request', detail: 'Certificate of Residency request submitted. Qty: 1. PDF.', dt: '2026-03-30T10:22:44' },
    { id: 24, uid: 'MGR001', activity: 'logged in', cat: 'Login', detail: 'Admin login. 2FA verified via authenticator app.', dt: '2026-04-05T08:34:00' },
    { id: 25, uid: 'USR895', activity: 'cancelled request TYT-485200', cat: 'Request', detail: 'Certificate of Indigency request cancelled by resident.', dt: '2025-11-20T09:15:00' },
    { id: 26, uid: 'MGR004', activity: 'added manager account: MGR008 (Garcia)', cat: 'Admin', detail: 'New admin account created for Marco Garcia. Role: Admin. Dept: Records Section.', dt: '2026-03-28T10:02:00' },
    { id: 27, uid: 'USR001', activity: 'updated profile: contact number changed', cat: 'Admin', detail: 'Resident updated their contact number in profile settings.', dt: '2026-04-02T11:30:00' },
    { id: 28, uid: 'SYS', activity: 'auto-logout: session expired USR563', cat: 'Logout', detail: 'Session auto-expired after 30 minutes of inactivity.', dt: '2026-04-01T17:01:00' },
    { id: 29, uid: 'USR201', activity: 'downloaded receipt TYT-530088', cat: 'Request', detail: 'Official receipt downloaded for completed Barangay ID request.', dt: '2026-02-17T14:22:00' },
    { id: 30, uid: 'MGR002', activity: 'marked request TYT-559100 as Ready', cat: 'Admin', detail: 'Certificate of Indigency request marked as Ready to Claim.', dt: '2026-03-17T10:05:00' },
];

/* attach random IP/device */
let logs = rawLogs.map(l => ({ ...l, ip: rndIP(), device: rnd(DEVICES) }));

let filtered = [...logs];
let currentPage = 1, perPage = 15;
let activeFilter = 'all';
let deleteTarget = null;

const catMap = { Login: 'Login', Logout: 'Logout', Request: 'Request', Admin: 'Admin', Nav: 'Nav', Error: 'Error' };

/* ─ INIT ─ */
window.addEventListener('DOMContentLoaded', () => { updateStats(); applyFilters(); });

/* ─ STATS ─ */
function updateStats() {
    const cnt = c => logs.filter(l => l.cat === c).length;
    document.getElementById('st-total').textContent = logs.length;
    document.getElementById('st-login').textContent = cnt('Login');
    document.getElementById('st-logout').textContent = cnt('Logout');
    document.getElementById('st-request').textContent = cnt('Request');
    document.getElementById('st-admin').textContent = cnt('Admin');
    document.getElementById('st-error').textContent = cnt('Error');
}

/* ─ FILTER TAB ─ */
function setFilter(btn) {
    document.querySelectorAll('.ftab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    activeFilter = btn.dataset.filter;
    currentPage = 1;
    applyFilters();
}

/* ─ COUNTS ─ */
function updateCounts(fil) {
    const cats = ['all', 'Login', 'Logout', 'Request', 'Admin', 'Nav', 'Error'];
    const ids = { all: 'fc-all', Login: 'fc-login', Logout: 'fc-logout', Request: 'fc-request', Admin: 'fc-admin', Nav: 'fc-nav', Error: 'fc-error' };
    cats.forEach(c => {
        const el = document.getElementById(ids[c]);
        if (el) el.textContent = c === 'all' ? logs.length : logs.filter(l => l.cat === c).length;
    });
    document.getElementById('resultCount').textContent = fil.length;
    document.getElementById('totalCount').textContent = logs.length;
}

/* ─ APPLY FILTERS ─ */
function applyFilters() {
    const q = document.getElementById('searchInput').value.toLowerCase().trim();
    const uType = document.getElementById('filterUser').value;
    const from = document.getElementById('dateFrom').value;
    const to = document.getElementById('dateTo').value;
    const sort = document.getElementById('sortBy').value;
    document.getElementById('clearBtn').style.display = q ? 'block' : 'none';

    filtered = logs.filter(l => {
        if (activeFilter !== 'all' && l.cat !== activeFilter) return false;
        if (q && !l.uid.toLowerCase().includes(q) && !l.activity.toLowerCase().includes(q) && !l.ip.includes(q) && !l.device.toLowerCase().includes(q) && !l.cat.toLowerCase().includes(q)) return false;
        if (uType && !l.uid.startsWith(uType)) return false;
        if (from && l.dt.slice(0, 10) < from) return false;
        if (to && l.dt.slice(0, 10) > to) return false;
        return true;
    });

    filtered.sort((a, b) => {
        if (sort === 'newest') return new Date(b.dt) - new Date(a.dt);
        if (sort === 'oldest') return new Date(a.dt) - new Date(b.dt);
        if (sort === 'user-az') return a.uid.localeCompare(b.uid);
        return 0;
    });

    updateCounts(filtered);
    currentPage = 1;
    renderTable();
}

function clearSearch() { document.getElementById('searchInput').value = ''; applyFilters(); }

const pagEl = document.getElementById("pagination");

/* ─ RENDER ─ */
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

    tbody.innerHTML = paged.map((l, i) => {
        const uidCls = l.uid.startsWith('USR') ? 'uid-usr' : l.uid.startsWith('SYS') ? 'uid-sys' : 'uid-mgr';
        const catCls = 'cat-' + l.cat.toLowerCase();
        const { date, time } = splitDT(l.dt);
        const deviceIcon = l.device.includes('Mobile') || l.device.includes('Android') || l.device.includes('iOS') ? '📱' : '🖥️';

        return `
    <tr data-id="${l.id}" style="animation:fadeUp .3s ${(i % perPage) * .025}s ease both">
      <td class="col-check"><input type="checkbox" class="row-checkbox row-cb" /></td>
      <td><span class="log-num">${start + i + 1}</span></td>
      <td><span class="uid-tag ${uidCls}">${l.uid}</span></td>
      <td>
        <div class="activity-cell">
          <div class="act-text">
            <strong>${l.activity}</strong>
            <span>${l.detail.length > 60 ? l.detail.slice(0, 60) + '…' : l.detail}</span>
          </div>
        </div>
      </td>
      <td><span class="cat-badge ${catCls}">${l.cat}</span></td>
      <td class="ip-text">${l.ip}</td>
      <td><span class="device-text">${deviceIcon} ${l.device}</span></td>
      <td>
        <div class="dt-cell">
          <span class="dt-date">${date}</span>
          <span class="dt-time">${time}</span>
        </div>
      </td>
      <td>
        <div class="act-btns">
          <button class="act-btn view-btn" title="View Details" data-id="${l.id}" data-action="view">👁️</button>
          <button class="act-btn del-btn"  title="Delete Entry" data-id="${l.id}" data-action="delete">🗑️</button>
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

/* ─ SELECTION ─ */
function onRowCheck() {
    const checked = document.querySelectorAll('.row-cb:checked').length;
    document.getElementById('bulkBar').classList.toggle('show', checked > 0);
    document.getElementById('bulkInfo').textContent = checked + ' event' + (checked !== 1 ? 's' : '') + ' selected';
    document.getElementById('selectAll').indeterminate = checked > 0 && checked < document.querySelectorAll('.row-cb').length;
    document.getElementById('selectAll').checked = checked === document.querySelectorAll('.row-cb').length && checked > 0;
}
function toggleSelectAll(cb) { document.querySelectorAll('.row-cb').forEach(c => c.checked = cb.checked); onRowCheck(); }
function clearSelection() { document.querySelectorAll('.row-cb').forEach(c => c.checked = false); document.getElementById('selectAll').checked = false; document.getElementById('bulkBar').classList.remove('show'); }

/* ─ DETAIL MODAL ─ */
function openDetail(id) {
    const l = logs.find(x => x.id === id); if (!l) return;
    deleteTarget = id;
    document.getElementById('detailSub').textContent = l.cat + ' · ' + splitDT(l.dt).date + ' ' + splitDT(l.dt).time;
    document.getElementById('detailGrid').innerHTML = [
        ['Event ID', '#' + l.id],
        ['User ID', l.uid],
        ['Category', l.cat],
        ['IP Address', l.ip],
        ['Device / Browser', l.device],
        ['Date & Time', splitDT(l.dt).date + ' ' + splitDT(l.dt).time],
        ['Activity', l.activity],
        ['Details', l.detail],
    ].map(([k, v], i) => `<div class="dg-item${i >= 6 ? ' dg-full' : ''}"><strong>${k}</strong><span>${v}</span></div>`).join('');
    document.getElementById('detailDelBtn').onclick = () => { deleteSingle(id); closeModals(); };
    document.getElementById('detailModal').classList.add('open');
}

/* ─ DELETE ─ */
function deleteSingle(id) {
    const i = logs.findIndex(x => x.id === id);
    if (i > -1) {
        logs.splice(i, 1);
        updateStats(); applyFilters();
        showToast('Entry Deleted', 'Log entry #' + id + ' removed.', 't-red');
    }
}
function bulkDelete() {
    const ids = [...document.querySelectorAll('.row-cb:checked')].map(cb => parseInt(cb.closest('tr').dataset.id));
    ids.forEach(id => { const i = logs.findIndex(x => x.id === id); if (i > -1) logs.splice(i, 1); });
    clearSelection(); updateStats(); applyFilters();
    showToast('Bulk Deleted', ids.length + ' entries removed.', 't-red');
}

/* ─ CLEAR LOG ─ */
function openClearLog() {
    document.getElementById('clearCount').textContent = logs.length + ' log';
    document.getElementById('clearConfirmInput').value = '';
    document.getElementById('clearFinalBtn').style.opacity = '.4';
    document.getElementById('clearFinalBtn').style.cursor = 'not-allowed';
    document.getElementById('clearModal').classList.add('open');
}
function checkClearConfirm(v) {
    const btn = document.getElementById('clearFinalBtn');
    const ok = v.trim() === 'CLEAR LOG';
    btn.style.opacity = ok ? '1' : '.4';
    btn.style.cursor = ok ? 'pointer' : 'not-allowed';
}
function executeClearLog() {
    const v = document.getElementById('clearConfirmInput').value.trim();
    if (v !== 'CLEAR LOG') return;
    logs = [];
    filtered = [];
    closeModals(); updateStats(); applyFilters();
    showToast('Log Cleared', 'All activity log entries have been removed.', 't-red');
}

/* ─ EXPORT ─ */
function exportCSV() {
    const headers = ['#', 'User ID', 'Activity', 'Category', 'IP Address', 'Device', 'Date', 'Time'];
    const rows = filtered.map((l, i) => {
        const { date, time } = splitDT(l.dt);
        return [i + 1, l.uid, '"' + l.activity + '"', l.cat, l.ip, '"' + l.device + '"', date, time].join(',');
    });
    const csv = [headers.join(','), ...rows].join('\n');
    const a = document.createElement('a');
    a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    a.download = 'taytay_activity_log_' + new Date().toISOString().slice(0, 10) + '.csv';
    a.click();
    showToast('CSV Exported', 'Activity log downloaded.', '');
}

/* ─ MODALS ─ */
function closeModals() { ['detailModal', 'clearModal'].forEach(id => document.getElementById(id).classList.remove('open')); }
document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => { if (e.target === o) closeModals(); }));
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModals(); });

/* ─── LOGOUT ─── */
function confirmLogout() { document.getElementById('logoutModal').classList.add('open'); }
function closeModal() { document.getElementById('logoutModal').classList.remove('open'); }
function openActLog(e) { e.preventDefault(); document.getElementById('actModal').classList.add('open'); }

/* ─ HELPERS ─ */
function splitDT(dt) {
    const d = new Date(dt);
    const date = (d.getMonth() + 1).toString().padStart(2, '0') + '/' + d.getDate().toString().padStart(2, '0') + '/' + d.getFullYear();
    const time = d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
    return { date, time };
}

function catIcon(cat, activity) {
    const a = activity.toLowerCase();
    if (cat === 'Login') return { iconCls: 'ai-login', iconEmoji: '🔑' };
    if (cat === 'Logout') return { iconCls: 'ai-logout', iconEmoji: '🚪' };
    if (cat === 'Nav') return { iconCls: 'ai-nav', iconEmoji: '🧭' };
    if (cat === 'Error') return { iconCls: 'ai-error', iconEmoji: '⚠️' };
    if (cat === 'Admin') {
        if (a.includes('approve')) return { iconCls: 'ai-approve', iconEmoji: '✅' };
        if (a.includes('reject')) return { iconCls: 'ai-reject', iconEmoji: '❌' };
        if (a.includes('announce')) return { iconCls: 'ai-admin', iconEmoji: '📢' };
        if (a.includes('backup')) return { iconCls: 'ai-admin', iconEmoji: '💾' };
        return { iconCls: 'ai-admin', iconEmoji: '⚙️' };
    }
    if (cat === 'Request') {
        if (a.includes('submit')) return { iconCls: 'ai-request', iconEmoji: '📋' };
        if (a.includes('cancel')) return { iconCls: 'ai-reject', iconEmoji: '🗑️' };
        if (a.includes('download')) return { iconCls: 'ai-request', iconEmoji: '📥' };
        return { iconCls: 'ai-request', iconEmoji: '📄' };
    }
    return { iconCls: 'ai-admin', iconEmoji: '📝' };
}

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

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.ftab').forEach(function (btn) {
        btn.addEventListener('click', function () {
            setFilter(btn);
        });
    });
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

document.addEventListener('DOMContentLoaded', function () {

    const perPageSel = document.getElementById('perPageSel');
    if (!perPageSel) return;

    perPageSel.addEventListener('change', function () {
        perPage = parseInt(this.value, 10);
        currentPage = 1;
        renderTable();
    });

});

document.addEventListener("input", function (e) {
    if (e.target.id !== "clearConfirmInput") return;

    const btn = document.getElementById("clearFinalBtn");
    const ok = e.target.value.trim() === "CLEAR LOG";

    btn.style.opacity = ok ? "1" : ".4";
    btn.style.cursor = ok ? "pointer" : "not-allowed";
});

document.addEventListener("change", function (e) {
    if (e.target.classList.contains("row-cb")) {
        onRowCheck();
    }
});

document.addEventListener("click", function (e) {
    const btn = e.target.closest(".act-btn");
    if (!btn) return;

    const id = parseInt(btn.dataset.id);
    const action = btn.dataset.action;

    if (!id || !action) return;


    if (action === "view") {
        openDetail(id);
    }

    if (action === "delete") {
        deleteSingle(id);
    }
});

document.querySelector('#logOut-btn').addEventListener('click', confirmLogout)
document.querySelector('#closeMdl1').addEventListener('click', closeModal)
document.querySelector('#closeMdl2').addEventListener('click', closeModal)
document.querySelector('#closeMdl3').addEventListener('click', closeModals)
document.querySelector('#closeMdl4').addEventListener('click', closeModals)
document.querySelector('#closeMdl5').addEventListener('click', closeModals)
document.querySelector('#closeMdl6').addEventListener('click', closeModals)
document.querySelector('#csv-Btn').addEventListener('click', exportCSV)
document.querySelector('#clearLog-Btn').addEventListener('click', openClearLog)
document.querySelector('#deleteBulk-Btn').addEventListener('click', bulkDelete)
document.querySelector('#clearSel-Btn').addEventListener('click', clearSelection)
document.querySelector('#searchInput').addEventListener('input', applyFilters)
document.querySelector('#clearBtn').addEventListener('click', clearSearch)
document.querySelector('#filterUser').addEventListener('change', applyFilters)
document.querySelector('#dateFrom').addEventListener('change', applyFilters)
document.querySelector('#dateTo').addEventListener('change', applyFilters)
document.querySelector('#sortBy').addEventListener('change', applyFilters)
document.querySelector('#tableCol1').addEventListener('click', applyFilters)
document.querySelector('#tableCol2').addEventListener('click', applyFilters)
document.querySelector('#tableCol3').addEventListener('click', applyFilters)
document.querySelector('#clearFinalBtn').addEventListener('click', executeClearLog)