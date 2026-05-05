@extends('frontend.layout.app')
@section('content')
<main>

{{-- ===== PAGE HERO ===== --}}
<div class="kd-page-hero">
  <div class="container">
    <h1>Our Services</h1>
    <div class="kd-breadcrumb">
      <a href="/">Home</a>
      <span class="kd-sep"><i class="fa-solid fa-chevron-right" style="font-size:11px;"></i></span>
      <span class="kd-active">Services</span>
    </div>
  </div>
</div>
{{-- ===== PAGE HERO END ===== --}}

{{-- ===== INTRO ===== --}}
<div style="background:#f8fafc;padding:64px 0;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <span class="sub-title4" style="color:#152a57;font-size:15px;font-weight:700;text-transform:uppercase;letter-spacing:2px;display:block;margin-bottom:12px;">Digital Event Invitations</span>
        <h2 class="text-44 sm:text-30 leading-52 font-semibold text-anime-style-3" style="color:#152a57;">Automated, Faster, Easy</h2>
        <p class="gray1 mt-20 text-18" style="max-width:600px;margin-left:auto;margin-right:auto;">
          We create the unforgettable event memories that are easily achieved with your loved ones. Every service is designed to remove friction and add delight.
        </p>
      </div>
    </div>
  </div>
</div>
{{-- ===== INTRO END ===== --}}

{{-- ===== SERVICE CARDS ===== --}}
<div class="sp">
  <div class="container">
    <div class="row gy-4">

      @php
        $services = [
          [
            'icon'  => 'fa-palette',
            'num'   => '01',
            'title' => 'Custom Invitation Design',
            'desc'  => 'We craft invitations that perfectly reflect your style, theme, and personality. From elegant wedding cards to vibrant party invites, every design is tailored to your event. Our designers focus on aesthetics and clarity to make your invitation unforgettable. With Kadify, you can customize colors, fonts, and layouts effortlessly.',
          ],
          [
            'icon'  => 'fa-list-check',
            'num'   => '02',
            'title' => 'RSVP Tracking & Management',
            'desc'  => 'Never lose track of your guest list again. Kadify allows you to manage RSVPs in real-time, keeping your events organised. Automated reminders ensure guests confirm attendance on time. Track responses, dietary needs, and special requests all in one place.',
          ],
          [
            'icon'  => 'fa-bell',
            'num'   => '03',
            'title' => 'Automated Reminders & Thank-You Messages',
            'desc'  => 'Kadify sends reminders about upcoming events automatically, reducing no-shows. After the event, personalised thank-you messages are sent to leave a lasting impression. Your guests will feel valued, appreciated, and more likely to attend future events.',
          ],
          [
            'icon'  => 'fa-calendar-check',
            'num'   => '04',
            'title' => 'Event Scheduling & Planning Tools',
            'desc'  => 'Our intelligent tools help you pick the best dates and times for your events. Conflict detection ensures your schedule runs smoothly without overlaps. Kadify offers reminders and notifications to keep everyone on track from start to finish.',
          ],
          [
            'icon'  => 'fa-chart-line',
            'num'   => '05',
            'title' => 'Analytics & Insights',
            'desc'  => 'We provide real-time analytics to understand guest engagement and event success. Track RSVPs, attendance, and contributions to measure ROI effectively. Our dashboard offers clear insights into which invitations and designs work best.',
          ],
          [
            'icon'  => 'fa-hand-holding-dollar',
            'num'   => '06',
            'title' => 'Pledge Collection & Donations',
            'desc'  => 'Kadify streamlines collection of contributions for fundraising or gift-giving events. Customisable forms and secure payment options make pledging easy for guests. All transactions are tracked and recorded for transparency and convenience.',
          ],
          [
            'icon'  => 'fa-paper-plane',
            'num'   => '07',
            'title' => 'Digital Invitation Delivery',
            'desc'  => 'Instantly share invitations via SMS and WhatsApp to reach every guest wherever they are. Track delivery and open rates to ensure no invite goes unseen. Give your guests a beautiful, modern invitation experience on any device.',
          ],
          [
            'icon'  => 'fa-users',
            'num'   => '08',
            'title' => 'Corporate & Social Events',
            'desc'  => 'We handle invitations for professional corporate events and social celebrations like weddings, send-offs, and kitchen parties — organised, digitised, and memorable. Impress your stakeholders and loved ones alike.',
          ],
          [
            'icon'  => 'fa-person-booth',
            'num'   => '09',
            'title' => 'Protocol (Itifaki) & Ushers',
            'desc'  => 'Professional event protocol management and trained ushers ensure your event runs with elegance and order. From seating arrangements to VIP handling, we manage every detail so you can focus on enjoying your celebration.',
          ],
        ];
      @endphp

      @foreach($services as $i => $svc)
        <div class="col-lg-4 col-md-6 kd-reveal" style="transition-delay:{{ ($i % 3) * 0.09 }}s">
          <div class="kd-svc-card">
            <div class="kd-svc-icon"><i class="fa-solid {{ $svc['icon'] }}"></i></div>
            <h4>{{ $svc['title'] }}</h4>
            <p>{{ $svc['desc'] }}</p>
            <div class="kd-svc-num">{{ $svc['num'] }}</div>
          </div>
        </div>
      @endforeach

    </div>
  </div>
