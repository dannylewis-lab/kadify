@extends('frontend.layout.app')

@section('content')
<main>

{{-- ===== HERO ===== --}}
<div class="hero2 bg-cover" style="background-image:url(assets/img/bg/bb.jpeg);min-height:90vh;display:flex;align-items:center;">
  <div class="kd-particles"></div>
  <div class="container" style="position:relative;z-index:2;width:100%;">
    <div class="row align-items-center">

      {{-- Left text --}}
      <div class="col-lg-6">
        <div class="heading" style="padding-top:120px;padding-bottom:80px;">
          <span class="sub-title text-18 leading-18 flex white1 uppercase mb-20 font-medium" style="display:flex;align-items:center;gap:8px;">
            <img src="assets/img/icons/span1.svg" alt="" loading="lazy"> Kadify Invitations
          </span>
          <h1 style="color:#f7f8fa;font-size:clamp(36px,5vw,58px);font-weight:800;line-height:1.15;" class="kd-reveal">
            With Kadify<br>Invitations Are<br><span id="kd-typed" data-words="Made Effortless|Beautifully Designed|Delivered Instantly|Remembered Forever" style="background:linear-gradient(90deg,#f5b800,#ff9500);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Made Effortless</span>
          </h1>
          <p style="color:rgba(247,248,250,.85);font-size:18px;line-height:1.7;margin-top:18px;max-width:480px;" class="kd-reveal kd-reveal-delay-1">
            Tanzania's leading digital invitation management company — beautiful designs, instant delivery, seamless RSVP tracking.
          </p>
          <div style="display:flex;flex-wrap:wrap;gap:14px;margin-top:34px;" class="kd-reveal kd-reveal-delay-2">
            <a class="theme-btn2" href="contact">
              <span class="text">Get Started Today</span>
            </a>
            <a href="service" style="display:inline-flex;align-items:center;gap:8px;color:#fff;font-weight:600;font-size:16px;text-decoration:none;padding:14px 24px;border:2px solid rgba(255,255,255,.3);border-radius:99px;transition:all .3s ease;"
               onmouseover="this.style.borderColor='#f5b800';this.style.color='#f5b800'"
               onmouseout="this.style.borderColor='rgba(255,255,255,.3)';this.style.color='#fff'">
              <i class="fa-regular fa-arrow-right"></i> Explore Services
            </a>
          </div>
        </div>
      </div>

      {{-- Right image card --}}
      <div class="col-lg-6 d-flex justify-content-center">
        <div style="width:100%;max-width:480px;height:480px;background:#fff;border-radius:24px;box-shadow:0 30px 80px rgba(11,92,255,.25);display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative;" class="kd-reveal kd-reveal-delay-2">
          <div id="kd-hero-slider" style="width:100%;height:100%;position:relative;">
            @php
              $heroImgs = ['22.jpeg','14.jpeg','7.jpeg','26.jpeg','A.jpg','img5.JPG','img8.PNG','img4.JPG'];
            @endphp
            @foreach($heroImgs as $i => $img)
              <img src="assets/img/hero/{{ $img }}" alt="Kadify invitation sample"
                style="width:100%;height:100%;object-fit:contain;padding:16px;display:{{ $i===0?'block':'none' }};animation:fadeSlide .8s ease;"
                {{ $i > 0 ? 'loading=lazy' : 'fetchpriority=high' }}>
            @endforeach
          </div>
          <div style="position:absolute;bottom:16px;left:50%;transform:translateX(-50%);display:flex;gap:6px;" id="kd-hero-dots"></div>
        </div>
      </div>

    </div>
  </div>
</div>
{{-- ===== HERO END ===== --}}

{{-- ===== STATS ===== --}}
<div class="kd-stats">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-6 col-md-3 kd-reveal">
        <div class="kd-stat">
          <span class="kd-stat-num"><span class="kd-count" data-target="500" data-suffix="+">0+</span></span>
          <span class="kd-stat-lbl">Events Served</span>
        </div>
      </div>
      <div class="col-6 col-md-3 kd-reveal kd-reveal-delay-1">
        <div class="kd-stat">
          <span class="kd-stat-num"><span class="kd-count" data-target="50000" data-suffix="+">0+</span></span>
          <span class="kd-stat-lbl">Invitations Sent</span>
        </div>
      </div>
      <div class="col-6 col-md-3 kd-reveal kd-reveal-delay-2">
        <div class="kd-stat">
          <span class="kd-stat-num"><span class="kd-count" data-target="98" data-suffix="%">0%</span></span>
          <span class="kd-stat-lbl">Client Satisfaction</span>
        </div>
      </div>
      <div class="col-6 col-md-3 kd-reveal kd-reveal-delay-3">
        <div class="kd-stat">
          <span class="kd-stat-num"><span class="kd-count" data-target="3" data-suffix="yrs">0yrs</span></span>
          <span class="kd-stat-lbl">Years of Excellence</span>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- ===== STATS END ===== --}}

