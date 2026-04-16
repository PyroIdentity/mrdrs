/* ── Dirty tracking ── */
let isDirty = false;
function markDirty() {
    isDirty = true;
    document.getElementById('unsavedBanner').classList.add('visible');
}
function discardChanges() {
    isDirty = false;
    document.getElementById('unsavedBanner').classList.remove('visible');
    showToast('Changes Discarded', 'Your edits have been reverted.', '');
}

/* ── Save section ── */
function saveSection(name) {
    const spinId = 'sp-' + name;
    const spin = document.getElementById(spinId);
    if (spin) spin.style.display = 'block';
    setTimeout(() => {
        if (spin) spin.style.display = 'none';
        isDirty = false;
        document.getElementById('unsavedBanner').classList.remove('visible');
        showToast('Saved!', 'Your changes have been saved successfully.', 'toast-success');
    }, 1500);
}

/* ── Password save ── */
function savePassword() {
    const cur = document.getElementById('pwCurrent').value;
    const nw = document.getElementById('pwNew').value;
    const conf = document.getElementById('pwConfirm').value;
    if (!cur) { showToast('Missing Field', 'Please enter your current password.', ''); return; }
    if (!nw || nw.length < 8) { showToast('Weak Password', 'New password must be at least 8 characters.', ''); return; }
    if (nw !== conf) { showToast('Mismatch', 'New password and confirmation do not match.', 'toast-error'); return; }
    saveSection('password');
    ['pwCurrent', 'pwNew', 'pwConfirm'].forEach(id => document.getElementById(id).value = '');
    document.querySelectorAll('.pw-bar').forEach(b => b.style.background = 'var(--border)');
    document.getElementById('pwHint').textContent = 'Min 8 characters with a number and symbol.';
}

/* ── Password strength ── */
const colors = ['#c0392b', '#e67e22', '#f1c40f', '#27ae60'];
const labels = ['Weak — try adding symbols', 'Fair — add a number or symbol', 'Good — almost there!', 'Strong password!'];
function checkStrength(val) {
    let s = 0;
    if (val.length >= 8) s++;
    if (/[A-Z]/.test(val)) s++;
    if (/[0-9]/.test(val)) s++;
    if (/[^A-Za-z0-9]/.test(val)) s++;
    for (let i = 1; i <= 4; i++) { document.getElementById('bar' + i).style.background = i <= s ? colors[s - 1] : 'var(--border)'; }
    document.getElementById('pwHint').textContent = val.length === 0 ? 'Min 8 characters with a number and symbol.' : (labels[s - 1] || 'Too short');
}

/* ── Toggle password visibility ── */
function togglePw(id, btn) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
    btn.textContent = el.type === 'password' ? '👁' : '👁';
}

/* ── File upload display ── */
function showFile(input) {
    if (!input.files || !input.files[0]) return;

    const file = input.files[0];
    const container = input.closest('.file-zone');
    const status = container.querySelector('.fz-current');

    const maxSizeMB = 5;

    if (file.size > maxSizeMB * 1024 * 1024) {
        status.textContent = '✗ File too large (max 5MB)';
        return;
    }

    status.textContent = '✓ ' + file.name + ' — Ready to upload';

    markDirty();
}

