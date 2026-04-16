/* ─────────────── DATA ─────────────── */
let requests = [];

/* ─────────────── STATE ─────────────── */
let currentFilter = 'all';
let currentSort = 'newest';
let currentView = 'list';
let openCard = null;
let cancelTarget = null;
const PER_PAGE = 6;
let currentPage = 1;

/* ─────────────── INIT ─────────────── */
window.addEventListener('DOMContentLoaded', () => {
    loadRequests();
});

function updateHeroStats() {
    document.getElementById('hs-total').textContent = requests.length;
    document.getElementById('hs-pending').textContent = requests.filter(r => r.status === 'pending').length;
    document.getElementById('hs-approved').textContent = requests.filter(r => ['approved', 'ready'].includes(r.status)).length;
    document.getElementById('hs-rejected').textContent = requests.filter(r => r.status === 'rejected').length;
    document.getElementById('hs-done').textContent = requests.filter(r => r.status === 'completed').length;
}

function updateCounts(filtered) {
    const statuses = ['all', 'pending', 'processing', 'approved', 'ready', 'rejected', 'completed'];
    statuses.forEach(s => {
        const el = document.getElementById('fc-' + s);
        if (!el) return;
        el.textContent = s === 'all'
            ? requests.length
            : requests.filter(r => r.status === s).length;
    });
    document.getElementById('resultCount').textContent = filtered.length;
}

