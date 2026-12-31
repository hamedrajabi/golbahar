<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <meta name="description" content="مزرعه گل‌بهار؛ اقامتگاه‌های طبیعت، محصولات ارگانیک و کشاورزی سالم — برنج هاشمی، چای سوا، عسل طبیعی، روغن کلزا و اقامتگاه‌های بوم‌گردی در دل جنگل‌های گیلان.">
  <meta name="keywords" content="گل بهار, مزرعه گل بهار, اقامتگاه بوم‌گردی گیلان, محصولات ارگانیک, برنج هاشمی, چای سوا, عسل طبیعی, ویلا جنگلی">
  <link rel="canonical" href="{{ url('/') }}">
  <meta property="og:title" content="مزرعه گل‌بهار | اقامتگاه طبیعت و محصولات ارگانیک گیلان" />
  <meta property="og:description" content="از اقامتگاه‌های بوم‌گردی تا محصولات ارگانیک و سالم؛ تجربه‌ای اصیل از دل طبیعت گیلان در مزرعه گل‌بهار." />
  <meta property="og:url" content="{{ url('/') }}" />
  <meta property="og:image" content="https://golbahar.net/images/product_rice/banner.jpg" />
  <meta property="og:type" content="website" />
  <meta property="og:locale" content="fa" />
  <meta name="twitter:card" content="summary_large_image">
  <title>مزرعه گل‌بهار | اقامتگاه طبیعت و محصولات ارگانیک گیلان</title>

  <script type="application/ld+json">{
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "مزرعه گل‌بهار",
        "alternateName": "گل بهار",
        "url": "https://golbahar.net"

        }</script>

  <!-- Favicons -->
  <link href="assets/img/favicon_m.png" rel="icon">
  <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">

  @include('site/master/header')

  <style>
    /* ===== پالت الهام‌گرفته از Babylonstoren ===== */
    :root {
      --bsn-green-deep: #1e3325;
      --bsn-green: #2f4a38;
      --bsn-green-soft: #4a6a52;
      --bsn-cream: #f7f4ec;
      --bsn-cream-dark: #efe9db;
      --bsn-sand: #e3dccb;
      --bsn-clay: #a9906b;
      --bsn-ink: #22271f;
      --bsn-text: #4a4f45;
      --bsn-text-light: #7c8074;
    }

    body {
      background: var(--bsn-cream);
      color: var(--bsn-text);
    }

    .section-padding {
      padding: 110px 0;
    }

    /* تیترها: حالت سِریف‌گونه و مینیمال مثل بابل‌استورن */
    .bsn-heading {
      font-weight: 700;
      color: var(--bsn-green-deep);
      line-height: 1.4;
      letter-spacing: -0.3px;
    }

    .bsn-eyebrow {
      display: inline-block;
      font-size: 0.85rem;
      font-weight: 600;
      letter-spacing: 3px;
      color: var(--bsn-clay);
      margin-bottom: 18px;
    }

    /* لینک دکمه‌ای با خط زیرین متحرک */
    .bsn-link {
      display: inline-block;
      color: var(--bsn-green-deep);
      font-weight: 700;
      font-size: 0.95rem;
      letter-spacing: 1.5px;
      text-decoration: none;
      padding-bottom: 6px;
      border-bottom: 1.5px solid var(--bsn-green-deep);
      transition: all .3s ease;
    }

    .bsn-link:hover {
      color: var(--bsn-clay);
      border-color: var(--bsn-clay);
      letter-spacing: 2.5px;
    }

    .bsn-link.light {
      color: #fff;
      border-color: #fff;
    }

    .bsn-link.light:hover {
      color: var(--bsn-sand);
      border-color: var(--bsn-sand);
    }

    /* ===== هیرو ویدیویی تمام‌صفحه ===== */
    .video-hero {
      position: relative;
      height: 100vh;
      min-height: 560px;
      overflow: hidden;
      background: var(--bsn-green-deep);
    }

    /* در موبایل کوتاه‌تر تا قاب وایدتری از تصویر دیده شود */
    @media (max-width: 768px) {
      .video-hero {
        height: 62vh;
        min-height: 340px;
      }
    }

    .video-hero video {
      position: absolute;
      top: 50%;
      left: 50%;
      min-width: 100%;
      min-height: 100%;
      width: auto;
      height: auto;
      transform: translate(-50%, -50%);
      object-fit: cover;
    }

    .video-hero .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to bottom, rgba(20, 32, 24, 0.35), rgba(20, 32, 24, 0.15) 45%, rgba(20, 32, 24, 0.45));
    }

    .video-hero .hero-content {
      position: absolute;
      inset: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #fff;
      padding: 0 20px;
      z-index: 2;
    }

    .video-hero .hero-content img.hero-logo {
      height: 90px;
      margin-bottom: 28px;
    }

    .video-hero h1 {
      font-size: clamp(1.8rem, 4.5vw, 3.4rem);
      font-weight: 700;
      text-shadow: 0 2px 24px rgba(0, 0, 0, 0.45);
      margin-bottom: 18px;
    }

    .video-hero p {
      font-size: clamp(1rem, 1.6vw, 1.25rem);
      font-weight: 400;
      color: rgba(255, 255, 255, 0.92);
      text-shadow: 0 1px 12px rgba(0, 0, 0, 0.5);
      max-width: 640px;
    }

    .video-hero .scroll-hint {
      position: absolute;
      bottom: 34px;
      left: 50%;
      transform: translateX(-50%);
      color: rgba(255, 255, 255, 0.85);
      font-size: 1.8rem;
      animation: hintBounce 2s infinite;
      z-index: 2;
    }

    @keyframes hintBounce {

      0%,
      100% {
        transform: translateX(-50%) translateY(0);
      }

      50% {
        transform: translateX(-50%) translateY(10px);
      }
    }

    /* ===== معرفی کوتاه ===== */
    .intro-section {
      background: var(--bsn-cream);
      text-align: center;
    }

    .intro-section .lead-text {
      font-size: clamp(1.05rem, 2.4vw, 1.5rem);
      line-height: 2;
      color: var(--bsn-green-deep);
      max-width: 860px;
      margin: 0 auto;
    }

    /* ===== بخش تصویر + متن ===== */
    .split-section {
      background: #fff;
    }

    .split-section.tinted {
      background: var(--bsn-cream);
    }

    .split-image {
      height: 100%;
      min-height: 420px;
      background-size: cover;
      background-position: center;
    }

    .split-video {
      position: relative;
      min-height: 420px;
      height: 100%;
      overflow: hidden;
    }

    .split-video video {
      position: absolute;
      top: 50%;
      left: 50%;
      min-width: 100%;
      min-height: 100%;
      width: auto;
      height: auto;
      transform: translate(-50%, -50%);
      object-fit: cover;
    }

    .split-content {
      padding: 70px 60px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      height: 100%;
    }

    .split-content h2 {
      font-size: clamp(1.6rem, 3vw, 2.4rem);
      margin-bottom: 22px;
    }

    .split-content p {
      line-height: 2;
      color: var(--bsn-text);
      font-size: 1rem;
    }

    .split-content ul.bsn-list {
      list-style: none;
      padding: 0;
      margin: 24px 0 30px;
    }

    .split-content ul.bsn-list li {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 14px;
      font-weight: 600;
      color: var(--bsn-green-deep);
    }

    .split-content ul.bsn-list li img {
      width: 26px;
    }

    /* ===== نقل قول / چشم‌انداز ===== */
    .quote-section {
      background: var(--bsn-green-deep);
      color: #fff;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .quote-section::before {
      content: '';
      position: absolute;
      top: -160px;
      inset-inline-start: -160px;
      width: 460px;
      height: 460px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(227, 220, 203, 0.08), transparent 70%);
    }

    .quote-section .quote-mark {
      font-size: 4rem;
      line-height: 1;
      color: var(--bsn-clay);
      margin-bottom: 10px;
    }

    .quote-section h2 {
      color: #fff;
      font-size: clamp(1.6rem, 3vw, 2.4rem);
      margin-bottom: 14px;
    }

    .quote-section h5 {
      color: var(--bsn-sand);
      font-weight: 600;
      letter-spacing: 2px;
      margin-bottom: 36px;
    }

    .quote-section p {
      color: rgba(255, 255, 255, 0.82);
      line-height: 2.1;
      max-width: 780px;
      margin: 0 auto;
      font-size: 1.05rem;
    }

    /* ===== نقشه ===== */
    .map-section {
      background: var(--bsn-cream);
      text-align: center;
    }

    .map-section img {
      max-width: 100%;
      border-radius: 4px;
    }

    /* ===== مودال ===== */
    .modal-content {
      border-radius: 12px;
      border: none;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .modal-header {
      background: var(--bsn-green-deep);
      color: white;
      border-radius: 12px 12px 0 0;
      padding: 20px;
      justify-content: space-between;
    }

    .modal-title {
      display: flex;
      align-items: center;
      gap: 15px;
      font-weight: 600;
      color: #fff;
    }

    .modal-body {
      padding: 30px;
      text-align: center;
    }

    .btn-close {
      background-color: white;
      opacity: 1;
    }

    nav.navbar ul.nav>li>a {
      padding: 10px 15px !important;
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 768px) {
      .section-padding {
        padding: 70px 0;
      }

      .world-tile {
        height: 380px;
      }

      .split-content {
        padding: 50px 24px;
      }

      .split-image {
        min-height: 300px;
      }
    }
  </style>

</head>

<body>

  @include('site/master/headmenu')

  <!-- ===== هیرو ویدیویی تمام‌صفحه ===== -->
  <div class="video-hero">
    <video src="/video/My%20movie%206.mp4" poster="/video/poster.jpg" autoplay loop muted playsinline preload="metadata"></video>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <img src="/assets/img/logo_white_6.png" class="hero-logo" alt="گل بهار">
      <!-- <h1 style="text-shadow: 1px 0 5px #fff, -1px 0px 5px #fff, 0px 1px 5px #fff, 0px -1px 5px #fff;color: #174006;">سرزمین گل بهار</h1> -->
      <p>اقامتگاه‌های جنگلی، باغ چای و مزارع ارگانیک در دل طبیعت گیلان</p>
      <div class="mt-4">
        <a href="#worlds" class="bsn-link light">کاوش در سرزمین ما</a>
      </div>
    </div>
    <div class="scroll-hint"><i class="fas fa-chevron-down"></i></div>
  </div>




  <style>
    :root {
      --wld-green-deep: #1e3325;
      --wld-green: #2f4a38;
      --wld-cream: #f7f4ec;
      --wld-sand: #e3dccb;
      --wld-clay: #a9906b;
      --wld-text: #4a4f45;
      --wld-text-light: #7c8074;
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
  </style>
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
          <h2 class="hero-title">از دل طبیعت<br>تا سفره شما</h2>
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

      <a href="/about" class="btn-outline">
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







  <!-- ===== معرفی کوتاه با تصویر ===== -->
  <style>
    .intro-section {
      background: var(--bsn-cream);
      overflow: hidden;
    }

    .intro-media {
      position: relative;
    }

    .intro-media img,
    .intro-media video {
      position: relative;
      z-index: 1;
      width: 100%;
      display: block;
      /* ویدیو هم مثل عکس داخل کادر بماند و کراپ شود */
      aspect-ratio: 4 / 3;
      /* هرگز از ارتفاع صفحه بلندتر نشود */
    /*  max-height: 78vh;*/
      max-height: 84svh;
      /* object-fit: cover; */
      border-radius: 4px;
      /* background: var(--bsn-green-deep); */
      /* افکت ظاهرشدن تدریجی هنگام رسیدن اسکرول */
      opacity: 0;
      transform: translateY(40px) scale(0.97);
      transition: opacity 1.2s ease, transform 1.2s ease;
    }

    .intro-media img.revealed,
    .intro-media video.revealed {
      opacity: 1;
      transform: translateY(0) scale(1);
    }

    /* ===== ظاهرشدن پله‌ای آیتم‌های دنیای گل بهار ===== */
    #worlds .service-one-single {
      opacity: 0;
      transform: translateY(60px);
      transition: opacity 0.9s ease, transform 0.9s ease;
    }

    #worlds .service-one-single.revealed {
      opacity: 1;
      transform: translateY(0);
    }

    /* مهر دایره‌ای گوشه عکس */
    .intro-media .intro-seal {
      position: absolute;
      bottom: 44px;
      left: -34px;
      width: 108px;
      height: 108px;
      border-radius: 50%;
      background: var(--bsn-green-deep);
      color: #fff;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      font-size: 0.72rem;
      letter-spacing: 1px;
      z-index: 2;
      border: 3px solid var(--bsn-cream);
      line-height: 1.9;
    }

    .intro-media .intro-seal i {
      font-size: 1.3rem;
      color: var(--bsn-sand);
      margin-bottom: 2px;
    }

    .intro-copy .lead-text {
      font-size: clamp(1.2rem, 2.2vw, 1.55rem);
      line-height: 2.1;
      color: var(--bsn-green-deep);
      margin: 0 0 26px;
    }

    .intro-copy .intro-meta {
      display: flex;
      gap: 34px;
      flex-wrap: wrap;
      margin-bottom: 34px;
    }

    .intro-copy .intro-meta .meta-item h5 {
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--bsn-clay);
      margin-bottom: 2px;
    }

    .intro-copy .intro-meta .meta-item small {
      color: var(--bsn-text-light);
      font-size: 0.85rem;
    }

    @media (max-width: 991px) {
      .intro-copy {
        margin-top: 50px;
      }
    }

    @media (max-width: 575px) {
      .intro-media {
        padding: 0 12px 12px 0;
      }

      .intro-media .intro-seal {
        width: 86px;
        height: 86px;
        left: -14px;
        font-size: 0.62rem;
      }
    }
  </style>

  <section class="intro-section section-padding">
    <div class="container">
      <div >
        <div >
          <div >
            <!-- <span class="bsn-eyebrow">خوش آمدید</span> -->
            <p class="lead-text bsn-heading text-center ">
              گل بهار سرزمینی است برای تجربه&zwnj;ی زندگی هماهنگ با طبیعت؛ از اقامت در کلبه&zwnj;های جنگلی تا
              چیدن برگ چای از باغ و دروی برنج تازه&zwnj;ی  — همه&zwnj;چیز از زمینِ خودمان، به دستِ خودمان.
            </p>

            <!-- <a href="/about" class="bsn-link">داستان ما</a> -->
          </div>
        </div>
        <div >
          <div class="intro-media p-0">
            <video src="/video/video_7cdaa5a6_1.mp4" poster="/video/poster2.jpg"  autoplay loop muted playsinline
            preload="auto"></video>
            <!-- <img src="assets/img/golbahar_v2.jpg" alt="سرزمین گل بهار"> -->
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== دنیای گل بهار (حالت قبلی) ===== -->
  <style>
    .btn-angle {
      position: absolute;
      bottom: 10px;
      right: 10px;
    }

    .service-style-one-item .top {
      position: relative;
      z-index: 99;
    }

    .service-style-one-item {
      padding: 30px 32px;
    }

    .service-style-one-item img {
      width: 100%;
      height: 100%;
      border-radius: 6px;
      margin-bottom: 0;
      transition: transform 0.6s ease;
    }

    .service-style-one-item:hover img {
      transform: scale(1.05);
    }

    @media only screen and (max-width: 480px) {
      .service-style-one-item {
        padding: 50px 15px;
      }
    }
  </style>
  <div class=" bg-gray default-padding bottom-less" id="worlds">
    <div class="shape-right-top" style="background-image: url(assets/img/shape/9.png)"></div>
    <div class="container">
      <div class="row">
        <div class="col-lg-6 offset-lg-3">
          <div class="site-heading text-center">
            <h4 class="sub-title">دنیای گل بهار</h4>
            <h2 class="title  me-md-5 pe-md-5"> تجربه ناب در دل طبیعت</h2>
          </div>
        </div>
      </div>
      <div class="row" style="justify-content: center;">
        <!-- آیتم تکی -->
        <div class="col-lg-4 col-md-6 service-one-single">
          <div class="service-style-one-item p-0">
            <div class="thumb  mb-4">
              <a href="/seva/باغ-چای-سوا"><img src="/images/villa_seva/5_1.jpg" style="border-radius: 6px;"
                  alt="تصویر یافت نشد" /></a>
            </div>
            <div class="info p-3 mb-5 pb-4">
              <div class="top">
                <h4>
                  <a href="/seva/باغ-چای-سوا">باغ چای <span>سِوا</span></a>
                </h4>
              </div>
              <p>
                عطر دل‌نشین برگ‌های چای در نسیم صبحگاهی؛ باغ چای ما نماد
                آرامش، سنت و طعمی اصیل است که از دل خاک و مه
                شمال ایران برمی‌خیزد.
              </p>
              <a href="/seva/باغ-چای-سوا" class="btn-angle"><i class="fas fa-arrow-left"></i></a>
            </div>
          </div>
        </div>
        <!-- آیتم تکی -->
        <div class="col-lg-4 col-md-6 service-one-single">
          <div class="service-style-one-item p-0">
            <div class="thumb  mb-4">
              <a href="/farm/مزرعه-گلبهار"><img src="assets/img/service_golbahar.jpg" style="border-radius: 6px;"
                  alt="تصویر یافت نشد" /></a>
            </div>
            <div class="info p-3 mb-5 pb-4">
              <div class="top">
                <h4>
                  <a href="/farm/مزرعه-گلبهار">مزرعه <span>گل بهار</span></a>
                </h4>
              </div>
              <p>
                مزرعه‌ای سرشار از طراوت و زندگی؛ جایی که زمین و دستان مردم،
                بهترین محصولات ارگانیک را برای سلامتی شما به
                ارمغان می‌آورند.
              </p>
              <a href="/farm/مزرعه-گلبهار" class="btn-angle"><i class="fas fa-arrow-left"></i></a>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 service-one-single">
          <div class="service-style-one-item p-0">
            <div class="thumb  mb-4">
              <a href="/product/1/برنج"><img src="assets/img/service_ricefarm.jpg" style="border-radius: 6px;"
                  alt="تصویر یافت نشد" /></a>
            </div>
            <div class="info p-3 mb-5 pb-4">
              <div class="top">
                <h4>
                  <a href="/product/1/برنج">مزرعه برنج
                    <span>(هاشمی)بجارسَرا</span></a>
                </h4>
              </div>
              <p>
                در پهنه‌های سبز و درخشان شمال، شالیزار برنج ما با روش‌های
                پایدار و طبیعی، برنجی ناب و خوش‌عطر برای
                سفره‌های ایرانی تولید می‌کند.
              </p>
              <a href="/product/1/برنج" class="btn-angle"><i class="fas fa-arrow-left"></i></a>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 service-one-single">
          <div class="service-style-one-item p-0">
            <div class="thumb  mb-4">
              <a href="/tooka/باغ-جنگلی-توکا"><img src="/images/villa_tooka/1786386943012.jpg"
                  style="border-radius: 6px;" alt="تصویر یافت نشد" /></a>
            </div>
            <div class="info p-3 mb-5 pb-4">
              <div class="top">
                <h4>
                  <a href="/tooka/باغ-جنگلی-توکا">باغ جنگلی<span>توکا</span></a>
                </h4>
              </div>
              <p style="min-height: 115px;">
                باغ توکا، پهنه‌ای ۳۲ هزار متری در کوهپایه‌های سرسبز و مجاور رودخانه است که مرزهای کشاورزی مدرن و طبیعت
                بکر را به هم پیوند می‌دهد.
              </p>
              <a href="/tooka/باغ-جنگلی-توکا" class="btn-angle"><i class="fas fa-arrow-left"></i></a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 service-one-single">
          <div class="service-style-one-item p-0">
            <div class="thumb  mb-4">
              <a href="/afra/خانه-محوطه-جنگلی-افرا"><img src="/images/villa_afra/t3.jpg"
                  style="border-radius: 6px;min-height: 260px;" alt="تصویر یافت نشد" /></a>
            </div>
            <div class="info p-3 mb-5 pb-4">
              <div class="top">
                <h4>
                  <a href="/afra/خانه-محوطه-جنگلی-افرا"> خانه محوطه جنگلی<span>افرا</span></a>
                </h4>
              </div>
              <p style="min-height: 115px;">
                تجلی یک زندگی روستایی واقعی و پایدار در دل ارتفاعات شفت. «افرا» فقط یک اقامتگاه نیست؛ یک ملک ۸۶۰۰ متری
                است که در آغوش جنگل‌های باستانی هیرکانی آرام گرفته است.
              </p>
              <a href="/afra/خانه-محوطه-جنگلی-افرا" class="btn-angle"><i class="fas fa-arrow-left"></i></a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 service-one-single">
          <div class="service-style-one-item p-0">
            <div class="thumb  mb-4">
              <a href="/product/11/برنج-توما"><img src="/images/farm_tooma/t1.jpg"
                  style="border-radius: 6px;min-height: 260px;" alt="تصویر یافت نشد" /></a>
            </div>
            <div class="info p-3 mb-5 pb-4">
              <div class="top">
                <h4>
                  <a href="/product/11/برنج-توما"> مزرعه برنج<span>توما(صدری)</span></a>
                </h4>
              </div>
              <p style="min-height: 115px;">
                مزرعه توما؛ مهد کشت سنتی برنج صدری دم‌سیاه.​«توما» (در زبان تالشی به معنای نشا و بذر جوانه‌زده)، نمادی
                از آغاز یک فرایند اصیل در اکوسیستم کشاورزی گل‌بهار است. این مزرعه با وسعت ۱۵ هزار متر مربع در اراضی
                مرغوب روستای پیشده واقع شده و با تمرکز مطلق بر کشت یکی از ارزشمندترین ارقام برنج ایرانی، یعنی «صدری
                دم‌سیاه»، مدیریت می‌شود.
              </p>
              <a href="/product/11/برنج-توما" class="btn-angle"><i class="fas fa-arrow-left"></i></a>
            </div>
          </div>
        </div>
        <!-- پایان آیتم تکی -->
      </div>
    </div>
  </div>

  <!-- ===== ماموریت (حالت قبلی) ===== -->
  <!-- <div class="product-speciality-arae bg-cover" style="background-image: url(assets/img/shape/banner-1.jpg);">
    <div class="container">
      <div class="row">
        <div class="col-xl-6 col-md-8">
          <div class="product-speciality-info default-padding-bottom">
            <div class="product-badge">
              <h1> <strong>ماموریت </strong></h1>
            </div>
            <h2> <strong> ​«عرضه مستقیم آنچه خود به آن باور داریم» </strong></h2>
            <p>
              ماموریت ما در مزرعه گل‌بهار شامل تعهدات عملی زیر است:
              ​تولید اصیل و محدود: تنها محصولاتی را به دست شما می‌رسانیم که تمام مراحل کاشت، داشت و برداشت آن در
              زمین‌های خودمان و زیر نظر مستقیم خودمان انجام شده باشد.
              ​سلامت واقعی: تضمین می‌کنیم همان محصولی را عرضه کنیم که بدون استفاده از سموم شیمیایی مضر تولید شده و بر سر
              سفره خانواده خودمان قرار می‌گیرد.
              ​ارتباط بی‌واسطه: فراهم کردن بستری برای بازدید مشتریان، حضور خانواده‌ها در مزرعه و برگزاری رویدادها و
              ورکشاپ‌های تعاملی تا فاصله میان تولیدکننده و مصرف‌کننده از بین برود.
              ​مدیریت انضباط‌محور: اداره مزرعه با تکیه بر برنامه‌ریزی دقیق، ساختار مالی شفاف و استفاده از روش‌های مدرن
              مدیریتی برای تضمین استمرار کیفیت
            </p>

          </div>
        </div>
      </div>
    </div>
  </div> -->

  <!-- ===== معرفی تصویری سرزمین (طراحی HTML) ===== -->
  <style>
    .land-showcase {
      background: var(--bsn-cream);
      padding: 110px 0;
      overflow: hidden;
    }

    .land-showcase .showcase-head {
      text-align: center;
      margin-bottom: 60px;
    }

    .land-showcase .showcase-head h2 {
      font-size: clamp(1.8rem, 3.5vw, 2.8rem);
      margin-bottom: 14px;
    }

    .land-showcase .showcase-head p {
      color: var(--bsn-text-light);
      max-width: 640px;
      margin: 0 auto;
      line-height: 2;
    }

    .land-frame {
      position: relative;
      max-width: 980px;
      margin: 0 auto;
      padding: 18px;
    }

    /* قاب دوخطی */
    .land-frame::before {
      content: '';
      position: absolute;
      inset: 0;
      border: 1px solid var(--bsn-clay);
    }

    .land-frame::after {
      content: '';
      position: absolute;
      inset: 8px;
      border: 1px solid rgba(169, 144, 107, 0.45);
      pointer-events: none;
    }

    .land-frame img {
      width: 100%;
      display: block;
      position: relative;
      z-index: 1;
    }

    /* برچسب بالای قاب */
    .land-frame .land-label {
      position: absolute;
      top: -22px;
      right: 50%;
      transform: translateX(50%);
      background: var(--bsn-green-deep);
      color: #fff;
      font-size: 0.85rem;
      font-weight: 600;
      letter-spacing: 2px;
      padding: 10px 34px;
      z-index: 2;
    }

    /* نوار سه‌ویژگی زیر قاب */
    .land-features {
      max-width: 980px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      border: 1px solid var(--bsn-sand);
      background: #fff;
    }

    .land-features .feature {
      text-align: center;
      padding: 30px 20px;
      border-inline-start: 1px solid var(--bsn-sand);
    }

    .land-features .feature:first-child {
      border-inline-start: none;
    }

    .land-features .feature i {
      font-size: 1.6rem;
      color: var(--bsn-clay);
      margin-bottom: 12px;
      display: block;
    }

    .land-features .feature h6 {
      color: var(--bsn-green-deep);
      font-weight: 700;
      margin-bottom: 6px;
    }

    .land-features .feature small {
      color: var(--bsn-text-light);
      line-height: 1.8;
      display: block;
    }

    @media (max-width: 768px) {
      .land-showcase {
        padding: 70px 0;
      }

      .land-features {
        grid-template-columns: 1fr;
      }

      .land-features .feature {
        border-inline-start: none;
        border-top: 1px solid var(--bsn-sand);
      }
    }
  </style>
  <section class="land-showcase">
    <div class="container">
      <div class="showcase-head">
        <span class="bsn-eyebrow">سرزمین ما</span>
        <h2 class="bsn-heading">از باغ چای تا شالیزار؛ همه‌جا خانه‌ی ماست</h2>
        <p>
          زمین‌های گل بهار در دل طبیعت گیلان پراکنده‌اند؛ هرکدام با شخصیت خودشان، اما همه با یک تعهد مشترک:
          کشاورزی سالم، پایدار و دست‌نخورده.
        </p>
      </div>
      <div class="land-frame">
        <span class="land-label">گل بهار</span>
        <img src="assets/img/1771183100755.png" alt="سرزمین گل بهار">
      </div>
      <div class="land-features">
        <div class="feature">
          <i class="bi bi-tree"></i>
          <h6>طبیعت بکر</h6>
          <small>در آغوش جنگل‌های هیرکانی و کوهپایه‌های سرسبز تالش</small>
        </div>
        <div class="feature">
          <i class="bi bi-droplet"></i>
          <h6>آب و خاک زنده</h6>
          <small>کشاورزی بدون سم با تکیه بر چرخه‌ی طبیعی زمین</small>
        </div>
        <div class="feature">
          <i class="bi bi-people"></i>
          <h6>مردم محلی</h6>
          <small>تولید به دست اهالی روستا و با حمایت از اقتصاد محلی</small>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== داستان تولیدات ===== -->
  <section class="split-section tinted">
    <div class="container-fluid ">
      <div class="row g-0 align-items-stretch">
        <div class="col-lg-6">
          <div class="split-video">
            <video src="/video/7f6c1d83-9ab5-4a3a-a6d6-a6b706447d72.mp4" autoplay loop muted playsinline
              preload="auto"></video>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="split-content">
            <span class="bsn-eyebrow">تولیدات ما</span>
            <h2 class="bsn-heading">به وقتِ طبیعت و به شرطِ تازگی</h2>
            <p>
              ما در مزارع خود، همگام با نبض زمین و شرایط اقلیمی هر فصل قدم برمی‌داریم. تولیدات ما نه به روش‌های
              صنعتی و انبوه، بلکه به شیوه کاملاً سنتی، محلی و در مقیاس محدود تولید می‌شوند تا اصالت و کیفیت
              بی‌نظیر آن‌ها حفظ شود. موجودی محصولات کاملاً به فصل برداشت و چرخه‌ی طبیعی زمین بستگی دارد.
            </p>
            <ul class="bsn-list">
              <li><img src="assets/img/icon/rice.png" alt="برنج"> برنج گیلانی</li>
              <li><img src="assets/img/icon/tea.png" alt="چای"> چای کوهستان</li>
              <li><img src="assets/img/icon/13.png" alt="مرکبات"> مرکبات تازه و ...</li>
            </ul>
            <div>
              <a href="/products" class="bsn-link">مشاهده محصولات</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== چشم‌انداز ===== -->
  <section class="quote-section section-padding">
    <div class="container">
      <div class="quote-mark">&rdquo;</div>
      <h2 class="bsn-heading">چشم‌انداز ما</h2>
      <h5>طبیعت، جامعه و رشد تدریجی</h5>
      <p>
        چشم‌انداز ما در مزرعه گل‌بهار، تبدیل شدن به الگویی واقع‌بینانه و موفق از کشاورزی پایدار در منطقه است.
        ما به دنبال ادعاهای بزرگ یا تغییرات یک‌شبه نیستیم؛ بلکه می‌خواهیم گام‌به‌گام و به اندازه توانمان،
        زنجیره‌ای از تولید تا مصرف ایجاد کنیم که در آن زمین زنده بماند، گونه‌های زیستی منطقه حفظ شوند و
        رونق اقتصادی به صورت واقعی در بستر روستا جاری گردد.
      </p>
    </div>
  </section>

  <!-- ===== نقشه سرزمین ===== -->
  <section class="map-section section-padding">
    <div class="container">
      <!-- <span class="bsn-eyebrow"></span> -->
      <h2 class="bsn-heading mb-5">نقشه سرزمین گل بهار</h2>
      <img src="assets/img/map_3.png" alt="نقشه سرزمین گل بهار">
    </div>
  </section>

  <!-- مودال خوش‌آمد (موقتاً غیرفعال — جایگزین: مودال شب یلدا) -->
  <div class="modal fade" id="progressModal" tabindex="-1" aria-labelledby="taxModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="taxModalLabel">
            به نسخه آزمایشی (Beta) خوش آمدید
          </h5>
          <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="بستن"></button>
        </div>
        <div class="modal-body">
          <p class="text-muted mb-4">
            این سامانه در حال حاضر در فاز توسعه و بهینه‌سازی نهایی قرار دارد. در صورتی که با هرگونه اختلال مواجه شدید یا
            پیشنهادی برای بهبود عملکرد دارید، از شنیدن نظرات ارزشمند شما در بخش <br>[ارتباط با ما / ثبت بازخورد] <br>
            بسیار خوشحال خواهیم شد.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== مودال شب یلدا ===== -->
  <style>
    .yalda-dialog {
      max-width: 400px;
    }

    .yalda-content {
      position: relative;
      background: #1a120d;
      border: 1px solid rgba(197, 168, 128, 0.55);
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 30px 80px rgba(0, 0, 0, 0.55);
    }

    .yalda-img {
      width: 100%;
      display: block;
    }

    .yalda-close {
  position: absolute;
  top: 12px;
  inset-inline-end: 12px;
  z-index: 3;

  /* ابعاد ثابت و مربعی */
  width: 36px;
  height: 36px;
  padding: 0;
  margin: 0;
  box-sizing: border-box;

  /* گرد کردن کامل */
  border-radius: 50%;

  /* حذف ظاهر پیش‌فرض دکمه */
  border: 1px solid rgba(197, 168, 128, 0.45);
  background: rgb(163 133 114 / 65%);
  backdrop-filter: blur(6px);
  -webkit-backdrop-filter: blur(6px);

  /* وسط‌چین کردن علامت × */
  display: flex;
  align-items: center;
  justify-content: center;

  color: #c5a880;
  font-size: 1.1rem;
  line-height: 1;
  font-family: Arial, sans-serif; /* × در فونت فارسی ممکنه نامتقارن باشه */

  cursor: pointer;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
  transition: background 0.25s ease, color 0.25s ease, transform 0.25s ease;
}