/* ── Avatar ── */
function handleAvatar(input) {
    if (input.files && input.files[0]) {
        const ring = document.querySelector('.avatar-ring');
        const reader = new FileReader();
        reader.onload = e => {
            ring.style.backgroundImage = `url('${e.target.result}')`;
            ring.style.backgroundSize = 'cover';
            document.getElementById('avatarInitials').style.display = 'none';
            markDirty();
            showToast('Photo Selected', 'Save your changes to update your profile photo.', '');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

/* ── Delete modal ── */
function openDeleteModal() {
    document.getElementById('deleteConfirmInput').value = '';
    document.getElementById('deleteFinalBtn').classList.remove('enabled');
    document.getElementById('deleteModal').classList.add('open');
}
function closeModal() {
    document.getElementById('deleteModal').classList.remove('open');
}
function checkDeleteConfirm(val) {
    const match = val.trim() === fullName;
    document.getElementById('deleteFinalBtn').classList.toggle('enabled', match);
}
function deleteAccount() {
    const btn = document.getElementById('deleteFinalBtn');
    if (!btn.classList.contains('enabled')) return;
    closeModal();
    showToast('Account Deleted', 'Your account has been permanently deleted.', 'toast-error');
    setTimeout(() => window.location.href = '/#', 3000);
}

/* ── Sidebar scroll nav ── */
function scrollTo(id) {
    const el = document.getElementById(id);
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    document.querySelectorAll('.pnav-item').forEach(b => b.classList.remove('active'));
    event.currentTarget.classList.add('active');
}

/* ── Toast ── */
function showToast(title, msg, cls) {
    const t = document.getElementById('toast');
    t.className = 'toast' + (cls ? ' ' + cls : '');
    document.getElementById('toastTitle').textContent = title;
    document.getElementById('toastMsg').textContent = ' ' + msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 4500);
}

/* ── Warn on leaving with unsaved changes ── */
window.addEventListener('beforeunload', e => {
    if (isDirty) { e.preventDefault(); e.returnValue = ''; }
});

function confirmLogout() {
    if (isDirty && !confirm('You have unsaved changes. Leave anyway?')) return;
    window.location.href = 'login.html';
}

document.addEventListener('click', function (e) {

    const btn = e.target.closest('[data-action]');
    if (!btn) return;

    const action = btn.dataset.action;

    switch (action) {

        case 'save-section':
            saveSection(btn.dataset.section);
            break;

        // other cases here...
    }
});

document.addEventListener('change', function (e) {
    const input = e.target.closest('[data-action="file-upload"]');
    if (!input) return;

    showFile(input);
});

document.addEventListener('click', function (e) {
    const btn = e.target.closest('.eye-btn');
    if (!btn) return;

    const id = btn.dataset.target;
    const el = document.getElementById(id);

    const isPassword = el.type === 'password';
    el.type = isPassword ? 'text' : 'password';
    btn.textContent = isPassword ? '👁' : '👁';
});

const pwInput = document.getElementById('pwNew');

pwInput.addEventListener('input', function () {
    markDirty();
    checkStrength(this.value);
});

document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('deleteConfirmInput');
    const displayName = document.getElementById('deleteFullName');
    const finalBtn = document.getElementById('deleteFinalBtn');

    if (!input || !displayName || !finalBtn) return;

    input.addEventListener('input', function () {

        const match =
            this.value.trim() === displayName.textContent.trim();

        finalBtn.classList.toggle('enabled', match);
    });

});

document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('avatarInput');
    const ring = document.querySelector('.avatar-ring');
    const initials = document.getElementById('avatarInitials');

    if (!input || !ring) return;

    input.addEventListener('change', function () {

        const file = this.files && this.files[0];
        if (!file) return;

        // Optional: size validation (2MB example)
        if (file.size > 2 * 1024 * 1024) {
            showToast('File Too Large', 'Please select an image under 2MB.', '');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            ring.style.backgroundImage = `url('${e.target.result}')`;
            ring.style.backgroundSize = 'cover';
            ring.style.backgroundPosition = 'center';

            if (initials) initials.style.display = 'none';

            markDirty();
            showToast('Photo Selected', 'Save your changes to update your profile photo.', '');
        };

        reader.readAsDataURL(file);
    });

});

document.querySelectorAll('[data-action="save-section"]').forEach(btn => {
    btn.addEventListener('click', async () => {

        const data = {
            firstname: document.getElementById('firstname')?.value,
            lastname: document.getElementById('lastname')?.value,
            middlename: document.getElementById('middleName')?.value,
            gender: document.getElementById('gender')?.value,
            dateofbirth: document.getElementById('dateofbirth').value,
            email: document.getElementById('email')?.value,
            contact: document.getElementById('phone')?.value,
            address: document.getElementById('address')?.value,
            alert_email: document.getElementById('notif-email').checked ? 1 : 0,
            alert_sms: document.getElementById('notif-sms').checked ? 1 : 0,
            _token: document.querySelector('meta[name="csrf-token"]').content
        };

        const res = await fetch('/profile/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await res.json();

        if (result.success) {
            alert("Profile updated successfully!");
        } else {
            alert("Error updating profile.");
        }
    });
});

document.querySelector('#lastname').addEventListener('input', markDirty)
document.querySelector('#firstname').addEventListener('input', markDirty)
document.querySelector('#middleName').addEventListener('input', markDirty)
document.querySelector('#email').addEventListener('input', markDirty)
document.querySelector('#phone').addEventListener('input', markDirty)
document.querySelector('#address').addEventListener('input', markDirty)
document.querySelector('#pwCurrent').addEventListener('input', markDirty)
document.querySelector('#pwConfirm').addEventListener('input', markDirty)
document.querySelector('#gender').addEventListener('change', markDirty)
document.querySelector('#notif-email').addEventListener('change', markDirty)
document.querySelector('#notif-sms').addEventListener('change', markDirty)
document.querySelector('#discard-btn7').addEventListener('click', discardChanges)
document.querySelector('#savePs-btn').addEventListener('click', savePassword)
document.querySelector('#closeMdl-btn1').addEventListener('click', closeModal)
document.querySelector('#closeMdl-btn2').addEventListener('click', closeModal)