function countChars(el) {
    document.getElementById('charCount').textContent = el.value.length;
}

function sendMessage() {
    const name = document.getElementById('f-name').value.trim();
    const email = document.getElementById('f-email').value.trim();
    const type = document.getElementById('f-type').value;
    const subject = document.getElementById('f-subject').value.trim();
    const message = document.getElementById('f-message').value.trim();

    if (!name) { alert('Please enter your name.'); return; }
    if (!email) { alert('Please enter your email address.'); return; }
    if (!type) { alert('Please select a concern type.'); return; }
    if (!subject) { alert('Please enter a subject.'); return; }
    if (!message) { alert('Please enter your message.'); return; }

    const btn = document.getElementById('sendBtn');
    const spinner = document.getElementById('sendSpinner');
    const btnText = document.getElementById('sendBtnText');
    btn.disabled = true;
    spinner.style.display = 'block';
    btnText.textContent = 'Sending…';

    setTimeout(() => {
        const ticket = 'TKT-' + Math.floor(100000 + Math.random() * 900000);
        document.getElementById('ticketNum').textContent = 'Ticket #: ' + ticket;
        document.getElementById('contactFormWrap').style.display = 'none';
        document.getElementById('successPanel').style.display = 'block';

        btn.disabled = false;
        spinner.style.display = 'none';
        btnText.innerHTML = '📨 &nbsp;Send Message';

        const toast = document.getElementById('toast');
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 5000);
    }, 1800);
}

function resetForm() {
    document.getElementById('contactFormWrap').style.display = 'block';
    document.getElementById('successPanel').style.display = 'none';
    document.getElementById('f-type').value = '';
    document.getElementById('f-ref').value = '';
    document.getElementById('f-subject').value = '';
    document.getElementById('f-message').value = '';
    document.getElementById('charCount').textContent = '0';
}

function confirmLogout() {
    if (confirm('Are you sure you want to log out?')) {
        window.location.href = 'login.html';
    }
}

/* Mark "open" dot based on current PH time */
(function () {
    const now = new Date();
    const ph = new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Manila' }));
    const day = ph.getDay(); // 0=Sun, 6=Sat
    const hr = ph.getHours();
    const isOpen = day >= 1 && day <= 5 && hr >= 8 && hr < 17;
    const openDot = document.querySelector('.hours-dot.open');
    const openLabel = openDot?.nextSibling;
    if (!isOpen && openDot) {
        openDot.style.background = '#ffb3b3';
        openDot.closest('.hours-item').querySelector
            && (openDot.nextSibling.textContent = ' Lines Closed Now');
    }
})();

document.addEventListener("DOMContentLoaded", function () {
    const textarea = document.getElementById("f-message");
    const counter = document.getElementById("charCount");
    const max = textarea.getAttribute("maxlength");

    textarea.addEventListener("input", function () {
        const length = textarea.value.length;
        counter.textContent = length;

        const percent = length / max;

        if (percent >= 0.9) {
            counter.classList.add("danger");
        } else if (percent >= 0.7) {
            counter.classList.add("warning");
            counter.classList.remove("danger");
        } else {
            counter.classList.remove("warning", "danger");
        }
    });
});

document.querySelector('#sendBtn').addEventListener('click', sendMessage)
document.querySelector('#resetBtnForm').addEventListener('click', resetForm)