{{-- ===== ABOUT INTRO ===== --}}
<div class="about5 sp">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-5">
        <div class="image image-anime reveal overflow-hidden _relative kd-reveal">
          <img src="assets/img/about/herro2.JPG" alt="Kadify team" loading="lazy">
        </div>
      </div>
      <div class="col-lg-7">
        <div class="heading5 ml-80 md:ml-0 sm:ml-0 md:mt-30 sm:mt-30">
          <span data-aos="fade-left" data-aos-duration="800" class="sub-title5">Kadify Invitations</span>
          <h2 class="black3 text-44 sm:text-30 md:text-30 leading-52 md:leading-36 sm:leading-36 font-semibold text-anime-style-3">
            A Tanzanian-Based Event Invitation & Event Management Company
          </h2>
          <p data-aos="fade-left" data-aos-duration="1000" class="text-18 leading-26 font-medium gray3 mt-16">
            We create unforgettable <strong><em>digital invitations</em></strong> that set the perfect tone for your special events.
            From custom designs to seamless <em><strong>digital RSVPs, event planning, protocol (ITIFAKI) and ushers</strong></em> —
            we make every celebration effortless and memorable.
          </p>
          <div class="button mt-40" data-aos="fade-left" data-aos-duration="1000">
            <a class="theme-btn6" href="about">
              <span class="text">Learn More</span>
              <span class="arrow-all"><span class="arrow1"><i class="fa-regular fa-arrow-right"></i></span><span class="arrow2"><i class="fa-regular fa-arrow-right"></i></span></span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- ===== ABOUT INTRO END ===== --}}

{{-- ===== HOW IT WORKS ===== --}}
<div class="kd-process sp">
  <div class="container">
    <div class="text-center mb-50 kd-reveal">
      <span class="sub-title1 sec-bg2 rounded-6 p-8-12 text-18 leading-18 inline-block sub-text1 uppercase mb-16 font-medium">
        <i class="fa-solid fa-list-ol"></i>&nbsp; Simple Process
      </span>
      <h2 class="black1 text-44 sm:text-30 leading-44 font-semibold text-anime-style-3">
        How Kadify Works
      </h2>
      <p class="gray1 mt-12 text-18" style="max-width:480px;margin-left:auto;margin-right:auto;">
        From idea to delivery in four easy steps — we handle every detail.
      </p>
    </div>
    <div class="kd-process-track">
      <div class="kd-step kd-reveal">
        <div class="kd-step-num">01</div>
        <h5>Share Your Vision</h5>
        <p>Tell us about your event — type, theme, date, and guest count. We listen carefully.</p>
      </div>
      <div class="kd-step kd-reveal kd-reveal-delay-1">
        <div class="kd-step-num">02</div>
        <h5>We Design for You</h5>
        <p>Our team crafts a stunning, personalised invitation card tailored to your event.</p>
      </div>
      <div class="kd-step kd-reveal kd-reveal-delay-2">
        <div class="kd-step-num">03</div>
        <h5>Review &amp; Approve</h5>
        <p>You review the draft, suggest changes, and give the final go-ahead with confidence.</p>
      </div>
      <div class="kd-step kd-reveal kd-reveal-delay-3">
        <div class="kd-step-num">04</div>
        <h5>Delivered Instantly</h5>
        <p>Invitations are sent via WhatsApp &amp; SMS. We track RSVPs and send reminders for you.</p>
      </div>
    </div>
  </div>
</div>
{{-- ===== HOW IT WORKS END ===== --}}

{{-- ===== CTA STRIP ===== --}}
<div class="cta3 bg-cover" style="background-image:url(assets/img/bg/cta3-bg.jpg);">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9 text-center">
        <div class="heading-w">
          <p class="text-18 leading-26 font-medium gray5 mt-16">
            Make every event unforgettable with the perfect invitation. Customize stunning designs, track RSVPs in real-time, and automate reminders — all in one place.
          </p>
          <div class="buttons mt-30 d-flex justify-content-center flex-wrap gap-3">
            <a class="theme-btn3" href="service"><span class="text">Explore Our Services</span></a>
            <a class="theme-btn4" href="contact"><span class="text">Contact With Us</span></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- ===== CTA END ===== --}}

