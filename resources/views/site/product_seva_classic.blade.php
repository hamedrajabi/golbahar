<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description"
    content="چای سوا؛ دست‌چین از باغات چای فومن و شفت. چای سیاه و چای سبز ممتاز، به روش سنتی و بدون اسانس و افزودنی شیمیایی.">
  <link rel="canonical" href="{{ url('/product/چای-سوا-کلاسیک') }}">
  <meta name="Keywords" content="چای سوا، چای سیاه ممتاز، چای سبز ممتاز، چای گیلان، فومن، شفت، گل بهار">
  <meta property="og:title" content="چای سوا | دست‌چین از باغات فومن و شفت" />
  <meta property="og:description" content="تخصص ما در «سوا»، حفظ میراث کشاورزی ایران با استانداردهای مدرن است." />
  <meta property="og:url" content="{{ url('/product/چای-سوا-کلاسیک') }}" />
  <meta property="og:image" content="https://golbahar.net/images/product_seva/banner.jpg" />
  <meta property="og:type" content="product" />
  <meta property="og:locale" content="fa_IR" />
  <meta name="twitter:card" content="summary_large_image">
  <title>چای سوا | دست‌چین از باغات چای فومن و شفت</title>

  <!-- Favicons -->
  <link href="/assets/img/favicon_m.png" rel="icon">
  <link href="/assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">
  <link href="/assets/css/Vazirmatn-font-face.css" rel="stylesheet">

  <style>
    :root {
      --cl-green-deep: #1e3325;
      --cl-green: #2f4a38;
      --cl-jade: #5c7a52;
      --cl-cream: #f7f4ec;
      --cl-cream-2: #efe9db;
      --cl-sand: #e3dccb;
      --cl-clay: #a9906b;
      --cl-amber: #b07827;
      --cl-text: #4a4f45;
      --cl-text-light: #7c8074;
      --cl-display: "Vazirmatn", "Shabnam", Tahoma, sans-serif;
      --cl-body: "Shabnam", "IRSans", Tahoma, sans-serif;
    }

    body {
      background: var(--cl-cream);
      color: var(--cl-text);
      font-family: var(--cl-body);
      overflow-x: hidden;
    }

    .cl-wrap {
      direction: rtl;
    }

    .cl-wrap h1,
    .cl-wrap h2,
    .cl-wrap h3 {
      font-family: var(--cl-display);
      color: var(--cl-green-deep);
    }

    /* ============ بنر قهرمان ============ */
    .cl-hero {
      position: relative;
      min-height: 74vh;
      display: flex;
      align-items: center;
      overflow: hidden;
      background: var(--cl-green-deep);
    }

    .cl-hero .hero-img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: scale(1.05);
      animation: cl-kenburns 16s ease-out forwards;
    }

    @keyframes cl-kenburns {
      to {
        transform: scale(1);
      }
    }

    .cl-hero::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to left,
          rgba(30, 51, 37, 0.94) 0%,
          rgba(30, 51, 37, 0.78) 38%,
          rgba(30, 51, 37, 0.25) 75%,
          rgba(30, 51, 37, 0.05) 100%);
    }

    .cl-hero .container {
      position: relative;
      z-index: 2;
      padding: 90px 0;
    }

    .cl-hero .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      color: var(--cl-sand);
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 3px;
      margin-bottom: 18px;
    }

    .cl-hero .eyebrow::before {
      content: '';
      width: 42px;
      height: 1px;
      background: var(--cl-clay);
    }

    .cl-hero h1 {
      font-size: clamp(2.6rem, 7vw, 4.6rem);
      font-weight: 900;
      color: #fff;
      line-height: 1.35;
      margin-bottom: 12px;
    }

    .cl-hero .tagline {
      font-size: clamp(1.05rem, 2.2vw, 1.35rem);
      font-weight: 700;
      color: var(--cl-sand);
      margin-bottom: 26px;
    }

    .cl-hero .intro {
      max-width: 620px;
      font-size: 1.05rem;
      line-height: 2.3;
      color: rgba(255, 255, 255, 0.88);
      text-align: justify;
    }

    .cl-hero .scroll-cue {
      position: absolute;
      bottom: 26px;
      inset-inline-start: 50%;
      transform: translateX(50%);
      z-index: 3;
      color: rgba(255, 255, 255, 0.75);
      font-size: 1.2rem;
      animation: cl-bounce 2s infinite;
      text-decoration: none;
    }

    @keyframes cl-bounce {

      0%,
      100% {
        transform: translateX(50%) translateY(0);
      }

      50% {
        transform: translateX(50%) translateY(8px);
      }
    }

    /* ============ نوار آمار ============ */
    .cl-strip {
      background: var(--cl-green-deep);
      color: #fff;
      padding: 34px 0;
    }

    .cl-strip .cell {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      padding: 8px 12px;
      text-align: right;
    }

    .cl-strip .cell i {
      font-size: 1.5rem;
      color: var(--cl-clay);
    }

    .cl-strip .cell b {
      display: block;
      font-family: var(--cl-display);
      font-size: 1.02rem;
      font-weight: 800;
      color: #fff;
    }

    .cl-strip .cell span {
      font-size: 0.82rem;
      color: rgba(255, 255, 255, 0.65);
    }

    .cl-strip .divider {
      width: 1px;
      background: rgba(255, 255, 255, 0.14);
      align-self: stretch;
      margin: 6px 0;
    }

    /* ============ بخش‌های محصول ============ */
    .cl-product {
      padding: 110px 0;
    }

    .cl-product.on-white {
      background: #fff;
    }

    .cl-product.on-cream {
      background: var(--cl-cream);
    }

    .cl-product .lat {
      display: block;
      font-family: Georgia, 'Times New Roman', serif;
      font-style: italic;
      font-size: 0.95rem;
      letter-spacing: 2px;
      margin-bottom: 10px;
    }

    .cl-product .lat.black {
      color: var(--cl-amber);
    }

    .cl-product .lat.green {
      color: var(--cl-jade);
    }

    .cl-product h2 {
      font-size: clamp(1.7rem, 3.6vw, 2.6rem);
      font-weight: 900;
      line-height: 1.6;
      margin-bottom: 8px;
    }

    .cl-product .rule {
      width: 64px;
      height: 3px;
      border-radius: 3px;
      margin: 18px 0 26px;
    }

    .cl-product .rule.black {
      background: var(--cl-amber);
    }

    .cl-product .rule.green {
      background: var(--cl-jade);
    }

    .cl-product p {
      text-align: justify;
      line-height: 2.4;
      font-size: 1.02rem;
      margin-bottom: 16px;
      color: var(--cl-text);
    }

    .cl-feat {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 13px 0;
      border-bottom: 1px dashed var(--cl-sand);
    }

    .cl-feat:last-child {
      border-bottom: none;
    }

    .cl-feat .ic {
      flex: 0 0 auto;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--cl-cream-2);
      color: var(--cl-green);
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .cl-feat:hover .ic {
      background: var(--cl-green);
      color: #fff;
      transform: rotate(-8deg) scale(1.06);
    }

    .cl-feat span {
      font-weight: 600;
      color: var(--cl-green-deep);
      font-size: 0.98rem;
    }

    /* قاب تصویر محصول */
    .cl-media {
      position: relative;
      padding: 0 22px 22px 0;
    }

    .cl-media::before {
      content: '';
      position: absolute;
      top: 22px;
      right: 0;
      bottom: 0;
      left: 22px;
      border: 1px solid var(--cl-clay);
      border-radius: 10px;
      pointer-events: none;
    }

    .cl-media img {
      position: relative;
      z-index: 1;
      width: 100%;
      border-radius: 10px;
      display: block;
      box-shadow: 0 26px 60px rgba(30, 51, 37, 0.18);
      transition: transform 0.5s ease;
    }

    .cl-media:hover img {
      transform: translateY(-6px);
    }

    .cl-media .badge-note {
      position: absolute;
      z-index: 2;
      bottom: -16px;
      inset-inline-start: -14px;
      background: var(--cl-green-deep);
      color: #fff;
      font-size: 0.8rem;
      font-weight: 700;
      padding: 10px 18px;
      border-radius: 40px;
      box-shadow: 0 12px 26px rgba(30, 51, 37, 0.3);
    }

    /* ============ روایت برند ============ */
    .cl-story {
      background: var(--cl-cream-2);
      padding: 110px 0;
      overflow: hidden;
    }

    .cl-story .poster {
      position: relative;
      max-width: 460px;
      margin: 0 auto;
    }

    .cl-story .poster img {
      width: 100%;
      display: block;
      border-radius: 8px;
      box-shadow: 0 30px 70px rgba(30, 51, 37, 0.25);
      transform: rotate(-1.6deg);
      transition: transform 0.5s ease;
    }

    .cl-story .poster:hover img {
      transform: rotate(0deg) translateY(-6px);
    }

    .cl-story h2 {
      font-size: clamp(1.6rem, 3.2vw, 2.3rem);
      font-weight: 900;
      line-height: 1.7;
      margin-bottom: 22px;
    }

    .cl-story p {
      text-align: justify;
      line-height: 2.4;
      font-size: 1.02rem;
      margin-bottom: 16px;
    }

    .cl-story .esta {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      margin-top: 14px;
      background: #fff;
      border: 1px solid var(--cl-sand);
      border-radius: 60px;
      padding: 12px 22px;
      font-weight: 700;
      color: var(--cl-green-deep);
      font-size: 0.92rem;
    }

    .cl-story .esta i {
      color: var(--cl-amber);
      font-size: 1.15rem;
    }

    /* ============ مجموعه محصولات ============ */
    .cl-collection {
      padding: 110px 0 0;
      background: #fff;
      text-align: center;
    }

    .cl-collection .lat {
      display: block;
      font-family: Georgia, 'Times New Roman', serif;
      font-style: italic;
      letter-spacing: 2px;
      color: var(--cl-clay);
      margin-bottom: 10px;
    }

    .cl-collection h2 {
      font-size: clamp(1.7rem, 3.4vw, 2.5rem);
      font-weight: 900;
      margin-bottom: 14px;
    }

    .cl-collection .sub {
      max-width: 640px;
      margin: 0 auto 46px;
      line-height: 2.3;
      color: var(--cl-text);
    }

    .cl-collection .bleed {
      position: relative;
      overflow: hidden;
    }

    .cl-collection .bleed img {
      width: 100%;
      display: block;
      max-height: 620px;
      object-fit: cover;
    }

    .cl-collection .chips {
      position: absolute;
      bottom: 0;
      inset-inline: 0;
      display: flex;
      justify-content: center;
      gap: 14px;
      flex-wrap: wrap;
      padding: 26px 16px;
      background: linear-gradient(to top, rgba(30, 51, 37, 0.82), transparent);
    }

    .cl-collection .chips span {
      background: rgba(247, 244, 236, 0.94);
      color: var(--cl-green-deep);
      font-weight: 700;
      font-size: 0.88rem;
      padding: 9px 20px;
      border-radius: 40px;
    }

    /* ============ نقل قول ============ */
    .cl-quote {
      background: var(--cl-green-deep);
      color: #fff;
      text-align: center;
      padding: 110px 24px;
      position: relative;
      overflow: hidden;
    }

    .cl-quote::before,
    .cl-quote::after {
      content: '';
      position: absolute;
      width: 420px;
      height: 420px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(227, 220, 203, 0.09), transparent 70%);
    }

    .cl-quote::before {
      top: -180px;
      inset-inline-start: -140px;
    }

    .cl-quote::after {
      bottom: -180px;
      inset-inline-end: -140px;
    }

    .cl-quote .mark {
      font-family: Georgia, serif;
      font-size: 4.4rem;
      line-height: 1;
      color: var(--cl-clay);
      margin-bottom: 4px;
    }

    .cl-quote p {
      position: relative;
      z-index: 1;
      max-width: 700px;
      margin: 0 auto;
      font-family: var(--cl-display);
      font-weight: 700;
      font-size: clamp(1.2rem, 2.4vw, 1.6rem);
      line-height: 2.2;
      color: rgba(255, 255, 255, 0.95);
    }

    .cl-quote .attr {
      margin-top: 22px;
      color: var(--cl-sand);
      font-size: 0.88rem;
      letter-spacing: 3px;
    }

    /* ============ نمایش در اسکرول ============ */
    .rv {
      opacity: 0;
      transform: translateY(30px);
      transition: opacity 0.8s ease, transform 0.8s ease;
    }

    .rv.on {
      opacity: 1;
      transform: none;
    }

    @media (max-width: 991px) {
      .cl-product {
        padding: 70px 0;
      }

      .cl-story {
        padding: 70px 0;
      }

      .cl-story .poster {
        margin-bottom: 50px;
      }

      .cl-collection {
        padding-top: 70px;
      }

      .cl-strip .divider {
        display: none;
      }

      .cl-hero {
        min-height: 62vh;
      }

      .cl-hero .intro {
        font-size: 0.98rem;
      }
    }

    /* ==== اصلاحات موبایل: padding مناسب متن‌های بلند ==== */
    @media (max-width: 767px) {

      /* بنر: کمتر کردن ارتفاع و فاصله داخلی + حاشیهٔ افقی لبه */
      .cl-hero .container {
        padding: 48px 18px;
      }

      .cl-hero .intro {
        line-height: 2;
      }

      /* نقل‌قول: پدینگ عمودی کمتر + حاشیهٔ افقی */
      .cl-quote {
        padding: 64px 20px;
      }

      .cl-quote p {
        line-height: 1.9;
      }

      /* بخش‌های محصول و روایت: پدینگ عمودی کمتر */
      .cl-product,
      .cl-story {
        padding: 48px 0;
      }

      .cl-product p,
      .cl-story p {
        line-height: 2;
        font-size: 0.95rem;
        text-align: right;
      }

      /* قاب تصویر: پدینگ آفست کمتر تا عرض بیشتری بگیرد */
      .cl-media {
        padding: 0 14px 14px 0;
      }

      .cl-media::before {
        inset: 14px 0 14px 14px;
      }

      /* مجموعه محصولات */
      .cl-collection {
        padding-top: 48px;
      }

      .cl-collection .sub {
        margin-bottom: 32px;
        line-height: 2;
        padding: 0 6px;
      }

      /* نوار آمار: فشرده‌تر */
      .cl-strip {
        padding: 20px 0;
      }

      .cl-strip .cell {
        padding: 6px 8px;
      }
    }

    nav.navbar ul.nav>li>a {
      padding: 10px 15px !important;
    }
  </style>
  @include('site/master/header')
