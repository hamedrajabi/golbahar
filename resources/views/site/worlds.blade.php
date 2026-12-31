<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="دنیای گل‌بهار؛ سفریدی از اقامتگاه‌های بوم‌گردی، باغ چای، مزرعه برنج و محصولات ارگانیک — تجربه‌ای ناب در دل طبیعت گیلان.">
  <meta name="keywords" content="دنیای گل بهار, اقامتگاه, باغ چای سوا, مزرعه برنج, بوم‌گردی گیلان">
  <link rel="canonical" href="{{ url('/worlds') }}">
  <meta property="og:title" content="دنیای گل‌بهار | تجربه ناب در دل طبیعت" />
  <meta property="og:description" content="اقامتگاه‌های بوم‌گردی، باغ چای و مزرعه برنج؛ دنیای گل‌بهار در دل طبیعت گیلان." />
  <meta property="og:url" content="{{ url('/worlds') }}" />
  <meta property="og:image" content="https://golbahar.net/images/product_rice/banner.jpg" />
  <meta property="og:type" content="website" />
  <meta property="og:locale" content="fa" />
  <meta name="twitter:card" content="summary_large_image">
  <title>دنیای گل‌بهار | اقامتگاه‌ها، باغ چای و مزرعه</title>

  <!-- Favicons -->
  <link href="assets/img/favicon_m.png" rel="icon">
  <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">

  <style>
    /* ===== پالت هماهنگ با صفحه اصلی ===== */
    :root {
      --wld-green-deep: #1e3325;
      --wld-green: #2f4a38;
      --wld-cream: #f7f4ec;
      --wld-sand: #e3dccb;
      --wld-clay: #a9906b;
      --wld-text: #4a4f45;
      --wld-text-light: #7c8074;
    }

    nav.navbar ul.nav>li>a {
      padding: 10px 15px !important;
    }

    /* ===== تاپ‌بار (طبق طرح) ===== */
    .wld-topbar {
      background: #f2ede0;
      border-bottom: 1px solid #e5decb;
      padding: 12px 0;
    }

    .wld-topbar .brand img {
      height: 54px;
      display: block;
    }

    .wld-topbar .topbar-info {
      display: flex;
      align-items: center;
      gap: 28px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .wld-topbar .topbar-info span,
    .wld-topbar .topbar-info a {
      color: #3d4a3d;
      font-size: 0.9rem;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
    }

    .wld-topbar .topbar-info i {
      color: var(--wld-clay);
    }

    .wld-topbar .topbar-info .phone {
      direction: ltr;
      font-weight: 700;
      color: var(--wld-green-deep);
    }

    .wld-topbar .socials {
      display: flex;
      align-items: center;
      gap: 8px;
      justify-content: flex-end;
    }

    .wld-topbar .socials a {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: #fff;
      border: 1px solid #e0d8c3;
      color: var(--wld-green);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 0.95rem;
      transition: all 0.25s ease;
    }

    .wld-topbar .socials a:hover {
      background: var(--wld-green-deep);
      color: #fff;
      border-color: var(--wld-green-deep);
      transform: translateY(-3px);
    }

    .wld-topbar .socials .ble_path {
      fill: var(--wld-green);
      transition: fill 0.25s ease;
    }

    .wld-topbar .socials a:hover .ble_path {
      fill: #fff;
    }

    /* ===== نوار منو (سفید وسط‌چین طبق طرح) ===== */
    .wld-nav {
      background: #fff !important;
      box-shadow: 0 6px 24px rgba(30, 51, 37, 0.07);
      margin-top: 0;
      min-height: 64px;
    }

    .wld-nav .navbar-collapse {
      justify-content: center;
    }

    .wld-nav ul.nav {
      margin: 0 auto;
      float: none;
    }

    .wld-nav ul.nav>li>a {
      color: var(--wld-green-deep) !important;
      font-weight: 600;
      font-size: 0.98rem;
    }

    .wld-nav ul.nav>li>a:hover,
    .wld-nav ul.nav>li.active>a {
      color: var(--wld-clay) !important;
    }

    .wld-nav .dropdown-menu {
      background: #fff;
      border: 1px solid #ece7d8;
      border-radius: 12px;
      box-shadow: 0 18px 45px rgba(30, 51, 37, 0.14);
      padding: 10px;
      min-width: 220px;
    }

    .wld-nav .dropdown-menu li a {
      color: var(--wld-green-deep) !important;
      border-radius: 8px;
      padding: 10px 14px;
    }

    .wld-nav .dropdown-menu li a:hover {
      background: var(--wld-cream);
      color: var(--wld-clay) !important;
    }

    /* ===== هیرو (طبق طرح: نقاشی چپ، متن راست) ===== */
    .wld-hero {
      background: #f4f1e6;
      overflow: hidden;
    }

    .wld-hero .hero-art {
      position: relative;
      min-height: 420px;
      height: 100%;
    }

    .wld-hero .hero-art img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: left bottom;
    }

    .wld-hero .hero-copy {
      padding: 60px 30px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      height: 100%;
    }

    .wld-hero .hero-brand {
      display: flex;
      align-items: flex-start;
      gap: 4px;
      margin-bottom: 6px;
    }

    .wld-hero .hero-brand h1 {
      color: var(--wld-green-deep);
      font-weight: 800;
      font-size: clamp(2.6rem, 5vw, 4rem);
      line-height: 1;
      margin: 0;
    }

    .wld-hero .hero-brand .leaf {
      font-size: 1.6rem;
      color: #4c7a3f;
      transform: rotate(-25deg);
      margin-top: -6px;
    }

    .wld-hero .hero-sub {
      color: var(--wld-clay);
      font-weight: 700;
      font-size: 1rem;
      letter-spacing: 0.5px;
      margin-bottom: 22px;
    }

    .wld-hero .hero-title {
      color: var(--wld-green);
      font-weight: 800;
      font-size: clamp(1.7rem, 3.4vw, 2.6rem);
      line-height: 1.5;
      margin-bottom: 20px;
    }

    .wld-hero .hero-desc {
      color: var(--wld-text);
      font-size: 1rem;
      line-height: 2.1;
      margin-bottom: 30px;
      max-width: 420px;
    }

    .wld-hero .hero-btn {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      align-self: flex-start;
      background: var(--wld-green);
      color: #fff;
      font-weight: 700;
      font-size: 1rem;
      padding: 15px 36px;
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 10px 26px rgba(47, 74, 56, 0.28);
    }

    .wld-hero .hero-btn:hover {
      background: var(--wld-green-deep);
      color: #fff;
      transform: translateY(-3px);
      box-shadow: 0 16px 34px rgba(30, 51, 37, 0.35);
    }

    .wld-hero .hero-btn i {
      transition: transform 0.3s ease;
    }

    .wld-hero .hero-btn:hover i {
      transform: translateX(-5px);
    }

    @media (max-width: 991px) {
      .wld-hero .hero-copy {
        padding: 40px 24px 50px;
      }

      .wld-hero .hero-art {
        min-height: 300px;
      }

      .wld-hero .hero-art img {
        position: relative;
      }
    }

    /* ===== کارت‌ها ===== */
    .wld-cards-area {
      background: var(--wld-cream);
      padding: 90px 0;
    }

    .wld-card {
      background: #fff;
      border-radius: 18px;
      overflow: hidden;
      height: 100%;
      position: relative;
      display: flex;
      flex-direction: column;
      transition: all 0.4s ease;
      box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
      margin-bottom: 30px;
    }

    .wld-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 24px 50px rgba(30, 51, 37, 0.14);
    }

    .wld-card .thumb {
      position: relative;
      overflow: hidden;
    }

    .wld-card .thumb img {
      width: 100%;
      height: 230px;
      object-fit: cover;
      transition: transform 0.7s ease;
      display: block;
    }

    .wld-card:hover .thumb img {
      transform: scale(1.07);
    }

    .wld-card .info {
      padding: 24px 26px 30px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .wld-card .info h4 {
      color: var(--wld-green-deep);
      font-weight: 700;
      font-size: 1.25rem;
      margin-bottom: 12px;
    }

    .wld-card .info h4 span {
      color: var(--wld-clay);
    }

    .wld-card .info p {
      color: var(--wld-text);
      font-size: 0.92rem;
      line-height: 1.9;
      text-align: justify;
      margin-bottom: 0;
      flex: 1;
    }

    .wld-card .go-link {
      position: absolute;
      bottom: 14px;
      left: 16px;
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: var(--wld-sand);
      color: var(--wld-green-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .wld-card:hover .go-link {
      background: var(--wld-green-deep);
      color: #fff;
    }

    /* ===== بخش نمایشی بزرگ (تصویر + متن) ===== */
    .wld-feature {
      padding: 90px 0;
      overflow: hidden;
    }

    .wld-feature.tinted {
      background: #fff;
    }

    .wld-feature.plain {
      background: var(--wld-cream);
    }

    .wld-feature .eyebrow {
      display: inline-block;
      font-size: 0.9rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--wld-clay);
      margin-bottom: 10px;
    }

    .wld-feature .big-title {
      color: var(--wld-green-deep);
      font-size: clamp(2.8rem, 7vw, 5rem);
      font-weight: 800;
      line-height: 1.15;
      margin-bottom: 22px;
      letter-spacing: -1px;
    }

    .wld-feature .lead {
      color: var(--wld-text);
      font-size: 1.05rem;
      line-height: 2.1;
      text-align: justify;
      margin-bottom: 28px;
      max-width: 520px;
    }

    .wld-feature .more {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      color: var(--wld-green-deep);
      font-weight: 700;
      text-decoration: none;
      padding-bottom: 6px;
      border-bottom: 2px solid var(--wld-green-deep);
      transition: all .3s ease;
    }

    .wld-feature .more:hover {
      color: var(--wld-clay);
      border-color: var(--wld-clay);
    }

    .wld-feature .feature-img {
      position: relative;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 24px 60px rgba(30, 51, 37, 0.18);
    }

    .wld-feature .feature-img img {
      width: 100%;
      height: 480px;
      object-fit: cover;
      display: block;
      transition: transform 0.9s ease;
    }

    .wld-feature .feature-img:hover img {
      transform: scale(1.04);
    }

    .wld-feature .feature-img .frame {
      position: absolute;
      inset: 14px;
      border: 1px solid rgba(247, 244, 236, 0.55);
      border-radius: 12px;
      pointer-events: none;
    }

    /* ===== بخش تیره داستان تولیدات ===== */
    .wld-story {
      background: var(--wld-green-deep);
      color: #fff;
      padding: 90px 0;
      position: relative;
      overflow: hidden;
    }

    .wld-story::before {
      content: '';
      position: absolute;
      top: -160px;
      inset-inline-start: -160px;
      width: 460px;
      height: 460px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(227, 220, 203, 0.08), transparent 70%);
    }

    .wld-story h2 {
      color: #fff;
      font-size: clamp(1.6rem, 3.2vw, 2.4rem);
      font-weight: 800;
      margin-bottom: 20px;
    }

    .wld-story p {
      color: rgba(255, 255, 255, 0.82);
      line-height: 2.1;
      text-align: justify;
      margin-bottom: 16px;
    }

    .wld-story ul {
      list-style: none;
      padding: 0;
      margin: 28px 0 0;
    }

    .wld-story ul li {
      display: flex;
      align-items: center;
      gap: 12px;
      font-weight: 700;
      margin-bottom: 14px;
      color: #fff;
    }

    .wld-story ul li img {
      width: 26px;
    }

    /* ===== افکت ظاهر شدن ===== */
    .reveal {
      opacity: 0;
      transform: translateY(50px);
      transition: opacity 0.9s ease, transform 0.9s ease;
    }

    .reveal.revealed {
      opacity: 1;
      transform: translateY(0);
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 768px) {

      .wld-cards-area,
      .wld-feature,
      .wld-story {
        padding: 60px 0;
      }

      .wld-feature .feature-img img {
        height: 280px;
      }

      .wld-card .info {
        padding-bottom: 56px;
      }
    }
  </style>
  @include('site/master/header')
</head>

<body class="about-page">

  <!-- ===== تاپ‌بار: لوگو + اطلاعات + شبکه‌های اجتماعی ===== -->
  <!-- <div class="wld-topbar">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
      <a href="/" class="brand">
        <img src="/assets/img/logo6.png" alt="گل بهار">
      </a>
      <div class="topbar-info d-none d-md-flex">
        <span><i class="fas fa-clock"></i> روزهای کاری: ایام هفته، از طلوع تا غروب خورشید</span>
        <a href="tel:09120056720" class="phone"><i class="fas fa-phone-alt"></i> 0912 00 56720</a>
      </div>
      <div class="socials">
        <a href="https://x.com/MasoudNdi?s=08" aria-label="X"><i class="bi bi-twitter-x"></i></a>
        <a href="https://t.me/MasoudNedaei" aria-label="تلگرام"><i class="bi bi-telegram"></i></a>
        <a href="https://api.whatsapp.com/send?phone=+989361405458" aria-label="واتساپ"><i class="bi bi-whatsapp"></i></a>
        <a href="https://www.linkedin.com/in/masoud-nedaei/" aria-label="لینکدین"><i class="bi bi-linkedin"></i></a>
        <a href="https://ble.ir/masoudndi" aria-label="بله">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 999.63" style="width:16px;position:relative;top:1px;">
            <path class="ble_path" d="M1009.65,466.44c-1.3-21.39-5-42.79-9.7-63.78C987.56,346,964.66,291.8,933.47,242.91,863.09,132.24,747.53,51,619,24a411.57,411.57,0,0,0-57.28-9.1,443.14,443.14,0,0,0-76.38-1.7,388.45,388.45,0,0,0-61.88,7.2c-18.7,2.6-36.89,7.8-55,12.69-16.9,5.3-33.69,11.3-50.09,18.2a469.62,469.62,0,0,0-45.78,22.09,437.61,437.61,0,0,0-42.69,26.29,100.06,100.06,0,0,1-10.6,6.8c-34.19-26-68.78-51.38-104.77-74.77-9.89-6.1-19.49-13-30.59-16.7-18.19-6.4-39.48-1.5-53.78,11.5C16.55,38.57,10.66,57.37,12.26,75.26c.1,23.79-.1,47.69.2,71.48-.3,24-.1,48.18-.2,72.18s-.1,48,.1,72q-.3,42,0,83.87-.3,40.78.1,81.57c.2,34-1.6,68.18,2.19,102.07,2.7,34.89,9.9,69.48,20.3,102.77,47.38,154.85,175.24,283,330.8,328.3l.1.6c32.39,9.6,65.68,16.7,99.27,19.29,37.28,3.6,75.07,3.5,112.16-2.19,19.9-1.5,39.39-6.4,58.88-10.7A566.24,566.24,0,0,0,702,974.59c20.1-8.6,40-17.9,58.89-29.1a455,455,0,0,0,48.38-31.59,496.83,496.83,0,0,0,51.28-43.48,486.75,486.75,0,0,0,35.19-38A500,500,0,0,0,926.27,792c8.6-12.79,16.6-26.09,24.3-39.49,7.89-15.19,15.49-30.39,22.29-46.08,7.4-18.8,14.7-37.69,19.89-57.18,4.4-16,9.2-32,10.8-48.49,4.2-17.39,6.1-35.69,6.8-53.48A412.52,412.52,0,0,0,1009.65,466.44ZM826.51,400.86c-6.1,16.2-16.8,30.09-29.5,41.69-11.09,11-22.09,22.09-33.19,33.19-11.79,11.79-23.59,23.49-35.28,35.39-11.3,11.19-22.6,22.39-33.89,33.79-12.3,12.29-24.7,24.59-36.89,36.89-14,14.09-28.09,28-42.09,42.08-13.2,13.3-26.49,26.49-39.79,39.79s-26.79,26.69-40.09,40.09c-12.29,11.79-23.49,24.89-37.38,35a105.49,105.49,0,0,1-57.89,16c-23.59-1.5-46.68-10.79-63.68-27.39q-78.42-78.42-156.95-157c-12.79-12.7-21.39-29.09-26-46.39-4.8-23.89-2-49.48,10.3-70.77,9.39-16.5,23.79-29.6,40.18-39a107.88,107.88,0,0,1,57.89-9.7c21.39,3.2,41.88,13,56.88,28.79,28.39,28.39,56.68,56.88,85.27,85.18,8.6-8.2,16.9-16.8,25.1-25.3,12-11.49,23.79-23.29,35.28-35.39,11.4-10.59,22.3-21.79,33.09-33.09,7.7-6.89,14.7-14.49,22.1-21.79,12-11.7,23.69-23.59,35.39-35.49,11.29-10.79,22.19-22,33.09-33,11.79-11.49,23.29-23.29,35-34.89a106.64,106.64,0,0,1,42.18-26.39A107.77,107.77,0,0,1,768,274.5c25.7,9.8,46.29,30,57.59,54.88C833.9,352.28,834.9,377.87,826.51,400.86Z" transform="translate(-12 -12.19)"></path>
          </svg>
        </a>
      </div>
    </div>
  </div> -->

  <!-- ===== منوی وسط‌چین ===== -->
  <header style="margin-bottom: 70px;">
    <!-- شروع ناوبری -->
    <nav class="navbar mobile-sidenav inc-shape navbar-sticky navbar-default validnavs dark sticked">
      <div class="container d-flex justify-content-between align-items-center">
        <div class="navbar-brand-left">
          <!-- شروع ناوبری سربرگ -->
          <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
              <i class="fa fa-bars"></i>
            </button>
            <a class="navbar-brand" href="/">
              <img src="/assets/img/logomenu.png" class="logo" alt="لوگو" />
            </a>
          </div>
          <!-- پایان ناوبری سربرگ -->
        </div>

        <!-- جمع‌آوری لینک‌های ناوبری، فرم‌ها و سایر محتواها برای تغییر وضعیت -->
        <div class="collapse navbar-collapse" id="navbar-menu">
          <img src="/assets/img/logomenu.png" alt="لوگو" />
          <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
            <i class="fa fa-times"></i>
          </button>

          <ul class="nav navbar-nav navbar-right" data-in="fadeInDown" data-out="fadeOutUp">
            <li class="dropdown">
              <a href="/" class="dropdown active" data-toggle="dropdown">خانه</a>
              <!-- <ul class="dropdown-menu">
                  <li><a href="index.html">کشاورزی خانگی</a></li>
                  <li><a href="index-2.html">کشاورزی مزرعه</a></li>
                  <li><a href="index-3.html">فروشگاه کشاورزی</a></li>
                  <li><a href="index-4.html">مزرعه لبنیات</a></li>
                </ul> -->
            </li>
            <!-- <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"
                  >صفحات</a
                >
                <ul class="dropdown-menu">
                  <li><a href="about-us.html">درباره ما</a></li>
                  <li><a href="farmers.html">تیم</a></li>
                  <li><a href="farmer-details.html">جزئیات تیم</a></li>
                  <li><a href="contact.html">تماس با ما</a></li>
                  <li><a href="404.html">صفحه خطا</a></li>
                </ul>
              </li>
              <li class="dropdown">
                <a
                  href="project.html"
                  class="dropdown-toggle"
                  data-toggle="dropdown"
                  >پروژه‌ها</a
                >
                <ul class="dropdown-menu">
                  <li><a href="project.html">پروژه</a></li>
                  <li><a href="project-details.html">جزئیات پروژه</a></li>
                </ul>
              </li> -->
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">اقامتگاه</a>
              <ul class="dropdown-menu">
                <!-- <li><a href="/aseman/اقامتگاه-آسمان-سرا"> اقامتگاه آسمان سَرا</a></li>
              <li><a href="/chika/ویلا-جنگلی-چیکا"> ویلا جنگلی چیکا</a></li> -->
                <li><a href="/seva/باغ-چای-سوا"> باغ چای سِوا</a></li>
                <li><a href="/tooka/باغ-جنگلی-توکا">باغ جنگلی توکا</a></li>
                <li><a href="/afra/خانه-محوطه-جنگلی-افرا"> خانه محوطه جنگلی افرا</a></li>
              </ul>



            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">فروشگاه‌ها</a>
              <ul class="dropdown-menu">
                <li><a href="/golbahar_store/فروشگاه-گل-بهار">فروشگاه گل‌بهار</a></li>
                <li><a href="/kamrouz_store/فروشگاه-اینترنتی-کامروز">فروشگاه اینترنتی کامروز</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="/products/محصولات-گل-بهار" class="dropdown active" data-toggle="dropdown">محصولات</a>
            </li>
            <li class="dropdown">
              <a href="/neighbors/همسایه-ها" class="dropdown active" data-toggle="dropdown">همسایه‌های ما</a>
            </li>
            <!-- <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"
                  >وبلاگ</a
                >
                <ul class="dropdown-menu">
                  <li><a href="blog-standard.html">وبلاگ استاندارد</a></li>
                  <li>
                    <a href="blog-with-sidebar.html">وبلاگ با نوار کناری</a>
                  </li>
                  <li><a href="blog-2-colum.html">شبکه وبلاگ دو ستونه</a></li>
                  <li><a href="blog-3-colum.html">شبکه وبلاگ سه ستونه</a></li>
                  <li><a href="blog-single.html">وبلاگ تک</a></li>
                  <li>
                    <a href="blog-single-with-sidebar.html"
                      >وبلاگ تک با نوار کناری</a
                    >
                  </li>
                </ul>
              </li> -->
            <!-- <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">محصولات</a>
            <ul class="dropdown-menu">
              <li><a href="#">چای</a></li>
              <li><a href="#"> برنج</a></li>
              <li>
                <a href="#">مرکبات</a>
              </li>
            </ul>
          </li> -->
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">مسئولیت اجتماعی</a>
              <ul class="dropdown-menu">
                <li><a href="/social_responsibility/گل-بهار-و-مدرسه"> گل بهار و مدرسه</a></li>
                <li><a href="/social_responsibility/زمین-و-تنوع-زیستی">زمین و تنوع زیستی</a></li>
                <li><a href="/social_responsibility/زنجیره-تامین-عادلانه">زنجیره تامین عادلانه</a></li>
                <li><a href="/social_responsibility/سرمایه-اجتماعی">سرمایه اجتماعی</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="/about" class="dropdown active" data-toggle="dropdown">درباره ما </a>
            </li>
            <li class="dropdown">
              <a href="/contact" class="dropdown active" data-toggle="dropdown">تماس </a>
            </li>
          </ul>
        </div>
        <!-- /.navbar-collapse -->



        <!-- ناوبری اصلی -->
      </div>
      <!-- صفحه پوشش برای منو -->
      <div class="overlay-screen"></div>
      <!-- پایان صفحه پوشش برای منو -->
    </nav>
    <!-- پایان ناوبری -->
  </header>

  <!-- ===== هیرو طبق طرح: نقاشی چپ + متن راست ===== -->
  <div class="wld-hero" style="background-image: url('/assets/img/3_.jpg');background-repeat: no-repeat;">
    <div class="row g-0 align-items-stretch">
      
      <!-- متن (سمت راست) -->
      <div class="col-lg-5 order-lg-2 order-1">
        <div class="hero-copy">
          <div class="hero-brand">
            <img src="/assets/img/logo_banner.png" class="logo" alt="لوگو" />
          </div>
          <div class="hero-sub">محصولات ارگانیک و طبیعی</div>
          <h1 class="hero-title">از دل طبیعت<br>تا سفره شما</h1>
          <p class="hero-desc">
            ما با عشق به زمین، محصولات سالم، تازه و باکیفیت برای زندگی بهتر شما فراهم می‌کنیم.
          </p>
          <a href="/products/محصولات-گل-بهار" class="hero-btn">
            مشاهده محصولات
            <i class="fas fa-arrow-left"></i>
          </a>
        </div>
      </div>
    </div>
  </div>






  <style>
    /* ================= تنظیمات کلی ================= */
    :root {
        --primary-green: #2e5e2e; /* رنگ سبز تیره */
        --text-dark: #222222;
        --text-gray: #777777;
        --bg-color: #faf9f6; /* رنگ پس‌زمینه کرم روشن */
        --divider-color: #e0e0e0;
    }

   
    
    .features-section {
      padding: 50px 20px;
  }

  .features-grid {
      display: flex;
      justify-content: space-between;
      align-items: center;
  }

  .feature-item {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      padding: 0 15px;
      position: relative;
  }

  .feature-item:not(:last-child)::after {
      content: '';
      position: absolute;
      left: 0;
      top: 50%;
      transform: translateY(-50%);
      width: 1px;
      height: 60px;
      background-color: var(--divider-color);
  }

  .feature-icon {
      width: 45px;
      height: 45px;
      margin-bottom: 15px;
      display: flex;
      justify-content: center;
      align-items: center;
  }

  .feature-icon svg {
      width: 100%;
      height: 100%;
      stroke: var(--primary-green);
      stroke-width: 1.5;
      fill: none;
      stroke-linecap: round;
      stroke-linejoin: round;
  }

  .feature-item h4 {
      font-size: 1.15rem;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 8px;
  }

  .feature-item p {
      font-size: 0.9rem;
      color: var(--text-gray);
  }

  /* ================= واکنش‌گرایی (Responsive) ================= */
  
  /* تبلت */
  @media (max-width: 992px) {
      .features-grid {
          display: grid;
          grid-template-columns: repeat(2, 1fr);
          gap: 40px 0;
      }

      .feature-item:not(:last-child)::after {
          display: none;
      }

      .feature-item:nth-child(odd) {
          border-left: 1px solid var(--divider-color);
      }
      .feature-item:nth-child(3), .feature-item:nth-child(4) {
          border-top: 1px solid var(--divider-color);
          padding-top: 40px;
      }
  }

  /* موبایل - بهینه‌سازی شده برای جلوگیری از اتلاف فضا */
  @media (max-width: 576px) {
      .features-section {
          padding: 30px 10px; /* کاهش پدینگ کلی بخش */
      }

      .features-grid {
          grid-template-columns: repeat(2, 1fr); /* حفظ حالت دو ستونه */
          gap: 20px 0; /* کاهش فاصله عمودی */
      }

      /* تنظیم مجدد خطوط جداکننده برای حالت دو ستونه */
      .feature-item:nth-child(odd) {
          border-left: 1px solid var(--divider-color);
      }
      .feature-item:nth-child(3), .feature-item:nth-child(4) {
          border-top: 1px solid var(--divider-color);
          padding-top: 20px;
      }
      
      /* حذف خط اضافی برای آیتم‌های زوج */
      .feature-item:nth-child(even) {
          border-left: none;
      }

      .feature-item {
          padding: 0 5px; /* کاهش پدینگ داخلی */
      }

      .feature-icon {
          width: 32px; /* کوچک‌تر کردن آیکون */
          height: 32px;
          margin-bottom: 8px;
      }

      .feature-item h4 {
          font-size: 0.9rem; /* کوچک‌تر کردن فونت عنوان */
          margin-bottom: 4px;
      }

      .feature-item p {
          font-size: 0.75rem; /* کوچک‌تر کردن فونت زیرعنوان */
          line-height: 1.4;
      }
  }
</style>
  <section class="features-section">
    <div class="features-grid">
        
        <!-- آیتم ۱: محصولات ارگانیک -->
        <div class="feature-item">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22C6.5 22 2 17.5 2 12S6.5 2 12 2s10 4.5 10 10-4.5 10-10 10z"></path>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                    <path d="M2 12h20"></path>
                </svg>
            </div>
            <h4>محصولات ارگانیک</h4>
            <p>بدون مواد شیمیایی مضر</p>
        </div>

        <!-- آیتم ۲: کیفیت تضمینی -->
        <div class="feature-item">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="M9 12l2 2 4-4"></path>
                </svg>
            </div>
            <h4>کیفیت تضمینی</h4>
            <p>از مزرعه تا مصرف</p>
        </div>

        <!-- آیتم ۳: حمایت از کشاورزان محلی -->
        <div class="feature-item">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22V12"></path>
                    <path d="M12 12a4 4 0 0 0-4-4H4a4 4 0 0 0-4 4v10"></path>
                    <path d="M12 12a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v10"></path>
                    <path d="M8 22v-6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v6"></path>
                </svg>
            </div>
            <h4>حمایت از کشاورزان محلی</h4>
            <p>برای توسعه پایدار</p>
        </div>

        <!-- آیتم ۴: ارسال سریع -->
        <div class="feature-item">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24">
                    <rect x="1" y="3" width="15" height="13"></rect>
                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                </svg>
            </div>
            <h4>ارسال سریع</h4>
            <p>به سراسر کشور</p>
        </div>

    </div>
</section>













<style>
  /* ================= تنظیمات کلی ================= */
  :root {
      --primary-green: #2e5e2e; /* سبز تیره برای متن‌ها */
      --leaf-green: #4a7c4a;    /* سبز برگ‌ها */
      --text-dark: #333333;
      --text-gray: #666666;
      --bg-color: #fcfcf9;      /* رنگ پس‌زمینه کرم روشن */
  }






  /* ================= بخش درباره ما (About Section) ================= */
  .about-section {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 50px;
      position: relative;
  }

  /* --- بخش تصویر --- */
  .about-image-wrapper {
      flex: 1;
      position: relative;
      max-width: 550px;
  }

  .about-image-wrapper img.main-img {
      width: 100%;
      height: auto;
      display: block;
      /* ایجاد شکل ارگانیک مشابه تصویر */
      /*border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
      box-shadow: 0 15px 35px rgba(0,0,0,0.1);*/
      object-fit: cover;
      position: relative;
      z-index: 2;
      transition: transform 0.5s ease;
  }
  
  .about-image-wrapper img.main-img:hover {
      transform: scale(1.02);
  }

  /* برگ‌های تزئینی */
  .decor-leaf {
      position: absolute;
      z-index: 1;
  }

  .leaf-bottom-left {
      bottom: -30px;
      left: -40px;
      width: 120px;
      transform: rotate(-20deg);
  }

  .leaf-right {
      top: 50%;
      right: -80px;
      width: 90px;
      transform: translateY(-50%) rotate(15deg);
      opacity: 0.8;
  }

  /* --- بخش متن --- */
  .about-text-wrapper {
      flex: 1;
      max-width: 550px;
      position: relative;
      padding-left: 20px; /* فاصله برای برگ سمت راست */
  }

  .subtitle {
      color: var(--text-gray);
      font-size: 1.1rem;
      margin-bottom: 10px;
      display: inline-flex;
      align-items: center;
      gap: 15px;
      font-weight: 500;
  }

  .subtitle::after {
      content: '';
      display: inline-block;
      width: 50px;
      height: 2px;
      background-color: #ccc;
  }

  .about-text-wrapper h2 {
      font-size: 2.5rem;
      color: var(--primary-green);
      margin-bottom: 25px;
      font-weight: 800;
      line-height: 1.3;
  }

  .about-text-wrapper p {
      color: var(--text-gray);
      font-size: 1.05rem;
      margin-bottom: 35px;
      text-align: justify;
      line-height: 2;
  }

  /* دکمه */
  .btn-outline {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: transparent;
      color: var(--text-dark);
      padding: 12px 30px;
      border-radius: 50px;
      font-size: 1rem;
      font-weight: 600;
      border: 1px solid #bbb;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
  }

  .btn-outline svg {
      width: 20px;
      height: 20px;
      stroke: currentColor;
      transition: transform 0.3s ease;
  }

  .btn-outline:hover {
      border-color: var(--primary-green);
      color: var(--primary-green);
      background-color: rgba(46, 94, 46, 0.05);
  }

  .btn-outline:hover svg {
      transform: translateX(-5px); /* حرکت فلش به سمت چپ در راست‌چین */
  }

  /* متن‌های کوچک کنار برگ (سمت راست) */
  .side-text {
      position: absolute;
      right: -100px;
      top: 50%;
      transform: translateY(-50%);
      text-align: right;
      color: var(--primary-green);
      font-weight: bold;
      font-size: 0.9rem;
      line-height: 1.6;
  }
  
  .side-text span {
      display: block;
  }

  /* ================= واکنش‌گرایی (Responsive) ================= */
  @media (max-width: 992px) {
      .about-section {
          flex-direction: column-reverse;
          text-align: center;
          gap: 60px;
      }

      .about-text-wrapper {
          padding-left: 0;
          max-width: 100%;
      }

      .about-text-wrapper p {
          text-align: center;
      }

      .subtitle {
          justify-content: center;
          width: 100%;
      }
      
      .subtitle::after {
          display: none; /* حذف خط تزئینی در موبایل */
      }

      .about-image-wrapper {
          max-width: 90%;
      }

      .leaf-bottom-left {
          width: 80px;
          bottom: -20px;
          left: -20px;
      }

      .leaf-right {
          display: none; /* مخفی کردن برگ سمت راست در موبایل */
      }
      
      .side-text {
          display: none; /* مخفی کردن متن کنار برگ در موبایل */
      }
  }
</style>

<section style="padding: 2rem;">
  <div class="about-section">
      
    <div class="about-text-wrapper">
      <div style="display: flex;">
        <!-- برگ تزئینی سمت راست متن -->
       
          <img class="main-img d-md-block d-none" style="height: fit-content" src="/assets/img/index_section3_2.png" alt="مزرعه گل بهار">
        
      
      <!-- متن‌های کوچک کنار برگ (طبق تصویر) -->
     
      <div>
        <span class="subtitle">درباره ما</span>
      <h2>با احترام به طبیعت</h2>
      <p>
          در گل‌بهار، کشاورزی تنها تولید محصول نیست؛ پاسداری از خاک زرخیز گیلان و پیوند آن با رویکرد پایداری و انرژی‌های تجدیدپذیر است. ما چای ناب، برنج اصیل و دست‌رنج منابع پاک را با تکیه بر دانش اکولوژیک و حذف چرخه‌های آسیب‌رسان فرآوری می‌کنیم تا سهمی ماندگار در سلامت خانواده‌ها و پایداری محیط‌زیست داشته باشیم.
      </p>

      <a href="#" class="btn-outline">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="19" y1="12" x2="5" y2="12"></line>
              <polyline points="12 19 5 12 12 5"></polyline>
          </svg>
          <span>بیشتر بدانید</span>
      </a>
      </div>
      </div>
      
    </div>
      <!-- ================= ستون تصویر ================= -->
      <div class="about-image-wrapper">
          <!-- تصویر اصلی (لطفاً تصویر خود را جایگزین کنید) -->
          <img class="main-img" src="/assets/img/index_section_3_1.png" alt="مزرعه گل بهار">
          
          <!-- برگ تزئینی پایین چپ -->
        
      </div>

      <!-- ================= ستون متن ================= -->
   

  </div>
</section>
  <!-- ===== کارت‌های دنیای گل‌بهار ===== -->
  <div class="wld-cards-area" id="wld-cards">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 offset-lg-3">
          <div class="site-heading text-center reveal">
            <h4 class="sub-title">دنیای گل‌بهار</h4>
            <h2 class="title"> تجربه ناب در دل طبیعت</h2>
          </div>
        </div>
      </div>
      <div class="row mt-4">
        <!-- باغ چای سِوا -->
        <div class="col-lg-4 col-md-6">
          <a href="/seva/باغ-چای-سوا" class="text-decoration-none wld-card d-block reveal">
            <div class="thumb">
              <img src="/images/villa_seva/5_1.jpg" alt="باغ چای سِوا">
            </div>
            <div class="info">
              <h4>باغ چای <span>سِوا</span></h4>
              <p>
                عطر دل‌نشین برگ‌های چای در نسیم صبحگاهی؛ باغ چای ما نماد آرامش، سنت و طعمی اصیل است که از دل
                خاک و مه شمال ایران برمی‌خیزد.
              </p>
            </div>
            <span class="go-link"><i class="fas fa-arrow-left"></i></span>
          </a>
        </div>
        <!-- مزرعه گل بهار -->
        <div class="col-lg-4 col-md-6">
          <a href="#" class="text-decoration-none wld-card d-block reveal">
            <div class="thumb">
              <img src="assets/img/service_golbahar.jpg" alt="مزرعه گل بهار">
            </div>
            <div class="info">
              <h4>مزرعه <span>گل بهار</span></h4>
              <p>
                مزرعه‌ای سرشار از طراوت و زندگی؛ جایی که زمین و دستان مردم، بهترین محصولات ارگانیک را برای
                سلامتی شما به ارمغان می‌آورند.
              </p>
            </div>
            <span class="go-link"><i class="fas fa-arrow-left"></i></span>
          </a>
        </div>
        <!-- مزرعه برنج بجارسَرا -->
        <div class="col-lg-4 col-md-6">
          <a href="/product/1/برنج" class="text-decoration-none wld-card d-block reveal">
            <div class="thumb">
              <img src="assets/img/service_ricefarm.jpg" alt="مزرعه برنج بجارسرا">
            </div>
            <div class="info">
              <h4>مزرعه برنج <span>(هاشمی) بجارسَرا</span></h4>
              <p>
                در پهنه‌های سبز و درخشان شمال، شالیزار برنج ما با روش‌های پایدار و طبیعی، برنجی ناب و
                خوش‌عطر برای سفره‌های ایرانی تولید می‌کند.
              </p>
            </div>
            <span class="go-link"><i class="fas fa-arrow-left"></i></span>
          </a>
        </div>
        <!-- باغ جنگلی توکا -->
        <div class="col-lg-4 col-md-6">
          <a href="/tooka/باغ-جنگلی-توکا" class="text-decoration-none wld-card d-block reveal">
            <div class="thumb">
              <img src="/images/villa_tooka/1786386943012.jpg" alt="باغ جنگلی توکا">
            </div>
            <div class="info">
              <h4>باغ جنگلی <span>توکا</span></h4>
              <p>
                باغ توکا، پهنه‌ای ۳۲ هزار متری در کوهپایه‌های سرسبز و مجاور رودخانه است که مرزهای کشاورزی
                مدرن و طبیعت بکر را به هم پیوند می‌دهد.
              </p>
            </div>
            <span class="go-link"><i class="fas fa-arrow-left"></i></span>
          </a>
        </div>
        <!-- خانه محوطه جنگلی افرا -->
        <div class="col-lg-4 col-md-6">
          <a href="/afra/خانه-محوطه-جنگلی-افرا" class="text-decoration-none wld-card d-block reveal">
            <div class="thumb">
              <img src="/images/villa_afra/t3.jpg" alt="خانه محوطه جنگلی افرا">
            </div>
            <div class="info">
              <h4>خانه محوطه جنگلی <span>افرا</span></h4>
              <p>
                تجلی یک زندگی روستایی واقعی و پایدار در دل ارتفاعات شفت؛ ملکی ۸۶۰۰ متری که در آغوش جنگل‌های
                باستانی هیرکانی آرام گرفته است.
              </p>
            </div>
            <span class="go-link"><i class="fas fa-arrow-left"></i></span>
          </a>
        </div>
        <!-- مزرعه برنج توما -->
        <div class="col-lg-4 col-md-6">
          <a href="/product/11/برنج-توما" class="text-decoration-none wld-card d-block reveal">
            <div class="thumb">
              <img src="/images/farm_tooma/t1.jpg" alt="مزرعه برنج توما">
            </div>
            <div class="info">
              <h4>مزرعه برنج <span>توما (صدری)</span></h4>
              <p>
                مهد کشت سنتی برنج صدری دم‌سیاه؛ مزرعه‌ای ۱۵ هزار متری در اراضی مرغوب روستای پیشده با تمرکز
                بر یکی از ارزشمندترین ارقام برنج ایرانی.
              </p>
            </div>
            <span class="go-link"><i class="fas fa-arrow-left"></i></span>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== بخش نمایشی: باغ چای سِوا ===== -->
  <section class="wld-feature tinted">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5 reveal">
          <span class="eyebrow">باغ چای</span>
          <h2 class="big-title">سِوا</h2>
          <p class="lead">
            عطر دل‌نشین برگ‌های چای در نسیم صبحگاهی؛ باغ چای ما نماد آرامش، سنت و طعمی اصیل است که از دل
            خاک و مه شمال ایران برمی‌خیزد. تجربه اختصاصی چای و عکاسی در قلب گیلان.
          </p>
          <a href="/seva/باغ-چای-سوا" class="more">کاوش در باغ چای <i class="fas fa-arrow-left me-2"></i></a>
        </div>
        <div class="col-lg-7 reveal">
          <div class="feature-img">
            <img src="/images/villa_seva/5_1.jpg" alt="باغ چای سِوا">
            <span class="frame"></span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== بخش نمایشی: مزرعه برنج بجارسَرا ===== -->
  <section class="wld-feature plain">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5 reveal">
          <span class="eyebrow">مزرعه برنج (هاشمی)</span>
          <h2 class="big-title">بجارسَرا</h2>
          <p class="lead">
            در پهنه‌های سبز و درخشان شمال، شالیزار برنج ما با روش‌های پایدار و طبیعی، برنجی ناب و خوش‌عطر
            برای سفره‌های ایرانی تولید می‌کند. برنج خوش‌عطر و طعم گیلانی، خرید مستقیم از مزرعه.
          </p>
          <a href="/product/1/برنج" class="more">دیدن محصولات برنج <i class="fas fa-arrow-left me-2"></i></a>
        </div>
        <div class="col-lg-7 reveal">
          <div class="feature-img">
            <img src="assets/img/slide_rice_v2.jpg" alt="مزرعه برنج بجارسرا">
            <span class="frame"></span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== داستان تولیدات ما ===== -->
  <section class="wld-story">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 mx-auto reveal">
          <h2 class="text-center">داستان تولیدات ما؛<br>به وقتِ طبیعت و به شرطِ تازگی</h2>
          <p class="mt-4">
            ما در مزارع خود، همگام با نبض زمین و شرایط اقلیمی هر فصل قدم برمی‌داریم. تولیدات ما نه به
            روش‌های صنعتی و انبوه، بلکه به شیوه کاملاً سنتی، محلی و در مقیاس محدود تولید می‌شوند تا اصالت
            و کیفیت بی‌نظیر آن‌ها حفظ شود.
          </p>
          <p>
            از آنجا که اولویت اول ما «تازگی و طراوت» محصولات است، موجودی آن‌ها کاملاً به فصل برداشت و
            چرخه‌ی طبیعی زمین بستگی دارد؛ برخی محصولات در تمام فصول و برخی دیگر تنها در فصلی خاص آماده
            می‌شوند و بلافاصله پس از آماده‌سازی، بر اساس اولویت اولین سفارش‌ها به دست شما می‌رسند.
          </p>
          <ul class="text-center justify-content-center flex-wrap d-flex gap-4">
            <li><img src="assets/img/icon/rice.png" alt="برنج"> برنج گیلانی</li>
            <li><img src="assets/img/icon/tea.png" alt="چای"> چای کوهستان</li>
            <li><img src="assets/img/icon/13.png" alt="مرکبات"> مرکبات تازه و ...</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  @include('site/master/footer')

  @include('site/master/footerjs')

  <script>
    // ظاهرشدن پله‌ای عناصر هنگام اسکرول
    (function() {
      var items=document.querySelectorAll('.reveal');
      if(!items.length) return;
      if('IntersectionObserver' in window) {
        var io=new IntersectionObserver(function(entries) {
          entries.forEach(function(entry) {
            if(entry.isIntersecting) {
              var delay=parseInt(entry.target.dataset.revealDelay||0, 10);
              setTimeout(function() {
                entry.target.classList.add('revealed');
              }, delay);
              io.unobserve(entry.target);
            }
          });
        }, {
          threshold: 0.12
        });
        items.forEach(function(item, i) {
          item.dataset.revealDelay=(i%3)*150;
          io.observe(item);
        });
      } else {
        items.forEach(function(item) {
          item.classList.add('revealed');
        });
      }
    })();
  </script>
</body>

</html>