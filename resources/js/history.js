/* ─── DATA ─── */
let history = [];

async function loadHistory() {
    try {
        const res = await fetch('/history');
        history = await res.json();

        updateStats();
        applyFilters();
    } catch (err) {
        console.error('Failed to load history:', err);
    }
}

window.addEventListener('DOMContentLoaded', loadHistory);

/* ─── STATE ─── */
let currentFilter = 'all';
let currentView = 'list';
let currentPage = 1;
const PER_PAGE = 7;

/* ─── INIT ─── */
window.addEventListener('DOMContentLoaded', () => {
    updateStats();
    applyFilters();
});

function updateStats() {
    const counts = { completed: 0, rejected: 0, cancelled: 0, expired: 0 };
    let totalPaid = 0;
    history.forEach(r => {
        counts[r.status]++;
        if (r.status === 'completed') totalPaid += r.amount;
    });

    ['completed', 'rejected', 'cancelled', 'expired'].forEach(s => {
        ['hs-', 'sc-'].forEach(pre => {
            const el = document.getElementById(pre + s);
            if (el) el.textContent = counts[s];
        });
    });
    document.getElementById('totalPaid').textContent = '₱' + totalPaid.toLocaleString('en-PH', { minimumFractionDigits: 2 });
}

/* ─── FILTER / SORT ─── */
function setFilter(btn) {
    document.querySelectorAll('.ftab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    currentFilter = btn.dataset.filter;
    currentPage = 1;
    applyFilters();
}

function clearSearch() {
    document.getElementById('searchInput').value = '';
    applyFilters();
}

function applyFilters() {
    const q = document.getElementById('searchInput').value.toLowerCase().trim();
    const from = document.getElementById('dateFrom').value;
    const to = document.getElementById('dateTo').value;
    const sort = document.getElementById('sortSel').value;

    document.getElementById('clearBtn').style.display = q ? 'block' : 'none';

    let list = [...history];

    if (currentFilter !== 'all') list = list.filter(r => r.status === currentFilter);

    if (q) list = list.filter(r =>
        r.id.toLowerCase().includes(q) ||
        r.doc.toLowerCase().includes(q) ||
        r.purpose.toLowerCase().includes(q) ||
        r.status.toLowerCase().includes(q)
    );

    if (from) list = list.filter(r => r.filed >= from);
    if (to) list = list.filter(r => r.filed <= to);

    if (sort === 'newest') list.sort((a, b) => new Date(b.filed) - new Date(a.filed));
    if (sort === 'oldest') list.sort((a, b) => new Date(a.filed) - new Date(b.filed));
    if (sort === 'alpha') list.sort((a, b) => a.doc.localeCompare(b.doc));
    if (sort === 'amount-hi') list.sort((a, b) => b.amount - a.amount);
    if (sort === 'amount-lo') list.sort((a, b) => a.amount - b.amount);

    updateCounts(list);
    renderList(list);
}

function updateCounts(filtered) {
    const statuses = ['all', 'completed', 'rejected', 'cancelled', 'expired'];
    statuses.forEach(s => {
        const el = document.getElementById('fc-' + s);
        if (!el) return;
        el.textContent = s === 'all' ? history.length : history.filter(r => r.status === s).length;
    });
    document.getElementById('resultCount').textContent = filtered.length;
}

/* ─── RENDER ─── */
function renderList(list) {
    const container = document.getElementById('historyList');
    const empty = document.getElementById('emptyState');
    const pagEl = document.getElementById('pagination');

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

    // Group by month-year for timeline
    if (currentView === 'list') {
        const groups = {};
        paged.forEach(r => {
            const d = new Date(r.filed);
            const key = d.toLocaleDateString('en-PH', { year: 'numeric', month: 'long' });
            if (!groups[key]) groups[key] = [];
            groups[key].push(r);
        });

        let html = '';
        Object.entries(groups).forEach(([month, items]) => {
            html += `<div class="timeline-group">
        <div class="tg-header">
          <div class="tg-line"></div>
          <div class="tg-label">${month} <span class="tg-count">${items.length}</span></div>
          <div class="tg-line"></div>
        </div>
        <div class="hist-list">${items.map((r, i) => buildCard(r, i)).join('')}</div>
      </div>`;
        });
        container.className = '';
        container.innerHTML = html;
    } else {
        container.className = 'grid-view';
        container.innerHTML = paged.map((r, i) => buildCard(r, i)).join('');
    }

    container.querySelectorAll('.hist-card').forEach(card => {
        card.querySelector('.toggle-detail')?.addEventListener('click', () => expandCard(card));
    });

    renderPagination(totalPages);
}

function buildCard(r, i) {
    const lbl = { completed: 'Completed', rejected: 'Rejected', cancelled: 'Cancelled', expired: 'Expired' }[r.status];
    const noteClass = { completed: 'green', rejected: 'red', cancelled: 'grey', expired: 'yellow' }[r.status];

    const amtDisplay = r.amount > 0 ? `₱${r.amount.toLocaleString('en-PH', { minimumFractionDigits: 2 })}` : 'No Charge';
    const canReorder = r.status === 'rejected' || r.status === 'expired';
    const hasReceipt = r.status === 'completed' && r.amount > 0;

    return `
  <div class="hist-card" data-status="${r.status}" data-id="${r.id}" style="animation-delay:${i * .04}s">
    <div class="hist-inner">
      <div class="hist-info">
        <div class="hist-ref">${r.id}</div>
        <div class="hist-doc">${r.doc}</div>
        <div class="hist-meta">
          <span class="hist-meta-item">• Filed: ${fmt(r.filed)}</span>
          <span class="hist-meta-item">• Resolved: ${fmt(r.resolved)}</span>
          <span class="hist-meta-item">• ${r.copies} ${r.copies > 1 ? 'copies' : 'copy'} · ${r.format}</span>
          <span class="hist-meta-item">• ${r.purpose}</span>
        </div>
      </div>
      <span class="hbadge hbadge-${r.status}">${lbl}</span>
      <span class="amt-tag">${amtDisplay}</span>
      <div class="hist-actions">
        <button class="btn-act toggle-detail">Details ▾</button>
        ${hasReceipt ? `<button class="btn-act" data-action="receipt" data-id="${r.id}">Receipt</button>` : ''}
        ${canReorder ? `<button class="btn-act primary" data-action="resubmit">↺ Resubmit</button>` : ''}
      </div>
    </div>
    <div class="hist-detail">
      <div class="hist-detail-inner">
        <div class="di"><strong>Date Filed</strong><span>${fmt(r.filed)}</span></div>
        <div class="di"><strong>Date Resolved</strong><span>${fmt(r.resolved)}</span></div>
        <div class="di"><strong>Amount Paid</strong><span>${amtDisplay}</span></div>
        <div class="di"><strong>Format</strong><span>${r.format}</span></div>
        <div class="di"><strong>Copies</strong><span>${r.copies}</span></div>
        <div class="di"><strong>Purpose</strong><span>${r.purpose}</span></div>
        <div class="di-note ${noteClass}"><span>${r.note}</span></div>
      </div>
    </div>
  </div>`;
}

function expandCard(card) {
    const detail = card.querySelector('.hist-detail');
    const btn = card.querySelector('.toggle-detail');
    const isOpen = detail.classList.contains('open');
    document.querySelectorAll('.hist-detail.open').forEach(d => {
        d.classList.remove('open');
        d.closest('.hist-card').querySelector('.toggle-detail').textContent = 'Details ▾';
    });
    if (!isOpen) { detail.classList.add('open'); btn.textContent = 'Details ▴'; }
}

/* ─── PAGINATION ─── */
function renderPagination(total) {
    const el = document.getElementById('pagination');
    if (total <= 1) { el.innerHTML = ''; return; }
    let html = `<button class="pg-btn" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>‹</button>`;
    for (let i = 1; i <= total; i++) html += `<button class="pg-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
    html += `<button class="pg-btn" data-page="${currentPage + 1}" ${currentPage === total ? 'disabled' : ''}>›</button>`;
    el.innerHTML = html;
}
function goPage(p) { currentPage = p; applyFilters(); window.scrollTo({ top: 0, behavior: 'smooth' }); }

/* ─── VIEW TOGGLE ─── */
function setView(v) {
    currentView = v;
    document.getElementById('vlist').classList.toggle('active', v === 'list');
    document.getElementById('vgrid').classList.toggle('active', v === 'grid');
    applyFilters();
}

/* ─── RECEIPT MODAL ─── */
function openReceipt(id) {
    const r = history.find(x => x.id === id);
    if (!r) return;
    const rows = [
        ['Reference No.', r.id],
        ['Document Type', r.doc],
        ['Number of Copies', `${r.copies} ${r.copies > 1 ? 'copies' : 'copy'}`],
        ['Format', r.format],
        ['Date Filed', fmt(r.filed)],
        ['Date Claimed', fmt(r.resolved)],
        ['Purpose', r.purpose],
        ['Document Fee', `₱${(r.amount - 30).toLocaleString('en-PH', { minimumFractionDigits: 2 })}`],
        ['Processing Fee', '₱30.00'],
    ];
    document.getElementById('receiptRows').innerHTML = rows.map(([l, v]) =>
        `<div class="rrow"><span class="rl">${l}</span><span class="rv">${v}</span></div>`
    ).join('');
    document.getElementById('receiptTotal').textContent = `₱${r.amount.toLocaleString('en-PH', { minimumFractionDigits: 2 })}`;
    document.getElementById('receiptModal').classList.add('open');
}
function closeModal() { document.getElementById('receiptModal').classList.remove('open'); }

/* ─── TOAST ─── */
function showToast(title, msg) {
    document.getElementById('toastTitle').textContent = title;
    document.getElementById('toastMsg').textContent = msg;
    const t = document.getElementById('toast');
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 4500);
}

/* ─── UTILS ─── */
function fmt(str) { return new Date(str).toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' }); }
function confirmLogout() { if (confirm('Are you sure you want to log out?')) window.location.href = 'login.html'; }

document.querySelector('.export-btns')
    .addEventListener('click', function (e) {

        const btn = e.target.closest('.btn-export');
        if (!btn) return;

        const type = btn.dataset.export;

        switch (type) {

            case 'csv':
                showToast('CSV Export', 'Your history has been downloaded as a CSV file.');
                // exportCSV(); ← real function later
                break;

            case 'pdf':
                showToast('PDF Report', 'Your history report has been saved as a PDF.');
                // exportPDF();
                break;

            case 'print':
                showToast('Print Ready', 'Opening print preview…');
                setTimeout(() => window.print(), 500);
                break;
        }
    });

document.querySelectorAll('.vbtn').forEach(btn => {
    btn.addEventListener('click', function () {

        const view = this.dataset.view;

        // Update state
        currentView = view;

        // Toggle active class
        document.querySelectorAll('.vbtn')
            .forEach(b => b.classList.remove('active'));

        this.classList.add('active');

        applyFilters();
    });
});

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

document.addEventListener('click', function (e) {

    const btn = e.target.closest('.btn-act');
    if (!btn) return;

    const action = btn.dataset.action;

    switch (action) {

        case 'receipt':
            openReceipt(btn.dataset.id);
            break;

        case 'resubmit':
            window.location.href = '/Request-Document';
            break;
    }
});

document.addEventListener('click', function (e) {

    const btn = e.target.closest('[data-action]');
    if (!btn) return;

    const action = btn.dataset.action;

    switch (action) {

        case 'download-receipt':
            showToast(
                'Receipt Downloaded',
                'Your official receipt has been saved.'
            );

            closeModal();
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
document.querySelector('#dateFrom').addEventListener('keydown', applyFilters)
document.querySelector('#dateTo').addEventListener('keydown', applyFilters)
document.querySelector('#dateFrom').addEventListener('change', applyFilters)
document.querySelector('#dateTo').addEventListener('change', applyFilters)
document.querySelector('#sortSel').addEventListener('change', applyFilters)
document.querySelector('#closeMdlBtn1').addEventListener('click', closeModal)
document.querySelector('#closeMdlBtn2').addEventListener('click', closeModal)