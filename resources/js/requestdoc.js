/* ── Set min date to today ── */
const today = new Date().toISOString().split('T')[0];
document.getElementById('schedDate').min = today;

/* ── Purpose "Other" toggle ── */
document.getElementById('purpose').addEventListener('change', function () {
  document.getElementById('otherPurposeWrap').style.display =
    this.value === 'Other' ? 'flex' : 'none';
});

/* ── Format radio style ── */
document.querySelectorAll('input[name="docFormat"]').forEach(r => {
  r.addEventListener('change', () => {
    document.getElementById('lbl-print').style.cssText = r.value === 'printed'
      ? 'flex:1;margin:0;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:.4rem;padding:.6rem .7rem;border:1.5px solid var(--navy);border-radius:var(--radius);background:#edf1f9;font-size:.8rem;transition:all .2s;box-shadow:0 0 0 3px rgba(26,58,124,.1);'
      : 'flex:1;margin:0;font-weight:400;cursor:pointer;display:flex;align-items:center;gap:.4rem;padding:.6rem .7rem;border:1.5px solid var(--border);border-radius:var(--radius);background:#fafbfd;font-size:.8rem;transition:all .2s;';
    document.getElementById('lbl-online').style.cssText = r.value === 'online'
      ? 'flex:1;margin:0;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:.4rem;padding:.6rem .7rem;border:1.5px solid var(--navy);border-radius:var(--radius);background:#edf1f9;font-size:.8rem;transition:all .2s;box-shadow:0 0 0 3px rgba(26,58,124,.1);'
      : 'flex:1;margin:0;font-weight:400;cursor:pointer;display:flex;align-items:center;gap:.4rem;padding:.6rem .7rem;border:1.5px solid var(--border);border-radius:var(--radius);background:#fafbfd;font-size:.8rem;transition:all .2s;';
    updateSummary();
  });
});
// Init print as selected
document.getElementById('lbl-print').style.cssText = 'flex:1;margin:0;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:.4rem;padding:.6rem .7rem;border:1.5px solid var(--navy);border-radius:var(--radius);background:#edf1f9;font-size:.8rem;transition:all .2s;box-shadow:0 0 0 3px rgba(26,58,124,.1);';

/* ── Qty stepper ── */
function adjustQty1() {
  const el = document.getElementById('quantity');
  let v = parseInt(el.value) - 1;
  if (v < 1) v = 1;
  if (v > 20) v = 20;
  el.value = v;
  updateSummary();
}

function adjustQty() {
  const el = document.getElementById('quantity');
  let v = parseInt(el.value);
  if (v < 1) v = 1;
  if (v > 20) v = 20;
  el.value = v;
  updateSummary();
}

function adjustQty2() {
  const el = document.getElementById('quantity');
  let v = parseInt(el.value) + 1;
  if (v < 1) v = 1;
  if (v > 20) v = 20;
  el.value = v;
  updateSummary();
}

/* ── Summary updater ── */
const PROCESSING_FEE = 30;
const docNames = {
  barangay_clearance: 'Barangay Clearance',
  certificate_residency: 'Certificate of Residency',
  certificate_indigency: 'Certificate of Indigency',
  barangay_id: 'Barangay ID',
  business_clearance: 'Business Clearance',
  birth_certificate: 'Birth Certificate',
  marriage_certificate: 'Marriage Certificate',
  death_certificate: 'Death Certificate',
  cenomar: 'CENOMAR',
  good_moral: 'Good Moral Character',
  solo_parent: 'Solo Parent ID',
  senior_id: 'Senior Citizen ID'
};
const docPrices = {
  barangay_clearance: 50, certificate_residency: 50, certificate_indigency: 0,
  barangay_id: 100, business_clearance: 200, birth_certificate: 155, marriage_certificate: 155,
  death_certificate: 155, cenomar: 155, good_moral: 75, solo_parent: 0, senior_id: 0
};

function updateSummary() {
  const sel = document.getElementById('docType');
  const qty = parseInt(document.getElementById('quantity').value) || 1;
  const fmt = document.querySelector('input[name="docFormat"]:checked')?.value || 'printed';
  const docVal = sel.value;

  document.getElementById('sum-copies').textContent = qty;
  document.getElementById('sum-format').textContent = fmt === 'printed' ? 'Printed' : 'Online Copy';

  if (!docVal) {
    document.getElementById('sum-doc').textContent = '—';
    document.getElementById('sum-unit').textContent = '—';
    document.getElementById('sum-total').textContent = '₱ 0.00';
    return;
  }

  const price = docPrices[docVal] || 0;
  const subtotal = price * qty;
  const total = subtotal + PROCESSING_FEE;

  document.getElementById('sum-doc').textContent = docNames[docVal] || docVal;
  document.getElementById('sum-unit').textContent = price === 0 ? 'Free' : `₱ ${price.toFixed(2)}`;
  document.getElementById('sum-total').textContent = `₱ ${total.toFixed(2)}`;
}

/* ── File name display ── */
function showFileName(input, targetId) {
  const el = document.getElementById(targetId);
  if (input.files && input.files[0]) {
    el.textContent = '✔ ' + input.files[0].name;
    el.style.display = 'block';
  }
}

/* ── Submit ── */
async function submitRequest() {
  const docType = document.getElementById('docType').value;
  const quantity = parseInt(document.getElementById('quantity').value) || 1;
  const formatRaw = document.querySelector('input[name="docFormat"]:checked')?.value || 'printed';
  const preferredDate = document.getElementById('schedDate').value;
  const timeSlot = document.getElementById('schedTime').value;
  const purpose = document.getElementById('purpose').value;

  if (!docType) { alert('Please select a document type.'); return; }
  if (!preferredDate) { alert('Please select a preferred date.'); return; }
  if (!timeSlot) { alert('Please select a preferred time slot.'); return; }
  if (!purpose) { alert('Please select the purpose of your request.'); return; }

  const csrf = document.querySelector('meta[name="csrf-token"]').content;

  try {
    const response = await fetch('/request-document', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf
      },
      body: JSON.stringify({
        document_type: docType,
        document_quantity: quantity,
        document_format: formatRaw === 'printed' ? 'Printed' : 'Online / Soft Copy',
        preferred_date: preferredDate,
        time_slots: timeSlot,
        document_purpose: purpose
      })
    });

    const data = await response.json();

    if (response.ok) {
      alert('Request submitted successfully!');
      location.reload();
    } else {
      alert(data.message || 'Submission failed.');
    }

  } catch (error) {
    alert('Server error. Please try again.');
  }
}

/* ── Logout ── */
function confirmLogout() {
  if (confirm('Are you sure you want to log out?')) {
    window.location.href = 'login.html';
  }
}

document.querySelector('#qty-btn1').addEventListener('click', adjustQty1)
document.querySelector('#qty-btn2').addEventListener('click', adjustQty2)
document.querySelector('#quantity').addEventListener('keydown', adjustQty)
document.querySelector('#docType').addEventListener('click', updateSummary)
document.querySelector('#dcformat1').addEventListener('click', updateSummary)
document.querySelector('#dcformat2').addEventListener('click', updateSummary)
document.querySelector('#submitDoc').addEventListener('click', submitRequest)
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