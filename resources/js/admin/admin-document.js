/* ════ DATA ════ */
let docs = [
    {
        id: 'bc-cert', name: 'Birth Certificate', rid: 'BC001', cat: 'Civil Registry', icon: '👶', fee: 155, days: 3, status: 'Active',
        desc: 'PSA or Local Civil Registrar birth certificate.',
        reqs: ['Application Form', 'Authorization Letter (if requesting for someone else)', 'Valid ID', 'Payment: ₱155.00']
    },
    {
        id: 'death-cert', name: 'Death Certificate', rid: 'DC004', cat: 'Civil Registry', icon: '🕯️', fee: 155, days: 3, status: 'Active',
        desc: 'PSA or Local Civil Registrar death certificate.',
        reqs: [
            'Authorization letter or Special Power of Attorney from the document owner (original copy)',
            'Government-issued / Valid Identification Card',
            'Photocopy of Government Issued ID of document owner and representative with signature of document owner'
        ]
    },
    {
        id: 'marriage-cert', name: 'Marriage Certificate', rid: 'MAC005', cat: 'Civil Registry', icon: '💍', fee: 155, days: 3, status: 'Active',
        desc: 'PSA or Local Civil Registrar marriage certificate.',
        reqs: [
            'Birth Certificates',
            'Certificate of No Impediment / Certificate of Single Status',
            'Marriage License or Application Form',
            'Residency Requirements',
            'Valid government-issued ID'
        ]
    },
    {
        id: 'brgy-clearance', name: 'Barangay Clearance', rid: 'BC002', cat: 'Barangay', icon: '📜', fee: 50, days: 1, status: 'Active',
        desc: 'Certificate of good standing issued by the barangay.',
        reqs: ['Valid Government-issued ID', 'Cedula / Community Tax Certificate', 'Proof of Residency (if needed)']
    },
    {
        id: 'cert-residency', name: 'Certificate of Residency', rid: 'CR003', cat: 'Barangay', icon: '🏠', fee: 50, days: 1, status: 'Active',
        desc: 'Certifies that the applicant is a resident of the barangay.',
        reqs: ['Valid Government-issued ID', 'Proof of Residency (utility bill or lease contract)']
    },
    {
        id: 'cert-indigency', name: 'Certificate of Indigency', rid: 'CI006', cat: 'Barangay', icon: '🤝', fee: 0, days: 1, status: 'Active',
        desc: 'Certifies that the applicant belongs to an indigent family.',
        reqs: ['Valid Government-issued ID', 'Barangay Clearance', 'Proof of Financial Status (optional)']
    },
];

let filtered = [...docs];
let currentView = 'card';
let editTarget = null;
let deleteTarget = null;
let currentPage = 1, perPage = 10;

/* ─ INIT ─ */
window.addEventListener('DOMContentLoaded', () => { updateStats(); applyFilters(); });

/* ─ STATS ─ */
function updateStats() {
    const active = docs.filter(d => d.status === 'Active').length;
    const free = docs.filter(d => d.fee === 0).length;
    const avgReqs = docs.length ? Math.round(docs.reduce((s, d) => s + d.reqs.length, 0) / docs.length) : 0;
    const cats = new Set(docs.map(d => d.cat)).size;
    document.getElementById('st-total').textContent = docs.length;
    document.getElementById('st-active').textContent = active;
    document.getElementById('st-free').textContent = free;
    document.getElementById('st-reqs').textContent = avgReqs;
    document.getElementById('st-cats').textContent = cats;
}

