<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="چای سیاه و چای سبز ممتاز سوا - دست‌چین از باغات چای فومن و شفت، بدون اسانس و افزودنی">
  <meta name="Keywords" content="چای سوا، چای سیاه، چای سبز، گل بهار، چای ایرانی">
  <link rel="canonical" href="{{ url('/product/چای-سوا') }}">
  <meta property="og:title" content="چای ممتاز سوا" />
  <meta property="og:description" content="دست‌چین از باغات چای فومن و شفت — بدون اسانس و افزودنی" />
  <meta property="og:url" content="{{ url('/product/چای-سوا') }}" />
  <meta property="og:image" content="https://golbahar.net/images/product_seva/banner.jpg" />
  <meta property="og:type" content="product" />
  <meta property="og:locale" content="fa" />
  <meta name="twitter:card" content="summary_large_image">
  <title>چای ممتاز سوا | گل بهار</title>

  <!-- Favicons -->
  <link href="assets/img/favicon_m.png" rel="icon">
  <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">

  <style>
    :root {
      --sv-green-deep: #1e3325;
      --sv-green: #2f4a38;
      --sv-cream: #f7f4ec;
      --sv-cream-dark: #efe9db;
      --sv-sand: #e3dccb;
      --sv-clay: #a9906b;
      --sv-amber: #b07827;
      --sv-jade: #5c7a52;
      --sv-text: #4a4f45;
      --sv-text-light: #7c8074;
    }

    body {
      background: var(--sv-cream);
      color: var(--sv-text);
    }

    nav.navbar ul.nav>li>a {
      padding: 10px 15px !important;
    }

    /* ===== سربرگ ===== */
    .sv-pagehead {
      padding: 64px 20px 46px;
      text-align: center;
      background: var(--sv-cream);
    }

    .sv-pagehead h1 {
      font-size: clamp(2.4rem, 6vw, 4.2rem);
      font-weight: 800;
      color: var(--sv-green-deep);
      letter-spacing: -1px;
      margin-bottom: 10px;
    }

    .sv-pagehead .tagline {
      color: var(--sv-clay);
      font-weight: 700;
      letter-spacing: 2px;
      font-size: 0.95rem;
      margin-bottom: 28px;
    }

    .sv-pagehead .intro {
      max-width: 700px;
      margin: 0 auto;
      font-size: 1.1rem;
      line-height: 2.2;
      color: var(--sv-text);
    }

    /* ===== بنر ===== */
    .sv-banner {
      width: 100%;
      overflow: hidden;
    }

    .sv-banner img {
      width: 100%;
      height: auto;
      display: block;
    }

    /* ===== بخش محصول (چای سیاه / سبز) ===== */
    .sv-product {
      padding: 90px 0;
      overflow: hidden;
    }

    .sv-product.tinted {
      background: #fff;
    }

    .sv-product.plain {
      background: var(--sv-cream);
    }

    .sv-product .eyebrow {
      display: inline-block;
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 3px;
      margin-bottom: 14px;
    }

    .sv-product .eyebrow.black {
      color: var(--sv-amber);
    }

    .sv-product .eyebrow.green {
      color: var(--sv-jade);
    }

    .sv-product h2 {
      color: var(--sv-green-deep);
      font-weight: 800;
      font-size: clamp(1.8rem, 3.8vw, 2.8rem);
      line-height: 1.5;
      margin-bottom: 20px;
    }

    .sv-product p {
      line-height: 2.2;
      text-align: justify;
      font-size: 1.02rem;
      margin-bottom: 16px;
    }

    .sv-product .pack-wrap {
      position: relative;
      padding: 0 0 0 26px;
      height: 100%;
      display: flex;
      align-items: center;
    }

    .sv-product .pack-wrap::before {
      content: '';
      position: absolute;
      inset: 26px 0 26px 26px;
      border: 1px solid var(--sv-clay);
      pointer-events: none;
    }

    .sv-product .pack-wrap img {
      width: 100%;
      max-height: 520px;
      object-fit: cover;
      border-radius: 6px;
      position: relative;
      z-index: 1;
      box-shadow: 0 20px 55px rgba(30, 51, 37, 0.16);
      display: block;
    }

    /* ویژگی‌ها به شکل خطی (مثل بابل‌استورن) */
    .sv-product .spec {
      display: flex;
      align-items: baseline;
      gap: 12px;
      padding: 12px 0;
      border-bottom: 1px solid var(--sv-sand);
    }

    .sv-product .spec:last-of-type {
      border-bottom: none;
    }

    .sv-product .spec i {
      color: var(--sv-clay);
      font-size: 0.95rem;
    }

    .sv-product .spec span {
      font-weight: 600;
      color: var(--sv-green-deep);
    }

    .sv-product .sv-cta {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: var(--sv-green);
      color: #fff;
      font-weight: 700;
      padding: 15px 44px;
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 10px 26px rgba(47, 74, 56, 0.28);
      margin-top: 26px;
    }

    .sv-product .sv-cta:hover {
      background: var(--sv-green-deep);
      color: #fff;
      transform: translateY(-3px);
    }

    /* ===== نقل قول ===== */
    .sv-quote {
      background: var(--sv-green-deep);
      color: #fff;
      text-align: center;
      padding: 100px 24px;
      position: relative;
      overflow: hidden;
    }

    .sv-quote::before {
      content: '';
      position: absolute;
      top: -160px;
      inset-inline-start: -160px;
      width: 460px;
      height: 460px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(227, 220, 203, 0.08), transparent 70%);
    }

    .sv-quote .mark {
      font-size: 4rem;
      line-height: 1;
      color: var(--sv-clay);
      font-family: serif;
      margin-bottom: 6px;
    }

    .sv-quote p {
      max-width: 720px;
      margin: 0 auto 14px;
      font-size: clamp(1.15rem, 2.2vw, 1.5rem);
      line-height: 2;
      color: rgba(255, 255, 255, 0.92);
    }

    .sv-quote .attr {
      color: var(--sv-sand);
      font-size: 0.9rem;
      letter-spacing: 2px;
      margin-top: 20px;
    }

    @media (max-width: 991px) {
      .sv-product {
        padding: 60px 0;
      }

      .sv-product .pack-wrap {
        margin-bottom: 40px;
        padding: 0 0 0 18px;
      }

      .sv-quote {
        padding: 70px 20px;
      }
    }
  </style>
  @include('site/master/header')
