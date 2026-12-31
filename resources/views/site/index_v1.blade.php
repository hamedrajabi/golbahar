<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <meta name="description" content=" ویلا جنگلی- اقامتگاه کوهستانی-محصولات ارگانیک-چای-برنج">
  <meta name=" Keywords" content=" ویلا جنگلی- اقامتگاه کوهستانی-محصولات ارگانیک-چای-برنج">
  <meta property=" og:title" content="گل بهار" />
  <meta property="og:description" content="  ویلا جنگلی- اقامتگاه کوهستانی-محصولات ارگانیک-چای-برنج " />
  <meta property=" og:url" content="https://golbahar.net" />
  <meta property="og:image:width" content="1400" />
  <meta property="og:image:height" content="585" />
  <meta property="og:image" content="https://golbahar.net/assets/img/logo6.png?w=1400&amp;h=585&amp;fit=crop" />
  <meta property="og:type" content="website" />
  <meta property="og:locale" content="fa" />
  <title>گل بها1ر</title>

  <script type="application/ld+json">{
        "@context": "http://schema.org",
        "@type": "WebSite",
        "name": "گل بهار",
        "url": "https://golbahar.net",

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
    <video src="/video/My%20movie%206.mp4" autoplay loop muted playsinline preload="metadata"></video>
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

  <!-- ===== معرفی کوتاه با تصویر ===== -->
  <style>
    .intro-section {
      background: var(--bsn-cream);
      overflow: hidden;
    }

    .intro-media {
      position: relative;
      padding: 0 22px 22px 0;
    }

    /* خط تزئینی پشت عکس */
    .intro-media::before {
      content: '';
      position: absolute;
      top: 22px;
      right: 0;
      width: 100%;
      height: 100%;
      background: transparent;
      border: 1px solid var(--bsn-clay);
      z-index: 0;
    }

    .intro-media img {
      position: relative;
      z-index: 1;
      width: 100%;
      display: block;
      /* aspect-ratio: 4 / 3; */
      /* object-fit: cover; */
      /* افکت ظاهرشدن تدریجی هنگام رسیدن اسکرول */
      opacity: 0;
      transform: translateY(40px) scale(0.97);
      transition: opacity 1.2s ease, transform 1.2s ease;
    }

    .intro-media img.revealed {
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
              چیدن برگ چای از باغ و چشیدن برنج تازه&zwnj;ی مزرعه — همه&zwnj;چیز از زمینِ خودمان، به دستِ خودمان.
            </p>
            
            <!-- <a href="/about" class="bsn-link">داستان ما</a> -->
          </div>
        </div>
        <div >
          <div class="intro-media">
            <img src="assets/img/golbahar_v1.jpg" alt="سرزمین گل بهار">
            <!-- <div class="intro-seal">
              <i class="bi bi-flower1"></i>
              <span>زمینِ خودمان<br>به دستِ خودمان</span>
            </div> -->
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
              <a href="#"><img src="assets/img/service_golbahar.jpg" style="border-radius: 6px;"
                  alt="تصویر یافت نشد" /></a>
            </div>
            <div class="info p-3 mb-5 pb-4">
              <div class="top">
                <h4>
                  <a href="#">مزرعه <span>گل بهار</span></a>
                </h4>
              </div>
              <p>
                مزرعه‌ای سرشار از طراوت و زندگی؛ جایی که زمین و دستان مردم،
                بهترین محصولات ارگانیک را برای سلامتی شما به
                ارمغان می‌آورند.
              </p>
              <a href="#" class="btn-angle"><i class="fas fa-arrow-left"></i></a>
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
              preload="metadata"></video>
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

  <!-- مودال خوش‌آمد -->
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

  @include('site/master/footer')
  @include('site/master/footerjs')
  <script>
    $(document).ready(function() {
      $("#progressModal").modal('show');
    });

    // ظاهرشدن تدریجی عکس معرفی هنگام رسیدن اسکرول
    (function() {
      var img = document.querySelector('.intro-media img');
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
