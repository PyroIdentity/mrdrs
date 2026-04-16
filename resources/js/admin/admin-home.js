/* ─── CALENDAR ─── */
const MONTHS = ['JANUARY', 'FEBRUARY', 'MARCH', 'APRIL', 'MAY', 'JUNE', 'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER'];
const DAYS = ['M', 'T', 'W', 'T', 'F', 'S', 'S'];
const eventDays = new Set([3, 7, 10, 15, 21, 28]); // demo event markers

let cal = new Date();
cal.setDate(1);

function renderCal() {
    const today = new Date();
    document.getElementById('calMonthLabel').textContent = MONTHS[cal.getMonth()] + ' ' + cal.getFullYear();
    const grid = document.getElementById('calGrid');
    grid.innerHTML = '';

    DAYS.forEach((d, i) => {
        const el = document.createElement('div');
        el.className = 'cal-dow' + (i >= 5 ? ' weekend' : '');
        el.textContent = d; grid.appendChild(el);
    });

    const firstDay = (new Date(cal.getFullYear(), cal.getMonth(), 1).getDay() + 6) % 7;
    const daysInMonth = new Date(cal.getFullYear(), cal.getMonth() + 1, 0).getDate();
    const prevDays = new Date(cal.getFullYear(), cal.getMonth(), 0).getDate();

    for (let i = firstDay - 1; i >= 0; i--) {
        const el = document.createElement('div');
        el.className = 'cal-day other-month'; el.textContent = prevDays - i; grid.appendChild(el);
    }
    for (let d = 1; d <= daysInMonth; d++) {
        const el = document.createElement('div');
        const dow = (firstDay + d - 1) % 7;
        let cls = 'cal-day';
        if (dow >= 5) cls += ' weekend';
        if (d === today.getDate() && cal.getMonth() === today.getMonth() && cal.getFullYear() === today.getFullYear()) cls += ' today';
        if (eventDays.has(d)) cls += ' has-event';
        el.className = cls; el.textContent = d;
        grid.appendChild(el);
    }
    const totalCells = firstDay + daysInMonth;
    const remaining = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7);
    for (let i = 1; i <= remaining; i++) {
        const el = document.createElement('div');
        el.className = 'cal-day other-month'; el.textContent = i; grid.appendChild(el);
    }
}

function shiftMonth(dir) {
    cal.setMonth(cal.getMonth() + dir);
    renderCal();
}

renderCal();

/* ─── REQUESTS OVERVIEW BARS ─── */
const reqData = [
    { label: 'Barangay Clearance', count: 18, total: 52, color: '#c9a84c' },
    { label: 'Certificate of Residency', count: 11, total: 52, color: '#3b82f6' },
    { label: 'Birth Certificate (PSA)', count: 9, total: 52, color: '#22c55e' },
    { label: 'Good Moral Character', count: 7, total: 52, color: '#a78bfa' },
    { label: 'Marriage Certificate', count: 4, total: 52, color: '#f59e0b' },
    { label: 'Others', count: 3, total: 52, color: '#94a3b8' },
];

const ov = document.getElementById('reqOverview');
reqData.forEach(r => {
    const pct = Math.round((r.count / r.total) * 100);
    ov.innerHTML += `
      <div class="req-ov-row">
        <div class="req-ov-label">
          <span class="rl"><span style="width:8px;height:8px;border-radius:50%;background:${r.color};display:inline-block;flex-shrink:0"></span>${r.label}</span>
          <span class="rv">${r.count} <span style="font-weight:400;color:rgba(255,255,255,.3);font-size:.68rem">(${pct}%)</span></span>
        </div>
        <div class="req-bar-bg"><div class="req-bar-fill" style="width:0%;background:${r.color}" data-w="${pct}%"></div></div>
      </div>`;
});

// animate bars on load
setTimeout(() => {
    document.querySelectorAll('.req-bar-fill').forEach(el => {
        el.style.width = el.dataset.w;
    });
}, 300);

/* ─── LOGOUT ─── */
function confirmLogout() { document.getElementById('logoutModal').classList.add('open'); }
function closeModal() { document.getElementById('logoutModal').classList.remove('open'); }
function openActLog(e) { e.preventDefault(); document.getElementById('actModal').classList.add('open'); }

/* ─── TOAST ─── */
function showToast(title, msg) {
    document.getElementById('toastTitle').textContent = title;
    document.getElementById('toastMsg').textContent = ' ' + msg;
    const t = document.getElementById('toast');
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 5000);
}

/* ─── GREETING based on PH time ─── */
(function () {
    const ph = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Manila' }));
    const hr = ph.getHours();
    const greeting = hr < 12 ? 'Good Morning' : hr < 17 ? 'Good Afternoon' : 'Good Evening';
    const el = document.querySelector('.wc-greeting');
    if (el) el.innerHTML = `${greeting},<br><span>${adminName}!</span>`;
})();

document.addEventListener('click', function (e) {

    const btn = e.target.closest('.cal-nav-btn');
    if (!btn) return;

    const dir = parseInt(btn.dataset.dir, 10);
    if (isNaN(dir)) return;

    cal.setMonth(cal.getMonth() + dir);
    renderCal();
});

async function logoutAdmin() {
    try {
        const res = await fetch('/admin/logout', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                'Accept': 'application/json'
            }
        });

        const data = await res.json();

        if (data.success) {
            showToast('Logged Out', 'Redirecting...');

            setTimeout(() => {
                window.location.href = '/Admin/Login';
            }, 800);
        }

    } catch (err) {
        showToast('Error', 'Logout failed.');
    }
}

document.querySelector('#logOut-btn').addEventListener('click', confirmLogout)
document.querySelector('#closeMdl1').addEventListener('click', closeModal)
document.querySelector('#closeMdl2').addEventListener('click', closeModal)
document.querySelector('#confirmLogoutBtn').addEventListener('click', logoutAdmin);