/* ─ FILTERS ─ */
function applyFilters() {
    const q = document.getElementById('searchInput').value.toLowerCase().trim();
    const cat = document.getElementById('filterCat').value;
    const sts = document.getElementById('filterStatus').value;
    const fee = document.getElementById('filterFee').value;
    const sort = document.getElementById('sortBy').value;
    document.getElementById('clearBtn').style.display = q ? 'block' : 'none';

    filtered = docs.filter(d => {
        if (q && !d.name.toLowerCase().includes(q) && !d.rid.toLowerCase().includes(q) && !d.cat.toLowerCase().includes(q) && !String(d.fee).includes(q)) return false;
        if (cat && d.cat !== cat) return false;
        if (sts && d.status !== sts) return false;
        if (fee === 'free' && d.fee !== 0) return false;
        if (fee === 'paid' && d.fee === 0) return false;
        return true;
    });

    filtered.sort((a, b) => {
        switch (sort) {
            case 'name-az': return a.name.localeCompare(b.name);
            case 'name-za': return b.name.localeCompare(a.name);
            case 'fee-lo': return a.fee - b.fee;
            case 'fee-hi': return b.fee - a.fee;
            case 'reqs-lo': return a.reqs.length - b.reqs.length;
            case 'reqs-hi': return b.reqs.length - a.reqs.length;
            default: return 0;
        }
    });

    document.getElementById('resultCount').textContent = filtered.length;
    document.getElementById('totalCount').textContent = docs.length;
    currentPage = 1;
    if (currentView === 'card') renderCards();
    else renderTable();
}

function clearSearch() { document.getElementById('searchInput').value = ''; applyFilters(); }

/* ─ VIEW TOGGLE ─ */
function setView(v) {
    currentView = v;
    document.getElementById('vcard').classList.toggle('active', v === 'card');
    document.getElementById('vtable').classList.toggle('active', v === 'table');
    document.getElementById('docGrid').style.display = v === 'card' ? 'grid' : 'none';
    document.getElementById('tableView').style.display = v === 'table' ? 'block' : 'none';
    if (v === 'card') renderCards();
    else renderTable();
}

/* ─ ICON COLORS ─ */
const CAT_COLORS = {
    'Barangay': 'rgba(6,182,212,.25)', 'Civil Registry': 'rgba(59,130,246,.25)',
    'Business': 'rgba(212,134,10,.25)', 'Government': 'rgba(22,163,74,.25)',
    'Legal': 'rgba(124,58,237,.25)', 'Property': 'rgba(234,88,12,.25)'
};

/* ─ RENDER CARDS ─ */
function renderCards() {
    const grid = document.getElementById('docGrid');
    if (filtered.length === 0) {
        grid.innerHTML = `<div class="empty-state"><h3>No document types found</h3><p>Try adjusting your search or filters.</p></div>`;
        return;
    }
    grid.innerHTML = filtered.map((d, i) => {
        const iconBg = CAT_COLORS[d.cat] || 'rgba(255,255,255,.1)';
        const sbCls = d.status === 'Active' ? 'ds-active' : 'ds-inactive';
        const feeLabel = d.fee === 0 ? '<span style="background:rgba(22,163,74,.15);color:#86efac;border:1px solid rgba(22,163,74,.3);border-radius:6px;padding:.15rem .55rem;font-size:.67rem;font-weight:700">FREE</span>' : `<span style="font-family:'Playfair Display',serif;font-size:.9rem;color:var(--gold2)">₱${d.fee}</span>`;
        const reqRows = d.reqs.map((r, ri) => `
      <div class="req-item">
        <div class="req-num">${ri + 1}</div>
        <div class="req-text">${r}</div>
      </div>`).join('');

        return `
    <div class="doc-card" style="animation-delay:${i * .04}s">
      <div class="dc-head">
        <div class="dc-info">
          <div class="dc-name">${d.name}</div>
          <div class="dc-meta">
            <span class="dc-id">${d.rid}</span>
            <span class="dc-cat">${d.cat}</span>
            <span class="dc-status ${sbCls}">${d.status}</span>
          </div>
        </div>
        ${feeLabel}
        <div class="dc-actions" style="margin-left:.5rem">
          <button class="dc-act-btn edit-btn" title="Edit" data-id="${d.id}" data-action="edit">✏️</button>
          <button class="dc-act-btn tog-btn"  title="Toggle Status" data-id="${d.id}" data-action="toggle">⏸</button>
          <button class="dc-act-btn del-btn"  title="Delete" data-id="${d.id}" data-action="delete">🗑️</button>
        </div>
      </div>
      <div class="dc-body">
        ${d.desc ? `<div style="font-size:.72rem;color:rgba(255,255,255,.38);margin-bottom:.6rem;line-height:1.4">${d.desc}</div>` : ''}
        <div style="font-size:.62rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.28);margin-bottom:.4rem">Requirements (${d.reqs.length})</div>
        <div class="req-list">${reqRows}</div>
      </div>
      <div class="dc-footer">
        <div class="dc-footer-info">⏱ ${d.days} business day${d.days !== 1 ? 's' : ''} · ${d.reqs.length} requirement${d.reqs.length !== 1 ? 's' : ''}</div>
        <button class="dc-add-req" data-id="${d.id}" data-action="add-req">＋ Add Requirement</button>
      </div>
    </div>`;
    }).join('');
}

