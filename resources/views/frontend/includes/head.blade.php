<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kadify — Invitations Made Effortless</title>
  <meta name="description" content="Kadify is Tanzania's leading digital invitation management company. Custom designs, RSVP tracking, smart scheduling and more.">

  <!-- Favicon -->
  <link rel="shortcut icon" href="assets/img/logo/kadify.jpeg" type="image/x-icon">

  <!-- Preconnect for performance -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <!-- CSS -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/fontawesome.css">
  <link rel="stylesheet" href="assets/css/magnific-popup.css">
  <link rel="stylesheet" href="assets/css/nice-select.css">
  <link rel="stylesheet" href="assets/css/slick-slider.css">
  <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
  <link rel="stylesheet" href="assets/css/aos.css">
  <link rel="stylesheet" href="assets/css/mobile-menu.css">
  <link rel="stylesheet" href="assets/css/utility.css">
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/kadify.css">

  <!-- jQuery (required by template plugins) -->
  <script src="assets/js/jquery-3-7-1.min.js"></script>
</head>
<body class="body2">

<!-- Scroll progress indicator -->
<div id="kd-progress"></div>

<!-- Preloader -->
<div id="kd-preloader">
  <img src="assets/img/logo/1.svg" alt="Kadify" class="kd-pre-logo">
  <div class="kd-pre-bar"><div class="kd-pre-fill"></div></div>
</div>

<!-- Back-to-top -->
<div class="paginacontainer">
  <div class="progress-wrap">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
      <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
    </svg>
  </div>
</div>

<!--===== HEADER ======-->
<header>
  <div id="vl-header-sticky" class="vl-header-area3 header-tranperent">
    <div class="container header3-bg">
      <div class="row align-items-center">

        <!-- Logo -->
        <div class="col-lg-2 col-md-6 col-6">
          <div class="vl-logo">
            <a href="/" style="display:inline-flex;align-items:center;text-decoration:none;">
              <div style="position:relative;display:inline-flex;align-items:center;justify-content:center;">
                <img src="assets/img/logo/1.svg" alt="Kadify Logo" fetchpriority="high"
                  style="height:65px;width:auto;position:relative;z-index:2;transition:transform .4s ease;"
                  onmouseover="this.style.transform='scale(1.06)'"
                  onmouseout="this.style.transform='scale(1)'">
                <div style="position:absolute;inset:0;background:rgba(37,99,235,.2);border-radius:9999px;filter:blur(18px);animation:pulse1 2.5s ease-in-out infinite;z-index:1;pointer-events:none;"></div>
              </div>
            </a>
          </div>
        </div>

        <!-- Desktop nav -->
        <div class="col-lg-7 d-none d-lg-block">
          <div class="vl-main-menu text-center">
            <nav class="vl-mobile-menu-active">
              <ul>
                <li><a href="/">Home</a></li>
                <li><a href="/about">About</a></li>
                <li><a href="/service">Our Services</a></li>
                <li><a href="/project">Projects</a></li>
                <li><a href="/contact">Contact</a></li>
              </ul>
            </nav>
          </div>
        </div>

        <!-- Social + hamburger -->
        <div class="col-lg-3 col-md-6 col-6">
          <div class="vl-header1-right d-none d-lg-flex">
            <div class="header3-social-wedget">
              <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
              <a href="https://www.instagram.com/kadify__?igsh=ZnplNzRkYW05cXB3" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
              <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
              <a href="#" aria-label="X / Twitter"><i class="fa-brands fa-x-twitter"></i></a>
            </div>
          </div>
          <div class="vl-header-action-item d-block d-lg-none">
            <button type="button" class="vl-offcanvas-toggle" aria-label="Open menu">
              <i class="fa-solid fa-bars-staggered"></i>
            </button>
          </div>
        </div>

      </div>
    </div>
  </div>
</header>
<!--===== HEADER END ======-->

<!--===== MOBILE OFF-CANVAS ======-->
<div class="vl-offcanvas vl-header-area3">
  <div class="vl-offcanvas-wrapper">
    <div class="vl-offcanvas-header d-flex justify-content-between align-items-center mb-90">
      <div class="vl-offcanvas-logo">
        <a href="/"><img src="assets/img/logo/1.svg" alt="Kadify" style="height:50px;width:auto;"></a>
      </div>
      <div class="vl-offcanvas-close">
        <button class="vl-offcanvas-close-toggle"><i class="fa-solid fa-xmark"></i></button>
      </div>
    </div>

    <div class="vl-offcanvas-menu d-lg-none mb-40">
      <nav>
        <ul style="list-style:none;padding:0;margin:0;">
          <li style="border-bottom:1px solid rgba(0,0,0,.07);"><a href="/" style="display:block;padding:12px 0;font-size:17px;font-weight:600;color:#0a0e1a;text-decoration:none;">Home</a></li>
          <li style="border-bottom:1px solid rgba(0,0,0,.07);"><a href="/about" style="display:block;padding:12px 0;font-size:17px;font-weight:600;color:#0a0e1a;text-decoration:none;">About</a></li>
          <li style="border-bottom:1px solid rgba(0,0,0,.07);"><a href="/service" style="display:block;padding:12px 0;font-size:17px;font-weight:600;color:#0a0e1a;text-decoration:none;">Our Services</a></li>
          <li style="border-bottom:1px solid rgba(0,0,0,.07);"><a href="/project" style="display:block;padding:12px 0;font-size:17px;font-weight:600;color:#0a0e1a;text-decoration:none;">Projects</a></li>
          <li><a href="/contact" style="display:block;padding:12px 0;font-size:17px;font-weight:600;color:#0b5cff;text-decoration:none;">Contact Us</a></li>
        </ul>
      </nav>
    </div>

    <div class="vl-offcanvas-info">
      <h4 class="black1 text-24 mb-30 leading-24 font-semibold">Contact Us</h4>
      <div class="single-contact flex align-items-center">
        <div class="icon"><img src="assets/img/icons/footer1-icon1.svg" alt="" loading="lazy"></div>
        <div class="text">
          <a href="tel:+255741389150" class="ml-10 gray2 inline-block p-10-0 text-18 leading-18 text _hover1 font-medium">+255 741 389 150</a>
        </div>
      </div>
      <div class="single-contact flex align-items-center mt-6">
        <div class="icon"><img src="assets/img/icons/footer1-icon2.svg" alt="" loading="lazy"></div>
        <div class="text">
          <span class="ml-10 gray2 inline-block p-10-0 text-18 leading-18 font-medium">Mbezi Beach, Dar es Salaam</span>
        </div>
      </div>
      <div class="single-contact flex align-items-center mt-6">
        <div class="icon"><img src="assets/img/icons/footer1-icon3.svg" alt="" loading="lazy"></div>
        <div class="text">
          <a href="mailto:infokadify@gmail.com" class="ml-10 gray2 inline-block p-10-0 text-18 leading-18 text _hover1 font-medium">infokadify@gmail.com</a>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="vl-offcanvas-overlay"></div>
<!--===== MOBILE OFF-CANVAS END ======-->

<style>
@keyframes pulse1 { 0%,100%{opacity:.6} 50%{opacity:1} }
@keyframes pulse2 { 0%,100%{opacity:.4} 50%{opacity:.8} }
</style>
