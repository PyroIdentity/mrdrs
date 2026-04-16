/* ── State ── */
let attempts = 0;
const MAX_ATTEMPTS = 5;

/* ── Toggle PW ── */
function togglePw() {
    const el = document.getElementById('password');
    const btn = document.getElementById('eyeBtn');
    el.type = el.type === 'password' ? 'text' : 'password';
    btn.textContent = el.type === 'password' ? '👁' : '👁';
}

function handleEnter(e) { if (e.key === 'Enter') attemptLogin(); }

/* ── Clear errors ── */
function clearErrors() {
    document.getElementById('userErr').classList.remove('show');
    document.getElementById('passErr').classList.remove('show');
    document.getElementById('alertBanner').classList.remove('show');
    document.getElementById('username').classList.remove('error');
    document.getElementById('password').classList.remove('error');
}

/* ── Update attempts bar ── */
function updateAttempts() {
    if (attempts === 0) return;
    const wrap = document.getElementById('attemptsWrap');
    wrap.classList.add('show');
    document.getElementById('attemptsText').textContent = attempts + ' / ' + MAX_ATTEMPTS;
    document.getElementById('attemptsFill').style.width = ((attempts / MAX_ATTEMPTS) * 100) + '%';
}

/* ── Login logic ── */
async function attemptLogin() {
    const uEl = document.getElementById('username');
    const pEl = document.getElementById('password');

    const u = uEl.value.trim();
    const p = pEl.value.trim();

    let valid = true;
    clearErrors();

    if (!u) { 
        uEl.classList.add('error'); 
        document.getElementById('userErr').classList.add('show'); 
        valid = false; 
    }

    if (!p) { 
        pEl.classList.add('error'); 
        document.getElementById('passErr').classList.add('show'); 
        valid = false; 
    }

    if (!valid) return;

    if (attempts >= MAX_ATTEMPTS) {
        showAlert('Too many failed attempts. This session has been locked.', false);
        document.getElementById('loginBtn').disabled = true;
        return;
    }

    // loading UI
    const btn = document.getElementById('loginBtn');
    const spin = document.getElementById('spinner');
    const txt = document.getElementById('btnText');

    btn.disabled = true;
    spin.style.display = 'block';
    txt.textContent = 'Authenticating…';

    try {
        const res = await fetch('/admin/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: JSON.stringify({
                login: u,
                password: p
            })
        });

        const data = await res.json();

        btn.disabled = false;
        spin.style.display = 'none';
        txt.innerHTML = '&nbsp;Sign In to Admin';

        if (data.success) {
            showAlert('Login successful! Redirecting…', true);

            setTimeout(() => {
                window.location.href = '/Admin/Home';
            }, 1200);

        } else {
            attempts++;
            updateAttempts();

            const remaining = MAX_ATTEMPTS - attempts;

            if (remaining <= 0) {
                showAlert('Account locked. Contact IT.', false);
                btn.disabled = true;
            } else {
                showAlert(data.message + ` (${remaining} attempts left)`, false);
            }

            uEl.classList.add('error');
            pEl.classList.add('error');
            pEl.value = '';
        }

    } catch (err) {
        btn.disabled = false;
        spin.style.display = 'none';
        txt.innerHTML = '&nbsp;Sign In to Admin';

        showAlert('Server error. Please try again.', false);
    }
}

function showAlert(msg, success) {
    const banner = document.getElementById('alertBanner');
    banner.className = 'alert-banner show' + (success ? ' success' : '');
    document.getElementById('alertMsg').textContent = msg;
}

/* ── Forgot password ── */
function showForgot(e) {
    e.preventDefault();
    showAlert('To reset your admin password, contact your system administrator or the Municipal IT Office at itsupport@taytayrizal.gov.ph.', true);
}

document.addEventListener('DOMContentLoaded', function () {

    const pwInput = document.getElementById('password');
    if (!pwInput) return;

    pwInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            attemptLogin();
        }
    });

});

document.addEventListener('DOMContentLoaded', function () {

    const forgotLink = document.getElementById('forgotLink');
    if (!forgotLink) return;

    forgotLink.addEventListener('click', function (e) {
        e.preventDefault();

        showAlert(
            'To reset your admin password, contact your system administrator or the Municipal IT Office at itsupport@taytayrizal.gov.ph.',
            true
        );
    });

});

document.querySelector('#username').addEventListener('input', clearErrors)
document.querySelector('#password').addEventListener('input', clearErrors)
document.querySelector('#eyeBtn').addEventListener('click', togglePw)
document.querySelector('#loginBtn').addEventListener('click', attemptLogin)