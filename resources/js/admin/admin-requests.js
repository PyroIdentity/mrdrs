/* ══════════ DATA ══════════ */
const AVATAR_COLORS = ['#d4860a', '#1a3a7c', '#16a34a', '#7c3aed', '#0891b2', '#b91c1c', '#0369a1', '#854d0e'];

let requests = [
    { id: 'TYT-BC001', reqId: 'BC001', name: 'Antonio, Kim Mariel', qty: 1, docType: 'Barangay Clearance', format: 'Printed', dateReq: '2025-09-15', releaseDate: '2025-12-08', contact: '09667787654', email: 'kkkkim@gmail.com', amount: 80, status: 'Completed', purpose: 'Employment', step: 4 },
    { id: 'TYT-PC002', reqId: 'PC002', name: 'Arcega, Lyka Lorraine', qty: 1, docType: 'Certificate of Residency', format: 'Printed', dateReq: '2025-08-24', releaseDate: '2026-01-28', contact: '09346674328', email: 'lykaarcega@yahoo.com', amount: 80, status: 'Pending', purpose: 'Bank Loan', step: 0 },
    { id: 'TYT-DC004', reqId: 'DC004', name: 'Bombit, Ken Dela Penna', qty: 1, docType: 'Birth Certificate', format: 'Online / Soft Copy', dateReq: '2025-08-16', releaseDate: '2026-02-02', contact: '09785645342', email: 'kennnnn@gmail.com', amount: 185, status: 'Approved', purpose: 'School Enrollment', step: 2 },
    { id: 'TYT-MP007', reqId: 'MP007', name: 'Cagas, Marc Douglas', qty: 1, docType: 'Marriage Certificate', format: 'Online / Soft Copy', dateReq: '2025-10-15', releaseDate: '2026-12-20', contact: '09121232876', email: 'marccagas@gmail.com', amount: 185, status: 'Rejected', purpose: 'Legal Court', step: 2 },
    { id: 'TYT-DC005', reqId: 'DC005', name: 'Cesar, Stacey Clay', qty: 1, docType: 'Barangay Clearance', format: 'Printed', dateReq: '2025-09-30', releaseDate: '2026-01-07', contact: '09878765434', email: 'staceycesar@outlook.com', amount: 80, status: 'Rejected', purpose: 'Scholarship', step: 2 },
    { id: 'TYT-ML012', reqId: 'ML012', name: 'Dangwa, Samuel Raul', qty: 1, docType: 'Certificate of Indigency', format: 'Printed', dateReq: '2025-09-30', releaseDate: '2026-02-26', contact: '09112354768', email: 'samueeee@yahoo.com', amount: 30, status: 'Approved', purpose: 'Government Aid', step: 2 },
    { id: 'TYT-ML013', reqId: 'ML013', name: 'Diaz, Alisa Baysa', qty: 2, docType: 'Good Moral Character', format: 'Printed', dateReq: '2025-10-30', releaseDate: '2026-03-14', contact: '09876756434', email: 'alisadiaz@yahoo.com', amount: 180, status: 'Pending', purpose: 'Employment', step: 0 },
    { id: 'TYT-DC006', reqId: 'DC006', name: 'Falcon, Jesnar Luke', qty: 1, docType: 'Barangay Clearance', format: 'Printed', dateReq: '2025-07-25', releaseDate: '2025-12-09', contact: '09034211567', email: 'falconluke@outlook.com', amount: 80, status: 'Completed', purpose: 'Visa Application', step: 4 },
    { id: 'TYT-BC002', reqId: 'BC002', name: 'Guevarra, Kier Peer', qty: 1, docType: 'Barangay ID', format: 'Printed', dateReq: '2025-06-06', releaseDate: '2025-12-25', contact: '09876754321', email: 'kierpeer@gmail.com', amount: 130, status: 'Rejected', purpose: 'Personal Use', step: 2 },
    { id: 'TYT-BC003', reqId: 'BC003', name: 'Magsaysay, Eulogio Scott', qty: 1, docType: 'Barangay Clearance', format: 'Printed', dateReq: '2025-10-11', releaseDate: '2025-12-29', contact: '09981234426', email: 'scotty@gmail.com', amount: 80, status: 'Completed', purpose: 'Employment', step: 4 },
    { id: 'TYT-583921', reqId: '583921', name: 'Dela Cruz, Juan', qty: 2, docType: 'Barangay Clearance', format: 'Printed', dateReq: '2026-03-28', releaseDate: '2026-04-03', contact: '09171234567', email: 'juan.delacruz@gmail.com', amount: 130, status: 'Ready', purpose: 'Employment', step: 3 },
    { id: 'TYT-572044', reqId: '572044', name: 'Dela Cruz, Juan', qty: 1, docType: 'Birth Certificate', format: 'Printed', dateReq: '2026-03-21', releaseDate: '2026-04-05', contact: '09171234567', email: 'juan.delacruz@gmail.com', amount: 185, status: 'Processing', purpose: 'School Enrollment', step: 1 },
    { id: 'TYT-568430', reqId: '568430', name: 'Dela Cruz, Juan', qty: 1, docType: 'Certificate of Residency', format: 'Online / Soft Copy', dateReq: '2026-03-30', releaseDate: '2026-04-04', contact: '09171234567', email: 'juan.delacruz@gmail.com', amount: 80, status: 'Pending', purpose: 'Bank Loan', step: 0 },
    { id: 'TYT-559100', reqId: '559100', name: 'Reyes, Maria Lourdes', qty: 1, docType: 'Certificate of Indigency', format: 'Printed', dateReq: '2026-03-15', releaseDate: '2026-03-18', contact: '09551234567', email: 'marialou@gmail.com', amount: 30, status: 'Approved', purpose: 'Government Aid', step: 2 },
    { id: 'TYT-521009', reqId: '521009', name: 'Dela Cruz, Juan', qty: 1, docType: 'Marriage Certificate', format: 'Printed', dateReq: '2026-04-01', releaseDate: '2026-04-07', contact: '09171234567', email: 'juan.delacruz@gmail.com', amount: 185, status: 'Pending', purpose: 'Legal Court', step: 0 },
];