/* ─ RENDER TABLE ─ */
function renderTable() {
    const tbody = document.getElementById('tableBody');
    if (filtered.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:3rem;color:rgba(255,255,255,.3)">No document types found.</td></tr>`;
        return;
    }
    const tp = Math.ceil(filtered.length / perPage);
    if (currentPage > tp) currentPage = tp;
    const start = (currentPage - 1) * perPage;
    const paged = filtered.slice(start, start + perPage);

    tbody.innerHTML = paged.map(d => {
        const iconBg = CAT_COLORS[d.cat] || 'rgba(255,255,255,.1)';
        const feeHtml = d.fee === 0 ? '<span class="free-tag">FREE</span>' : `<span class="fee-tag">₱${d.fee}</span>`;
        const sbCls = d.status === 'Active' ? 'ds-active' : 'ds-inactive';
        const reqsHtml = d.reqs.map((r, i) => `
      <div class="tbl-req-item">
        <div class="tbl-req-num">${i + 1}</div>
        <span>${r}</span>
      </div>`).join('');

        return `<tr>
      <td>
        <div class="tbl-doc-cell">
          <div>
            <div class="tbl-name">${d.name}</div>
            <div class="tbl-cat">${d.cat}</div>
          </div>
        </div>
      </td>
      <td><span class="doc-id-tag">${d.rid}</span></td>
      <td style="font-size:.75rem;color:rgba(255,255,255,.5)">${d.cat}</td>
      <td>${feeHtml}</td>
      <td style="font-size:.75rem;color:rgba(255,255,255,.5);white-space:nowrap">${d.days} day${d.days !== 1 ? 's' : ''}</td>
      <td><div class="tbl-reqs">${reqsHtml}</div></td>
      <td><span class="dc-status ${sbCls}">${d.status}</span></td>
      <td>
        <div class="tbl-act-btns">
          <button class="tbl-act-btn edit-btn" title="Edit"   data-id="${d.id}" data-action="edit">✏️</button>
          <button class="tbl-act-btn"          title="Toggle" data-id="${d.id}" data-action="toggle">⏸</button>
          <button class="tbl-act-btn del-btn"  title="Delete" data-id="${d.id}" data-action="delete">🗑️</button>
        </div>
      </td>
    </tr>`;
    }).join('');

    document.getElementById('tblPageInfo').textContent = `${start + 1}–${Math.min(start + perPage, filtered.length)} of ${filtered.length}`;

    let pgHtml = `
<button class="pg-btn" 
        data-page="${currentPage - 1}" 
        ${currentPage === 1 ? 'disabled' : ''}>‹</button>
`;

    for (let i = 1; i <= tp; i++) {
        pgHtml += `
    <button class="pg-btn ${i === currentPage ? 'active' : ''}" 
            data-page="${i}">
        ${i}
    </button>`;
    }

    pgHtml += `
<button class="pg-btn" 
        data-page="${currentPage + 1}" 
        ${currentPage === tp ? 'disabled' : ''}>›</button>
`;

    document.getElementById('tblPagination').innerHTML = pgHtml;
}

