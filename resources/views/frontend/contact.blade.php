@extends('frontend.layout.app')

@section('content')
<main>

{{-- ===== PAGE HERO ===== --}}
<div class="kd-page-hero">
  <div class="container">
    <h1>Contact Us</h1>
    <div class="kd-breadcrumb">
      <a href="/">Home</a>
      <span class="kd-sep"><i class="fa-solid fa-chevron-right" style="font-size:11px;"></i></span>
      <span class="kd-active">Contact</span>
    </div>
  </div>
</div>
{{-- ===== PAGE HERO END ===== --}}

{{-- ===== CONTACT SECTION ===== --}}
<div class="sp">
  <div class="container">

    {{-- Heading --}}
    <div class="row justify-content-center mb-50">
      <div class="col-lg-8 text-center">
        <span class="sub-title1 sec-bg2 rounded-6 p-8-12 text-18 leading-18 inline-block sub-text1 uppercase mb-20 font-medium">
          <i class="fa-solid fa-headset"></i>&nbsp; Reach Out for Expert Guidance
        </span>
        <h2 class="black1 text-44 sm:text-30 md:text-30 leading-44 font-semibold text-anime-style-3">
          Kadify Invitations — We're Here for You
        </h2>
        <p class="gray1 mt-16 text-18" style="max-width:520px;margin-left:auto;margin-right:auto;">
          Have a question, want to place an order, or just say hi? We'd love to hear from you.
        </p>
      </div>
    </div>

    {{-- Contact Cards --}}
    <div class="row gy-4 mb-50">
      <div class="col-lg-4 col-md-6 kd-reveal">
        <div class="mhe-card h-100">
          <div class="mhe-top">
            <div class="mhe-ic"><i class="fa-solid fa-envelope-open-text"></i></div>
            <p class="mhe-title">Email</p>
          </div>
          <div class="mhe-text">
            <a href="mailto:infokadify@gmail.com">infokadify@gmail.com</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 kd-reveal kd-reveal-delay-1">
        <div class="mhe-card h-100">
          <div class="mhe-top">
            <div class="mhe-ic"><i class="fa-solid fa-phone-volume"></i></div>
            <p class="mhe-title">Phone</p>
          </div>
          <div class="mhe-text">
            <a href="tel:+255741389150">+255 741 389 150</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 kd-reveal kd-reveal-delay-2">
        <div class="mhe-card h-100">
          <div class="mhe-top">
            <div class="mhe-ic"><i class="fa-solid fa-location-dot"></i></div>
            <p class="mhe-title">Office</p>
          </div>
          <div class="mhe-text">
            Mbezi Beach<br>Dar es Salaam, Tanzania
          </div>
        </div>
      </div>
    </div>

    {{-- Main contact panel --}}
    <div class="row gy-4">

      {{-- Info panel --}}
      <div class="col-lg-6 kd-reveal">
        <div class="mhe-panel h-100" style="background:linear-gradient(135deg,#0a0e1a 0%,#152a57 100%);border:none;">
          <h4 style="color:#fff;"><i class="fa-solid fa-building" style="color:#f5b800;"></i>&nbsp; Visit or Call Us Anytime</h4>
          <p style="color:rgba(255,255,255,.65);font-size:15px;line-height:1.75;margin-bottom:28px;">
            We're always available to help plan your perfect event invitation. Reach out through any of the channels below.
          </p>

          <div class="mhe-line">
            <i class="fa-solid fa-map-location-dot" style="color:#f5b800;margin-top:3px;"></i>
            <div>
              <strong style="color:#fff;">Address</strong><br>
              <span style="color:rgba(255,255,255,.7);">Mbezi Beach, Dar es Salaam, Tanzania</span>
            </div>
          </div>

          <div class="mhe-line" style="margin-top:16px;">
            <i class="fa-solid fa-phone" style="color:#f5b800;margin-top:3px;"></i>
            <div>
              <strong style="color:#fff;">Phone</strong><br>
              <a href="tel:+255741389150" style="color:rgba(255,255,255,.7);text-decoration:none;">+255 741 389 150</a>
            </div>
          </div>

          <div class="mhe-line" style="margin-top:16px;">
            <i class="fa-solid fa-envelope" style="color:#f5b800;margin-top:3px;"></i>
            <div>
              <strong style="color:#fff;">Email</strong><br>
              <a href="mailto:infokadify@gmail.com" style="color:rgba(255,255,255,.7);text-decoration:none;">infokadify@gmail.com</a>
            </div>
          </div>

          <div style="margin-top:28px;display:flex;flex-wrap:wrap;gap:12px;">
            <a class="mhe-btn" href="tel:+255741389150" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.2);">
              <i class="fa-solid fa-phone" style="color:#f5b800;"></i> Call Now
            </a>
            <a class="mhe-btn" href="mailto:infokadify@gmail.com" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.2);">
              <i class="fa-solid fa-envelope" style="color:#f5b800;"></i> Email Us
            </a>
            <a class="mhe-btn" target="_blank" rel="noopener"
               href="https://wa.me/255741389150?text=Hello%20Kadify,%20I%20would%20like%20to%20inquire%20about%20your%20services."
               style="background:#25d366;color:#fff;border-color:#25d366;">
              <i class="fa-brands fa-whatsapp"></i> WhatsApp
            </a>
          </div>
        </div>
      </div>

      {{-- Quick inquiry form --}}
      <div class="col-lg-6 kd-reveal kd-reveal-delay-1">
        <div class="mhe-panel h-100">
          <h4><i class="fa-solid fa-paper-plane" style="color:#0b5cff;"></i>&nbsp; Send Us a Message</h4>
          <p style="color:#64748b;font-size:15px;margin-bottom:24px;">Fill in the form and we'll get back to you within 24 hours.</p>
          <form onsubmit="kadifySubmit(event)">
            <div style="margin-bottom:16px;">
              <input type="text" id="kd-name" placeholder="Your Full Name" required
                style="width:100%;padding:13px 16px;border:1.5px solid rgba(11,92,255,.15);border-radius:10px;font-size:15px;outline:none;transition:border-color .3s ease;"
                onfocus="this.style.borderColor='#0b5cff'" onblur="this.style.borderColor='rgba(11,92,255,.15)'">
            </div>
            <div style="margin-bottom:16px;">
              <input type="tel" id="kd-phone" placeholder="Phone / WhatsApp Number" required
                style="width:100%;padding:13px 16px;border:1.5px solid rgba(11,92,255,.15);border-radius:10px;font-size:15px;outline:none;transition:border-color .3s ease;"
                onfocus="this.style.borderColor='#0b5cff'" onblur="this.style.borderColor='rgba(11,92,255,.15)'">
            </div>
            <div style="margin-bottom:16px;">
              <select id="kd-service" style="width:100%;padding:13px 16px;border:1.5px solid rgba(11,92,255,.15);border-radius:10px;font-size:15px;outline:none;background:#fff;appearance:none;cursor:pointer;transition:border-color .3s ease;"
                onfocus="this.style.borderColor='#0b5cff'" onblur="this.style.borderColor='rgba(11,92,255,.15)'">
                <option value="" disabled selected>Select a Service</option>
                <option>Custom Invitation Design</option>
                <option>Digital Invitations &amp; RSVP</option>
                <option>Smart Scheduling &amp; Check-In</option>
                <option>Pledge &amp; Payment Collection</option>
                <option>Corporate / Social Events</option>
                <option>Protocol (Itifaki) &amp; Ushers</option>
                <option>Other</option>
              </select>
            </div>
            <div style="margin-bottom:22px;">
              <textarea id="kd-msg" rows="4" placeholder="Tell us about your event..." required
                style="width:100%;padding:13px 16px;border:1.5px solid rgba(11,92,255,.15);border-radius:10px;font-size:15px;outline:none;resize:vertical;transition:border-color .3s ease;"
                onfocus="this.style.borderColor='#0b5cff'" onblur="this.style.borderColor='rgba(11,92,255,.15)'"></textarea>
            </div>
            <button type="submit" id="kd-submit-btn"
              style="width:100%;padding:14px;background:linear-gradient(135deg,#0b5cff,#0040cc);color:#fff;border:none;border-radius:10px;font-size:16px;font-weight:700;cursor:pointer;transition:opacity .3s ease;"
              onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
              Send Message <i class="fa-regular fa-arrow-right" style="margin-left:6px;"></i>
            </button>
            <div id="kd-form-msg" style="display:none;margin-top:14px;padding:12px 16px;border-radius:10px;font-size:14px;font-weight:600;"></div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
{{-- ===== CONTACT SECTION END ===== --}}

</main>

<script>
function kadifySubmit(e) {
  e.preventDefault();
  var name    = document.getElementById('kd-name').value.trim();
  var phone   = document.getElementById('kd-phone').value.trim();
  var service = document.getElementById('kd-service').value;
  var msg     = document.getElementById('kd-msg').value.trim();
  var btn     = document.getElementById('kd-submit-btn');
  var fb      = document.getElementById('kd-form-msg');

  if (!name || !phone || !msg) { return; }

  // Build WhatsApp message
  var text = 'Hello Kadify! My name is ' + name + '.\n';
  if (service) text += 'Service needed: ' + service + '.\n';
  text += 'Message: ' + msg;

  btn.disabled = true;
  btn.textContent = 'Redirecting to WhatsApp…';

  setTimeout(function () {
    window.open('https://wa.me/255741389150?text=' + encodeURIComponent(text), '_blank');
    fb.style.display = 'block';
    fb.style.background = '#dcfce7';
    fb.style.color = '#166534';
    fb.textContent = '✓ Message prepared — completing via WhatsApp.';
    btn.disabled = false;
    btn.innerHTML = 'Send Message <i class="fa-regular fa-arrow-right" style="margin-left:6px;"></i>';
  }, 600);
}
</script>

@endsection