/* ─────────────── FILTER / SORT ─────────────── */
function setFilter(btn) {
    document.querySelectorAll('.ftab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    currentFilter = btn.dataset.filter;
    currentPage = 1;
    applyFilters();
}

function applyFilters() {
    const q = document.getElementById('searchInput').value.toLowerCase().trim();
    document.getElementById('clearBtn').style.display = q ? 'block' : 'none';
    const sort = document.querySelector('.sort-select').value;

    let list = [...requests];

    // filter by status
    if (currentFilter !== 'all') list = list.filter(r => r.status === currentFilter);

    // filter by search
    if (q) list = list.filter(r =>
        r.id.toLowerCase().includes(q) ||
        r.doc.toLowerCase().includes(q) ||
        r.purpose.toLowerCase().includes(q) ||
        r.status.toLowerCase().includes(q)
    );

    // sort
    if (sort === 'newest') list.sort((a, b) => new Date(b.filed) - new Date(a.filed));
    if (sort === 'oldest') list.sort((a, b) => new Date(a.filed) - new Date(b.filed));
    if (sort === 'alpha') list.sort((a, b) => a.doc.localeCompare(b.doc));
    if (sort === 'status') list.sort((a, b) => a.status.localeCompare(b.status));

    updateCounts(list);
    renderList(list);
}

function clearSearch() {
    document.getElementById('searchInput').value = '';
    applyFilters();
}

/* ─────────────── RENDER ─────────────── */
function renderList(list) {
    const container = document.getElementById('requestList');
    const empty = document.getElementById('emptyState');
    const pagEl = document.getElementById('pagination');

    // pagination
    const totalPages = Math.ceil(list.length / PER_PAGE);
    if (currentPage > totalPages) currentPage = Math.max(1, totalPages);
    const paged = list.slice((currentPage - 1) * PER_PAGE, currentPage * PER_PAGE);

    if (list.length === 0) {
        container.innerHTML = '';
        empty.style.display = 'flex';
        empty.style.flexDirection = 'column';
        empty.style.alignItems = 'center';
        pagEl.innerHTML = '';
        return;
    }
    empty.style.display = 'none';

    container.className = currentView === 'grid' ? 'grid-view' : '';
    container.innerHTML = paged.map((r, i) => buildCard(r, i)).join('');

    // re-attach events
    container.querySelectorAll('.req-card').forEach(card => {
        const toggle = card.querySelector('.toggle-detail');
        if (toggle) toggle.addEventListener('click', () => expandCard(card));
    });

    renderPagination(totalPages, list);
}

function buildCard(r, i) {
    const statusLabel = {
        pending: 'Pending', processing: 'Processing', approved: 'Approved',
        ready: 'Ready to Claim', rejected: 'Rejected', completed: 'Completed'
    }[r.status];

    const noteClass = {
        pending: '', processing: 'blue', approved: 'green',
        ready: 'blue', rejected: 'red', completed: 'green'
    }[r.status];

    const stepsHtml = r.steps.map((s, idx) => {
        const cls = idx < r.currentStep ? 'done' : idx === r.currentStep ? 'active' : '';
        const dot = idx < r.currentStep ? '✓' : idx + 1;
        return `<div class="step-item ${cls}"><div class="step-dot">${dot}</div><div class="step-label">${s}</div></div>`;
    }).join('');

    const canCancel = ['pending', 'processing'].includes(r.status);
    const canReorder = r.status === 'rejected';
    const canDownload = r.status === 'completed' || r.status === 'approved';

    return `
  <div class="req-card" data-status="${r.status}" data-id="${r.id}" style="animation-delay:${i * 0.05}s">
    <div class="req-card-inner">
      <div class="req-info">
        <div class="req-ref">${r.id}</div>
        <div class="req-doc-name">${r.doc}</div>
        <div class="req-meta">
          <span class="req-meta-item">• Filed: ${formatDate(r.filed)}</span>
          <span class="req-meta-item">• ${r.copies} ${r.copies > 1 ? 'copies' : 'copy'} · ${r.format}</span>
          <span class="req-meta-item">• ${r.amount}</span>
          <span class="req-meta-item">• ${r.purpose}</span>
        </div>
      </div>
      <span class="status-badge badge-${r.status}">${statusLabel}</span>
      <div class="req-actions">
        <button class="btn-action toggle-detail">Details ▾</button>
        ${canCancel ? `<button class="btn-action danger" data-action="cancel" data-id="${r.id}">Cancel</button>` : ''}
        ${canReorder ? `<button class="btn-action primary" data-action="resubmit">Resubmit</button>` : ''}
        ${canDownload ? `<button class="btn-action" data-action="receipt">Receipt</button>` : ''}
      </div>
    </div>
    <div class="req-detail">
      <div class="req-detail-inner">
        <div class="detail-item"><strong>Scheduled Pick-up</strong><span>🗓 ${r.sched}</span></div>
        <div class="detail-item"><strong>Format</strong><span>${r.format}</span></div>
        <div class="detail-item"><strong>Total Amount</strong><span>${r.amount}</span></div>
        <div class="detail-note ${noteClass}"><span>${r.staffNote}</span></div>
        <div class="req-stepper">${stepsHtml}</div>
      </div>
    </div>
  </div>`;
}

function expandCard(card) {
    const detail = card.querySelector('.req-detail');
    const btn = card.querySelector('.toggle-detail');
    const isOpen = detail.classList.contains('open');
    // close all
    document.querySelectorAll('.req-detail.open').forEach(d => { d.classList.remove('open'); d.closest('.req-card').querySelector('.toggle-detail').textContent = 'Details ▾'; });
    if (!isOpen) { detail.classList.add('open'); btn.textContent = 'Details ▴'; }
}

/* ─────────────── PAGINATION ─────────────── */
function renderPagination(total, list) {
    const el = document.getElementById('pagination');
    if (total <= 1) {
        el.innerHTML = '';
        return;
    }

    let html = `<button class="pg-btn" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>‹</button>`;

    for (let i = 1; i <= total; i++) {
        html += `<button class="pg-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
    }

    html += `<button class="pg-btn" data-page="${currentPage + 1}" ${currentPage === total ? 'disabled' : ''}>›</button>`;

    el.innerHTML = html;
}

function goPage(p) { currentPage = p; applyFilters(); window.scrollTo({ top: 0, behavior: 'smooth' }); }

/* ─────────────── VIEW TOGGLE ─────────────── */
function setView(v) {
    currentView = v;
    document.getElementById('vlist').classList.toggle('active', v === 'list');
    document.getElementById('vgrid').classList.toggle('active', v === 'grid');
    applyFilters();
}

/* ─────────────── CANCEL MODAL ─────────────── */
function openCancel(id) {
    cancelTarget = id;
    document.getElementById('cancelRef').textContent = id;
    document.getElementById('cancelModal').classList.add('open');
}
function closeModal() { document.getElementById('cancelModal').classList.remove('open'); cancelTarget = null; }
async function confirmCancel() {
    if (!cancelTarget) return;

    try {
        const res = await fetch('/my-requests/cancel', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                tracking_code: cancelTarget
            })
        });

        const data = await res.json();

        if (data.success) {
            closeModal();
            await loadRequests(); // reload from DB
            showToast('Request Cancelled', 'Your request has been successfully cancelled.');
        } else {
            console.log(cancelTarget);
            showToast('Error', data.message || 'Unable to cancel request.');
        }

    } catch (err) {
        console.error(err);
        showToast('Error', 'Something went wrong.');
    }
}

/* ─────────────── TOAST ─────────────── */
function showToast(title, msg) {
    document.getElementById('toastTitle').textContent = title;
    document.getElementById('toastMsg').textContent = msg;
    const t = document.getElementById('toast');
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 4500);
}

/* ─────────────── UTILS ─────────────── */
function formatDate(str) {
    return new Date(str).toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' });
}

function confirmLogout() {
    if (confirm('Are you sure you want to log out?')) window.location.href = 'login.html';
}

function formatDocName(str) {
    return str.replace(/_/g, ' ')
        .replace(/\b\w/g, l => l.toUpperCase());
}

async function loadRequests() {
    try {
        const res = await fetch('/my-requests');
        const data = await res.json();

        requests = data
            .map(r => ({
                id: r.tracking_code,
                doc: formatDocName(r.document_type),
                status: r.document_status,
                copies: r.document_quantity,
                format: r.document_format,
                filed: r.created_at,
                sched: `${r.preferred_date} · ${r.time_slots}`,
                purpose: r.document_purpose,
                amount: `₱${parseFloat(r.document_price).toFixed(2)}`,
                staffNote: r.staff_note ?? 'Awaiting document intake. Staff will review within 1–2 business days.',
                currentStep: r.document_currentstep,
                steps: ['Submitted', 'Under Review', 'Approved', 'Ready to Claim', 'Completed']
            }))
            .filter(r => r.status !== 'cancelled'); // ✅ KEY LINE

        updateHeroStats();
        applyFilters();

    } catch (err) {
        console.error('Failed to load requests:', err);
    }
}

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".ftab").forEach(btn => {
        btn.addEventListener("click", function () {

            // Remove active from all
            document.querySelectorAll(".ftab")
                .forEach(b => b.classList.remove("active"));

            // Activate clicked
            btn.classList.add("active");

            // Update filter state
            currentFilter = btn.dataset.filter;
            currentPage = 1;

            applyFilters(); // your existing function
        });
    });
});

document.querySelectorAll('.vbtn').forEach(btn => {
    btn.addEventListener('click', function () {

        const view = this.dataset.view;

        currentView = view;

        document.querySelectorAll('.vbtn')
            .forEach(b => b.classList.remove('active'));

        this.classList.add('active');

        applyFilters();
    });
});

document.addEventListener('click', function (e) {

    const btn = e.target.closest('.btn-action');
    if (!btn) return;

    const action = btn.dataset.action;
    if (!action) return; // ignore "Details" button (no data-action)

    switch (action) {

        case 'cancel':
            openCancel(btn.dataset.id);
            break;

        case 'resubmit':
            window.location.href = '/Request-Document';
            break;

        case 'receipt':
            showToast('Downloaded!', 'Receipt saved to your device.');
            break;
    }
});

document.getElementById('pagination')
    .addEventListener('click', function (e) {
        const btn = e.target.closest('.pg-btn');
        if (!btn || btn.disabled) return;

        const page = parseInt(btn.dataset.page);
        if (!page || page === currentPage) return;

        currentPage = page;
        applyFilters();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

document.querySelector('#searchInput').addEventListener('input', applyFilters)
document.querySelector('#clearBtn').addEventListener('click', clearSearch)
document.querySelector('#sortBtn').addEventListener('change', applyFilters)
document.querySelector('#CloseMdlBtn1').addEventListener('click', closeModal)
document.querySelector('#CloseMdlBtn2').addEventListener('click', closeModal)
document.querySelector('#confirmMdlBtn').addEventListener('click', confirmCancel)