<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="چای سوا؛ دست‌چین از باغات چای فومن و شفت. تجربه‌ای لوکس از چای سیاه و چای سبز ممتاز، بدون اسانس و افزودنی شیمیایی.">
  <link rel="canonical" href="{{ url('/product/چای-سوا-لوکس') }}">
  <meta name="Keywords" content="چای سوا، چای سیاه ممتاز، چای سبز ممتاز، چای لوکس ایرانی، فومن، شفت، گل بهار">
  <meta property="og:title" content="چای سوا | دست‌چین از باغات فومن و شفت" />
  <meta property="og:description" content="تخصص ما در «سوا»، حفظ میراث کشاورزی ایران با استانداردهای مدرن است." />
  <meta property="og:url" content="{{ url('/product/چای-سوا-لوکس') }}" />
  <meta property="og:image" content="https://golbahar.net/images/product_seva/banner.jpg" />
  <meta property="og:type" content="product" />
  <meta property="og:locale" content="fa_IR" />
  <meta name="twitter:card" content="summary_large_image">
  <title>چای سوا | تجربه‌ای اصیل از چای ایرانی</title>

  <!-- Favicons -->
  <link href="/assets/img/favicon_m.png" rel="icon">
  <link href="/assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">
  <link href="/assets/css/Vazirmatn-font-face.css" rel="stylesheet">

  <style>
    :root {
      --lx-bg: #0b1710;
      --lx-panel: #10241a;
      --lx-panel-2: #0e1f16;
      --lx-gold: #c9a45c;
      --lx-gold-soft: rgba(201, 164, 92, 0.38);
      --lx-gold-line: rgba(201, 164, 92, 0.22);
      --lx-cream: #f1ead9;
      --lx-text: rgba(241, 234, 217, 0.78);
      --lx-muted: rgba(241, 234, 217, 0.5);
      --lx-display: "Vazirmatn", "Shabnam", Tahoma, sans-serif;
      --lx-body: "Shabnam", "IRSans", Tahoma, sans-serif;
    }

    body {
      background: var(--lx-bg);
      color: var(--lx-text);
      font-family: var(--lx-body);
      overflow-x: hidden;
    }

    .lx-wrap {
      direction: rtl;
    }

    .lx-wrap h1,
    .lx-wrap h2,
    .lx-wrap h3 {
      font-family: var(--lx-display);
      color: var(--lx-cream);
    }

    /* ============ قهرمان ============ */
    .lx-hero {
      position: relative;
      min-height: 88vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      overflow: hidden;
      background: #000;
    }

    .lx-hero .hero-img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.55;
      transform: scale(1.08);
      animation: lx-zoom 18s ease-out forwards;
    }

    @keyframes lx-zoom {
      to {
        transform: scale(1);
      }
    }

    .lx-hero::after {
      content: '';
      position: absolute;
      inset: 0;
      background:
        radial-gradient(ellipse at center bottom, rgba(11, 23, 16, 0.1), rgba(11, 23, 16, 0.92) 78%),
        linear-gradient(to bottom, rgba(11, 23, 16, 0.65), transparent 30%, rgba(11, 23, 16, 0.9));
    }

    .lx-hero .inner {
      position: relative;
      z-index: 2;
      padding: 120px 20px;
      max-width: 860px;
    }

    .lx-orn {
      display: inline-flex;
      align-items: center;
      gap: 16px;
      color: var(--lx-gold);
      margin-bottom: 26px;
    }

    .lx-orn::before,
    .lx-orn::after {
      content: '';
      width: 64px;
      height: 1px;
      background: linear-gradient(to right, transparent, var(--lx-gold));
    }

    .lx-orn::after {
      background: linear-gradient(to left, transparent, var(--lx-gold));
    }

    .lx-orn i {
      font-size: 0.9rem;
    }

    .lx-hero .lat {
      font-family: Georgia, 'Times New Roman', serif;
      font-style: italic;
      letter-spacing: 5px;
      font-size: 0.95rem;
      color: var(--lx-gold);
      margin-bottom: 14px;
    }

    .lx-hero h1 {
      font-size: clamp(3rem, 8vw, 5.4rem);
      font-weight: 900;
      line-height: 1.3;
      margin-bottom: 14px;
      text-shadow: 0 18px 46px rgba(0, 0, 0, 0.55);
    }

    .lx-hero .tagline {
      font-size: clamp(1.05rem, 2.4vw, 1.4rem);
      font-weight: 700;
      color: var(--lx-cream);
      margin-bottom: 30px;
    }

    .lx-hero .intro {
      margin: 0 auto;
      max-width: 660px;
      font-size: 1.04rem;
      line-height: 2.4;
      color: var(--lx-text);
      text-align: justify;
      text-align-last: center;
    }

    .lx-hero .scroll-cue {
      position: absolute;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 3;
      color: var(--lx-gold);
      font-size: 1.15rem;
      text-decoration: none;
      animation: lx-float 2.4s ease-in-out infinite;
    }

    @keyframes lx-float {

      0%,
      100% {
        transform: translateX(-50%) translateY(0);
      }

      50% {
        transform: translateX(-50%) translateY(9px);
      }
    }

    /* ============ سربرگ بخش‌ها ============ */
    .lx-section-head {
      text-align: center;
      max-width: 720px;
      margin: 0 auto 64px;
    }

    .lx-section-head .lat {
      display: block;
      font-family: Georgia, 'Times New Roman', serif;
      font-style: italic;
      letter-spacing: 3px;
      font-size: 0.9rem;
      color: var(--lx-gold);
      margin-bottom: 12px;
    }

    .lx-section-head h2 {
      font-size: clamp(1.8rem, 3.8vw, 2.7rem);
      font-weight: 900;
      line-height: 1.6;
    }

    .lx-section-head .diamond {
      width: 9px;
      height: 9px;
      background: var(--lx-gold);
      transform: rotate(45deg);
      margin: 22px auto 0;
    }

    /* ============ بخش محصول ============ */
    .lx-product {
      padding: 110px 0;
      position: relative;
    }

    .lx-product.panel {
      background: var(--lx-panel);
    }

    .lx-product.deep {
      background: var(--lx-bg);
    }

    .lx-product h2 {
      font-size: clamp(1.6rem, 3.2vw, 2.4rem);
      font-weight: 900;
      line-height: 1.65;
      margin-bottom: 6px;
    }

    .lx-product .lat {
      display: block;
      font-family: Georgia, 'Times New Roman', serif;
      font-style: italic;
      letter-spacing: 2.5px;
      font-size: 0.9rem;
      color: var(--lx-gold);
      margin-bottom: 12px;
    }

    .lx-product .gold-rule {
      width: 70px;
      height: 2px;
      background: linear-gradient(to left, var(--lx-gold), transparent);
      margin: 16px 0 26px;
    }

    .lx-product p {
      text-align: justify;
      line-height: 2.45;
      font-size: 1.02rem;
      margin-bottom: 16px;
      color: var(--lx-text);
    }

    /* تصویر با قاب طلایی */
    .lx-frame {
      position: relative;
      padding: 16px;
    }

    .lx-frame::before {
      content: '';
      position: absolute;
      inset: 0;
      border: 1px solid var(--lx-gold-line);
      border-radius: 4px;
    }

    .lx-frame::after {
      content: '';
      position: absolute;
      top: -12px;
      inset-inline-start: -12px;
      width: 84px;
      height: 84px;
      border-top: 2px solid var(--lx-gold);
      border-left: 2px solid var(--lx-gold);
      transform: scaleX(-1);
      border-radius: 0 0 6px 0;
    }

    .lx-frame img {
      position: relative;
      width: 100%;
      display: block;
      border-radius: 2px;
      filter: saturate(1.04) contrast(1.02);
      transition: transform 0.6s ease, filter 0.6s ease;
    }

    .lx-frame:hover img {
      transform: scale(1.015);
      filter: saturate(1.12);
    }

    .lx-frame .glow {
      position: absolute;
      inset: auto 8% 8% auto;
      width: 55%;
      height: 40%;
      background: radial-gradient(circle, rgba(201, 164, 92, 0.14), transparent 70%);
      pointer-events: none;
    }

    /* ویژگی‌ها */
    .lx-feats {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4px 26px;
      margin-top: 30px;
    }

    .lx-feats .f {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 13px 4px;
      border-bottom: 1px solid rgba(201, 164, 92, 0.14);
      font-size: 0.93rem;
      font-weight: 600;
      color: var(--lx-cream);
    }

    .lx-feats .f i {
      color: var(--lx-gold);
      font-size: 0.95rem;
      width: 20px;
      text-align: center;
      flex: 0 0 auto;
    }

    .lx-feats .f.wide {
      grid-column: 1 / -1;
    }

    /* ============ نوار ESTA ============ */
    .lx-esta {
      background: linear-gradient(120deg, #0d1c13, #13281b 55%, #0d1c13);
      border-top: 1px solid var(--lx-gold-line);
      border-bottom: 1px solid var(--lx-gold-line);
      padding: 56px 0;
    }

    .lx-esta .row-x {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 22px;
      flex-wrap: wrap;
      text-align: center;
    }

    .lx-esta .medal {
      width: 74px;
      height: 74px;
      border-radius: 50%;
      border: 1px solid var(--lx-gold);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--lx-gold);
      font-size: 1.7rem;
      box-shadow: 0 0 0 8px rgba(201, 164, 92, 0.07);
      flex: 0 0 auto;
    }

    .lx-esta b {
      display: block;
      font-family: var(--lx-display);
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--lx-cream);
      margin-bottom: 6px;
    }

    .lx-esta p {
      margin: 0;
      max-width: 560px;
      line-height: 2.2;
      font-size: 0.98rem;
      color: var(--lx-text);
    }

    /* ============ روایت / پوستر ============ */
    .lx-story {
      padding: 110px 0;
      background: var(--lx-panel-2);
    }

    .lx-story .poster {
      position: relative;
      max-width: 430px;
      margin: 0 auto;
    }

    .lx-story .poster::before {
      content: '';
      position: absolute;
      /* inset: -26px; */
      background: radial-gradient(circle at 50% 38%, rgba(201, 164, 92, 0.16), transparent 62%);
      pointer-events: none;
    }

    .lx-story .poster img {
      position: relative;
      width: 100%;
      display: block;
      border-radius: 4px;
      box-shadow: 0 40px 90px rgba(0, 0, 0, 0.55);
      transform: rotate(1.4deg);
      transition: transform 0.6s ease;
    }

    .lx-story .poster:hover img {
      transform: rotate(0deg) translateY(-8px);
    }

    .lx-story h2 {
      font-size: clamp(1.6rem, 3.2vw, 2.4rem);
      font-weight: 900;
      line-height: 1.75;
      margin-bottom: 24px;
    }

    .lx-story h2 em {
      font-style: normal;
      color: var(--lx-gold);
    }

    .lx-story p {
      text-align: justify;
      line-height: 2.5;
      font-size: 1.02rem;
      margin-bottom: 18px;
      color: var(--lx-text);
    }

    /* ============ مجموعه ============ */
    .lx-collection {
      position: relative;
    }

    .lx-collection .bleed {
      position: relative;
      overflow: hidden;
    }

    .lx-collection .bleed img {
      width: 100%;
      display: block;
      max-height: 640px;
      object-fit: cover;
    }

    .lx-collection .bleed::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(11, 23, 16, 0.95), rgba(11, 23, 16, 0.15) 55%, transparent);
    }

    .lx-collection .cap {
      position: absolute;
      z-index: 2;
      bottom: 0;
      inset-inline: 0;
      text-align: center;
      padding: 0 20px 46px;
    }

    .lx-collection .cap .lat {
      display: block;
      font-family: Georgia, 'Times New Roman', serif;
      font-style: italic;
      letter-spacing: 4px;
      color: var(--lx-gold);
      font-size: 0.88rem;
      margin-bottom: 10px;
    }

    .lx-collection .cap h2 {
      font-size: clamp(1.7rem, 3.4vw, 2.5rem);
      font-weight: 900;
      color: var(--lx-cream);
      margin-bottom: 18px;
    }

    .lx-collection .cap .chips {
      display: flex;
      justify-content: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .lx-collection .cap .chips span {
      border: 1px solid var(--lx-gold-line);
      color: var(--lx-cream);
      background: rgba(11, 23, 16, 0.55);
      font-size: 0.85rem;
      font-weight: 700;
      padding: 9px 20px;
      border-radius: 2px;
      letter-spacing: 0.5px;
    }

    /* ============ نقل قول ============ */
    .lx-quote {
      padding: 130px 24px;
      text-align: center;
      position: relative;
      background:
        radial-gradient(ellipse at 50% 120%, rgba(201, 164, 92, 0.1), transparent 60%),
        var(--lx-bg);
    }

    .lx-quote .mark {
      font-family: Georgia, serif;
      font-size: 5rem;
      line-height: 1;
      color: var(--lx-gold);
      opacity: 0.85;
      margin-bottom: 8px;
    }

    .lx-quote p {
      max-width: 760px;
      margin: 0 auto;
      font-family: var(--lx-display);
      font-weight: 800;
      font-size: clamp(1.25rem, 2.6vw, 1.75rem);
      line-height: 2.3;
      color: var(--lx-cream);
    }

    .lx-quote .attr {
      margin-top: 26px;
      color: var(--lx-gold);
      font-size: 0.85rem;
      letter-spacing: 4px;
    }

    /* ============ اسکرول‌ریویل ============ */
    .rv {
      opacity: 0;
      transform: translateY(34px);
      transition: opacity 0.9s ease, transform 0.9s ease;
    }

    .rv.on {
      opacity: 1;
      transform: none;
    }

    @media (max-width: 991px) {
      .lx-product {
        padding: 70px 0;
      }

      .lx-story {
        padding: 70px 0;
      }

      .lx-story .poster {
        margin-bottom: 50px;
      }

      .lx-feats {
        grid-template-columns: 1fr;
      }

      .lx-hero {
        min-height: 76vh;
      }

      .lx-hero .intro {
        font-size: 0.97rem;
      }
    }

    /* ==== اصلاحات موبایل: padding مناسب متن‌های بلند ==== */
    @media (max-width: 767px) {

      /* قهرمان: فاصلهٔ داخلی کمتر + حاشیهٔ افقی لبه */
      .lx-hero .inner {
        padding: 84px 18px;
      }

      .lx-hero .intro {
        line-height: 2;
        font-size: 0.98rem;
      }

      .lx-orn::before,
      .lx-orn::after {
        width: 34px;
      }

      /* سربرگ بخش‌ها */
      .lx-section-head {
        margin-bottom: 34px;
      }

      /* بخش‌های محصول و روایت: پدینگ عمودی کمتر */
      .lx-product,
      .lx-story {
        padding: 46px 0;
      }

      .lx-product p,
      .lx-story p {
        line-height: 2;
        font-size: 0.95rem;
        margin-bottom: 14px;
        text-align: right;
      }

      .lx-product h2,
      .lx-story h2 {
        line-height: 1.5;
        margin-bottom: 8px;
      }

      /* قاب تصویر: آفست و گوشهٔ طلایی کوچک‌تر */
      .lx-frame {
        padding: 10px;
      }

      .lx-frame::after {
        top: -8px;
        inset-inline-start: -8px;
        width: 54px;
        height: 54px;
      }

      /* ویژگی‌ها */
      .lx-feats {
        margin-top: 22px;
        gap: 0;
      }

      .lx-feats .f {
        padding: 11px 2px;
        font-size: 0.9rem;
      }

      /* نوار ESTA */
      .lx-esta {
        padding: 40px 0;
      }

      .lx-esta .row-x {
        gap: 16px;
      }

      .lx-esta p {
        line-height: 1.9;
        padding: 0 6px;
      }

      /* مجموعه: زیرنویس روی تصویر */
      .lx-collection .cap {
        padding: 0 16px 34px;
      }

      .lx-collection .cap .chips {
        gap: 8px;
      }

      .lx-collection .cap .chips span {
        font-size: 0.78rem;
        padding: 7px 14px;
      }

      /* نقل‌قول: پدینگ کمتر + حاشیهٔ افقی */
      .lx-quote {
        padding: 72px 20px;
      }

      .lx-quote p {
        line-height: 1.9;
      }

      .lx-quote .mark {
        font-size: 3.4rem;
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

  <div class="lx-wrap">

    <!-- ===== قهرمان ===== -->
    <section class="lx-hero">
      <img class="hero-img" src="/images/product_seva/banner.jpg" alt="فنجان چای کهربایی در باغ چای سوا">
      <div class="inner">
        <div class="lx-orn"><i class="fas fa-leaf"></i></div>
        <div class="lat">SEVA&nbsp;TEA</div>
        <h1>چای سوا</h1>
        <div class="tagline">دست‌چین از باغات چای فومن و شفت</div>
        <p class="intro">
          تخصص ما در «سوا»، حفظ میراث کشاورزی ایران با استانداردهای مدرن است؛ چای‌هایی به روش سنتی و بدون
          افزودنی‌های شیمیایی، تا در هر فنجان طعم واقعی چای اصیل ایرانی را تجربه کنید.
        </p>
      </div>
      <a href="#black" class="scroll-cue" aria-label="ادامه صفحه"><i class="fas fa-chevron-down"></i></a>
    </section>

    <!-- ===== چای سیاه ممتاز ===== -->
    <section class="lx-product panel" id="black">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-6 rv">
            <div class="lx-frame">
              <span class="glow"></span>
              <img src="/images/product_seva/green.jpg" alt="بسته‌بندی چای سیاه ممتاز سوا با فنجان چای کهربایی">
            </div>
          </div>
          <div class="col-lg-6 rv">
            <span class="lat">Seva Premium Black Tea</span>
            <h2>چای سیاه ممتاز «سوا»</h2>
            <div class="gold-rule"></div>
            <p>
              در قلب جنگل‌های مه‌آلود و بکر شفت و فومن، چای سیاه ممتاز «سوا» متولد می‌شود. این محصول،
              دست‌چین‌شده از مرغوب‌ترین باغاتِ واقع در فومن و شفت است؛ منطقه‌ای که به دلیل اقلیم
              منحصر‌به‌فردش، چایی با بدنه قوی، رنگ کهربایی درخشان و رایحه‌ای سنگین و اصیل تولید می‌کند.
            </p>
            <p>
              این چای به روش سنتی و بدون افزودنی‌های شیمیایی تولید شده تا در هر فنجان، طعم واقعی و
              گسیِ ملایم چای اصیل ایرانی را با نت‌های ملایم مالت و گل‌های وحشی تجربه کنید.
            </p>
            <div class="lx-feats">
              <div class="f"><i class="fas fa-leaf"></i> دست‌چین بهاره</div>
              <div class="f"><i class="fas fa-temperature-half"></i> اکسیداسیون کنترل‌شده</div>
              <div class="f"><i class="fas fa-ban"></i> بدون اسانس و افزودنی</div>
              <div class="f"><i class="fas fa-shield-heart"></i> سرشار از آنتی‌اکسیدان طبیعی</div>
              <div class="f wide"><i class="fas fa-mug-hot"></i> رنگ شفاف کهربایی و طعمی غنی که تا آخرین قطره در یاد می‌ماند</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== نوار ESTA ===== -->
    <section class="lx-esta">
      <div class="container">
        <div class="row-x rv">
          <div class="medal"><i class="fas fa-award"></i></div>
          <div>
            <b>عضو انجمن چای تخصصی اروپا (ESTA)</b>
            <p>
              دانش تخصصی، استانداردهای بین‌المللی و تعهد به خلوص — همان چیزی که فنجان «سوا» را از یک
              نوشیدنی، به آیینی روزمره تبدیل می‌کند.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== چای سبز ممتاز ===== -->
    <section class="lx-product deep">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-6 rv">
            <span class="lat">Seva Premium Green Tea</span>
            <h2>چای سبز ممتاز «سوا»</h2>
            <div class="gold-rule"></div>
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
            <div class="lx-feats">
              <div class="f"><i class="fas fa-seedling"></i> برداشت غنچه‌های تازه بهاره</div>
              <div class="f"><i class="fas fa-droplet"></i> پردازش تخصصی حفظ کلروفیل</div>
              <div class="f"><i class="fas fa-face-smile"></i> طعم ملایم، بدون گسیِ آزاردهنده</div>
              <div class="f"><i class="fas fa-gem"></i> رنگ سبز یشمی روشن</div>
              <div class="f wide"><i class="fas fa-wind"></i> عطری تازه، مشابه سبزیجات تازه و علف‌زار باران‌خورده</div>
            </div>
          </div>
          <div class="col-lg-6 rv">
            <div class="lx-frame">
              <span class="glow"></span>
              <img src="/images/product_seva/banner2.jpg" alt="برداشت دستی چای در باغ‌های مه‌گرفته‌ی فومن و شفت">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== روایت برند ===== -->
    <section class="lx-story">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-5 rv">
            <div class="poster">
              <img src="/images/product_seva/img2.jpg" alt="پوستر مجموعه چای تخصصی سوا">
            </div>
          </div>
          <div class="col-lg-7 rv">
            <div class="lx-section-head" style="text-align: right; margin: 0 0 30px;">
              <span class="lat">Around the world with a cup of tea</span>
              <h2 style="font-size: clamp(1.6rem, 3.2vw, 2.4rem);">هر فنجان، سفری به <em>مهِ سبزِ شمال</em></h2>
            </div>
            <p>
              «سوا» تنها یک نام نیست؛ تعهدی‌ست به اصالت. برگ‌های چای ما از همان بوته‌هایی برداشت
              می‌شوند که در دامنه‌های مه‌گرفته‌ی شفت و فومن، قطره‌قطره باران شمال را نوشیده‌اند. هیچ
              اسانسی در کار نیست، هیچ میان‌ببری وجود ندارد؛ فقط زمان، دقت و احترام به سنت چای ایران.
            </p>
            <p>
              برداشت بهاره، اکسیداسیون کنترل‌شده و بخاردهی آنی پس از چیدن — سه رازی که «سوا» را به
              تجربه‌ای بدل کرده که حتی ذائقه‌های سخت‌پسند نیز آن را می‌ستایند.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== مجموعه سوا ===== -->
    <section class="lx-collection">
      <div class="bleed rv">
        <img src="/images/product_seva/black.jpg" alt="قوطی‌های چای سیاه و چای سبز ممتاز سوا">
        <div class="cap">
          <span class="lat">THE SEVA COLLECTION</span>
          <h2>مجموعه‌ی سوا</h2>
          <div class="chips">
            <span>چای سیاه ممتاز</span>
            <span>چای سبز ممتاز</span>
            <span>دست‌چین فومن و شفت</span>
            <span>بدون اسانس و افزودنی</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== نقل قول ===== -->
    <section class="lx-quote">
      <div class="mark">&rdquo;</div>
      <p>
        چای خوب شتاب ندارد؛ مثل مهِ صبحگاهیِ شفت، آهسته می‌نشیند و می‌ماند.
      </p>
      <div class="attr">از باغ چای سوا</div>
    </section>

  </div>

  @include('site/master/footer')

  @include('site/master/footerjs')

  <script>
    // نمایش تدریجی بخش‌ها هنگام اسکرول
    (function () {
      var els = document.querySelectorAll('.rv');
      if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (e) {
            if (e.isIntersecting) {
              e.target.classList.add('on');
              io.unobserve(e.target);
            }
          });
        }, { threshold: 0.12 });
        els.forEach(function (el) { io.observe(el); });
      } else {
        els.forEach(function (el) { el.classList.add('on'); });
      }
    })();
  </script>

</body>

</html>
