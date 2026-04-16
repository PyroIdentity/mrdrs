/* ════ DATA ════ */
const AVATAR_COLORS = ['#d4860a', '#1a3a7c', '#16a34a', '#7c3aed', '#0891b2', '#b91c1c', '#0369a1', '#854d0e'];
const STEPS = ['Submitted', 'Under Review', 'Approved', 'Ready to Claim', 'Completed'];

let requests = [];

async function loadRequests() {
    const res = await fetch('/manager/requests');
    const data = await res.json();
    requests = data;
    applyFilters();
}

window.addEventListener('DOMContentLoaded', () => {
    loadRequests();
});

let filtered = [];
let currentPage = 1, perPage = 10;
let activeFilter = 'all';
let viewTarget = null, actionTarget = null, pendingAction = null;

const actionCfg = {
    approve: { title: 'Approve Request', sub: 'Mark as Approved', msg: 'Approve this document request? The resident will be notified.', btnCls: 'mf-approve', btnLbl: 'Approve', newStatus: 'Approved', newStep: 2 },
    ready: { title: 'Mark as Ready', sub: 'Notify resident', msg: 'Mark this request as Ready to Claim? The resident will be notified.', btnCls: 'mf-ready', btnLbl: 'Mark Ready', newStatus: 'Ready', newStep: 3 },
    reject: { title: 'Reject Request', sub: 'Request denied', msg: 'Reject this document request? Please provide a reason below.', btnCls: 'mf-reject', btnLbl: 'Reject', newStatus: 'Rejected', newStep: 2 },
};

/* ─ INIT ─ */
window.addEventListener('DOMContentLoaded', () => {
    setGreeting();
    applyFilters();
});

function setGreeting() {
    const ph = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Manila' }));
    const hr = ph.getHours();
    const g = hr < 12 ? 'Good Morning' : hr < 17 ? 'Good Afternoon' : 'Good Evening';
    document.getElementById('greetText').textContent = `${g}, ${managerName}!`;
}


