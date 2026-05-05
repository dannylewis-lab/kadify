@extends('frontend.layout.app')

@section('content')
<main>

{{-- ===== PAGE HERO ===== --}}
<div class="kd-page-hero">
  <div class="container">
    <h1>About Kadify</h1>
    <div class="kd-breadcrumb">
      <a href="/">Home</a>
      <span class="kd-sep"><i class="fa-solid fa-chevron-right" style="font-size:11px;"></i></span>
      <span class="kd-active">About Us</span>
    </div>
  </div>
</div>
{{-- ===== PAGE HERO END ===== --}}

{{-- ===== WHO WE ARE ===== --}}
<div class="about5 sp">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-5">
        <div class="kd-dual-img kd-reveal">
          <div class="kd-dual-img-main">
            <img src="assets/img/about/l.JPG" alt="Kadify team" loading="lazy">
          </div>
          <div class="kd-dual-img-accent">
            <img src="assets/img/about/11.JPG" alt="Kadify work" loading="lazy">
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="heading5 ml-80 md:ml-0 sm:ml-0 md:mt-30 sm:mt-30">
          <span data-aos="fade-left" data-aos-duration="800" class="sub-title5">Who We Are</span>
          <h2 class="black3 text-44 sm:text-30 md:text-30 leading-52 md:leading-36 sm:leading-36 font-semibold text-anime-style-3">
            Kadify — Your Ultimate Partner in Beautiful, Effortless Invitations
          </h2>
          <p data-aos="fade-left" data-aos-duration="1000" class="text-18 leading-26 font-medium gray3 mt-16">
            Kadify is more than a service — it's a seamless experience that turns ordinary invites into lasting memories. By blending creativity, technology, and user-friendly design, we make celebrating special moments simple, elegant, and unforgettable for both hosts and guests alike.
          </p>
          <div class="button mt-40" data-aos="fade-left" data-aos-duration="1000">
            <a class="theme-btn6" href="contact">
              <span class="text">Contact With Us</span>
              <span class="arrow-all"><span class="arrow1"><i class="fa-regular fa-arrow-right"></i></span><span class="arrow2"><i class="fa-regular fa-arrow-right"></i></span></span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- ===== WHO WE ARE END ===== --}}

{{-- ===== STATS ===== --}}
<div class="kd-stats">
  <div class="container">
    <div class="row text-center">
      <div class="col-6 col-md-3 kd-reveal">
        <div class="kd-stat">
          <span class="kd-stat-num"><span class="kd-count" data-target="500" data-suffix="+">0+</span></span>
          <span class="kd-stat-lbl">Events Managed</span>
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
          <span class="kd-stat-lbl">Happy Clients</span>
        </div>
      </div>
      <div class="col-6 col-md-3 kd-reveal kd-reveal-delay-3">
        <div class="kd-stat">
          <span class="kd-stat-num"><span class="kd-count" data-target="3" data-suffix=" Yrs">0 Yrs</span></span>
          <span class="kd-stat-lbl">In Business</span>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- ===== STATS END ===== --}}

{{-- ===== VISION ===== --}}
<div class="about-page-advicx sp">
  <div class="container">
    <div class="row align-items-center gy-5">

      <div class="col-lg-6">
        <div class="heading1 _relative z-3">
          <span data-aos="fade-left" data-aos-duration="900" class="sub-title1 sec-bg2 rounded-6 p-8-12 text-18 leading-18 inline-block sub-text1 uppercase mb-20 font-medium">Our Vision</span>
          <h2 class="black1 text-44 sm:text-30 md:text-30 leading-44 font-semibold text-anime-style-3">
            Invitations Made Effortless
          </h2>
          <p class="mt-16 text-18 leading-26 font-medium gray1">
            We envision a world where sending invitations is simple, elegant, and stress-free. Every event — from intimate gatherings to grand celebrations — should be effortlessly announced.
          </p>
          <p class="mt-16 text-18 leading-26 font-medium gray1">
            Through smart tools and beautiful templates, we simplify the entire process. At Kadify, effortless invitations mean more time for joy, connection, and celebration.
          </p>
          <div class="kd-vision-quote kd-reveal">
            "At Kadify, we make every invitation effortless — turning planning into a seamless and joyful experience."
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="kd-dual-img kd-reveal kd-reveal-delay-2">
          <div class="kd-dual-img-main">
            <img src="assets/img/about/x.jpg" alt="Kadify vision" loading="lazy">
          </div>
          <div class="kd-dual-img-accent">
            <img src="assets/img/about/about-page-advicx-image2.png" alt="Kadify work" loading="lazy">
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
{{-- ===== VISION END ===== --}}

