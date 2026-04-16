/* ── Sidebar state ── */
let sidebarOpen = false;

function toggleSidebar() {
    sidebarOpen ? closeSidebar() : openSidebar();
}

function openSidebar() {
    sidebarOpen = true;
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebarOverlay').classList.add('open');
    document.getElementById('sidebarToggle').classList.add('open');
    document.body.style.overflow = 'hidden'; // prevent background scroll on mobile
}

function closeSidebar() {
    sidebarOpen = false;
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('open');
    document.getElementById('sidebarToggle').classList.remove('open');
    document.body.style.overflow = '';
}

/* Close sidebar on Escape key */
document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && sidebarOpen) closeSidebar();
});

/* Active nav item highlighting based on current page */
const currentPage = window.location.pathname.split('/').pop() || 'index.html';
document.querySelectorAll('.sb-nav-item, .hn-link').forEach(el => {
    const href = el.getAttribute('href') || '';
    if (href && href !== '#' && currentPage.includes(href.replace('.html', ''))) {
        el.classList.add('active');
    }
});

/* Logout confirm */
function confirmLogout() {
    closeSidebar();
    if (confirm('Are you sure you want to log out?')) {
        document.getElementById('logoutForm').submit();
    }
}

function confirmLogout2() {
    closeSidebar();
    if (confirm('Are you sure you want to log out?')) {
        document.getElementById('logoutForm2').submit();
    }
}

document.querySelector('#sidebarToggle').addEventListener('click', toggleSidebar)
document.querySelector('#logOut-btn').addEventListener('click', confirmLogout)
document.querySelector('#sidebarOverlay').addEventListener('click', closeSidebar)
document.querySelector('#logOut-sdBtn').addEventListener('click', confirmLogout2)