function goPage(p) { currentPage = p; renderTable(); }
function setPerPage(v) { perPage = parseInt(v); currentPage = 1; renderTable(); }

/* ─ ADD / EDIT ─ */
function openAddDoc() {
    editTarget = null;
    document.getElementById('editTitle').textContent = 'Add Document Type';
    document.getElementById('editSub').textContent = 'Fill in details and requirements';
    ['ef-name', 'ef-rid', 'ef-fee', 'ef-days', 'ef-desc'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('ef-cat').value = '';
    document.getElementById('ef-status').value = 'Active';
    document.getElementById('reqsBuilder').innerHTML = '';
    // add 3 default empty fields
    for (let i = 0; i < 3; i++) addReqField();
    document.getElementById('editModal').classList.add('open');
}

function openEdit(id) {
    const d = docs.find(x => x.id === id); if (!d) return;
    editTarget = id;
    document.getElementById('editTitle').textContent = 'Edit Document Type';
    document.getElementById('editSub').textContent = d.name + ' · ' + d.rid;
    document.getElementById('ef-name').value = d.name;
    document.getElementById('ef-rid').value = d.rid;
    document.getElementById('ef-cat').value = d.cat;
    document.getElementById('ef-fee').value = d.fee;
    document.getElementById('ef-days').value = d.days;
    document.getElementById('ef-desc').value = d.desc;
    document.getElementById('ef-status').value = d.status;
    const builder = document.getElementById('reqsBuilder');
    builder.innerHTML = '';
    d.reqs.forEach(r => addReqField(r));
    document.getElementById('editModal').classList.add('open');
}

function addReqField(val = '') {
    const builder = document.getElementById('reqsBuilder');
    const row = document.createElement('div');
    row.className = 'req-input-row';
    row.innerHTML = `
    <span class="req-drag-handle" title="Drag to reorder">⠿</span>
    <input type="text" placeholder="e.g. Valid Government-issued ID" value="${val}" />
    <button class="req-rm-btn" onclick="this.parentElement.remove()" title="Remove">✕</button>`;
    builder.appendChild(row);
    row.querySelector('input').focus();
}

function saveDoc() {
    const name = document.getElementById('ef-name').value.trim();
    const rid = document.getElementById('ef-rid').value.trim();
    const cat = document.getElementById('ef-cat').value;
    const fee = parseFloat(document.getElementById('ef-fee').value) || 0;
    const days = parseInt(document.getElementById('ef-days').value) || 1;
    const desc = document.getElementById('ef-desc').value.trim();
    const sts = document.getElementById('ef-status').value;

    if (!name || !rid || !cat) { showToast('Missing Fields', 'Fill in name, ID, and category.', ''); return; }

    const reqs = [...document.querySelectorAll('#reqsBuilder .req-input-row input')]
        .map(i => i.value.trim()).filter(Boolean);

    if (editTarget) {
        const d = docs.find(x => x.id === editTarget);
        Object.assign(d, { name, rid, cat, fee, days, desc, status: sts, reqs });
        showToast('Document Updated', name + ' updated.', 't-green');
    } else {
        const newId = name.toLowerCase().replace(/\s+/g, '-') + '-' + Date.now().toString().slice(-4);
        docs.push({ id: newId, name, rid, cat, fee, days, status: sts, desc, reqs });
        showToast('Document Added', name + ' (' + rid + ') added.', 't-green');
    }
    closeModals(); updateStats(); applyFilters();
}

/* ─ TOGGLE STATUS ─ */
function toggleStatus(id) {
    const d = docs.find(x => x.id === id); if (!d) return;
    d.status = d.status === 'Active' ? 'Inactive' : 'Active';
    updateStats(); applyFilters();
    showToast('Status Updated', d.name + ' is now ' + d.status + '.', '');
}

/* ─ DELETE ─ */
function openDelete(id) {
    const d = docs.find(x => x.id === id); if (!d) return;
    deleteTarget = id;
    document.getElementById('deleteTargetName').textContent = d.rid + ' · ' + d.name;
    document.getElementById('deleteModal').classList.add('open');
}
function confirmDelete() {
    const d = docs.find(x => x.id === deleteTarget); if (!d) return;
    docs = docs.filter(x => x.id !== deleteTarget);
    closeModals(); updateStats(); applyFilters();
    showToast('Deleted', d.name + ' removed.', 't-red');
    deleteTarget = null;
}

/* ─ EXPORT ─ */
function exportCSV() {
    const h = ['Document Name', 'Request ID', 'Category', 'Fee (₱)', 'Processing Days', 'Status', 'Requirements'];
    const rows = filtered.map(d => [d.name, d.rid, d.cat, d.fee === 0 ? 'Free' : '₱' + d.fee, d.days, d.status, '"' + d.reqs.join(' | ') + '"'].join(','));
    const csv = [h.join(','), ...rows].join('\n');
    const a = document.createElement('a');
    a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    a.download = 'taytay_document_types_' + new Date().toISOString().slice(0, 10) + '.csv';
    a.click();
    showToast('CSV Exported', 'Document types downloaded.', '');
}

/* ─ MODALS ─ */
function closeModals() { ['editModal', 'deleteModal'].forEach(id => document.getElementById(id).classList.remove('open')); }
document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => { if (e.target === o) closeModals(); }));
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModals(); });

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
    const btn = e.target.closest('.vbtn');
    if (!btn) return;

    const view = btn.dataset.view;
    if (!view) return;

    setView(view);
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
    const btn = e.target.closest(".dc-act-btn, .tbl-act-btn");
    if (!btn) return;

    const id = btn.dataset.id;
    const action = btn.dataset.action;

    if (!id || !action) return;

    // Convert to number if your data IDs are numbers
    const numericId = id;

    switch (action) {
        case "edit":
            openEdit(numericId);
            break;

        case "toggle":
            toggleStatus(numericId);
            break;

        case "delete":
            openDelete(numericId);
            break;
    }
});

