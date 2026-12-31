<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="تخم مرغ محلی و تخم اردک گل‌بهار - پرورش با چرای آزاد در مراتع شمال، تغذیه گیاهی و زرده پررنگ">
  <meta name="Keywords" content="تخم مرغ محلی، تخم اردک، مرغ بومی، گل بهار">
  <link rel="canonical" href="{{ url('/product/تخم-مرغ-و-تخم-اردک') }}">
  <meta property="og:title" content="تخم مرغ و تخم اردک گل‌بهار" />
  <meta property="og:description" content="پرورش با چرای آزاد در مراتع شمال؛ زرده‌ای پررنگ و بافت منسجم" />
  <meta property="og:url" content="{{ url('/product/تخم-مرغ-و-تخم-اردک') }}" />
  <meta property="og:image" content="https://golbahar.net/images/product_eggs/banner.jpg" />
  <meta property="og:type" content="product" />
  <meta property="og:locale" content="fa" />
  <meta name="twitter:card" content="summary_large_image">
  <title>تخم مرغ و تخم اردک | گل بهار</title>

  <!-- Favicons -->
  <link href="assets/img/favicon_m.png" rel="icon">
  <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">

  <style>
    :root {
      --eg-green-deep: #1e3325;
      --eg-green: #2f4a38;
      --eg-cream: #f7f4ec;
      --eg-sand: #e3dccb;
      --eg-clay: #a9906b;
      --eg-yolk: #c98a1e;
      --eg-text: #4a4f45;
      --eg-text-light: #7c8074;
    }

    body {
      background: var(--eg-cream);
      color: var(--eg-text);
    }

    nav.navbar ul.nav>li>a {
      padding: 10px 15px !important;
    }

    /* ===== سربرگ ===== */
    .eg-pagehead {
      padding: 64px 20px 46px;
      text-align: center;
      background: var(--eg-cream);
    }

    .eg-pagehead h1 {
      font-size: clamp(2.4rem, 6vw, 4.2rem);
      font-weight: 800;
      color: var(--eg-green-deep);
      letter-spacing: -1px;
      margin-bottom: 10px;
    }

    .eg-pagehead .tagline {
      color: var(--eg-clay);
      font-weight: 700;
      letter-spacing: 2px;
      font-size: 0.95rem;
      margin-bottom: 28px;
    }

    .eg-pagehead .intro {
      max-width: 720px;
      margin: 0 auto;
      font-size: 1.1rem;
      line-height: 2.2;
      color: var(--eg-text);
    }

    /* ===== بنر ===== */
    .eg-banner {
      width: 100%;
      overflow: hidden;
    }

    .eg-banner img {
      width: 100%;
      height: auto;
      display: block;
    }

    /* ===== بخش محصول ===== */
    .eg-product {
      padding: 90px 0;
      overflow: hidden;
    }

    .eg-product.tinted {
      background: #fff;
    }

    .eg-product.plain {
      background: var(--eg-cream);
    }

    .eg-product .eyebrow {
      display: inline-block;
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--eg-clay);
      margin-bottom: 14px;
    }

    .eg-product h2 {
      color: var(--eg-green-deep);
      font-weight: 800;
      font-size: clamp(1.8rem, 3.8vw, 2.8rem);
      line-height: 1.5;
      margin-bottom: 8px;
    }

    .eg-product .subtitle {
      color: var(--eg-yolk);
      font-weight: 700;
      font-size: 1.05rem;
      margin-bottom: 20px;
    }

    .eg-product p {
      line-height: 2.2;
      text-align: justify;
      font-size: 1.02rem;
      margin-bottom: 16px;
    }

    .eg-product .pack-wrap {
      position: relative;
      padding: 0 0 0 26px;
      height: 100%;
      display: flex;
      align-items: center;
    }

    .eg-product .pack-wrap::before {
      content: '';
      position: absolute;
      inset: 26px 0 26px 26px;
      border: 1px solid var(--eg-clay);
      pointer-events: none;
    }

    .eg-product .pack-wrap img {
      width: 100%;
      border-radius: 6px;
      position: relative;
      z-index: 1;
      box-shadow: 0 20px 55px rgba(30, 51, 37, 0.16);
      display: block;
    }

    .eg-spec {
      display: flex;
      align-items: baseline;
      gap: 12px;
      padding: 12px 0;
      border-bottom: 1px solid var(--eg-sand);
    }

    .eg-spec:last-of-type {
      border-bottom: none;
    }

    .eg-spec i {
      color: var(--eg-yolk);
      font-size: 0.95rem;
    }

    .eg-spec span {
      font-weight: 600;
      color: var(--eg-green-deep);
    }

    .eg-cta {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: var(--eg-green);
      color: #fff;
      font-weight: 700;
      padding: 15px 44px;
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 10px 26px rgba(47, 74, 56, 0.28);
      margin-top: 26px;
    }

    .eg-cta:hover {
      background: var(--eg-green-deep);
      color: #fff;
      transform: translateY(-3px);
    }

    /* ===== نقل قول ===== */
    .eg-quote {
      background: var(--eg-green-deep);
      color: #fff;
      text-align: center;
      padding: 100px 24px;
      position: relative;
      overflow: hidden;
    }

    .eg-quote::before {
      content: '';
      position: absolute;
      top: -160px;
      inset-inline-start: -160px;
      width: 460px;
      height: 460px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(201, 138, 30, 0.14), transparent 70%);
    }

    .eg-quote .mark {
      font-size: 4rem;
      line-height: 1;
      color: var(--eg-yolk);
      font-family: serif;
      margin-bottom: 6px;
    }

    .eg-quote p {
      max-width: 720px;
      margin: 0 auto 14px;
      font-size: clamp(1.15rem, 2.2vw, 1.5rem);
      line-height: 2;
      color: rgba(255, 255, 255, 0.92);
    }

    .eg-quote .attr {
      color: var(--eg-sand);
      font-size: 0.9rem;
      letter-spacing: 2px;
      margin-top: 20px;
    }

    @media (max-width: 991px) {
      .eg-product {
        padding: 60px 0;
      }

      .eg-product .pack-wrap {
        margin-bottom: 40px;
        padding: 0 0 0 18px;
      }

      .eg-quote {
        padding: 70px 20px;
      }
    }
  </style>
  @include('site/master/header')