</head>

<body class="about-page">

  @include('site/master/headmenu')

  <div class="cl-wrap">

    <!-- ===== بنر قهرمان ===== -->
    <section class="cl-hero" id="top">
      <img class="hero-img" src="/images/product_seva/banner.jpg" alt="فنجان چای کهربایی در دل باغ چای سوا">
      <div class="container">
        <div class="rv on">
          <div class="eyebrow">SEVA TEA — GILAN</div>
          <h1>چای سوا</h1>
          <div class="tagline">دست‌چین از باغات چای فومن و شفت</div>
          <p class="intro">
            تخصص ما در «سوا»، حفظ میراث کشاورزی ایران با استانداردهای مدرن است؛ چای‌هایی به روش سنتی و بدون
            افزودنی‌های شیمیایی، تا در هر فنجان طعم واقعی چای اصیل ایرانی را تجربه کنید.
          </p>
        </div>
      </div>
      <a href="#strip" class="scroll-cue" aria-label="ادامه صفحه"><i class="fas fa-chevron-down"></i></a>
    </section>

    <!-- ===== نوار اعتبار ===== -->
    <section class="cl-strip" id="strip">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-4 col-md-4 col-12">
            <div class="cell">
              <i class="fas fa-location-dot"></i>
              <div>
                <b>فومن و شفت</b>
                <span>مرغوب‌ترین باغات چای گیلان</span>
              </div>
            </div>
          </div>
          <!-- <div class="d-none d-md-flex divider"></div> -->
          <div class="col-lg-4 col-md-4 col-12">
            <div class="cell">
              <i class="fas fa-hand-sparkles"></i>
              <div>
                <b>دست‌چین بهاره</b>
                <span>برداشت غنچه‌های جوان در فصل بهار</span>
              </div>
            </div>
          </div>
          <!-- <div class="d-none d-md-flex divider"></div> -->
          <div class="col-lg-4 col-md-4 col-12">
            <div class="cell">
              <i class="fas fa-award"></i>
              <div>
                <b>عضو ESTA</b>
                <span>انجمن چای تخصصی اروپا</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== چای سیاه ممتاز ===== -->
    <section class="cl-product on-white">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-6 order-lg-2 rv">
            <div class="cl-media">
              <img src="/images/product_seva/green.jpg" alt="بسته‌بندی چای سیاه ممتاز سوا کنار فنجان دمنوش کهربایی">
              <div class="badge-note"><i class="fas fa-mug-hot"></i>&nbsp; رنگ کهربایی درخشان</div>
            </div>
          </div>
          <div class="col-lg-6 order-lg-1 rv">
            <span class="lat black">Seva Premium Black Tea</span>
            <h2>چای سیاه ممتاز «سوا»</h2>
            <div class="rule black"></div>
            <p>
              در قلب جنگل‌های مه‌آلود و بکر شفت و فومن، چای سیاه ممتاز «سوا» متولد می‌شود. این محصول،
              دست‌چین‌شده از مرغوب‌ترین باغاتِ واقع در فومن و شفت است؛ منطقه‌ای که به دلیل اقلیم
              منحصر‌به‌فردش، چایی با بدنه قوی، رنگ کهربایی درخشان و رایحه‌ای سنگین و اصیل تولید می‌کند.
            </p>
            <p>
              این چای به روش سنتی و بدون افزودنی‌های شیمیایی تولید شده تا در هر فنجان، طعم واقعی و
              گسیِ ملایم چای اصیل ایرانی را با نت‌های ملایم مالت و گل‌های وحشی تجربه کنید.
            </p>
            <div class="mt-4">
              <div class="cl-feat"><span class="ic"><i class="fas fa-leaf"></i></span> <span>دست‌چین بهاره</span></div>
              <div class="cl-feat"><span class="ic"><i class="fas fa-temperature-half"></i></span> <span>اکسیداسیون
                  کنترل‌شده</span></div>
              <div class="cl-feat"><span class="ic"><i class="fas fa-ban"></i></span> <span>بدون اسانس و افزودنی</span>
              </div>
              <div class="cl-feat"><span class="ic"><i class="fas fa-shield-heart"></i></span> <span>سرشار از
                  آنتی‌اکسیدان‌های طبیعی</span></div>
              <div class="cl-feat"><span class="ic"><i class="fas fa-mug-hot"></i></span> <span>رنگ شفاف کهربایی و طعمی
                  غنی که تا آخرین قطره در یاد می‌ماند</span></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== چای سبز ممتاز ===== -->
    <section class="cl-product on-cream">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-6 rv">
            <span class="lat green">Seva Premium Green Tea</span>
            <h2>چای سبز ممتاز «سوا»</h2>
            <div class="rule green"></div>
            <p>
              چای سبز ممتاز «سوا» روایت‌گرِ خلوصِ دامنه‌های امام‌زاده ابراهیم در سپیده‌دم است. این محصول
              که تنها از غنچه‌های جوان و برگ‌های بالایی بوته‌های چای در فصل بهار برداشت می‌شود، به دلیل
              فرآوری دقیق و سریع (بخاردهی بلافاصله پس از برداشت)، رنگ سبز زمردی و خواص حیاتی خود را
              به‌طور کامل حفظ کرده است.
            </p>
            <p>
              ما در «سوا» معتقدیم چای سبز باید «طعم طبیعت» باشد، نه تلخیِ بیش‌ازحد. چای سبز ما با تکیه
              بر دانش عضویت در «انجمن چای تخصصی اروپا» (ESTA)، عاری از هرگونه افزودنی است و طعمی گیاهی،
              تازه و شیرینی ملایمی را در پایان‌بندی ارائه می‌دهد که حتی برای ذائقه‌های سخت‌پسند نیز
              لذت‌بخش است.
            </p>
            <div class="mt-4">
              <div class="cl-feat"><span class="ic"><i class="fas fa-seedling"></i></span> <span>برداشتِ غنچه‌های تازه
                  بهاره</span></div>
              <div class="cl-feat"><span class="ic"><i class="fas fa-droplet"></i></span> <span>پردازش تخصصی جهت حفظ
                  کلروفیل</span></div>
              <div class="cl-feat"><span class="ic"><i class="fas fa-face-smile"></i></span> <span>طعم ملایم و فاقد گسیِ
                  آزاردهنده</span></div>
              <div class="cl-feat"><span class="ic"><i class="fas fa-gem"></i></span> <span>رنگ سبز یشمی روشن</span>
              </div>
              <div class="cl-feat"><span class="ic"><i class="fas fa-wind"></i></span> <span>عطری تازه، مشابه سبزیجات
                  تازه و علف‌زار باران‌خورده</span></div>
            </div>
          </div>
          <div class="col-lg-6 rv">
            <div class="cl-media">
              <img src="/images/product_seva/banner2.jpg" alt="برداشت دستی چای در باغ‌های سرسبز فومن و شفت">
              <div class="badge-note"><i class="fas fa-cloud"></i>&nbsp; از مه تا فنجان</div>
            </div>
          </div>
        </div>
      </div>
    </section>


    <!-- ===== چای سبز ممتاز ===== -->
    <section class="cl-product on-cream">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-6 rv">
            <span class="lat green">Seva Tea</span>
            <h2>​باغ چای اصیل سِوا؛ عطر واقعی برگ‌های بهاره</h2>
            <div class="rule green"></div>

            <p>
              روی دامنه‌های پلکانی باغ چای سِوا در فومن، بوته‌های چای با مدیریت کنترل‌شده و بدون استفاده از اسانس یا
              افزودنی‌های شیمیایی پرورش می‌یابند. هر بسته چای سِوا دارای شناسنامه خاک و کد رهگیری QR متصل به برگه آنالیز
              آزمایشگاه معتبر است. برای تهیه چای بهاره سِوا و برنج ممتاز توما و بجارسرا می‌توانید به فروشگاه مستقیم ما
              در کامروز <a href="https://kamrouz.com" target="_blank" >(www.kamrouz.com)</a> مراجعه کنید.
            </p>

          </div>
          <div class="col-lg-6 rv">
            <div class="cl-media">
              <img src="/images/product_seva/seve_1.jpg" alt="برداشت دستی چای در باغ‌های سرسبز فومن و شفت">
              <!-- <div class="badge-note"><i class="fas fa-cloud"></i>&nbsp; از مه تا فنجان</div> -->
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== روایت برند ===== -->
    <section class="cl-story">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-5 rv">
            <div class="poster">
              <img src="/images/product_seva/img2.jpg" alt="پوستر مجموعه چای تخصصی سوا">
            </div>
          </div>
          <div class="col-lg-7 rv">
            <span class="lat"
              style="color: var(--cl-clay); font-family: Georgia, serif; font-style: italic; letter-spacing: 2px; display: block; margin-bottom: 10px;">Artisan
              Single-Origin Tea Collection</span>
            <h2>هر فنجان، یک سفر درونِ مهِ سبز</h2>
            <p>
              «سوا» تنها یک نام نیست؛ تعهدی‌ست به اصالت. ما برگ‌های چای را از همان بوته‌هایی برداشت
              می‌کنیم که در دامنه‌های مه‌گرفته‌ی شفت و فومن، قطره‌قطره باران شمال را نوشیده‌اند. هیچ
              اسانسی در کار نیست، هیچ میان‌ببری وجود ندارد؛ فقط زمان، دقت و احترام به سنت چای ایران.
            </p>
            <p>
              حاصل این صبر، چایی‌ست که «طعم طبیعت» می‌دهد؛ نه تلخیِ بیش‌ازحد، نه رنگِ ساختگی. طعمی که
              در یاد می‌ماند؛ مثل مهِ صبحگاهیِ شفت.
            </p>
            <div class="esta">
              <i class="fas fa-award"></i>
              عضو انجمن چای تخصصی اروپا (ESTA)
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== مجموعه سوا ===== -->
    <section class="cl-collection">
      <div class="container rv">
        <span class="lat">The Seva Collection</span>
        <h2>مجموعه‌ی سوا</h2>
        <p class="sub">
          دو قوطی، دو شخصیت، یک اصالت: چای سیاه ممتاز با بدنه‌ای قوی و چای سبز ممتاز با تازگیِ بهار —
          بسته‌بندی محافظت‌شده برای حفظ عطر و طعم تا لحظه‌ی دم‌کشیدن.
        </p>
      </div>
      <div class="bleed rv">
        <img src="/images/product_seva/black.jpg" alt="قوطی‌های چای سیاه و چای سبز ممتاز سوا">
        <div class="chips">
          <span>چای سیاه ممتاز — Premium Black Tea</span>
          <span>چای سبز ممتاز — Premium Green Tea</span>
          <span>عضو ESTA</span>
        </div>
      </div>
    </section>

    <!-- ===== نقل قول ===== -->
    <section class="cl-quote">
      <div class="mark">&rdquo;</div>
      <p>
        چای خوب شتاب ندارد؛ مثل مهِ صبحگاهیِ فومن و شفت، آهسته می‌نشیند و می‌ماند.
      </p>
      <div class="attr">از باغ چای سوا</div>
    </section>

  </div>

  @include('site/master/footer')

  @include('site/master/footerjs')

  <script>
    // نمایش تدریجی بخش‌ها هنگام اسکرول
    (function() {
      var els=document.querySelectorAll('.rv');
      if('IntersectionObserver' in window) {
        var io=new IntersectionObserver(function(entries) {
          entries.forEach(function(e) {
            if(e.isIntersecting) {
              e.target.classList.add('on');
              io.unobserve(e.target);
            }
          });
        }, {threshold: 0.12});
        els.forEach(function(el) {io.observe(el);});
      } else {
        els.forEach(function(el) {el.classList.add('on');});
      }
    })();
  </script>

</body>

</html>