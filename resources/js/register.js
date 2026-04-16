const colors = ['#c0392b', '#e67e22', '#f1c40f', '#27ae60'];
const labels = ['Weak — try adding symbols', 'Fair — add a number or symbol', 'Good — almost there!', 'Strong password!'];

function checkStrength(val) {
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    for (let i = 1; i <= 4; i++) {
        const bar = document.getElementById('bar' + i);
        bar.style.background = i <= score ? colors[score - 1] : 'var(--border)';
    }
    document.getElementById('pwHint').textContent =
        val.length === 0 ? 'Min. 8 characters with a number and symbol.' : labels[score - 1] || 'Too weak';
}

document.getElementById('registerForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const lastName = document.getElementById('lastNameDB').value.trim();
    const firstName = document.getElementById('firstNameDB').value.trim();
    const middleName = document.getElementById('middleNameDB').value.trim();
    const gender = document.getElementById('genderDB').value;
    const dob = document.getElementById('dateofbirthDB').value;
    const email = document.getElementById('emailDB').value.trim();
    let contact = document.getElementById('contactDB').value.trim();
    const address = document.getElementById('addressDB').value.trim();
    const pw = document.getElementById('passwordDB').value;
    const pw2 = document.getElementById('pw2').value;
    const alertEmail = document.getElementById('alert_emailDB').checked ? 1 : 0;
    const alertSms = document.getElementById('alert_smsDB').checked ? 1 : 0;
    const agreement = document.getElementById('regis_agreement').checked;

    // ===== VALIDATIONS =====

    if (lastName.length < 3) return alert("Last name must be at least 3 letters.");
    if (firstName.length < 3) return alert("First name must be at least 3 letters.");
    if (middleName.length < 3) return alert("Middle name must be at least 3 letters.");
    if (!gender) return alert("Please select your gender.");
    if (!dob) return alert("Please select your date of birth.");

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) return alert("Please enter a valid email address.");

    // ===== PHONE NORMALIZATION =====
    contact = contact.replace(/\s+/g, '');

    if (contact.startsWith('09') && contact.length === 11) {
        contact = '+63' + contact.substring(1);
    }
    else if (contact.startsWith('9') && contact.length === 10) {
        contact = '+63' + contact;
    }
    else if (contact.startsWith('+639') && contact.length === 13) {
        // already correct
    }
    else {
        return alert("Please enter a valid Philippine mobile number.");
    }

    if (address.length < 3) return alert("Address must be at least 3 characters.");

    if (pw.length < 8)
        return alert("Password must be at least 8 characters long.");

    const strongPassword = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])/;
    if (!strongPassword.test(pw))
        return alert("Password must contain uppercase, lowercase, number, and special character.");

    if (pw !== pw2)
        return alert("Passwords do not match.");

    if (!agreement) {
        return alert("You must agree to the Terms & Conditions.");
    }

    // ===== SEND TO BACKEND =====
    try {
        const response = await fetch('/api/register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                lastname: lastName,
                firstname: firstName,
                middlename: middleName,
                gender: gender,
                dateofbirth: dob,
                email: email,
                contact: contact, // normalized phone
                address: address,
                password: pw,
                alert_email: alertEmail,
                alert_sms: alertSms
            })
        });

        const data = await response.json();

        if (response.ok) {
            alert("Registration successful!");
            document.getElementById('registerForm').reset();
        } else {
            alert(data.message || "Registration failed.");
        }

    } catch (error) {
        console.error(error);
        alert("Server error. Please try again.");
    }
});

document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".file-input").forEach(function (input) {

        input.addEventListener("change", function () {

            const targetId = input.dataset.target;
            const el = document.getElementById(targetId);

            if (input.files && input.files[0]) {
                el.textContent = '✔ ' + input.files[0].name;
                el.classList.add("active");
            }

        });

    });

});

document.addEventListener("DOMContentLoaded", function () {

    const pwInput = document.getElementById("passwordDB");
    const bars = document.querySelectorAll(".pw-bar");
    const hint = document.getElementById("pwHint");

    const labels = ['Too weak', 'Weak', 'Fair', 'Good', 'Strong'];
    const classes = ['weak', 'fair', 'good', 'strong'];

    pwInput.addEventListener("input", function () {

        const val = pwInput.value;
        let score = 0;

        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        // Reset bars
        bars.forEach(bar => {
            bar.classList.remove('weak', 'fair', 'good', 'strong');
        });

        // Apply new strength
        for (let i = 0; i < score; i++) {
            bars[i].classList.add(classes[score - 1]);
        }

        // Update hint
        if (val.length === 0) {
            hint.textContent = 'Min. 8 characters with a number and symbol.';
        } else {
            hint.textContent = labels[score];
        }

    });

});

document.querySelectorAll(".toggle-pw").forEach(function (btn) {

    btn.addEventListener("click", function () {

        const input = btn.previousElementSibling;

        if (input.type === "password") {
            input.type = "text";
        } else {
            input.type = "password";
        }

    });

});