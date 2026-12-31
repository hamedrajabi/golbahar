<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="توت‌فرنگی پذیرایی گل‌بهار - هنر دست‌چین طبیعت، سورتینگ فوق‌تخصصی و بسته‌بندی هاردباکس لوکس">
  <meta name="Keywords" content="توت فرنگی پذیرایی، توت فرنگی لوکس، هدیه میوه، گل بهار">
  <link rel="canonical" href="{{ url('/product/توت‌-فرنگی') }}">
  <meta property="og:title" content="توت‌فرنگی پذیرایی گل‌بهار" />
  <meta property="og:description" content="هنر دست‌چین طبیعت؛ فراتر از یک میوه" />
  <meta property="og:url" content="{{ url('/product/توت‌-فرنگی') }}" />
  <meta property="og:image" content="https://golbahar.net/images/product_strawberry/banner.jpg" />
  <meta property="og:type" content="product" />
  <meta property="og:locale" content="fa" />
  <meta name="twitter:card" content="summary_large_image">
  <title>توت‌فرنگی پذیرایی | گل بهار</title>

  <!-- Favicons -->
  <link href="assets/img/favicon_m.png" rel="icon">
  <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">

  <style>
    :root {
      --sb-green-deep: #1e3325;
      --sb-green: #2f4a38;
      --sb-cream: #f7f4ec;
      --sb-sand: #e3dccb;
      --sb-clay: #a9906b;
      --sb-ruby: #96222f;
      --sb-ruby-light: #b8364a;
      --sb-text: #4a4f45;
      --sb-text-light: #7c8074;
    }

    body {
      background: var(--sb-cream);
      color: var(--sb-text);
    }

    nav.navbar ul.nav>li>a {
      padding: 10px 15px !important;
    }

    /* ===== سربرگ ===== */
    .sb-pagehead {
      padding: 64px 20px 46px;
      text-align: center;
      background: var(--sb-cream);
    }

    .sb-pagehead h1 {
      font-size: clamp(2.4rem, 6vw, 4.2rem);
      font-weight: 800;
      color: var(--sb-green-deep);
      letter-spacing: -1px;
      margin-bottom: 10px;
    }

    .sb-pagehead .tagline {
      color: var(--sb-ruby);
      font-weight: 700;
      letter-spacing: 2px;
      font-size: 0.95rem;
      margin-bottom: 28px;
    }

    .sb-pagehead .intro {
      max-width: 720px;
      margin: 0 auto;
      font-size: 1.1rem;
      line-height: 2.2;
      color: var(--sb-text);
    }

    /* ===== بنر ===== */
    .sb-banner {
      width: 100%;
      overflow: hidden;
    }

    .sb-banner img {
      width: 100%;
      height: auto;
      display: block;
    }

    /* ===== داستان ===== */
    .sb-story {
      padding: 90px 0;
      background: #fff;
      overflow: hidden;
    }

    .sb-story .eyebrow {
      display: inline-block;
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--sb-clay);
      margin-bottom: 14px;
    }

    .sb-story h2 {
      color: var(--sb-green-deep);
      font-weight: 800;
      font-size: clamp(1.8rem, 3.8vw, 2.8rem);
      line-height: 1.5;
      margin-bottom: 8px;
    }

    .sb-story .subtitle {
      color: var(--sb-ruby);
      font-weight: 700;
      font-size: 1.05rem;
      margin-bottom: 20px;
    }

    .sb-story p {
      line-height: 2.2;
      text-align: justify;
      font-size: 1.02rem;
      margin-bottom: 16px;
    }

    .sb-story .pack-wrap {
      position: relative;
      padding: 0 0 0 26px;
      height: 100%;
      display: flex;
      align-items: center;
    }

    .sb-story .pack-wrap::before {
      content: '';
      position: absolute;
      inset: 26px 0 26px 26px;
      border: 1px solid var(--sb-clay);
      pointer-events: none;
    }

    .sb-story .pack-wrap img {
      width: 100%;
      border-radius: 6px;
      position: relative;
      z-index: 1;
      box-shadow: 0 20px 55px rgba(30, 51, 37, 0.16);
      display: block;
    }

    .sb-cta {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: var(--sb-ruby);
      color: #fff;
      font-weight: 700;
      padding: 15px 44px;
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 10px 26px rgba(150, 34, 47, 0.3);
      margin-top: 26px;
    }

    .sb-cta:hover {
      background: var(--sb-green-deep);
      color: #fff;
      transform: translateY(-3px);
    }

    /* ===== مشخصات متمایز ===== */
    .sb-features {
      background: var(--sb-cream);
      padding: 90px 0;
    }

    .sb-features .head {
      text-align: center;
      margin-bottom: 50px;
    }

    .sb-features .head h2 {
      color: var(--sb-green-deep);
      font-weight: 800;
      font-size: clamp(1.6rem, 3.2vw, 2.4rem);
    }

    .sb-feature {
      background: #fff;
      border: 1px solid var(--sb-sand);
      border-radius: 18px;
      padding: 34px 26px;
      height: 100%;
      transition: all 0.35s ease;
    }

    .sb-feature:hover {
      transform: translateY(-6px);
      box-shadow: 0 22px 50px rgba(30, 51, 37, 0.12);
    }

    .sb-feature .icon {
      width: 62px;
      height: 62px;
      border-radius: 16px;
      background: #f7e9e9;
      color: var(--sb-ruby);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.6rem;
      margin-bottom: 18px;
    }

    .sb-feature h3 {
      color: var(--sb-green-deep);
      font-weight: 700;
      font-size: 1.15rem;
      margin-bottom: 10px;
    }

    .sb-feature p {
      color: var(--sb-text-light);
      line-height: 1.9;
      font-size: 0.94rem;
      margin-bottom: 0;
      text-align: justify;
    }

    /* ===== نقل قول ===== */
    .sb-quote {
      background: var(--sb-green-deep);
      color: #fff;
      text-align: center;
      padding: 100px 24px;
      position: relative;
      overflow: hidden;
    }

    .sb-quote::before {
      content: '';
      position: absolute;
      top: -160px;
      inset-inline-start: -160px;
      width: 460px;
      height: 460px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(184, 54, 74, 0.16), transparent 70%);
    }

    .sb-quote .mark {
      font-size: 4rem;
      line-height: 1;
      color: var(--sb-ruby-light);
      font-family: serif;
      margin-bottom: 6px;
    }

    .sb-quote p {
      max-width: 720px;
      margin: 0 auto 14px;
      font-size: clamp(1.15rem, 2.2vw, 1.5rem);
      line-height: 2;
      color: rgba(255, 255, 255, 0.92);
    }

    .sb-quote .attr {
      color: var(--sb-sand);
      font-size: 0.9rem;
      letter-spacing: 2px;
      margin-top: 20px;
    }

    @media (max-width: 991px) {
      .sb-story {
        padding: 60px 0;
      }

      .sb-story .pack-wrap {
        margin-bottom: 40px;
        padding: 0 0 0 18px;
      }

      .sb-features {
        padding: 60px 0;
      }

      .sb-quote {
        padding: 70px 20px;
      }
    }
  </style>
  @include('site/master/header')
