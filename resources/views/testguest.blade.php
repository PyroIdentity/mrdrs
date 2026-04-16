@extends('guesttemplate')

@section('guest_header')
@vite('resources/css/register.css')
@endsection

@section('guest_footer')
<main>
  <div class="card">

    <!-- Card Header -->
    <div class="card-header">
      <div class="card-header-text">
        <h2>Resident Registration</h2>
        <p>All information must match your valid government-issued ID.</p>
      </div>
    </div>

    <!-- Form -->
    <form id="registerForm" novalidate>

      <!-- PERSONAL INFORMATION -->
      <div class="section-label">Personal Information</div>
      <div class="grid grid-3">
        <div class="field">
          <label>Last Name <span class="req">*</span></label>
          <input type="text" placeholder="e.g. Dela Cruz" required />
        </div>
        <div class="field">
          <label>First Name <span class="req">*</span></label>
          <input type="text" placeholder="e.g. Juan" required />
        </div>
        <div class="field">
          <label>Middle Name</label>
          <input type="text" placeholder="e.g. Santos" />
        </div>
      </div>

      <div class="grid grid-2">
        <div class="field">
          <label>Gender <span class="req">*</span></label>
          <select required>
            <option value="" disabled selected>Select gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Prefer not to say</option>
          </select>
        </div>
        <div class="field">
          <label>Date of Birth <span class="req">*</span></label>
          <input type="date" required />
        </div>
      </div>

      <!-- CONTACT & ADDRESS -->
      <div class="section-label">Contact & Address</div>
      <div class="grid grid-2">
        <div class="field">
          <label>Email Address <span class="req">*</span></label>
          <input type="email" placeholder="you@example.com" required />
        </div>
        <div class="field">
          <label>Contact Number</label>
          <input type="tel" placeholder="+63 9XX XXX XXXX" />
        </div>
      </div>
      <div class="grid grid-1" style="margin-bottom:1.5rem">
        <div class="field">
          <label>Home Address <span class="req">*</span></label>
          <input type="text" placeholder="House No., Street, Barangay, Municipality" required />
        </div>
      </div>

      <!-- VALID ID -->
      <div class="section-label">Identity Verification</div>
      <div class="grid grid-1" style="margin-bottom:1.5rem">
        <div class="field">
          <label>Valid Government ID <span class="req">*</span></label>
          <div class="file-wrap">
            <input type="file" accept="image/*,.pdf" onchange="registerShowFileName(this,'rfile-name')" />
            <input type="file" class="file-input" data-target="rfile-name" accept="image/*,.pdf" />
            <div class="file-text">
              <strong>Upload a clear photo or scan</strong>
              Accepted: JPG, PNG, PDF — max 5MB
              <div class="file-name-display" id="rfile-name"></div>
            </div>
            <div class="file-plus">+</div>
          </div>
        </div>
      </div>

      <!-- PASSWORD -->
      <div class="section-label">Account Security</div>
      <div class="grid grid-2">
        <div class="field">
          <label>New Password <span class="req">*</span></label>
          <div class="pw-wrapper">
            <input type="password" id="pw" placeholder="Create a strong password" required />
            <button type="button" class="toggle-pw">👁</button>
          </div>
          <div class="pw-strength">
            <div class="pw-bar" id="bar1"></div>
            <div class="pw-bar" id="bar2"></div>
            <div class="pw-bar" id="bar3"></div>
            <div class="pw-bar" id="bar4"></div>
          </div>
          <div class="pw-hint" id="pwHint">Min. 8 characters with a number and symbol.</div>
        </div>
        <div class="field">
          <label>Confirm Password <span class="req">*</span></label>
          <div class="pw-wrapper">
            <input type="password" id="pw2" placeholder="Repeat your password" required />
            <button type="button" class="toggle-pw">👁</button>
          </div>
        </div>
      </div>

      <!-- PREFERENCES -->
      <div class="required-note"><span>*</span> Required fields</div>
      <div class="checks">
        <label class="check-row">
          <input type="checkbox" />
          <span class="checkbox-box"></span>
          Receive Announcements via Email
        </label>
        <label class="check-row">
          <input type="checkbox" />
          <span class="checkbox-box"></span>
          Receive Announcements via SMS
        </label>
        <label class="check-row">
          <input type="checkbox" required />
          <span class="checkbox-box"></span>
          I agree to the <u>Terms & Conditions</u> and <u>Privacy Policy</u> <span class="req">*</span>
        </label>
      </div>

      <button type="submit" class="btn-primary">&nbsp;Register Account</button>
      <button type="button" class="btn-secondary"><a href="{{asset('/Login')}}">Already have an account? Sign in</a></button>

    </form>
  </div>
</main>

@endsection

@section('guest_bottom')
@vite('resources/js/register.js')
@endsection