{{-- ===== CTA ===== --}}
<div class="cta3 bg-cover" style="background-image:url(assets/img/bg/cta3-bg.jpg);">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9 text-center">
        <div class="heading-w">
          <p class="text-18 leading-26 font-medium gray5 mt-16">
            We create stunning, customizable invitations that capture the essence of your events. Our platform handles RSVPs, reminders, and thank-you messages seamlessly.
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
            <img src="assets/img/about/11.JPG" alt="Why Choose Kadify" loading="lazy">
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
            This Is Why You Should Choose Kadify
          </h2>
          <p data-aos="fade-left" data-aos-duration="800" class="mt-16 text-18 leading-26 font-medium gray1">
            We craft invitations that capture your style and make every guest feel special. With precision, elegance, and care, we turn every event into a memorable experience.
          </p>

          <div class="mt-28 kd-reveal">
            @php $whyItems = [
              ['icon'=>'fa-palette',            'title'=>'Custom Designs',         'desc'=>'Tailored to your event theme and personality.'],
              ['icon'=>'fa-paper-plane',         'title'=>'Instant Delivery',       'desc'=>'SMS and WhatsApp delivery in seconds.'],
              ['icon'=>'fa-list-check',          'title'=>'Real-Time RSVP',         'desc'=>'Track every response as it comes in.'],
              ['icon'=>'fa-bell',                'title'=>'Automated Reminders',    'desc'=>'Guests never miss your event date.'],
              ['icon'=>'fa-hand-holding-dollar', 'title'=>'Pledge Collection',      'desc'=>'Secure, tracked contributions from guests.'],
              ['icon'=>'fa-chart-line',          'title'=>'Insightful Analytics',   'desc'=>'Understand engagement and event success.'],
            ]; @endphp
            @foreach($whyItems as $item)
              <div class="kd-why-item">
                <div class="kd-wi-icon"><i class="fa-solid {{ $item['icon'] }}"></i></div>
                <div>
                  <h6>{{ $item['title'] }}</h6>
                  <p>{{ $item['desc'] }}</p>
                </div>
              </div>
            @endforeach
          </div>

          <div class="mt-34" data-aos="fade-left" data-aos-duration="900">
            <a class="theme-btn1" href="contact">
              <span class="text">Partner With Us</span>
              <span class="arrow-all"><span class="arrow1"><i class="fa-regular fa-arrow-right"></i></span><span class="arrow2"><i class="fa-regular fa-arrow-right"></i></span></span>
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
{{-- ===== WHY CHOOSE US END ===== --}}

