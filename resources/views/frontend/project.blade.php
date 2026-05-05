@extends('frontend.layout.app')

@section('content')
<main>

{{-- ===== PAGE HERO ===== --}}
<div class="kd-page-hero">
  <div class="container">
    <h1>Our Projects</h1>
    <div class="kd-breadcrumb">
      <a href="/">Home</a>
      <span class="kd-sep"><i class="fa-solid fa-chevron-right" style="font-size:11px;"></i></span>
      <span class="kd-active">Projects</span>
    </div>
  </div>
</div>
{{-- ===== PAGE HERO END ===== --}}

{{-- ===== EXPERIENCE CARDS ===== --}}
<div style="background:linear-gradient(135deg,#0a0e1a 0%,#152a57 60%,#0b5cff 100%);padding:80px 0;">
  <div class="container">
    <div class="text-center mb-50">
      <span style="color:#f5b800;font-size:15px;font-weight:700;text-transform:uppercase;letter-spacing:2px;display:block;margin-bottom:12px;">Our Track Record</span>
      <h2 style="color:#fff;font-size:clamp(28px,4vw,44px);font-weight:800;">Proven Experience &amp; Impact</h2>
      <p style="color:rgba(255,255,255,.65);font-size:16px;margin-top:10px;max-width:560px;margin-left:auto;margin-right:auto;">Over three years of creating memorable, perfectly managed events across Tanzania</p>
    </div>

    <div class="row gy-4">
      @php
        $experiences = [
          ['icon'=>'fa-church',            'title'=>'Church & Religious Events',       'desc'=>'For years we have partnered with churches to create elegant and organised event invitations. From Sunday services to special ceremonies, our tools made RSVPs and reminders seamless for congregations of all sizes.'],
          ['icon'=>'fa-rings-wedding',     'title'=>'Weddings & Private Celebrations', 'desc'=>'We have designed and managed wedding invitations that capture the love and personality of each couple. Clients trusted us to handle RSVPs, reminders, and beautiful templates for their most important day.'],
          ['icon'=>'fa-champagne-glasses', 'title'=>'Gala Dinners & Special Events',   'desc'=>'Kadify has elevated gala dinner events with sophisticated invitations and organised guest management. We help hosts impress attendees while keeping planning effortless and precise.'],
          ['icon'=>'fa-users',             'title'=>'Kitchen Parties & Social Gatherings','desc'=>'Our platform helped hosts create fun, engaging, and hassle-free invitations for intimate kitchen parties. We ensure every guest feels included with automated notifications and stylish designs.'],
          ['icon'=>'fa-plane-departure',   'title'=>'Send-Offs & Farewell Events',     'desc'=>'We have crafted thoughtful invitations for farewell events that celebrate meaningful transitions. Our clients rely on us to manage invites, reminders, and thank-you messages flawlessly.'],
          ['icon'=>'fa-building',          'title'=>'Corporate Events',                'desc'=>'From annual general meetings to product launches, we have supported Tanzanian businesses in running professionally managed, digitised event invitation campaigns that impress every attendee.'],
        ];
      @endphp

      @foreach($experiences as $i => $exp)
        <div class="col-lg-4 col-md-6 kd-reveal" style="transition-delay:{{ ($i % 3) * 0.1 }}s">
          <div class="kd-exp-card">
            <div class="kd-exp-icon"><i class="fa-solid {{ $exp['icon'] }}"></i></div>
            <h4>{{ $exp['title'] }}</h4>
            <p>{{ $exp['desc'] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
{{-- ===== EXPERIENCE CARDS END ===== --}}

{{-- ===== FULL GALLERY ===== --}}
<div class="sp" style="background:#f8fafc;">
  <div class="container">
    <div class="text-center mb-50">
      <span class="sub-title1 sec-bg2 rounded-6 p-8-12 text-18 leading-18 inline-block sub-text1 uppercase mb-16 font-medium">Our Portfolio</span>
      <h2 class="black1 text-44 sm:text-30 leading-44 font-semibold text-anime-style-3">
        Our Invitation Card Samples
      </h2>
      <p class="gray1 mt-12 text-18" style="max-width:500px;margin-left:auto;margin-right:auto;">
        A showcase of the beautiful, custom invitation designs we have created for real events
      </p>
    </div>

    <div class="kd-gallery">
      @php
        $gallery = [
          ['file'=>'A.jpg',     'label'=>'Wedding Invitation'],
          ['file'=>'KKKT.jpg',  'label'=>'Church Event'],
          ['file'=>'W.jpeg',    'label'=>'Wedding Card'],
          ['file'=>'4.jpeg',    'label'=>'Social Event'],
          ['file'=>'26.jpeg',   'label'=>'Gala Dinner'],
          ['file'=>'6.jpeg',    'label'=>'Kitchen Party'],
          ['file'=>'7.jpeg',    'label'=>'Corporate Event'],
          ['file'=>'8.jpeg',    'label'=>'Birthday Celebration'],
          ['file'=>'9.jpeg',    'label'=>'Religious Ceremony'],
          ['file'=>'10.jpeg',   'label'=>'Send-Off Party'],
          ['file'=>'11.jpeg',   'label'=>'Anniversary'],
          ['file'=>'12.jpeg',   'label'=>'Farewell Event'],
          ['file'=>'13.jpeg',   'label'=>'Special Occasion'],
          ['file'=>'14.jpeg',   'label'=>'Private Gathering'],
          ['file'=>'15.jpeg',   'label'=>'Wedding Reception'],
          ['file'=>'16.jpeg',   'label'=>'Charity Event'],
          ['file'=>'17.jpeg',   'label'=>'Corporate Launch'],
          ['file'=>'18.jpeg',   'label'=>'Community Event'],
          ['file'=>'19.jpeg',   'label'=>'Cultural Celebration'],
          ['file'=>'20.jpeg',   'label'=>'Award Ceremony'],
          ['file'=>'B.jpeg',    'label'=>'Custom Design'],
          ['file'=>'p.jpeg',    'label'=>'Event Sample'],
        ];
      @endphp

      @foreach($gallery as $item)
        <div class="kd-gallery-item kd-reveal">
          <a href="assets/img/service/{{ $item['file'] }}" title="{{ $item['label'] }}">
            <img src="assets/img/service/{{ $item['file'] }}" alt="Kadify — {{ $item['label'] }}" loading="lazy">
            <div class="kd-gallery-overlay">
              <span><i class="fa-solid fa-expand"></i> {{ $item['label'] }}</span>
            </div>
          </a>
        </div>
      @endforeach
    </div>

    <div class="text-center mt-50">
      <a href="contact" class="theme-btn1">
        <span class="text">Commission Your Design</span>
      </a>
    </div>
  </div>
</div>
{{-- ===== FULL GALLERY END ===== --}}

{{-- ===== CTA ===== --}}
<div style="background:linear-gradient(135deg,#0a0e1a 0%,#152a57 55%,#0b5cff 100%);padding:64px 0;text-align:center;">
  <div class="container">
    <h2 style="color:#fff;font-size:clamp(26px,4vw,40px);font-weight:800;margin-bottom:14px;">Want a Custom Invitation for Your Event?</h2>
    <p style="color:rgba(255,255,255,.72);font-size:17px;max-width:520px;margin:0 auto 32px;">
      Contact us today and let us design the perfect invitation for your celebration.
    </p>
    <a href="contact" style="display:inline-flex;align-items:center;gap:10px;background:#f5b800;color:#0a0e1a;padding:15px 34px;border-radius:99px;font-weight:700;font-size:16px;text-decoration:none;" onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
      <i class="fa-solid fa-paper-plane"></i> Start Your Order
    </a>
  </div>
</div>
{{-- ===== CTA END ===== --}}

</main>
@endsection