{{-- ===== WHY CHOOSE US ===== --}}
<div class="about1 sp">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <div class="images-all _relative">
          <div class="image _relative z-3 image-anime reveal">
            <img src="assets/img/about/11.JPG" alt="Why Kadify" loading="lazy">
          </div>
          <div class="shape1 animate1" data-aos="flip-left" data-aos-duration="1200">
            <img src="assets/img/shapes/about1-shape1.png" alt="" loading="lazy">
          </div>
          <div class="shape2 animate3" data-aos="flip-left" data-aos-duration="5000">
            <img src="assets/img/shapes/about1-shape2.png" alt="" loading="lazy">
          </div>
          <div class="shape3 round-circle">
            <img src="assets/img/shapes/about1-shape3.png" alt="" loading="lazy">
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="heading1 _relative z-3">
          <span data-aos="fade-left" data-aos-duration="800" class="sub-title1 sec-bg2 rounded-6 p-8-12 text-18 leading-18 inline-block sub-text1 uppercase mb-20 font-medium">
            Why Choose Us
          </span>
          <h2 class="black1 text-44 sm:text-30 md:text-30 leading-44 font-semibold text-anime-style-3">
            Reliable Partners in Event Invitations
          </h2>
          <p data-aos="fade-left" data-aos-duration="800" class="mt-16 text-18 leading-26 font-medium gray1">
            We craft unforgettable invitations that leave lasting impressions, combining creativity with elegance. Our digital tools simplify RSVPs, reminders, and guest management — making planning effortless.
          </p>
          <div class="row mt-24" data-aos="fade-left" data-aos-duration="1100">
            <div class="col-6">
              <div class="about1-list pt-10">
                <ul>
                  <li><span><i class="fa-solid fa-layer-group"></i></span> Custom Invitation Design</li>
                  <li><span><i class="fa-solid fa-leaf"></i></span> Digital Invitations & RSVP</li>
                  <li><span><i class="fa-solid fa-scale-balanced"></i></span> Smart Scheduling</li>
                </ul>
              </div>
            </div>
            <div class="col-6">
              <div class="about1-list pt-10">
                <ul>
                  <li><span><i class="fa-solid fa-handshake"></i></span> Analytics & Reporting</li>
                  <li><span><i class="fa-solid fa-chart-line"></i></span> Proven Track Record</li>
                  <li><span><i class="fa-solid fa-shield-halved"></i></span> Corporate Branding</li>
                </ul>
              </div>
            </div>
          </div>
          <div class="mt-34" data-aos="fade-left" data-aos-duration="900">
            <a class="theme-btn1" href="contact">
              <span class="text">Partner With Us</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- ===== WHY CHOOSE US END ===== --}}

{{-- ===== TESTIMONIALS ===== --}}
<div class="sp" style="background:#f8fafc;">
  <div class="container">
    <div class="text-center mb-50 kd-reveal">
      <span class="sub-title1 sec-bg2 rounded-6 p-8-12 text-18 leading-18 inline-block sub-text1 uppercase mb-16 font-medium">
        <i class="fa-solid fa-quote-left"></i>&nbsp; Client Reviews
      </span>
      <h2 class="black1 text-44 sm:text-30 leading-44 font-semibold text-anime-style-3">
        What Our Clients Say
      </h2>
      <p class="gray1 mt-12 text-18" style="max-width:480px;margin-left:auto;margin-right:auto;">
        Real stories from real events — here's why clients keep coming back to Kadify.
      </p>
    </div>
    <div class="kd-testi-track">
      <div class="kd-testi-card kd-reveal">
        <div class="kd-testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p class="kd-testi-quote">Kadify made our wedding invitations absolutely stunning. The design was elegant, delivery was instant via WhatsApp, and the RSVP tracking saved us so much stress. Highly recommended!</p>
        <div class="kd-testi-author">
          <div class="kd-testi-avatar">A</div>
          <div>
            <p class="kd-testi-name">Amina Salim</p>
            <p class="kd-testi-role">Wedding — Dar es Salaam</p>
          </div>
        </div>
      </div>
      <div class="kd-testi-card kd-reveal kd-reveal-delay-1">
        <div class="kd-testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p class="kd-testi-quote">We used Kadify for our church annual conference. The invitation design reflected our theme perfectly. Automated reminders meant everyone showed up on time. Wonderful experience!</p>
        <div class="kd-testi-author">
          <div class="kd-testi-avatar">P</div>
          <div>
            <p class="kd-testi-name">Pastor John Mwenda</p>
            <p class="kd-testi-role">Church Event — Dodoma</p>
          </div>
        </div>
      </div>
      <div class="kd-testi-card kd-reveal kd-reveal-delay-2">
        <div class="kd-testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p class="kd-testi-quote">Our corporate product launch looked incredibly professional thanks to Kadify. Guest management was smooth, the check-in system worked perfectly, and our clients were impressed.</p>
        <div class="kd-testi-author">
          <div class="kd-testi-avatar">B</div>
          <div>
            <p class="kd-testi-name">Baraka Enterprises</p>
            <p class="kd-testi-role">Corporate Launch — Arusha</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- ===== TESTIMONIALS END ===== --}}

