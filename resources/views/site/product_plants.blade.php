<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="گل و گیاه زینتی گل‌بهار - گیاهان آپارتمانی و فضای باز با ریشه‌پر و تثبیت‌شده، گلدان‌های اختصاصی و شناسنامه دیجیتال">
  <meta name="Keywords" content="گل و گیاه زینتی، گیاه آپارتمانی، کالانکوئه، گل‌بهار">
  <link rel="canonical" href="{{ url('/product/گل-و-گیاه-تزئینی') }}">
  <meta property="og:title" content="گل و گیاه زینتی گل‌بهار" />
  <meta property="og:description" content="طبیعت زنده و ماندگار؛ از گلخانه‌های تخصصی مزرعه تا فضای زندگی شما" />
  <meta property="og:url" content="{{ url('/product/گل-و-گیاه-تزئینی') }}" />
  <meta property="og:image" content="https://golbahar.net/images/product_plants/banner.jpg" />
  <meta property="og:type" content="product" />
  <meta property="og:locale" content="fa" />
  <meta name="twitter:card" content="summary_large_image">
  <title>گل و گیاه زینتی | گل بهار</title>

  <!-- Favicons -->
  <link href="assets/img/favicon_m.png" rel="icon">
  <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">

  <style>
    :root {
      --pl-green-deep: #1e3325;
      --pl-green: #2f4a38;
      --pl-cream: #f7f4ec;
      --pl-sand: #e3dccb;
      --pl-clay: #a9906b;
      --pl-sage: #5c7a52;
      --pl-text: #4a4f45;
      --pl-text-light: #7c8074;
    }

    body {
      background: var(--pl-cream);
      color: var(--pl-text);
    }

    nav.navbar ul.nav>li>a {
      padding: 10px 15px !important;
    }

    /* ===== سربرگ ===== */
    .pl-pagehead {
      padding: 64px 20px 46px;
      text-align: center;
      background: var(--pl-cream);
    }

    .pl-pagehead h1 {
      font-size: clamp(2.4rem, 6vw, 4.2rem);
      font-weight: 800;
      color: var(--pl-green-deep);
      letter-spacing: -1px;
      margin-bottom: 10px;
    }

    .pl-pagehead .tagline {
      color: var(--pl-sage);
      font-weight: 700;
      letter-spacing: 2px;
      font-size: 0.95rem;
      margin-bottom: 28px;
    }

    .pl-pagehead .intro {
      max-width: 720px;
      margin: 0 auto;
      font-size: 1.1rem;
      line-height: 2.2;
      color: var(--pl-text);
    }

    /* ===== بنر ===== */
    .pl-banner {
      width: 100%;
      overflow: hidden;
    }

    .pl-banner img {
      width: 100%;
      height: auto;
      display: block;
    }

    /* ===== داستان ===== */
    .pl-story {
      padding: 90px 0;
      background: #fff;
      overflow: hidden;
    }

    .pl-story .eyebrow {
      display: inline-block;
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--pl-clay);
      margin-bottom: 14px;
    }

    .pl-story h2 {
      color: var(--pl-green-deep);
      font-weight: 800;
      font-size: clamp(1.8rem, 3.8vw, 2.8rem);
      line-height: 1.5;
      margin-bottom: 8px;
    }

    .pl-story .subtitle {
      color: var(--pl-sage);
      font-weight: 700;
      font-size: 1.05rem;
      margin-bottom: 20px;
    }

    .pl-story p {
      line-height: 2.2;
      text-align: justify;
      font-size: 1.02rem;
      margin-bottom: 16px;
    }

    .pl-story .pack-wrap {
      position: relative;
      padding: 0 0 0 26px;
      height: 100%;
      display: flex;
      align-items: center;
    }

    .pl-story .pack-wrap::before {
      content: '';
      position: absolute;
      inset: 26px 0 26px 26px;
      border: 1px solid var(--pl-clay);
      pointer-events: none;
    }

    .pl-story .pack-wrap img {
      width: 100%;
      border-radius: 6px;
      position: relative;
      z-index: 1;
      box-shadow: 0 20px 55px rgba(30, 51, 37, 0.16);
      display: block;
    }

    .pl-cta {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: var(--pl-green);
      color: #fff;
      font-weight: 700;
      padding: 15px 44px;
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 10px 26px rgba(47, 74, 56, 0.28);
      margin-top: 26px;
    }

    .pl-cta:hover {
      background: var(--pl-green-deep);
      color: #fff;
      transform: translateY(-3px);
    }

    /* ===== مزایای تمایزبخش ===== */
    .pl-values {
      background: var(--pl-cream);
      padding: 90px 0;
    }

    .pl-values .head {
      text-align: center;
      margin-bottom: 50px;
    }

    .pl-values .head h2 {
      color: var(--pl-green-deep);
      font-weight: 800;
      font-size: clamp(1.6rem, 3.2vw, 2.4rem);
    }

    .pl-value {
      background: #fff;
      border: 1px solid var(--pl-sand);
      border-radius: 18px;
      padding: 36px 28px;
      height: 100%;
      transition: all 0.35s ease;
    }

    .pl-value:hover {
      transform: translateY(-6px);
      box-shadow: 0 22px 50px rgba(30, 51, 37, 0.12);
    }

    .pl-value .icon {
      width: 62px;
      height: 62px;
      border-radius: 50%;
      background: #e9efe4;
      color: var(--pl-sage);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.6rem;
      margin-bottom: 20px;
    }

    .pl-value h3 {
      color: var(--pl-green-deep);
      font-weight: 700;
      font-size: 1.2rem;
      margin-bottom: 12px;
    }

    .pl-value p {
      color: var(--pl-text-light);
      line-height: 2;
      font-size: 0.94rem;
      margin-bottom: 0;
      text-align: justify;
    }

    /* ===== نقل قول ===== */
    .pl-quote {
      background: var(--pl-green-deep);
      color: #fff;
      text-align: center;
      padding: 100px 24px;
      position: relative;
      overflow: hidden;
    }

    .pl-quote::before {
      content: '';
      position: absolute;
      top: -160px;
      inset-inline-start: -160px;
      width: 460px;
      height: 460px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(92, 122, 82, 0.28), transparent 70%);
    }

    .pl-quote .mark {
      font-size: 4rem;
      line-height: 1;
      color: var(--pl-sage);
      font-family: serif;
      margin-bottom: 6px;
    }

    .pl-quote p {
      max-width: 720px;
      margin: 0 auto 14px;
      font-size: clamp(1.15rem, 2.2vw, 1.5rem);
      line-height: 2;
      color: rgba(255, 255, 255, 0.92);
    }

    .pl-quote .attr {
      color: var(--pl-sand);
      font-size: 0.9rem;
      letter-spacing: 2px;
      margin-top: 20px;
    }

    @media (max-width: 991px) {
      .pl-story {
        padding: 60px 0;
      }

      .pl-story .pack-wrap {
        margin-bottom: 40px;
        padding: 0 0 0 18px;
      }

      .pl-values {
        padding: 60px 0;
      }

      .pl-quote {
        padding: 70px 20px;
      }
    }
  </style>
  @include('site/master/header')