document.addEventListener("click", function (e) {
    const btn = e.target.closest(".pg-btn");
    if (!btn || btn.disabled) return;

    const page = Number(btn.dataset.page);
    if (!page) return;

    currentPage = page;
    renderTable();
});

document.addEventListener("click", function (e) {

    // ---- TABLE ACTION BUTTONS ----
    const actBtn = e.target.closest(".tbl-act-btn");
    if (actBtn) {
        const id = actBtn.dataset.id;
        const action = actBtn.dataset.action;

        if (action === "edit") openEdit(id);
        if (action === "toggle") toggleStatus(id);
        if (action === "delete") deleteDoc(id);

        return;
    }

    // ---- ADD REQUIREMENT BUTTON ----
    const addReqBtn = e.target.closest(".dc-add-req");
    if (addReqBtn) {
        const id = addReqBtn.dataset.id;

        openEdit(id);

        // Wait for modal animation/render
        setTimeout(() => {
            addReqField();
        }, 400);

        return;
    }

    // ---- PAGINATION ----
    const pgBtn = e.target.closest(".pg-btn");
    if (pgBtn && !pgBtn.disabled) {
        const page = Number(pgBtn.dataset.page);
        if (!page) return;

        currentPage = page;
        renderTable();
        return;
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
document.querySelector('#addDoc-Btn').addEventListener('click', openAddDoc)
document.querySelector('#searchInput').addEventListener('input', applyFilters)
document.querySelector('#clearBtn').addEventListener('click', clearSearch)
document.querySelector('#filterCat').addEventListener('change', applyFilters)
document.querySelector('#filterStatus').addEventListener('change', applyFilters)
document.querySelector('#filterFee').addEventListener('change', applyFilters)
document.querySelector('#sortBy').addEventListener('change', applyFilters)
document.querySelector('#addReq-Btn').addEventListener('click', addReqField)
document.querySelector('#saveDoc-Btn').addEventListener('click', saveDoc)
document.querySelector('#confirmDelete-Btn').addEventListener('click', confirmDelete)