{{-- ===== CORE VALUES ===== --}}
<div class="service-page-sec1 sp" style="background:#f8fafc;">
  <div class="container">
    <div class="text-center mb-50">
      <span class="sub-title1 sec-bg2 rounded-6 p-8-12 text-18 leading-18 inline-block sub-text1 uppercase mb-16 font-medium">Core Values</span>
      <h2 class="black1 text-44 sm:text-30 md:text-30 leading-44 font-semibold">Our Core Values Guide Everything We Do</h2>
    </div>
    <div class="row gy-4">
      @php $values = [
        ['icon'=>'fa-star',          'num'=>'01','title'=>'Excellence',      'desc'=>'Every invitation we produce meets the highest standards of design and clarity.'],
        ['icon'=>'fa-bolt',          'num'=>'02','title'=>'Innovation',       'desc'=>'We continuously evolve our tools to offer smarter, faster solutions.'],
        ['icon'=>'fa-heart',         'num'=>'03','title'=>'Personal Care',    'desc'=>'Every client and event is treated with individual attention and dedication.'],
        ['icon'=>'fa-shield-halved', 'num'=>'04','title'=>'Reliability',      'desc'=>'Deadlines are sacred — we deliver on time, every time.'],
        ['icon'=>'fa-handshake',     'num'=>'05','title'=>'Integrity',        'desc'=>'Transparent pricing, honest communication, no hidden surprises.'],
        ['icon'=>'fa-earth-africa',  'num'=>'06','title'=>'Tanzanian Pride',  'desc'=>'Proudly local. We celebrate our culture in every design.'],
      ]; @endphp
      @foreach($values as $v)
        <div class="col-lg-4 col-md-6 kd-reveal" style="transition-delay:{{ ($loop->index % 3) * 0.1 }}s">
          <div class="kd-svc-card">
            <div class="kd-svc-icon"><i class="fa-solid {{ $v['icon'] }}"></i></div>
            <h4>{{ $v['title'] }}</h4>
            <p>{{ $v['desc'] }}</p>
            <div class="kd-svc-num">{{ $v['num'] }}</div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
{{-- ===== CORE VALUES END ===== --}}

{{-- ===== TESTIMONIALS ===== --}}
<div class="sp">
  <div class="container">
    <div class="text-center mb-50 kd-reveal">
      <span class="sub-title1 sec-bg2 rounded-6 p-8-12 text-18 leading-18 inline-block sub-text1 uppercase mb-16 font-medium">
        <i class="fa-solid fa-quote-left"></i>&nbsp; Client Stories
      </span>
      <h2 class="black1 text-44 sm:text-30 leading-44 font-semibold text-anime-style-3">
        Trusted by Hundreds of Happy Clients
      </h2>
      <p class="gray1 mt-12 text-18" style="max-width:480px;margin-left:auto;margin-right:auto;">
        Our work speaks through the experiences of the people and organisations we serve.
      </p>
    </div>
    <div class="kd-testi-track">
      <div class="kd-testi-card kd-reveal">
        <div class="kd-testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p class="kd-testi-quote">Kadify transformed our kitchen party into something truly special. Every guest received a beautiful personalised invitation and our RSVP list was perfectly organised.</p>
        <div class="kd-testi-author">
          <div class="kd-testi-avatar">F</div>
          <div>
            <p class="kd-testi-name">Fatuma Hassan</p>
            <p class="kd-testi-role">Kitchen Party — Dar es Salaam</p>
          </div>
        </div>
      </div>
      <div class="kd-testi-card kd-reveal kd-reveal-delay-1">
        <div class="kd-testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p class="kd-testi-quote">As an event organiser I've worked with many vendors, but Kadify stands apart. Their professionalism, attention to detail, and turnaround time are unmatched in Tanzania.</p>
        <div class="kd-testi-author">
          <div class="kd-testi-avatar">J</div>
          <div>
            <p class="kd-testi-name">Joseph Mwangi</p>
            <p class="kd-testi-role">Event Organiser — Arusha</p>
          </div>
        </div>
      </div>
      <div class="kd-testi-card kd-reveal kd-reveal-delay-2">
        <div class="kd-testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p class="kd-testi-quote">We used Kadify for our company's annual gala. The send-off invitations were elegant, professional, and our guests were genuinely impressed. We'll be returning clients for life.</p>
        <div class="kd-testi-author">
          <div class="kd-testi-avatar">C</div>
          <div>
            <p class="kd-testi-name">Coastal Enterprises Ltd</p>
            <p class="kd-testi-role">Corporate Gala — Dar es Salaam</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- ===== TESTIMONIALS END ===== --}}

</main>
@endsection
