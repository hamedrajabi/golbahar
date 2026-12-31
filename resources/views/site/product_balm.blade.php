<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="چای بادرنجبویه گل‌بهار - اکسیر آرامش طبیعت، از دل مزارع کوهستانی گیلان">
  <meta name="Keywords" content="بادرنجبویه، چای گیاهی، گل بهار، دمنوش آرامش">
  <link rel="canonical" href="{{ url('/product/چای-بادرنجبویه') }}">
  <meta property="og:title" content="چای بادرنجبویه گل‌بهار" />
  <meta property="og:description" content="اکسیر آرامش طبیعت — از دل مزارع کوهستانی گیلان" />
  <meta property="og:url" content="{{ url('/product/چای-بادرنجبویه') }}" />
  <meta property="og:image" content="https://golbahar.net/images/product_balm/banner.jpg" />
  <meta property="og:type" content="product" />
  <meta property="og:locale" content="fa" />
  <meta name="twitter:card" content="summary_large_image">
  <title>چای بادرنجبویه | گل بهار</title>

  <!-- Favicons -->
  <link href="assets/img/favicon_m.png" rel="icon">
  <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">

  <style>
    /* ===== پالت هماهنگ با بابل‌استورن ===== */
    :root {
      --pb-green-deep: #1e3325;
      --pb-green: #2f4a38;
      --pb-cream: #f7f4ec;
      --pb-cream-dark: #efe9db;
      --pb-sand: #e3dccb;
      --pb-clay: #a9906b;
      --pb-text: #4a4f45;
      --pb-text-light: #7c8074;
    }

    body {
      background: var(--pb-cream);
      color: var(--pb-text);
    }

    nav.navbar ul.nav>li>a {
      padding: 10px 15px !important;
    }

    /* ===== سربرگ ساده ===== */
    .pb-pagehead {
      padding: 64px 20px 46px;
      text-align: center;
      background: var(--pb-cream);
    }

    .pb-pagehead h1 {
      font-size: clamp(2.4rem, 6vw, 4.2rem);
      font-weight: 800;
      color: var(--pb-green-deep);
      letter-spacing: -1px;
      margin-bottom: 10px;
    }

    .pb-pagehead .tagline {
      color: var(--pb-clay);
      font-weight: 700;
      letter-spacing: 2px;
      font-size: 0.95rem;
      margin-bottom: 28px;
    }

    .pb-pagehead .intro {
      max-width: 680px;
      margin: 0 auto;
      font-size: 1.1rem;
      line-height: 2.2;
      color: var(--pb-text);
    }

    /* ===== بنر تمام‌عرض ===== */
    .pb-banner {
      width: 100%;
      overflow: hidden;
    }

    .pb-banner img {
      width: 100%;
      height: auto;
      display: block;
    }

    /* ===== بخش دوتایی محصول + متن ===== */
    .pb-split {
      padding: 90px 0;
      background: #fff;
    }

    .pb-split .eyebrow {
      display: inline-block;
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--pb-clay);
      margin-bottom: 14px;
    }

    .pb-split h2 {
      color: var(--pb-green-deep);
      font-weight: 800;
      font-size: clamp(1.7rem, 3.6vw, 2.6rem);
      line-height: 1.5;
      margin-bottom: 20px;
    }

    .pb-split p {
      line-height: 2.2;
      text-align: justify;
      font-size: 1.02rem;
      margin-bottom: 16px;
    }

    .pb-split .pb-cta {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: var(--pb-green);
      color: #fff;
      font-weight: 700;
      padding: 15px 44px;
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 10px 26px rgba(47, 74, 56, 0.28);
      margin-top: 12px;
    }

    .pb-split .pb-cta:hover {
      background: var(--pb-green-deep);
      color: #fff;
      transform: translateY(-3px);
    }

    .pb-split .pack-wrap {
      position: relative;
      padding: 0 0 0 26px;
    }

    .pb-split .pack-wrap::before {
      content: '';
      position: absolute;
      inset: 22px 0 22px 26px;
      border: 1px solid var(--pb-clay);
      pointer-events: none;
    }

    .pb-split .pack-wrap img {
      width: 100%;
      border-radius: 6px;
      position: relative;
      z-index: 1;
      box-shadow: 0 20px 55px rgba(30, 51, 37, 0.16);
      display: block;
    }

    /* ===== خواص ===== */
    .pb-benefits {
      background: var(--pb-cream);
      padding: 90px 0;
    }

    .pb-benefits .head {
      text-align: center;
      margin-bottom: 50px;
    }

    .pb-benefits .head h2 {
      color: var(--pb-green-deep);
      font-weight: 800;
      font-size: clamp(1.6rem, 3.2vw, 2.4rem);
    }

    .pb-benefit {
      background: #fff;
      border: 1px solid var(--pb-sand);
      border-radius: 18px;
      padding: 34px 28px;
      height: 100%;
      text-align: center;
      transition: all 0.35s ease;
    }

    .pb-benefit:hover {
      transform: translateY(-6px);
      box-shadow: 0 22px 50px rgba(30, 51, 37, 0.12);
    }

    .pb-benefit .icon {
      width: 62px;
      height: 62px;
      margin: 0 auto 18px;
      border-radius: 50%;
      background: var(--pb-cream-dark);
      color: var(--pb-green);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.6rem;
    }

    .pb-benefit h3 {
      color: var(--pb-green-deep);
      font-weight: 700;
      font-size: 1.15rem;
      margin-bottom: 10px;
    }

    .pb-benefit p {
      color: var(--pb-text-light);
      line-height: 1.9;
      font-size: 0.92rem;
      margin-bottom: 0;
    }

    /* ===== نقل قول ===== */
    .pb-quote {
      background: var(--pb-green-deep);
      color: #fff;
      text-align: center;
      padding: 100px 24px;
      position: relative;
      overflow: hidden;
    }

    .pb-quote::before {
      content: '';
      position: absolute;
      top: -160px;
      inset-inline-start: -160px;
      width: 460px;
      height: 460px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(227, 220, 203, 0.08), transparent 70%);
    }

    .pb-quote .mark {
      font-size: 4rem;
      line-height: 1;
      color: var(--pb-clay);
      font-family: serif;
      margin-bottom: 6px;
    }

    .pb-quote p {
      max-width: 720px;
      margin: 0 auto 14px;
      font-size: clamp(1.15rem, 2.2vw, 1.5rem);
      line-height: 2;
      color: rgba(255, 255, 255, 0.92);
    }

    .pb-quote .attr {
      color: var(--pb-sand);
      font-size: 0.9rem;
      letter-spacing: 2px;
      margin-top: 20px;
    }

    /* ===== دم‌آوری ===== */
    .pb-brew {
      background: #fff;
      padding: 90px 0;
    }

    .pb-brew .head {
      text-align: center;
      margin-bottom: 50px;
    }

    .pb-brew .head h2 {
      color: var(--pb-green-deep);
      font-weight: 800;
      font-size: clamp(1.6rem, 3.2vw, 2.4rem);
    }

    .pb-step {
      display: flex;
      gap: 20px;
      align-items: flex-start;
      background: var(--pb-cream);
      border-radius: 16px;
      padding: 26px 28px;
      height: 100%;
    }

    .pb-step .num {
      width: 46px;
      height: 46px;
      min-width: 46px;
      border-radius: 50%;
      background: var(--pb-green);
      color: #fff;
      font-weight: 800;
      font-size: 1.15rem;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .pb-step h4 {
      color: var(--pb-green-deep);
      font-weight: 700;
      margin-bottom: 6px;
      font-size: 1.05rem;
    }

    .pb-step p {
      color: var(--pb-text-light);
      line-height: 1.9;
      font-size: 0.92rem;
      margin-bottom: 0;
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 991px) {
      .pb-split {
        padding: 60px 0;
      }

      .pb-split .pack-wrap {
        margin-bottom: 40px;
        padding: 0 0 0 18px;
      }

      .pb-benefits,
      .pb-brew {
        padding: 60px 0;
      }

      .pb-quote {
        padding: 70px 20px;
      }
    }
  </style>
  @include('site/master/header')
</head>

<body class="about-page">

  @include('site/master/headmenu')
  <!-- ===== بنر تمام‌عرض ===== -->
  <div class="pb-banner">
    <img src="/images/product_balm/banner.jpg" alt="بادرنجبویه گل‌بهار">
  </div>
  <!-- ===== سربرگ ===== -->
  <div class="pb-pagehead">
    <h1>بادرنجبویه</h1>
    <div class="tagline">اکسیر آرامش طبیعت</div>
    <p class="intro">
      بادرنجبویه گل‌بهار، هدیه‌ای از دل مزارع کوهستانی برای لحظات ناب آرامش شماست. این گیاه که از دیرباز به
      عنوان گیاه شادی‌بخش شناخته می‌شود، با عطر بی‌نظیر مرکباتی خود، نه تنها یک دمنوش گوارا برای رفع استرس و
      خستگی روزانه است، بلکه با خواص آنتی‌اکسیدانی و تقویت‌کننده سیستم گوارش، سلامت و نشاط را به بدن شما
      بازمی‌گرداند.
    </p>
  </div>



  <!-- ===== محصول + داستان ===== -->
  <section class="pb-split">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5 order-lg-2">
          <div class="pack-wrap">
            <img src="/images/product_balm/pack.jpg" alt="بسته‌بندی چای بادرنجبویه گل‌بهار">
          </div>
        </div>
        <div class="col-lg-7 order-lg-1">
          <span class="eyebrow">از مزارع کوهستانی گل‌بهار</span>
          <h2>گیاهی که از دیرباز<br>«گیاه شادی» نامیده شده است</h2>
          <p>
            در دامنه‌های خنک و مه‌آلود گیلان، بادرنجبویه‌ی گل‌بهار بدون استفاده از سموم شیمیایی و با روش‌های
            سنتی کشت و در بهترین زمان برداشت می‌شود؛ همان‌جایی که عطر مرکباتیِ برگ‌ها بیشترین شدت را دارد.
          </p>
          <p>
            برگ‌ها بلافاصله پس از چیدن، در سایه خشک می‌شوند تا رنگ سبز مایل به نقره‌ای، اسانس و خواص آرام‌بخش
            آنها دست‌نخورده بماند. نتیجه، دمنوشی شفاف با رایحه‌ای لیمویی-مرکباتی و طعمی ملایم و خوش‌نوش است.
          </p>
          <!-- <a href="/contact" class="pb-cta">
            ثبت سفارش
            <i class="fas fa-arrow-left"></i>
          </a> -->
        </div>
      </div>
    </div>
  </section>

  <!-- ===== خواص ===== -->
  <section class="pb-benefits">
    <div class="container">
      <div class="head">
        <h2>یک فنجان، چند هدیه</h2>
      </div>
      <div class="row g-4">
        <div class="col-lg-3 col-md-6">
          <div class="pb-benefit">
            <div class="icon"><i class="fas fa-spa"></i></div>
            <h3>آرام‌بخش طبیعی</h3>
            <p>رفع استرس و خستگی روزانه و کمک به خوابی آرام‌تر و عمیق‌تر</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="pb-benefit">
            <div class="icon"><i class="fas fa-shield-heart"></i></div>
            <h3>آنتی‌اکسیدان</h3>
            <p>سرشار از ترکیبات آنتی‌اکسیدانی برای مقابله با رادیکال‌های آزاد</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="pb-benefit">
            <div class="icon"><i class="fas fa-leaf"></i></div>
            <h3>تقویت گوارش</h3>
            <p>کمک به هضم غذا و تسکین ناراحتی‌های گوارشی به‌صورت طبیعی</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="pb-benefit">
            <div class="icon"><i class="fas fa-mountain-sun"></i></div>
            <h3>کشت پاک</h3>
            <p>بدون سموم شیمیایی، از مزارع کوهستانی خودِ گل‌بهار در گیلان</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== نقل قول ===== -->
  <section class="pb-quote">
    <div class="mark">&rdquo;</div>
    <p>
      عطر بادرنجبویه، حافظه‌ی باغ است؛ نوشیدنش مثل قدم زدن در مزرعه‌ای بعد از باران است.
    </p>
    <div class="attr">از مزرعه گل‌بهار</div>
  </section>

  <!-- ===== روش دم‌آوری ===== -->
  <section class="pb-brew">
    <div class="container">
      <div class="head">
        <h2>روش دم‌آوری</h2>
      </div>
      <div class="row g-4">
        <div class="col-lg-3 col-md-6">
          <div class="pb-step">
            <div class="num">۱</div>
            <div>
              <h4>یک قاشق برگ خشک</h4>
              <p>حدود یک قاشق غذاخوری برگ بادرنجبویه را در قوری چینی یا شیشه‌ای بریزید.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="pb-step">
            <div class="num">۲</div>
            <div>
              <h4>آب ۸۰ درجه</h4>
              <p>آب جوش را چند دقیقه بگذارید کمی خنک شود؛ آبِ داغِ زیاد عطر برگ‌ها را می‌سوزاند.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="pb-step">
            <div class="num">۳</div>
            <div>
              <h4>۸ تا ۱۰ دقیقه دم کنید</h4>
              <p>در قوری را بگذارید و صبر کنید تا اسانس و رنگ دمنوش کاملاً آزاد شود.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="pb-step">
            <div class="num">۴</div>
            <div>
              <h4>میان‌وعده‌ی آرامش</h4>
              <p>صاف کنید و بنوشید؛ با کمی عسل طعمی دلنشین‌تر پیدا می‌کند. عصرها بهترین زمان است.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('site/master/footer')

  @include('site/master/footerjs')

</body>

</html>