</head>

<body class="about-page">

  @include('site/master/headmenu')
  <!-- ===== بنر تمام‌عرض ===== -->
  <div class="sv-banner">
    <img src="/images/product_seva/seva2.jpg" alt="باغ چای سوا">
  </div>
  <!-- ===== سربرگ ===== -->
  <div class="sv-pagehead">
    <h1>چای سوا</h1>
    <div class="tagline">دست‌چین از باغات چای فومن و شفت</div>
    <p class="intro">
      تخصص ما در «سوا»، حفظ میراث کشاورزی ایران با استانداردهای مدرن است؛ چای‌هایی به روش سنتی و بدون
      افزودنی‌های شیمیایی، تا در هر فنجان طعم واقعی چای اصیل ایرانی را تجربه کنید.
    </p>
  </div>



  <!-- ===== چای سیاه ممتاز ===== -->
  <section class="sv-product tinted">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5 order-lg-2">
          <div class="pack-wrap">
            <img src="/images/product_seva/green.jpg" alt="چای سیاه ممتاز سوا">
          </div>
        </div>
        <div class="col-lg-7 order-lg-1">
          <span class="eyebrow black">Seva Premium Black Tea</span>
          <h2>چای سیاه ممتاز «سوا»</h2>
          <p>
            در قلب جنگل‌های مه‌آلود و بکر شفت و فومن، چای سیاه ممتاز «سوا» متولد می‌شود. این محصول،
            دست‌چین‌شده از مرغوب‌ترین باغاتِ واقع در فومن و شفت است؛ منطقه‌ای که به دلیل اقلیم منحصر‌به‌فردش،
            چایی با بدنه قوی، رنگ کهربایی درخشان و رایحه‌ای سنگین و اصیل تولید می‌کند.
          </p>
          <p>
            این چای به روش سنتی و بدون افزودنی‌های شیمیایی تولید شده تا در هر فنجان، طعم واقعی و گسیِ ملایم چای
            اصیل ایرانی را با نت‌های ملایم مالت و گل‌های وحشی تجربه کنید.
          </p>
          <div class="mt-3">
            <div class="spec"><i class="fas fa-leaf"></i> <span>دست‌چین بهاره</span></div>
            <div class="spec"><i class="fas fa-temperature-half"></i> <span>اکسیداسیون کنترل‌شده</span></div>
            <div class="spec"><i class="fas fa-ban"></i> <span>بدون اسانس و افزودنی</span></div>
            <div class="spec"><i class="fas fa-shield-heart"></i> <span>سرشار از آنتی‌اکسیدان‌های طبیعی</span></div>
            <div class="spec"><i class="fas fa-mug-hot"></i> <span>رنگ شفاف کهربایی و طعمی غنی که تا آخرین قطره در یاد می‌ماند</span></div>
          </div>
          <!-- <a href="/contact" class="sv-cta">
            ثبت سفارش
            <i class="fas fa-arrow-left"></i>
          </a> -->
        </div>
      </div>
    </div>
  </section>

  <!-- ===== چای سبز ممتاز ===== -->
  <section class="sv-product plain">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5">
          <div class="pack-wrap">
            <img src="/images/product_seva/black.jpg" alt="چای سبز ممتاز سوا">
          </div>
        </div>
        <div class="col-lg-7">
          <span class="eyebrow green">Seva Premium Green Tea</span>
          <h2>چای سبز ممتاز «سوا»</h2>
          <p>
            چای سبز ممتاز «سوا» روایت‌گرِ خلوصِ دامنه‌های امام‌زاده ابراهیم در سپیده‌دم است. این محصول که تنها
            از غنچه‌های جوان و برگ‌های بالایی بوته‌های چای در فصل بهار برداشت می‌شود، به دلیل فرآوری دقیق و
            سریع (بخاردهی بلافاصله پس از برداشت)، رنگ سبز زمردی و خواص حیاتی خود را به‌طور کامل حفظ کرده است.
          </p>
          <p>
            ما در «سوا» معتقدیم چای سبز باید «طعم طبیعت» باشد، نه تلخیِ بیش‌ازحد. چای سبز ما با تکیه بر دانش
            عضویت در «انجمن چای تخصصی اروپا» (ESTA)، عاری از هرگونه افزودنی است و طعمی گیاهی، تازه و شیرینی
            ملایمی را در پایان‌بندی ارائه می‌دهد که حتی برای ذائقه‌های سخت‌پسند نیز لذت‌بخش است.
          </p>
          <div class="mt-3">
            <div class="spec"><i class="fas fa-seedling"></i> <span>برداشتِ غنچه‌های تازه بهاره</span></div>
            <div class="spec"><i class="fas fa-droplet"></i> <span>پردازش تخصصی جهت حفظ کلروفیل</span></div>
            <div class="spec"><i class="fas fa-face-smile"></i> <span>طعم ملایم و فاقد گسیِ آزاردهنده</span></div>
            <div class="spec"><i class="fas fa-gem"></i> <span>رنگ سبز یشمی روشن</span></div>
            <div class="spec"><i class="fas fa-wind"></i> <span>عطری تازه، مشابه سبزیجات تازه و علف‌زار باران‌خورده</span></div>
          </div>
          <!-- <a href="/contact" class="sv-cta">
            ثبت سفارش
            <i class="fas fa-arrow-left"></i>
          </a> -->
        </div>
      </div>
    </div>
  </section>

  <!-- ===== نقل قول ===== -->
  <section class="sv-quote">
    <div class="mark">&rdquo;</div>
    <p>
      چای خوب شتاب ندارد؛ مثل مهِ صبحگاهیِ شفت، آهسته می‌نشیند و می‌ماند.
    </p>
    <div class="attr">از باغ چای سوا</div>
  </section>

  @include('site/master/footer')

  @include('site/master/footerjs')

</body>

</html>
