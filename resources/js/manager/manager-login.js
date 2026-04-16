/* ── State ── */
let attempts = 0;
const MAX_ATTEMPTS = 5;

/* ── Password toggle ── */
function togglePw() {
    const el = document.getElementById('password');
    const btn = document.getElementById('eyeBtn');
    el.type = el.type === 'password' ? 'text' : 'password';
    btn.textContent = el.type === 'password' ? '👁' : '👁';
}

function handleEnter(e) { if (e.key === 'Enter') attemptLogin(); }

/* ── Clear errors ── */
function clearErrors() {
    ['username', 'password'].forEach(id => document.getElementById(id).classList.remove('error'));
    ['userErr', 'passErr'].forEach(id => document.getElementById(id).classList.remove('show'));
    document.getElementById('alertBanner').classList.remove('show');
}

/* ── Attempts bar ── */
function updateAttempts() {
    const wrap = document.getElementById('attemptsWrap');
    wrap.classList.add('show');
    document.getElementById('attemptsText').textContent = attempts + ' / ' + MAX_ATTEMPTS;
    document.getElementById('attemptsFill').style.width = ((attempts / MAX_ATTEMPTS) * 100) + '%';
}

/* ── Login ── */
function attemptLogin() {
    const uEl = document.getElementById('username');
    const pEl = document.getElementById('password');
    const u = uEl.value.trim();
    const p = pEl.value.trim();
    let valid = true;

    clearErrors();

    if (!u) { uEl.classList.add('error'); document.getElementById('userErr').classList.add('show'); valid = false; }
    if (!p) { pEl.classList.add('error'); document.getElementById('passErr').classList.add('show'); valid = false; }
    if (!valid) return;

    if (attempts >= MAX_ATTEMPTS) {
        showAlert('Account locked after 5 failed attempts. Contact your system administrator to regain access.', false);
        document.getElementById('loginBtn').disabled = true;
        return;
    }

    const btn = document.getElementById('loginBtn');
    const spin = document.getElementById('spinner');
    const txt = document.getElementById('btnText');
    btn.disabled = true;
    spin.style.display = 'block';
    txt.textContent = 'Authenticating…';

    setTimeout(() => {
        btn.disabled = false;
        spin.style.display = 'none';
        txt.innerHTML = '&nbsp;Log In';

        fetch('/manager/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                username: u,
                password: p
            })
        })
            .then(response => response.json())
            .then(data => {

                btn.disabled = false;
                spin.style.display = 'none';
                txt.innerHTML = '&nbsp;Log In';

                if (data.success) {

                    showAlert('Login successful! Redirecting...', true);

                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1200);

                } else {

                    attempts++;
                    updateAttempts();

                    const remaining = MAX_ATTEMPTS - attempts;

                    if (remaining <= 0) {
                        showAlert('Account locked after 5 failed attempts.', false);
                        btn.disabled = true;
                    } else {
                        showAlert(`Invalid username or password. ${remaining} attempt${remaining !== 1 ? 's' : ''} remaining.`, false);
                    }

                    uEl.classList.add('error');
                    pEl.classList.add('error');
                    pEl.value = '';
                }

            })
            .catch(() => {
                btn.disabled = false;
                spin.style.display = 'none';
                txt.innerHTML = '&nbsp;Log In';
                showAlert('Server error. Please try again.', false);
            });
    }, 1600);
}

function showAlert(msg, success) {
    const banner = document.getElementById('alertBanner');
    banner.className = 'alert-banner show' + (success ? ' success' : '');
    document.getElementById('alertMsg').textContent = msg;
}

/* ── Forgot ── */
function showForgot(e) {
    e.preventDefault();
    showAlert('To reset your password, contact the Municipal IT Office or your system administrator at itsupport@taytayrizal.gov.ph.', true);
}

const usernameInput = document.getElementById("username");
const passwordInput = document.getElementById("password");

[usernameInput, passwordInput].forEach(input => {
    if (!input) return;

    input.addEventListener("input", clearErrors);

    input.addEventListener("keydown", function (e) {
        if (e.key === "Enter") {
            attemptLogin();
        }
    });
});

document.querySelector('#eyeBtn').addEventListener('click', togglePw)
document.querySelector('#loginBtn').addEventListener('click', attemptLogin)