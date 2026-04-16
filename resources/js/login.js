/* ── Eye toggle ── */
const eyeBtn = document.getElementById('eyeBtn');
const pwInput = document.getElementById('password');
eyeBtn.addEventListener('click', () => {
  const isText = pwInput.type === 'text';
  pwInput.type = isText ? 'password' : 'text';
  eyeBtn.textContent = isText ? '👁' : '👁';
});

/* ── Login form ── */
document.getElementById('loginForm').addEventListener('submit', async function (e) {
  e.preventDefault();

  const ident = document.getElementById('identifier');
  const pass = document.getElementById('password');
  const identErr = document.getElementById('identErr');
  const passErr = document.getElementById('passErr');
  const alert_ = document.getElementById('loginAlert');

  let valid = true;

  ident.classList.remove('error');
  pass.classList.remove('error');
  identErr.classList.remove('show');
  passErr.classList.remove('show');
  alert_.classList.remove('show');

  if (!ident.value.trim()) {
    ident.classList.add('error');
    identErr.classList.add('show');
    valid = false;
  }

  if (!pass.value.trim()) {
    pass.classList.add('error');
    passErr.classList.add('show');
    valid = false;
  }

  if (!valid) return;

  const btn = document.getElementById('loginBtn');
  const spinner = document.getElementById('spinner');
  const btnText = document.getElementById('btnText');

  btn.disabled = true;
  spinner.style.display = 'block';
  btnText.textContent = 'Signing in…';

  try {
    const response = await fetch('/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({
        identifier: ident.value.trim(),
        password: pass.value.trim()
      })
    });

    const data = await response.json();

    btn.disabled = false;
    spinner.style.display = 'none';
    btnText.innerHTML = '&nbsp;Log In';

    if (response.ok) {
      window.location.href = "/Home";
    } else {
      alert_.classList.add('show');
    }

  } catch (error) {
    btn.disabled = false;
    spinner.style.display = 'none';
    btnText.innerHTML = '&nbsp;Log In';
    alert_.classList.add('show');
  }
});

/* ── Forgot Modal ── */
const modal = document.getElementById('forgotModal');

document.getElementById('forgotLink').addEventListener('click', e => {
  e.preventDefault();
  modal.classList.add('open');
});
document.getElementById('closeModal').addEventListener('click', closeModal);
modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });

function closeModal() {
  modal.classList.remove('open');
  setTimeout(() => {
    document.getElementById('forgotForm').style.display = '';
    document.getElementById('resetSuccess').style.display = 'none';
    document.getElementById('resetIdent').value = '';
    document.getElementById('resetErr').classList.remove('show');
  }, 300);
}

document.getElementById('sendResetBtn').addEventListener('click', () => {
  const val = document.getElementById('resetIdent').value.trim();
  const err = document.getElementById('resetErr');
  err.classList.remove('show');
  if (!val) { err.classList.add('show'); return; }

  const btn = document.getElementById('sendResetBtn');
  const spinner = document.getElementById('resetSpinner');
  const btnText = document.getElementById('resetBtnText');
  btn.disabled = true;
  spinner.style.display = 'block';
  btnText.textContent = 'Sending…';

  setTimeout(() => {
    btn.disabled = false;
    spinner.style.display = 'none';
    btnText.textContent = 'Send Reset Link';
    document.getElementById('forgotForm').style.display = 'none';
    document.getElementById('resetSuccess').style.display = 'block';
  }, 1800);
});

document.querySelector('#closeFPWindow').addEventListener('click', closeModal)