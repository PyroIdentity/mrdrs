let sidebarOpen = false;

function toggleSidebar() { sidebarOpen ? closeSidebar() : openSidebar(); }

function openSidebar() {
    sidebarOpen = true;
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebarOverlay').classList.add('open');
    document.getElementById('sidebarToggle').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeSidebar() {
    sidebarOpen = false;
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('open');
    document.getElementById('sidebarToggle').classList.remove('open');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', e => { if (e.key === 'Escape' && sidebarOpen) closeSidebar(); });

document.querySelector('#sidebarToggle').addEventListener('click', toggleSidebar)
document.querySelector('#sidebarOverlay').addEventListener('click', closeSidebar)