{{-- ===== CLIENTS ===== --}}
<div class="team1 sp white-bg6">
  <div class="container">
    <div class="text-center mb-40">
      <span class="sub-title3 leading-18 text-18 mb-12 inline-block font-semibold uppercase sub-text3">Our Clients</span>
      <h2 class="black3 text-36 sm:text-26 font-semibold">Trusted by Leading Organisations</h2>
    </div>
    <div class="brand-slider">
      <div class="brand-track">
        <div class="brand-logo"><img src="assets/img/brands/eatv.png" alt="EATV" loading="lazy"></div>
        <div class="brand-logo"><img src="assets/img/brands/elct.jpg" alt="ELCT" loading="lazy"></div>
        <div class="brand-logo"><img src="assets/img/brands/hyatt.png" alt="Hyatt" loading="lazy"></div>
        <div class="brand-logo"><img src="assets/img/brands/logo6.png" alt="Client" loading="lazy"></div>
        <div class="brand-logo"><img src="assets/img/brands/coca.jpg" alt="Coca-Cola" loading="lazy"></div>
        <div class="brand-logo"><img src="assets/img/brands/logo9.png" alt="Client" loading="lazy"></div>
        <div class="brand-logo"><img src="assets/img/brands/logo10.png" alt="Client" loading="lazy"></div>
        {{-- Duplicate for seamless loop --}}
        <div class="brand-logo"><img src="assets/img/brands/eatv.png" alt="EATV" loading="lazy"></div>
        <div class="brand-logo"><img src="assets/img/brands/elct.jpg" alt="ELCT" loading="lazy"></div>
        <div class="brand-logo"><img src="assets/img/brands/hyatt.png" alt="Hyatt" loading="lazy"></div>
        <div class="brand-logo"><img src="assets/img/brands/logo6.png" alt="Client" loading="lazy"></div>
        <div class="brand-logo"><img src="assets/img/brands/coca.jpg" alt="Coca-Cola" loading="lazy"></div>
        <div class="brand-logo"><img src="assets/img/brands/logo9.png" alt="Client" loading="lazy"></div>
        <div class="brand-logo"><img src="assets/img/brands/logo10.png" alt="Client" loading="lazy"></div>
      </div>
    </div>
  </div>
</div>
{{-- ===== CLIENTS END ===== --}}

{{-- ===== SERVICES PREVIEW ===== --}}
<div class="service5 sp">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 m-auto text-center">
        <div class="heading5">
          <span class="sub-title5">Our Services</span>
          <h2 class="black3 text-44 sm:text-30 md:text-30 leading-52 md:leading-36 sm:leading-36 font-semibold text-anime-style-3">
            Explore Our Diverse Service Offerings
          </h2>
        </div>
      </div>
    </div>

    <div class="row mt-50 gy-4">
      @php
        $services = [
          ['icon'=>'fa-palette',           'title'=>'Custom Invitation Design',       'desc'=>'We create stunning, tailor-made invitations that perfectly reflect your event\'s theme and style. Every detail is designed to impress.'],
          ['icon'=>'fa-paper-plane',        'title'=>'Digital Invitations',            'desc'=>'Share invitations instantly via SMS and WhatsApp, and track responses in real-time. Stay organised while giving guests a seamless experience.'],
          ['icon'=>'fa-list-check',         'title'=>'RSVP Tracking',                 'desc'=>'Keep track of guest responses effortlessly. Receive real-time updates, manage attendance, and ensure a smooth, organised event.'],
          ['icon'=>'fa-calendar-check',     'title'=>'Smart Scheduling & Check-In',   'desc'=>'Organise event check-in, suggest optimal times, and send reminders. Make event planning stress-free with intelligent tools.'],
          ['icon'=>'fa-hand-holding-dollar','title'=>'Pledge & Payment Collection',   'desc'=>'Collect contributions, donations, or ticket payments securely with automated reminders. Streamline fundraising effortlessly.'],
          ['icon'=>'fa-star',               'title'=>'Appreciation & Reminders',      'desc'=>'Automatically send personalised thank-you messages and timely reminders on your behalf, ensuring every guest feels valued.'],
        ];
      @endphp
      @foreach($services as $i => $svc)
        <div class="col-lg-4 col-md-6 kd-reveal" style="transition-delay:{{ $i * 0.08 }}s">
          <div class="kd-svc-card">
            <div class="kd-svc-icon"><i class="fa-solid {{ $svc['icon'] }}"></i></div>
            <h4>{{ $svc['title'] }}</h4>
            <p>{{ $svc['desc'] }}</p>
            <div class="kd-svc-num">{{ str_pad($i+1,2,'0',STR_PAD_LEFT) }}</div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="text-center mt-50">
      <a class="theme-btn1" href="service"><span class="text">View All Services</span></a>
    </div>
  </div>
