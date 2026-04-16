/* ── Accordion ── */
function toggleFAQ(btn) {
    const item = btn.closest('.faq-item');
    const isOpen = item.classList.contains('open');
    // close all
    document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
    if (!isOpen) item.classList.add('open');
}

/* ── Search ── */
function filterFAQs() {
    const q = document.getElementById('searchInput').value.toLowerCase().trim();
    const items = document.querySelectorAll('.faq-item');
    const sections = document.querySelectorAll('.faq-section');
    let anyVisible = false;

    items.forEach(item => {
        const text = item.querySelector('.faq-q-text').textContent.toLowerCase()
            + item.querySelector('.faq-a-inner').textContent.toLowerCase();
        const match = !q || text.includes(q);
        item.style.display = match ? '' : 'none';
        if (match) anyVisible = true;
    });

    sections.forEach(sec => {
        const visible = [...sec.querySelectorAll('.faq-item')].some(i => i.style.display !== 'none');
        sec.style.display = visible ? '' : 'none';
    });

    document.getElementById('noResults').style.display = anyVisible ? 'none' : 'block';

    // reset cat filter to "all"
    document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
    document.querySelector('[data-cat="all"]').classList.add('active');
}

/* ── Category filter ── */
function filterCat(pill) {
    document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
    pill.classList.add('active');
    document.getElementById('searchInput').value = '';

    const cat = pill.dataset.cat;
    const items = document.querySelectorAll('.faq-item');
    const sections = document.querySelectorAll('.faq-section');
    let anyVisible = false;

    items.forEach(item => {
        const match = cat === 'all' || item.dataset.cat === cat;
        item.style.display = match ? '' : 'none';
        if (match) anyVisible = true;
    });

    sections.forEach(sec => {
        const visible = [...sec.querySelectorAll('.faq-item')].some(i => i.style.display !== 'none');
        sec.style.display = visible ? '' : 'none';
    });

    document.getElementById('noResults').style.display = anyVisible ? 'none' : 'block';
}

/* ── Logout ── */
function confirmLogout() {
    if (confirm('Are you sure you want to log out?')) {
        window.location.href = 'login.html';
    }
}

document.querySelector('#faqSearchBtn').addEventListener('click', filterFAQs)
document.querySelector('#searchInput').addEventListener('input', filterFAQs)

document.addEventListener("DOMContentLoaded", function () {

    const pills = document.querySelectorAll(".cat-pill");
    const items = document.querySelectorAll(".faq-item");
    const sections = document.querySelectorAll(".faq-section");
    const searchInput = document.getElementById("searchInput");
    const noResults = document.getElementById("noResults");

    pills.forEach(pill => {
        pill.addEventListener("click", function () {

            // 1️⃣ Set active pill
            pills.forEach(p => p.classList.remove("active"));
            pill.classList.add("active");

            // 2️⃣ Clear search input
            if (searchInput) searchInput.value = "";

            const cat = pill.dataset.cat;
            let anyVisible = false;

            // 3️⃣ Show/hide items based on category
            items.forEach(item => {
                if (cat === "all" || item.dataset.cat === cat) {
                    item.classList.remove("hidden"); // Always remove if match
                    anyVisible = true;
                } else {
                    item.classList.add("hidden"); // Always add if no match
                }
            });

            // 4️⃣ Hide sections if all items inside hidden
            sections.forEach(sec => {
                const visibleItems = [...sec.querySelectorAll(".faq-item")]
                    .filter(i => !i.classList.contains("hidden"));
                sec.classList.toggle("hidden", visibleItems.length === 0);
            });

        });
    });

});

document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".faq-q").forEach(btn => {
        btn.addEventListener("click", function() {
            const item = btn.closest(".faq-item");
            const isOpen = item.classList.contains("open");

            // Close all FAQ items
            document.querySelectorAll(".faq-item.open").forEach(i => i.classList.remove("open"));

            // Toggle clicked one
            if (!isOpen) {
                item.classList.add("open");
            }
        });
    });
});