</div>
{{-- ===== SERVICE CARDS END ===== --}}

{{-- ===== FAQ ===== --}}
<div class="sp" style="background:#f8fafc;">
  <div class="container">
    <div class="row justify-content-center mb-50">
      <div class="col-lg-7 text-center kd-reveal">
        <span class="sub-title1 sec-bg2 rounded-6 p-8-12 text-18 leading-18 inline-block sub-text1 uppercase mb-16 font-medium">
          <i class="fa-solid fa-circle-question"></i>&nbsp; FAQ
        </span>
        <h2 class="black1 text-44 sm:text-30 leading-44 font-semibold text-anime-style-3">
          Frequently Asked Questions
        </h2>
        <p class="gray1 mt-12 text-18">Everything you need to know before getting started with Kadify.</p>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="kd-faq kd-reveal">

          <div class="kd-faq-item kd-open">
            <div class="kd-faq-q">
              <h6>How long does it take to design an invitation?</h6>
              <span class="kd-faq-icon"><i class="fa-solid fa-plus"></i></span>
            </div>
            <div class="kd-faq-a">
              <p>Most invitation designs are ready within 24–48 hours. For complex or high-volume orders, we work with you to agree on a timeline that meets your event date comfortably.</p>
            </div>
          </div>

          <div class="kd-faq-item">
            <div class="kd-faq-q">
              <h6>How are the invitations delivered to guests?</h6>
              <span class="kd-faq-icon"><i class="fa-solid fa-plus"></i></span>
            </div>
            <div class="kd-faq-a">
              <p>We deliver digital invitations via WhatsApp and SMS, reaching every guest on their phone instantly. You can also share a direct link for online RSVPs. Physical printing is available on request.</p>
            </div>
          </div>

          <div class="kd-faq-item">
            <div class="kd-faq-q">
              <h6>Can I track who has confirmed attendance?</h6>
              <span class="kd-faq-icon"><i class="fa-solid fa-plus"></i></span>
            </div>
            <div class="kd-faq-a">
              <p>Yes. Our RSVP tracking system gives you a real-time list of confirmations, declines, and pending responses. You can export the guest list at any time for event planning.</p>
            </div>
          </div>

          <div class="kd-faq-item">
            <div class="kd-faq-q">
              <h6>Do you handle both private and corporate events?</h6>
              <span class="kd-faq-icon"><i class="fa-solid fa-plus"></i></span>
            </div>
            <div class="kd-faq-a">
              <p>Absolutely. We manage everything from intimate kitchen parties and weddings to large-scale corporate launches, gala dinners, and annual general meetings. Every event gets the same attention to detail.</p>
            </div>
          </div>

          <div class="kd-faq-item">
            <div class="kd-faq-q">
              <h6>What makes Kadify different from generic design tools?</h6>
              <span class="kd-faq-icon"><i class="fa-solid fa-plus"></i></span>
            </div>
            <div class="kd-faq-a">
              <p>Kadify is a full-service solution — we don't just hand you a template. Our team designs, delivers, tracks, and follows up on your behalf. We understand Tanzanian culture and event traditions, ensuring every invitation feels authentic and personal.</p>
            </div>
          </div>

          <div class="kd-faq-item">
            <div class="kd-faq-q">
              <h6>How do I get started?</h6>
              <span class="kd-faq-icon"><i class="fa-solid fa-plus"></i></span>
            </div>
            <div class="kd-faq-a">
              <p>Simply contact us via WhatsApp, call, or the contact form. Tell us about your event and we'll guide you through the process. Getting started takes just a few minutes.</p>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
{{-- ===== FAQ END ===== --}}

{{-- ===== CTA ===== --}}
<div style="background:linear-gradient(135deg,#0a0e1a 0%,#152a57 55%,#0b5cff 100%);padding:80px 0;text-align:center;">
  <div class="container">
    <h2 style="color:#fff;font-size:clamp(28px,4vw,42px);font-weight:800;margin-bottom:16px;">Ready to Make Your Event Unforgettable?</h2>
    <p style="color:rgba(255,255,255,.72);font-size:17px;max-width:560px;margin:0 auto 36px;">
      Let Kadify handle every detail of your invitation journey — from design to delivery to follow-up.
    </p>
    <div style="display:flex;flex-wrap:wrap;gap:16px;justify-content:center;">
      <a href="contact" style="display:inline-flex;align-items:center;gap:10px;background:#f5b800;color:#0a0e1a;padding:15px 34px;border-radius:99px;font-weight:700;font-size:16px;text-decoration:none;transition:opacity .3s ease;" onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
        <i class="fa-solid fa-envelope"></i> Get In Touch
      </a>
      <a href="project" style="display:inline-flex;align-items:center;gap:10px;color:#fff;padding:15px 34px;border-radius:99px;font-weight:700;font-size:16px;text-decoration:none;border:2px solid rgba(255,255,255,.35);transition:all .3s ease;" onmouseover="this.style.background='rgba(255,255,255,.1)'" onmouseout="this.style.background='transparent'">
        <i class="fa-regular fa-images"></i> View Projects
      </a>
    </div>
  </div>
</div>
{{-- ===== CTA END ===== --}}

</main>
@endsection