</div>
{{-- ===== SERVICES PREVIEW END ===== --}}

{{-- ===== TEMPLATE GALLERY ===== --}}
<div style="background:linear-gradient(135deg,#0a0e1a 0%,#152a57 50%,#0b5cff 100%);padding:80px 0;">
  <div class="container">
    <div class="text-center mb-50">
      <span style="color:#f5b800;font-size:15px;font-weight:700;text-transform:uppercase;letter-spacing:2px;display:block;margin-bottom:12px;">Templates</span>
      <h2 style="color:#fff;font-size:clamp(28px,4vw,44px);font-weight:800;">Our Card Sample Templates</h2>
      <p style="color:rgba(255,255,255,.65);font-size:16px;margin-top:10px;">Browse a selection of our beautiful invitation designs</p>
    </div>
    <div class="kd-gallery">
      @php
        $templates = ['A.jpg','KKKT.jpg','W.jpeg','4.jpeg','26.jpeg','6.jpeg','7.jpeg','8.jpeg','9.jpeg','10.jpeg','11.jpeg','12.jpeg'];
      @endphp
      @foreach($templates as $img)
        <div class="kd-gallery-item">
          <a href="assets/img/service/{{ $img }}" title="Kadify invitation template">
            <img src="assets/img/service/{{ $img }}" alt="Kadify invitation template" loading="lazy">
            <div class="kd-gallery-overlay"><span><i class="fa-solid fa-expand"></i> View</span></div>
          </a>
        </div>
      @endforeach
    </div>
    <div class="text-center mt-44">
      <a href="project" style="display:inline-flex;align-items:center;gap:10px;color:#fff;font-weight:700;font-size:16px;text-decoration:none;border:2px solid rgba(255,255,255,.35);padding:14px 32px;border-radius:99px;transition:all .3s ease;"
         onmouseover="this.style.background='rgba(255,255,255,.1)'"
         onmouseout="this.style.background='transparent'">
        View Full Portfolio <i class="fa-regular fa-arrow-right"></i>
      </a>
    </div>
  </div>
</div>
{{-- ===== TEMPLATE GALLERY END ===== --}}

</main>

<style>
@keyframes fadeSlide { from{opacity:0;transform:scale(.97)} to{opacity:1;transform:scale(1)} }
</style>

<script>
// Hero image slider with dots
(function(){
  var wrap  = document.getElementById('kd-hero-slider');
  var dotEl = document.getElementById('kd-hero-dots');
  if (!wrap) return;
  var imgs  = wrap.querySelectorAll('img');
  var cur   = 0;
  var dots  = [];
  imgs.forEach(function(_, i){
    var d = document.createElement('div');
    d.style.cssText='width:'+(i===0?'24px':'8px')+';height:8px;border-radius:99px;background:'+(i===0?'#0b5cff':'rgba(255,255,255,.5)')+';cursor:pointer;transition:all .3s ease;';
    d.addEventListener('click',function(){ go(i); });
    dotEl.appendChild(d);
    dots.push(d);
  });
  function go(n){
    imgs[cur].style.display='none';
    dots[cur].style.width='8px'; dots[cur].style.background='rgba(255,255,255,.5)';
    cur=n;
    imgs[cur].style.display='block';
    imgs[cur].style.animation='none'; void imgs[cur].offsetWidth; imgs[cur].style.animation='fadeSlide .8s ease';
    dots[cur].style.width='24px'; dots[cur].style.background='#0b5cff';
  }
  setInterval(function(){ go((cur+1)%imgs.length); }, 3000);
})();
</script>
@endsection