</head>

<body class="about-page">

  @include('site/master/headmenu')
  <!-- ===== بنر تمام‌عرض ===== -->
  <div class="pl-banner">
    <img src="/images/product_plants/banner.jpg" alt="گل و گیاه زینتی گل‌بهار">
  </div>
  <!-- ===== سربرگ ===== -->
  <div class="pl-pagehead">
    <h1>گل و گیاه زینتی</h1>
    <div class="tagline">طبیعت زنده و ماندگار</div>
    <p class="intro">
      از گلخانه‌های تخصصی مزرعه گل‌بهار تا فضای زندگی شما؛ سرسبزی، طراوت و هوای پاک برای خانه، محیط کار و
      باغچه‌ها.
    </p>
  </div>



  <!-- ===== داستان ===== -->
  <section class="pl-story">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5 order-lg-2">
          <div class="pack-wrap">
            <img src="/images/product_plants/pot.jpg" alt="گیاه زینتی در گلدان سفالی">
          </div>
        </div>
        <div class="col-lg-7 order-lg-1">
          <span class="eyebrow">Ornamental Plants &amp; Flowers</span>
          <h2>گیاهانی که آماده‌ی زندگی با شما هستند</h2>
          <div class="subtitle">از گلخانه‌های تخصصی مزرعه، مستقیم تا خانه و باغچه‌ی شما</div>
          <p>
            مزرعه گل‌بهار با تکیه بر اقلیم مستعد و شیوه‌های نوین باغبانی، مجموعه‌ای منتخبی از مقاوم‌ترین،
            باکیفیت‌ترین و زیباترین گیاهان آپارتمانی و زینتی فضای باز را پرورش می‌دهد. هر گیاه در بستری غنی و
            با نظارت مستمر کارشناسان گیاه‌پزشکی به عمل آمده و آماده است تا سرسبزی، طراوت و هوای پاک را به خانه،
            محیط کار و باغچه‌های شما هدیه دهد.
          </p>
          <!-- <a href="/contact" class="pl-cta">
            ثبت سفارش
            <i class="fas fa-arrow-left"></i>
          </a> -->
        </div>
      </div>
    </div>
  </section>

  <!-- ===== مزایای تمایزبخش ===== -->
  <section class="pl-values">
    <div class="container">
      <div class="head">
        <h2>چرا گیاهان گل‌بهار؟</h2>
      </div>
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="pl-value">
            <div class="icon"><i class="fas fa-seedling"></i></div>
            <h3>ریشه‌پر و تثبیت‌شده</h3>
            <p>
              بر خلاف گیاهان بارآمده در شرایط ناپایدار، تمامی ارقام گل‌بهار پس از گذراندن دوره‌ی کامل
              ریشه‌دوانی و سازگاری اقلیمی به فروش می‌رسند تا پس از جابه‌جایی دچار شوک نشوند.
            </p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="pl-value">
            <div class="icon"><i class="fas fa-vase"></i></div>
            <h3>گلدان‌های اختصاصی برند</h3>
            <p>
              امکان سفارش گیاهان در گلدان‌های سرامیکی دست‌ساز و مات با نشان مزرعه گل‌بهار؛ مناسب برای
              چیدمان‌های مدرن یا هدیه‌های اداری و شخصی لوکس.
            </p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="pl-value">
            <div class="icon"><i class="fas fa-qrcode"></i></div>
            <h3>شناسنامه اختصاصی و کد رهگیری</h3>
            <p>
              همراه با هر گیاه، یک شناسنامه دیجیتال ارائه می‌شود که با اسکن آن، جدول دقیق نیازهای نوری، دمایی،
              دوره‌ی آبیاری و نوع خاک در اختیار شما قرار می‌گیرد.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== نقل قول ===== -->
  <section class="pl-quote">
    <div class="mark">&rdquo;</div>
    <p>
      یک گیاهِ سالم، ساکت‌ترین عضو خانواده است؛ سال‌ها همراهتان می‌ماند و هر روز هوای تازه می‌آورد.
    </p>
    <div class="attr">از مزرعه گل‌بهار</div>
  </section>

  @include('site/master/footer')

  @include('site/master/footerjs')

</body>

</html>