.yalda-close:hover {
  background: #c5a880;
  color: #1a120d;
  transform: scale(1.06);
}

.yalda-close:focus-visible {
  outline: 2px solid #c5a880;
  outline-offset: 2px;
}

    .yalda-cta {
      padding: 16px 18px 18px;
      text-align: center;
      background: #1a120d;
    }

    .yalda-cta .greeting {
      color: #c5a880;
      font-weight: 700;
      font-size: 1.05rem;
      margin-bottom: 12px;
    }

    .yalda-btn {
      display: inline-block;
      background: #c5a880;
      color: #221408;
      font-weight: 700;
      font-size: 0.95rem;
      padding: 10px 38px;
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .yalda-btn:hover {
      background: #d9bd94;
      color: #221408;
      transform: translateY(-2px);
    }
  </style>
  <div class="modal fade" id="yaldaModal" tabindex="-1" aria-labelledby="yaldaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered yalda-dialog">
      <div class="modal-content yalda-content">
        <button type="button" class="yalda-close" data-bs-dismiss="modal" aria-label="بستن">&times;</button>
        <img src="/assets/img/72df322d-bd5a-4333-a0a0-yalda.jpg" class="yalda-img"
          alt="پکیج هدیه شب یلدا گل‌بهار — چای سوا، انار و شمع">
        <div class="yalda-cta">
          <div class="greeting">شب یلدا مبارک ✨</div>
          <!-- <a href="/contact" class="yalda-btn">سفارش پکیج یلدا</a> -->
        </div>
      </div>
    </div>
  </div>

  @include('site/master/footer')
  @include('site/master/footerjs')
  <script>
    $(document).ready(function() {
      // مودال بتا موقتاً غیرفعال شد — مودال شب یلدا جایگزین شده است
      // $("#progressModal").modal('show');

      // نمایش خودکار مودال شب یلدا
    /*  setTimeout(function() {
        $("#yaldaModal").modal('show');
      }, 600);
    });*/

    // ظاهرشدن تدریجی عکس/ویدیوی معرفی هنگام رسیدن اسکرول
    (function() {
      var img = document.querySelector('.intro-media img, .intro-media video');
      if (!img) return;
      if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function(entries) {
          entries.forEach(function(entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('revealed');
              io.unobserve(entry.target);
            }
          });
        }, {
          threshold: 0.25
        });
        io.observe(img);
      } else {
        img.classList.add('revealed');
      }
    })();

    // ظاهرشدن پله‌ای آیتم‌های «دنیای گل بهار» از پایین به بالا
    (function() {
      var items = document.querySelectorAll('#worlds .service-one-single');
      if (!items.length) return;
      if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function(entries) {
          entries.forEach(function(entry) {
            if (entry.isIntersecting) {
              // هر آیتم با ۱۵۰ میلی‌ثانیه تاخیر پله‌ای بعد از قبلی
              var delay = parseInt(entry.target.dataset.revealDelay || 0, 10);
              setTimeout(function() {
                entry.target.classList.add('revealed');
              }, delay);
              io.unobserve(entry.target);
            }
          });
        }, {
          threshold: 0.15
        });
        items.forEach(function(item, i) {
          item.dataset.revealDelay = (i % 3) * 150;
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