let filtered = [...requests];
let currentPage = 1, perPage = 10;
let activeFilter = 'all';
let viewTarget = null, actionTarget = null, pendingAction = null;

const STEPS = ['Submitted', 'Under Review', 'Approved', 'Ready to Claim', 'Completed'];

/* init */
window.addEventListener('DOMContentLoaded', () => { updateStats(); applyFilters(); });

/* ─ STATS ─ */
function updateStats() {
    const cnt = s => requests.filter(r => r.status === s).length;
    document.getElementById('st-total').textContent = requests.length;
    document.getElementById('st-pending').textContent = cnt('Pending');
    document.getElementById('st-processing').textContent = cnt('Processing');
    document.getElementById('st-approved').textContent = cnt('Approved') + cnt('Ready');
    document.getElementById('st-rejected').textContent = cnt('Rejected');
    document.getElementById('st-completed').textContent = cnt('Completed');
}

/* ─ FILTER TABS ─ */
function setFilter(btn) {
    document.querySelectorAll('.ftab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    activeFilter = btn.dataset.filter;
    currentPage = 1;
    applyFilters();
}

/* ─ COUNTS ─ */
function updateCounts(fil) {
    const statuses = ['all', 'Pending', 'Processing', 'Approved', 'Ready', 'Rejected', 'Completed'];
    const ids = { all: 'fc-all', Pending: 'fc-pending', Processing: 'fc-processing', Approved: 'fc-approved', Ready: 'fc-ready', Rejected: 'fc-rejected', Completed: 'fc-completed' };
    statuses.forEach(s => {
        const el = document.getElementById(ids[s]);
        if (el) el.textContent = s === 'all' ? requests.length : requests.filter(r => r.status === s).length;
    });
    document.getElementById('resultCount').textContent = fil.length;
    document.getElementById('totalCount').textContent = requests.length;
}

/* ─ APPLY FILTERS ─ */
function applyFilters() {
    const q = document.getElementById('searchInput').value.toLowerCase().trim();
    const dt = document.getElementById('filterDocType').value;
    const fmt = document.getElementById('filterFormat').value;
    const sort = document.getElementById('sortBy').value;
    document.getElementById('clearBtn').style.display = q ? 'block' : 'none';

    filtered = requests.filter(r => {
        if (activeFilter !== 'all' && r.status !== activeFilter) return false;
        if (q && !r.name.toLowerCase().includes(q) && !r.id.toLowerCase().includes(q) && !r.docType.toLowerCase().includes(q) && !r.email.toLowerCase().includes(q)) return false;
        if (dt && r.docType !== dt) return false;
        if (fmt && r.format !== fmt) return false;
        return true;
    });

    filtered.sort((a, b) => {
        switch (sort) {
            case 'date-new': return new Date(b.dateReq) - new Date(a.dateReq);
            case 'date-old': return new Date(a.dateReq) - new Date(b.dateReq);
            case 'name-az': return a.name.localeCompare(b.name);
            case 'release-soon': return new Date(a.releaseDate) - new Date(b.releaseDate);
            case 'id-asc': return a.id.localeCompare(b.id);
            default: return 0;
        }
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
    const today = new Date().toISOString().slice(0, 10);

    tbody.innerHTML = paged.map((r, i) => {
        const initials = r.name.split(',').map(p => p.trim()[0]).join('').substring(0, 2).toUpperCase();
        const clr = AVATAR_COLORS[r.name.charCodeAt(0) % AVATAR_COLORS.length];
        const sbCls = statusCls(r.status);
        const dtCls = r.format === 'Online / Soft Copy' ? 'dt-Online / Soft Copy' : 'dt-printed';
        const overdue = r.releaseDate < today && !['Completed', 'Rejected'].includes(r.status);
        const canApprove = ['Pending', 'Processing'].includes(r.status);
        const canReady = r.status === 'Approved';
        const canReject = ['Pending', 'Processing', 'Approved'].includes(r.status);

        return `
    <tr data-id="${r.id}" style="animation:fadeUp .3s ${i * .03}s ease both">
      <td class="col-check"><input type="checkbox" class="row-checkbox row-cb" /></td>
      <td><span class="req-id-tag">${r.id}</span></td>
      <td>
        <div class="name-cell">
          <div class="name-init" style="background:${clr}">${initials}</div>
          <div class="name-text">
            <strong>${r.name}</strong>
            <span>${r.purpose}</span>
          </div>
        </div>
      </td>
      <td style="text-align:center;font-weight:600">${r.qty}</td>
      <td style="font-size:.76rem;color:rgba(255,255,255,.65);white-space:nowrap">${r.docType}</td>
      <td><span class="doctype-badge ${dtCls}">${r.format === 'Online / Soft Copy' ? 'Online / Soft Copy' : 'Printed'}</span></td>
      <td class="date-cell">${fmtDate(r.dateReq)}</td>
      <td class="date-cell ${overdue ? 'date-overdue' : ''}">${fmtDate(r.releaseDate)}${overdue ? ' ⚠︎' : ''}</td>
      <td style="font-size:.74rem;color:rgba(255,255,255,.5)">${r.contact}</td>
      <td style="font-size:.72rem;color:rgba(255,255,255,.45)">${r.email}</td>
      <td style="font-family:'Playfair Display',serif;font-size:.82rem;color:var(--gold2)">₱${r.amount.toFixed(2)}</td>
      <td><span class="status-badge ${sbCls}">${r.status}</span></td>
      <td>
        <div class="act-btns">
        <button class="act-btn view-btn" data-id="${r.id}" data-action="view">👁️</button>
        ${canApprove ? `<button class="act-btn approve-btn" data-id="${r.id}" data-action="approve">✅</button>` : ''}
        ${canReady ? `<button class="act-btn ready-btn"   data-id="${r.id}" data-action="ready">🔔</button>` : ''}
        ${canReject ? `<button class="act-btn reject-btn"  data-id="${r.id}" data-action="reject">❌</button>` : ''}
        <button class="act-btn del-btn" data-id="${r.id}" data-action="delete">🗑️</button>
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
    document.getElementById('bulkInfo').textContent = checked + ' request' + (checked !== 1 ? 's' : '') + ' selected';
    document.getElementById('selectAll').indeterminate = checked > 0 && checked < document.querySelectorAll('.row-cb').length;
    document.getElementById('selectAll').checked = checked === document.querySelectorAll('.row-cb').length && checked > 0;
}
function toggleSelectAll(cb) { document.querySelectorAll('.row-cb').forEach(c => c.checked = cb.checked); onRowCheck(); }
function clearSelection() { document.querySelectorAll('.row-cb').forEach(c => c.checked = false); document.getElementById('selectAll').checked = false; document.getElementById('bulkBar').classList.remove('show'); }

/* ─ VIEW ─ */
function openView(id) {
    const r = requests.find(x => String(x.id) === String(id));
    if (!r) {
        console.error("Request not found:", id);
        return;
    }
    viewTarget = id;
    const initials = r.name.split(',').map(p => p.trim()[0]).join('').substring(0, 2).toUpperCase();
    const clr = AVATAR_COLORS[r.name.charCodeAt(0) % AVATAR_COLORS.length];
    document.getElementById('viewInit').style.background = clr;
    document.getElementById('viewInit').textContent = initials;
    document.getElementById('viewName').textContent = r.name;
    document.getElementById('viewSubLine').textContent = r.id + ' · ' + r.docType + ' · ' + r.purpose;
    document.getElementById('viewModalSub').textContent = 'Submitted ' + fmtDate(r.dateReq);

    document.getElementById('viewGrid').innerHTML = [
        ['Document Type', r.docType], ['Format', r.format === 'Online / Soft Copy' ? 'Online / Soft Copy' : 'Printed'],
        ['Quantity', r.qty + (r.qty > 1 ? ' copies' : ' copy')], ['Amount', '₱' + r.amount.toFixed(2)],
        ['Date Requested', fmtDate(r.dateReq)], ['Release Date', fmtDate(r.releaseDate)],
        ['Contact', r.contact],
        ['Email', r.email], ['Purpose', r.purpose],
    ].map(([k, v]) => `<div class="vg-item"><strong>${k}</strong><span>${v}</span></div>`).join('');

    document.getElementById('viewTimeline').innerHTML = STEPS.map((s, i) => {
        const cls = i < r.step ? 'done' : i === r.step ? 'active' : '';
        const dot = i < r.step ? '✓' : i + 1;
        return `<div class="rt-step ${cls}"><div class="rt-dot">${dot}</div><div class="rt-label">${s}</div></div>`;
    }).join('');

    document.getElementById('viewNote').value = '';

    const canApprove = ['Pending', 'Processing'].includes(r.status);
    const canReady = r.status === 'Approved';
    const canReject = ['Pending', 'Processing', 'Approved'].includes(r.status);
    document.getElementById('viewFooter').innerHTML =
        `<button class="mf-btn mf-cancel" data-action="close">Close</button>` +
        (canApprove ? `<button class="mf-btn mf-approve" data-action="approve" data-id="${r.id}">Approve</button>` : '') +
        (canReady ? `<button class="mf-btn mf-ready"   data-action="ready" data-id="${r.id}">Mark Ready</button>` : '') +
        (canReject ? `<button class="mf-btn mf-reject"  data-action="reject" data-id="${r.id}">Reject</button>` : '') +
        `<button class="mf-btn mf-del" data-action="delete" data-id="${r.id}">Delete</button>`;

    document.getElementById('viewModal').classList.add('open');
}

/* ─ ACTION ─ */
const actionConfig = {
    approve: { title: 'Approve Request', sub: 'Mark request as Approved', msg: 'You are about to approve the following document request. The resident will be notified.', btnCls: 'mf-approve', btnLabel: 'Approve', newStatus: 'Approved', newStep: 2 },
    ready: { title: 'Mark as Ready', sub: 'Notify resident to claim', msg: 'Mark this request as Ready to Claim. The resident will be notified to pick up the document.', btnCls: 'mf-ready', btnLabel: 'Mark Ready', newStatus: 'Ready', newStep: 3 },
    reject: { title: 'Reject Request', sub: 'Request will be denied', msg: 'You are about to reject this document request. Please provide a reason below.', btnCls: 'mf-reject', btnLabel: 'Reject', newStatus: 'Rejected', newStep: 2 },
    delete: { title: 'Delete Request', sub: 'This cannot be undone', msg: 'You are about to permanently delete this request record. All data will be removed.', btnCls: 'mf-reject', btnLabel: 'Delete', newStatus: null, newStep: null },
};

function startAction(id, action) {
    const r = requests.find(x => String(x.id) === String(id));
    if (!r) {
        console.error("Request not found:", id);
        return;
    }

    const cfg = actionConfig[action];
    if (!cfg) {
        console.error("Invalid action:", action);
        return;
    }

    actionTarget = id;
    pendingAction = action;

    const titleEl = document.getElementById('confirmTitle');
    const subEl = document.getElementById('confirmSub');
    const msgEl = document.getElementById('confirmMsg');
    const targetEl = document.getElementById('confirmTarget');
    const noteEl = document.getElementById('confirmNote');
    const btnEl = document.getElementById('confirmActionBtn');
    const modalEl = document.getElementById('confirmModal');

    if (!btnEl || !modalEl) {
        console.error("Confirm modal elements missing in HTML");
        return;
    }

    titleEl.textContent = cfg.title;
    subEl.textContent = cfg.sub;
    msgEl.textContent = cfg.msg;

    targetEl.textContent = `${r.id} · ${r.name} · ${r.docType}`;
    noteEl.value = '';

    btnEl.className = 'mf-btn ' + cfg.btnCls;
    btnEl.textContent = cfg.btnLabel;

    modalEl.classList.add('open');
}

function executeAction() {
    const r = requests.find(x => x.id === actionTarget); if (!r) return;
    const cfg = actionConfig[pendingAction];
    if (pendingAction === 'delete') {
        requests.splice(requests.indexOf(r), 1);
        showToast('Request Deleted', r.id + ' removed.', 't-red');
    } else {
        r.status = cfg.newStatus; r.step = cfg.newStep;
        showToast(cfg.title, r.id + ' → ' + cfg.newStatus, pendingAction === 'reject' ? 't-red' : 't-green');
    }
    closeModals(); updateStats(); applyFilters();
}

/* ─ BULK ─ */
function getSelectedIds() { return [...document.querySelectorAll('.row-cb:checked')].map(cb => cb.closest('tr').dataset.id); }
function bulkApprove() {
    const ids = getSelectedIds();
    ids.forEach(id => { const r = requests.find(x => x.id === id); if (r && ['Pending', 'Processing'].includes(r.status)) { r.status = 'Approved'; r.step = 2; } });
    clearSelection(); updateStats(); applyFilters();
    showToast('Bulk Approved', ids.length + ' request(s) approved.', 't-green');
}
function bulkReject() {
    const ids = getSelectedIds();
    ids.forEach(id => { const r = requests.find(x => x.id === id); if (r && !['Completed', 'Rejected'].includes(r.status)) { r.status = 'Rejected'; r.step = 2; } });
    clearSelection(); updateStats(); applyFilters();
    showToast('Bulk Rejected', ids.length + ' request(s) rejected.', 't-red');
}
function bulkDelete() {
    const ids = getSelectedIds();
    ids.forEach(id => { const i = requests.findIndex(x => x.id === id); if (i > -1) requests.splice(i, 1); });
    clearSelection(); updateStats(); applyFilters();
    showToast('Bulk Deleted', ids.length + ' request(s) removed.', 't-red');
}

/* ─ EXPORT ─ */
function exportCSV() {
    const headers = ['Request ID', 'Name', 'Qty', 'Document Type', 'Format', 'Date Requested', 'Release Date', 'Contact', 'Email', 'Amount', 'Status', 'Purpose'];
    const rows = filtered.map(r => [r.id, r.name, r.qty, r.docType, r.format, r.dateReq, r.releaseDate, r.contact, r.email, '₱' + r.amount.toFixed(2), r.status, r.purpose].join(','));
    const csv = [headers.join(','), ...rows].join('\n');
    const a = document.createElement('a');
    a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    a.download = 'taytay_requests_' + new Date().toISOString().slice(0, 10) + '.csv';
    a.click();
    showToast('CSV Exported', 'Request data downloaded.', '');
}

/* ─ MODALS ─ */
function closeModals() { ['viewModal', 'confirmModal'].forEach(id => document.getElementById(id).classList.remove('open')); }
document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => { if (e.target === o) closeModals(); }));
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModals(); });

/* ─ HELPERS ─ */
function fmtDate(s) { if (!s) return '—'; const d = new Date(s); return (d.getMonth() + 1).toString().padStart(2, '0') + '/' + d.getDate().toString().padStart(2, '0') + '/' + String(d.getFullYear()).slice(2); }
function statusCls(s) { return s === 'Pending' ? 'sb-pending' : s === 'Processing' ? 'sb-processing' : s === 'Approved' ? 'sb-approved' : s === 'Ready' ? 'sb-ready' : s === 'Rejected' ? 'sb-rejected' : 'sb-completed'; }

/* ─── LOGOUT ─── */
function confirmLogout() { document.getElementById('logoutModal').classList.add('open'); }
function closeModal() { document.getElementById('logoutModal').classList.remove('open'); }
function openActLog(e) { e.preventDefault(); document.getElementById('actModal').classList.add('open'); }

/* ─ TOAST ─ */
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

document.addEventListener("change", function (e) {
    if (e.target.classList.contains("row-cb")) {
        onRowCheck();
    }
});

document.addEventListener("click", function (e) {
    const btn = e.target.closest(".act-btn");
    if (!btn) return;

    const id = btn.dataset.id;
    const action = btn.dataset.action;

    if (!id || !action) return;

    if (action === "view") {
        openView(id);
    } else {
        startAction(id, action);
    }
});

document.addEventListener("click", function (e) {

    // Close button
    const closeBtn = e.target.closest("[data-close]");
    if (closeBtn) {
        closeModals();
        return;
    }

    const actionBtn = e.target.closest("#viewFooter .mf-btn[data-action]");
    if (!actionBtn) return;

    const id = actionBtn.dataset.id;
    const action = actionBtn.dataset.action;

    closeModals();
    startAction(id, action);

});

document.querySelector('#logOut-btn').addEventListener('click', confirmLogout)
document.querySelector('#closeMdl1').addEventListener('click', closeModal)
document.querySelector('#closeMdl2').addEventListener('click', closeModal)
document.querySelector('#closeMdl3').addEventListener('click', closeModals)
document.querySelector('#closeMdl4').addEventListener('click', closeModals)
document.querySelector('#closeMdl5').addEventListener('click', closeModals)
document.querySelector('#csv-Btn').addEventListener('click', exportCSV)
document.querySelector('#approveAllBulk-Btn').addEventListener('click', bulkApprove)
document.querySelector('#rejectAllBulk-Btn').addEventListener('click', bulkReject)
document.querySelector('#deleteBulk-Btn').addEventListener('click', bulkDelete)
document.querySelector('#clearSel-Btn').addEventListener('click', clearSelection)
document.querySelector('#searchInput').addEventListener('input', applyFilters)
document.querySelector('#clearBtn').addEventListener('click', clearSearch)
document.querySelector('#filterDocType').addEventListener('change', applyFilters)
document.querySelector('#filterFormat').addEventListener('change', applyFilters)
document.querySelector('#sortBy').addEventListener('change', applyFilters)
document.querySelector('#tableCol1').addEventListener('click', applyFilters)
document.querySelector('#tableCol2').addEventListener('click', applyFilters)
document.querySelector('#tableCol3').addEventListener('click', applyFilters)
document.querySelector('#tableCol4').addEventListener('click', applyFilters)
document.querySelector('#tableCol5').addEventListener('click', applyFilters)
document.querySelector('#confirmActionBtn').addEventListener('click', executeAction)