</head>

<body class="about-page">

  @include('site/master/headmenu')
  <!-- ===== بنر تمام‌عرض ===== -->
  <div class="eg-banner">
    <img src="/images/product_eggs/banner.jpg" alt="تخم مرغ محلی گل‌بهار">
  </div>
  <!-- ===== سربرگ ===== -->
  <div class="eg-pagehead">
    <h1>تخم مرغ و تخم اردک</h1>
    <div class="tagline">از مراتع آزادِ شمال، تا سفره‌ی شما</div>
    <p class="intro">
      در گل‌بهار، مرغ‌ها و اردک‌های بومی با چرای آزاد در مراتع سرسبز و با تغذیه‌ی کاملاً گیاهی پرورش
      می‌یابند؛ نتیجه، تخم‌هایی با زرده‌ی پررنگ، بافت منسجم و طعمی که به یاد صبحانه‌های روستایی می‌اندازد.
    </p>
  </div>



  <!-- ===== تخم مرغ محلی ===== -->
  <section class="eg-product tinted">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5 order-lg-2">
          <div class="pack-wrap">
            <img src="/images/product_eggs/tray.jpg" alt="تخم مرغ محلی گل‌بهار">
          </div>
        </div>
        <div class="col-lg-7 order-lg-1">
          <span class="eyebrow">Free-Range Pasture-Raised Eggs</span>
          <h2>تخم مرغ محلی</h2>
          <div class="subtitle">زرده‌ای پررنگ؛ امضای چرای آزاد و تغذیه‌ی طبیعی</div>
          <p>
            تخم مرغ محلی گل‌بهار حاصل پرورش مرغ‌های بومی با چرای آزاد در مراتع شمال و تغذیه‌ی گیاهی است.
            مرغ‌ها در فضای باز، از سبزیجات، دانه‌ها و جانوران ریز مرتع تغذیه می‌کنند و همین تنوع غذایی
            طبیعی، زرده‌ای پررنگ‌تر و سالم‌تر و بافتی منسجم‌تر نسبت به تخم مرغ‌های صنعتی به وجود می‌آورد.
          </p>
          <div class="mt-3">
            <div class="eg-spec"><i class="fas fa-egg"></i> <span>پرورش با چرای آزاد در مراتع شمال</span></div>
            <div class="eg-spec"><i class="fas fa-wheat-awn"></i> <span>تغذیه‌ی کاملاً گیاهی و بدون هورمون</span></div>
            <div class="eg-spec"><i class="fas fa-droplet"></i> <span>غنی از امگا-۳</span></div>
            <div class="eg-spec"><i class="fas fa-sun"></i> <span>زرده پررنگ و بافت منسجم</span></div>
            <div class="eg-spec"><i class="fas fa-truck-fast"></i> <span>تحویل تازه؛ برداشت روز و ارسال مستقیم از مزرعه</span></div>
          </div>
          <!-- <a href="/contact" class="eg-cta">
            ثبت سفارش
            <i class="fas fa-arrow-left"></i>
          </a> -->
        </div>
      </div>
    </div>
  </section>

  <!-- ===== تخم اردک محلی ===== -->
  <section class="eg-product plain">
    <div class="container">
      <div class="row">
        <div class="col-lg-10 mx-auto">
          <span class="eyebrow">Free-Range Duck Eggs</span>
          <h2>تخم اردک محلی</h2>
          <div class="subtitle">انتخاب آشپزهای حرفه‌ای و قنادها</div>
          <p>
            تخم اردک محلی گل‌بهار، زرده‌ای بزرگ‌تر و خامه‌ای‌تر، درصد پروتئین و چربی سالم بالاتر و پوسته‌ای
            محکم‌تر دارد. این ترکیب، آن را به گزینه‌ای ایده‌آل برای آشپزی حرفه‌ای، قنادی و شیرینی‌پزی
            (به‌ویژه کیک‌های لایه‌ای و سس‌های غلیظ) و نیز صبحانه‌های مقوی و انرژی‌بخش تبدیل کرده است.
          </p>
          <div class="mt-3">
            <div class="eg-spec"><i class="fas fa-egg"></i> <span>زرده بزرگ‌تر و خامه‌ای‌تر نسبت به تخم مرغ</span></div>
            <div class="eg-spec"><i class="fas fa-dumbbell"></i> <span>درصد پروتئین و چربی سالم بالاتر</span></div>
            <div class="eg-spec"><i class="fas fa-cake-candles"></i> <span>ایده‌آل برای قنادی و شیرینی‌پزی حرفه‌ای</span></div>
            <div class="eg-spec"><i class="fas fa-mug-saucer"></i> <span>صبحانه‌ای مقوی و انرژی‌بخش</span></div>
            <div class="eg-spec"><i class="fas fa-water"></i> <span>پرورش اردک‌های بومی در کنار آبگیرهای مزرعه</span></div>
          </div>
          <!-- <a href="/contact" class="eg-cta">
            ثبت سفارش
            <i class="fas fa-arrow-left"></i>
          </a> -->
        </div>
      </div>
    </div>
  </section>

  <!-- ===== نقل قول ===== -->
  <section class="eg-quote">
    <div class="mark">&rdquo;</div>
    <p>
      رنگ زرده را مرتع تعیین می‌کند، نه کارخانه؛ آزادیِ مرغ و اردک، در طعمِ تخمِشان پیدا می‌شود.
    </p>
    <div class="attr">از مزرعه گل‌بهار</div>
  </section>

  @include('site/master/footer')

  @include('site/master/footerjs')

</body>

</html>