/* ─ FILTER TABS ─ */
function setFilter(btn) {
    document.querySelectorAll('.ftab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    activeFilter = btn.dataset.f;
    currentPage = 1;
    applyFilters();
}

function updateCounts(fil) {
    const m = { all: 'fc-all', Pending: 'fc-pending', Approved: 'fc-approved', Ready: 'fc-ready', Rejected: 'fc-rejected' };
    Object.entries(m).forEach(([k, id]) => {
        const el = document.getElementById(id);
        if (el) el.textContent = k === 'all' ? requests.length : requests.filter(r => r.status === k).length;
    });
    document.getElementById('resultCount').textContent = fil.length;
    document.getElementById('totalCount').textContent = requests.length;
}

/* ─ APPLY FILTERS ─ */
function applyFilters() {
    const q = document.getElementById('searchInput').value.toLowerCase().trim();
    const doc = document.getElementById('filterDoc').value;
    const sort = document.getElementById('sortBy').value;
    document.getElementById('clearBtn').style.display = q ? 'block' : 'none';

    filtered = requests.filter(r => {
        if (activeFilter !== 'all' && r.status !== activeFilter) return false;
        if (
            q &&
            !r.name.toLowerCase().includes(q) &&
            !r.id.toLowerCase().includes(q) &&
            !r.doc.toLowerCase().includes(q) &&
            !r.email.toLowerCase().includes(q)
        ) return false;
        if (doc && r.doc !== doc) return false;
        return true;
    });

    filtered.sort((a, b) => {
        switch (sort) {
            case 'date-new': return new Date(b.dateReq) - new Date(a.dateReq);
            case 'date-old': return new Date(a.dateReq) - new Date(b.dateReq);
            case 'name-az': return a.name.localeCompare(b.name);
            case 'release': return new Date(a.releaseDate) - new Date(b.releaseDate);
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
    const today = new Date().toISOString().slice(0, 10);
    const total = filtered.length;

    if (total === 0) {
        tbody.innerHTML = ''; empty.style.display = 'flex'; empty.style.flexDirection = 'column'; empty.style.alignItems = 'center';
        pagEl.innerHTML = ''; document.getElementById('pageInfo').textContent = '0 results';
        return;
    }
    empty.style.display = 'none';
    const tp = Math.ceil(total / perPage);
    if (currentPage > tp) currentPage = tp;
    const start = (currentPage - 1) * perPage;
    const paged = filtered.slice(start, start + perPage);

    tbody.innerHTML = paged.map((r, i) => {
        const init = r.name.split(',').map(p => p.trim()[0]).join('').substring(0, 2).toUpperCase();
        const clr = AVATAR_COLORS[r.name.charCodeAt(0) % AVATAR_COLORS.length];
        const sbCls = statusCls(r.status);
        const fmtCls = r.fmt === 'Online / Soft Copy' ? 'fmt-pdf / Soft Copy' : 'fmt-hard';
        const overdue = r.releaseDate < today && !['Completed', 'Rejected'].includes(r.status);
        const canApprove = ['Pending', 'Processing'].includes(r.status);
        const canReady = r.status === 'Approved';
        const canReject = ['Pending', 'Processing', 'Approved'].includes(r.status);

        return `
    <tr style="animation:fadeUp .3s ${i * .03}s ease both">
      <td><span class="req-id-tag">${r.id}</span></td>
      <td>
        <div class="name-cell">
          <div class="name-init" style="background:${clr}">${init}</div>
          <div><div class="name-main">${r.name}</div><div class="name-purp">${r.purpose}</div></div>
        </div>
      </td>
      <td style="text-align:center;font-weight:600">${r.qty}</td>
      <td><span class="fmt-badge ${fmtCls}">${r.fmt === 'Online / Soft Copy' ? 'Online / Soft Copy' : 'Print'}</span></td>
      <td class="dt-cell">${fmtDate(r.dateReq)}</td>
      <td class="dt-cell ${overdue ? 'dt-overdue' : ''}">${fmtDate(r.releaseDate)}${overdue ? ' ⚠️' : ''}</td>
      <td style="font-size:.73rem;color:rgba(255,255,255,.5)">${r.contact}</td>
      <td style="font-size:.71rem;color:rgba(255,255,255,.42)">${r.email}</td>
      <td style="font-family:'Playfair Display',serif;font-size:.8rem;color:var(--gold2)">₱${r.amt.toFixed(2)}</td>
      <td><span class="status-badge ${sbCls}">${r.status}</span></td>
      <td>
        <div class="act-btns">
          <button class="act-btn view-btn"    title="View"    data-id="${r.id}" data-action="view">👁️</button>
          ${canApprove ? `<button class="act-btn approve-btn" title="Approve"  data-id="${r.id}" data-action="approve">✅</button>` : ''}
          ${canReady ? `<button class="act-btn ready-btn"   title="Ready"    data-id="${r.id}" data-action="ready">🔔</button>` : ''}
          ${canReject ? `<button class="act-btn reject-btn"  title="Reject"   data-id="${r.id}" data-action="reject">❌</button>` : ''}
        </div>
      </td>
    </tr>`;
    }).join('');

    document.getElementById('pageInfo').textContent = `${start + 1}–${Math.min(start + perPage, total)} of ${total}`;

    let pgHtml = `<button class="pg-btn" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>‹</button>`;

    const maxPg = Math.min(tp, 7);
    let s = Math.max(1, currentPage - 3),
        e = Math.min(tp, s + maxPg - 1);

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

    if (e < tp) {
        pgHtml += `
    <span class="pg-dots">…</span>
    <button class="pg-btn" data-page="${tp}">
      ${tp}
    </button>
  `;
    }

    pgHtml += `
  <button class="pg-btn" data-page="${currentPage + 1}" ${currentPage === tp ? 'disabled' : ''}>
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

function goPage(p) { currentPage = p; renderTable(); document.getElementById('pendingSection').scrollIntoView({ behavior: 'smooth', block: 'start' }); }
function setPerPage(v) { perPage = parseInt(v); currentPage = 1; renderTable(); }

/* ─ VIEW ─ */
function openView(id) {
    const r = requests.find(x => x.id === id); if (!r) return;
    viewTarget = id;
    const init = r.name.split(',').map(p => p.trim()[0]).join('').substring(0, 2).toUpperCase();
    const clr = AVATAR_COLORS[r.name.charCodeAt(0) % AVATAR_COLORS.length];
    document.getElementById('viewInit').style.background = clr;
    document.getElementById('viewInit').textContent = init;
    document.getElementById('viewName').textContent = r.name;
    document.getElementById('viewSubLine').textContent = r.id + ' · ' + r.doc;
    document.getElementById('viewSub').textContent = 'Submitted ' + fmtDate(r.dateReq);
    document.getElementById('viewBadges').innerHTML =
        `<span class="status-badge ${statusCls(r.status)}">${r.status}</span>`;
    document.getElementById('viewGrid').innerHTML = [
        ['Document', r.doc], ['Format', r.fmt], ['Quantity', r.qty + (r.qty > 1 ? ' copies' : ' copy')],
        ['Amount', '₱' + r.amt.toFixed(2)], ['Filed Date', fmtDate(r.dateReq)], ['Preferred Date', fmtDate(r.releaseDate)],
        ['Contact', r.contact], ['Email', r.email], ['Purpose', r.purpose],
    ].map(([k, v]) => `<div class="vg-item"><strong>${k}</strong><span>${v}</span></div>`).join('');

    document.getElementById('viewStepper').innerHTML = STEPS.map((s, i) => {
        const cls = i < r.step ? 'done' : i === r.step ? 'active' : '';
        return `<div class="rs-step ${cls}"><div class="rs-dot">${i < r.step ? '✓' : i + 1}</div><div class="rs-label">${s}</div></div>`;
    }).join('');

    document.getElementById('viewNote').value = r.staff_note ?? '';
    const canApprove = ['Pending', 'Processing'].includes(r.status);
    const canReady = r.status === 'Approved';
    const canReject = ['Pending', 'Processing', 'Approved'].includes(r.status);
    document.getElementById('viewFooter').innerHTML =
        `<button class="mf-btn mf-cancel" data-action="close">Close</button>` +
        (canApprove ? `<button class="mf-btn mf-approve" data-id="${r.id}" data-action="approve">Approve</button>` : '') +
        (canReady ? `<button class="mf-btn mf-ready"   data-id="${r.id}" data-action="ready">Ready</button>` : '') +
        (canReject ? `<button class="mf-btn mf-reject"  data-id="${r.id}" data-action="reject">Reject</button>` : '');
    document.getElementById('viewModal').classList.add('open');
}

/* ─ ACTION ─ */
function startAction(id, action) {
    const r = requests.find(x => x.id === id); if (!r) return;
    actionTarget = id; pendingAction = action;
    const cfg = actionCfg[action];
    document.getElementById('confTitle').textContent = cfg.title;
    document.getElementById('confSub').textContent = cfg.sub;
    document.getElementById('confMsg').textContent = cfg.msg;
    document.getElementById('confTarget').textContent = r.id + ' · ' + r.name + ' · ' + r.doc;
    document.getElementById('confNote').value = '';
    const btn = document.getElementById('confActionBtn');
    btn.className = 'mf-btn ' + cfg.btnCls; btn.textContent = cfg.btnLbl;
    document.getElementById('confirmModal').classList.add('open');
}

async function executeAction() {
    const r = requests.find(x => x.id === actionTarget);
    if (!r) return;


    const cfg = actionCfg[pendingAction];

    const res = await fetch('/manager/requests/update-status', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            tracking_code: r.id,
            status: cfg.newStatus.toLowerCase(),
            note: document.getElementById('confNote').value
        })
    });

    const data = await res.json();

    if (data.success) {
        closeModals();
        await loadRequests();
        showToast(cfg.title, r.id + ' → ' + cfg.newStatus, pendingAction === 'reject' ? 't-red' : 't-green');
    }
}

/* ─ EXPORT ─ */
function exportCSV() {
    const h = ['Request ID', 'Name', 'Qty', 'Document', 'Format', 'Date Requested', 'Release Date', 'Contact', 'Email', 'Amount', 'Status', 'Purpose'];
    const rows = filtered.map(r => [r.id, r.name, r.qty, r.doc, r.fmt, r.dateReq, r.releaseDate, r.contact, r.email, '₱' + r.amt.toFixed(2), r.status, r.purpose].join(','));
    const csv = [h.join(','), ...rows].join('\n');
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

/* ─── LOGOUT ─── */
function confirmLogout() { document.getElementById('logoutModal').classList.add('open'); }
function closeModal() { document.getElementById('logoutModal').classList.remove('open'); }
function openActLog(e) { e.preventDefault(); document.getElementById('actModal').classList.add('open'); }

/* ─ HELPERS ─ */
function fmtDate(s) { if (!s) return '—'; const d = new Date(s); return (d.getMonth() + 1).toString().padStart(2, '0') + '/' + d.getDate().toString().padStart(2, '0') + '/' + String(d.getFullYear()).slice(2); }
function statusCls(s) {
    return s === 'Pending' ? 'sb-pending' :
        s === 'Processing' ? 'sb-processing' :
            s === 'Approved' ? 'sb-approved' :
                s === 'Ready' ? 'sb-ready' :
                    s === 'Rejected' ? 'sb-rejected' :
                        s === 'Expired' ? 'sb-rejected' :
                            'sb-completed';
}

/* ─ TOAST ─ */
function showToast(title, msg, cls) {
    const t = document.getElementById('toast');
    t.className = 'toast' + (cls ? ' ' + cls : '');
    document.getElementById('toastTitle').textContent = title;
    document.getElementById('toastMsg').textContent = ' ' + msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 4500);
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.ftab').forEach(function (btn) {
        btn.addEventListener('click', function () {
            setFilter(btn);
        });
    });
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

document.addEventListener("click", function (e) {
    const btn = e.target.closest(".act-btn");
    if (!btn) return;

    const id = btn.dataset.id;
    const action = btn.dataset.action;

    if (!id || !action) return;

    const numericId = id;

    if (action === "view") {
        openView(numericId);
        return;
    }

    // approve, ready, reject
    startAction(numericId, action);
});

document.addEventListener("click", function (e) {
    const btn = e.target.closest("button");
    if (!btn) return;

    const action = btn.dataset.action;
    if (!action) return;

    const id = btn.dataset.id ? btn.dataset.id : null;

    // Close modal
    if (action === "close") {
        closeModals();
        return;
    }

    // View footer actions
    if (["approve", "ready", "reject"].includes(action)) {
        closeModals();
        startAction(id, action);
        return;
    }
});

document.querySelector('#logOut-btn').addEventListener('click', confirmLogout)
document.querySelector('#closeMdl1').addEventListener('click', closeModal)
document.querySelector('#closeMdl2').addEventListener('click', closeModal)
document.querySelector('#closeMdl3').addEventListener('click', closeModals)
document.querySelector('#closeMdl4').addEventListener('click', closeModals)
document.querySelector('#closeMdl5').addEventListener('click', closeModals)
document.querySelector('#searchInput').addEventListener('input', applyFilters)
document.querySelector('#clearBtn').addEventListener('click', clearSearch)
document.querySelector('#filterDoc').addEventListener('change', applyFilters)
document.querySelector('#sortBy').addEventListener('change', applyFilters)
document.querySelector('#csv-Btn').addEventListener('click', exportCSV)
document.querySelector('#confActionBtn').addEventListener('click', executeAction)