</head>

<body class="about-page">

  @include('site/master/headmenu')
  <div class="sb-banner">
    <img src="/images/product_strawberry/banner.jpg" alt="توت‌فرنگی پذیرایی گل‌بهار">
  </div>

  <!-- ===== سربرگ ===== -->
  <div class="sb-pagehead">
    <h1>توت‌فرنگی پذیرایی</h1>
    <div class="tagline">هنر دست‌چین طبیعت؛ فراتر از یک میوه</div>
    <p class="intro">
      حاصل تلفیق کشاورزی دقیق، آب‌وهوای ناب شمال و وسواس در گزینش؛ هر دانه در اوج رسیدگی، از میان صدها محصول
      دیگر گلچین می‌شود تا بی‌نقص باشد.
    </p>
  </div>

  <!-- ===== بنر تمام‌عرض ===== -->

  <!-- ===== داستان ===== -->
  <section class="sb-story">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5 order-lg-2">
          <div class="pack-wrap">
            <img src="/images/product_strawberry/cluster.jpg" alt="خوشه توت‌فرنگی گل‌بهار">
          </div>
        </div>
        <div class="col-lg-7 order-lg-1">
          <span class="eyebrow">Premium Gift Strawberry</span>
          <h2>توت‌فرنگی‌های پذیرایی «گل‌بهار»</h2>
          <div class="subtitle">درشتی، تقارن هندسی، سرخی یاقوتی و بافت آبدار</div>
          <p>
            توت‌فرنگی‌های پذیرایی «گل‌بهار»، حاصل تلفیق کشاورزی دقیق، آب‌وهوای ناب شمال و وسواس در گزینش
            هستند. هر دانه توت‌فرنگی در اوج رسیدگی، از میان صدها محصول دیگر گلچین شده تا از نظر درشتی، تقارن
            هندسی، سرخی یاقوتی و بافت آبدار، بی‌نقص باشد.
          </p>
          <p>
            با الهام از فرهنگ هدایای فاخر میوه در دنیا، هر توت‌فرنگی در بستر اختصاصی و ضدضربه خود قرار گرفته
            تا بدون کوچک‌ترین آسیب یا افت کیفیت، طراوت باغ را به میزهای پذیرایی لوکس و مجالس خاص شما بیاورد.
            این محصول با تأییدیه سلامت و گواهی عدم استفاده از سموم شیمیایی دوره‌ای عرضه می‌شود تا اوج طعم
            شیرین، عطر سرمست‌کننده و اصالت را تجربه کنید.
          </p>
          <!-- <a href="/contact" class="sb-cta">
            ثبت سفارش
            <i class="fas fa-arrow-left"></i>
          </a> -->
        </div>
      </div>
    </div>
  </section>

  <!-- ===== مشخصات متمایز ===== -->
  <section class="sb-features">
    <div class="container">
      <div class="head">
        <h2>مشخصات متمایز</h2>
      </div>
      <div class="row g-4">
        <div class="col-lg-3 col-md-6">
          <div class="sb-feature">
            <div class="icon"><i class="fas fa-filter"></i></div>
            <h3>سورتینگ فوق‌تخصصی</h3>
            <p>گزینش دانه‌های درشت با وزن و فرم یکدست؛ هر دانه از میان صدها محصول گلچین می‌شود.</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="sb-feature">
            <div class="icon"><i class="fas fa-candy-cane"></i></div>
            <h3>طعم و عطر طبیعی</h3>
            <p>قند طبیعی (Brix بالا) با عطر توت‌فرنگی وحشی و بافت لطیف و آبدار.</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="sb-feature">
            <div class="icon"><i class="fas fa-box"></i></div>
            <h3>هاردباکس محافظتی</h3>
            <p>تفکیک اختصاصی هر دانه جهت جلوگیری از له‌شدگی و حفظ حداکثر ماندگاری.</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="sb-feature">
            <div class="icon"><i class="fas fa-qrcode"></i></div>
            <h3>شناسنامه و سلامت</h3>
            <p>مجهز به کیوآر کد آنالیز سلامت و خلوص محصول؛ بدون سموم شیمیایی.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== نقل قول ===== -->
  <section class="sb-quote">
    <div class="mark">&rdquo;</div>
    <p>
      هر دانه، امضایِ دستِ طبیعت است؛ ما فقط بی‌خیالِ هیچ دانه‌ای نمی‌شویم.
    </p>
    <div class="attr">از مزرعه گل‌بهار</div>
  </section>

  @include('site/master/footer')

  @include('site/master/footerjs')

</body>

</html>
