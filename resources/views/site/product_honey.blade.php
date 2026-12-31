<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="عسل طبیعی خام کوهستان گل‌بهار - عصاره بکر مراتع ییلاقی گیلان، تصفیه‌نشده و سرشار از آنزیم‌های زنده">
  <meta name="Keywords" content="عسل خام، عسل کوهستان، عسل گیلان، گل بهار">
  <link rel="canonical" href="{{ url('/product/عسل-طبیعی') }}">
  <meta property="og:title" content="عسل کوهستان گل‌بهار" />
  <meta property="og:description" content="عصاره بکر مراتع ییلاقی و کوهستان‌های گیلان؛ خام، تصفیه‌نشده و سرشار از آنزیم‌های زنده" />
  <meta property="og:url" content="{{ url('/product/عسل-طبیعی') }}" />
  <meta property="og:image" content="https://golbahar.net/images/product_honey/banner.jpg" />
  <meta property="og:type" content="product" />
  <meta property="og:locale" content="fa" />
  <meta name="twitter:card" content="summary_large_image">
  <title>عسل کوهستان | گل بهار</title>

  <!-- Favicons -->
  <link href="assets/img/favicon_m.png" rel="icon">
  <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">

  <style>
    :root {
      --hn-green-deep: #1e3325;
      --hn-green: #2f4a38;
      --hn-cream: #f7f4ec;
      --hn-sand: #e3dccb;
      --hn-clay: #a9906b;
      --hn-gold: #b07827;
      --hn-text: #4a4f45;
      --hn-text-light: #7c8074;
    }

    body {
      background: var(--hn-cream);
      color: var(--hn-text);
    }

    nav.navbar ul.nav>li>a {
      padding: 10px 15px !important;
    }

    /* ===== سربرگ ===== */
    .hn-pagehead {
      padding: 64px 20px 46px;
      text-align: center;
      background: var(--hn-cream);
    }

    .hn-pagehead h1 {
      font-size: clamp(2.4rem, 6vw, 4.2rem);
      font-weight: 800;
      color: var(--hn-green-deep);
      letter-spacing: -1px;
      margin-bottom: 10px;
    }

    .hn-pagehead .tagline {
      color: var(--hn-gold);
      font-weight: 700;
      letter-spacing: 2px;
      font-size: 0.95rem;
      margin-bottom: 28px;
    }

    .hn-pagehead .intro {
      max-width: 720px;
      margin: 0 auto;
      font-size: 1.1rem;
      line-height: 2.2;
      color: var(--hn-text);
    }

    /* ===== بنر ===== */
    .hn-banner {
      width: 100%;
      overflow: hidden;
    }

    .hn-banner img {
      width: 100%;
      height: auto;
      display: block;
    }

    /* ===== داستان + شناسنامه ===== */
    .hn-story {
      padding: 90px 0;
      background: #fff;
    }

    .hn-story .eyebrow {
      display: inline-block;
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--hn-clay);
      margin-bottom: 14px;
    }

    .hn-story h2 {
      color: var(--hn-green-deep);
      font-weight: 800;
      font-size: clamp(1.8rem, 3.8vw, 2.8rem);
      line-height: 1.5;
      margin-bottom: 8px;
    }

    .hn-story .subtitle {
      color: var(--hn-gold);
      font-weight: 700;
      font-size: 1.05rem;
      margin-bottom: 20px;
    }

    .hn-story p {
      line-height: 2.2;
      text-align: justify;
      font-size: 1.02rem;
      margin-bottom: 16px;
    }

    .hn-story .pack-wrap {
      position: relative;
      padding: 0 0 0 26px;
      height: 100%;
      display: flex;
      align-items: center;
    }

    .hn-story .pack-wrap::before {
      content: '';
      position: absolute;
      inset: 26px 0 26px 26px;
      border: 1px solid var(--hn-clay);
      pointer-events: none;
    }

    .hn-story .pack-wrap img {
      width: 100%;
      border-radius: 6px;
      position: relative;
      z-index: 1;
      box-shadow: 0 20px 55px rgba(30, 51, 37, 0.16);
      display: block;
    }

    .hn-spec-table {
      width: 100%;
      border-collapse: collapse;
      background: var(--hn-cream);
      border: 1px solid var(--hn-sand);
      border-radius: 14px;
      overflow: hidden;
      margin-top: 10px;
    }

    .hn-spec-table th {
      background: var(--hn-green-deep);
      color: #fff;
      padding: 14px 18px;
      font-weight: 700;
      text-align: right;
      width: 32%;
    }

    .hn-spec-table td {
      padding: 13px 18px;
      border-bottom: 1px solid var(--hn-sand);
      color: var(--hn-text);
      line-height: 1.9;
      text-align: justify;
    }

    .hn-spec-table tr:last-child td {
      border-bottom: none;
    }

    .hn-cta {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: var(--hn-green);
      color: #fff;
      font-weight: 700;
      padding: 15px 44px;
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 10px 26px rgba(47, 74, 56, 0.28);
      margin-top: 26px;
    }

    .hn-cta:hover {
      background: var(--hn-green-deep);
      color: #fff;
      transform: translateY(-3px);
    }

    /* ===== منشأ گیاهی ===== */
    .hn-origin {
      background: var(--hn-cream);
      padding: 90px 0;
    }

    .hn-origin .head {
      text-align: center;
      margin-bottom: 50px;
    }

    .hn-origin .head h2 {
      color: var(--hn-green-deep);
      font-weight: 800;
      font-size: clamp(1.6rem, 3.2vw, 2.4rem);
    }

    .hn-plant {
      background: #fff;
      border: 1px solid var(--hn-sand);
      border-radius: 18px;
      padding: 34px 26px;
      height: 100%;
      text-align: center;
      transition: all 0.35s ease;
    }

    .hn-plant:hover {
      transform: translateY(-6px);
      box-shadow: 0 22px 50px rgba(30, 51, 37, 0.12);
    }

    .hn-plant .icon {
      width: 62px;
      height: 62px;
      margin: 0 auto 18px;
      border-radius: 50%;
      background: var(--hn-sand);
      color: var(--hn-gold);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.6rem;
    }

    .hn-plant h3 {
      color: var(--hn-green-deep);
      font-weight: 700;
      font-size: 1.15rem;
      margin-bottom: 10px;
    }

    .hn-plant p {
      color: var(--hn-text-light);
      line-height: 1.9;
      font-size: 0.92rem;
      margin-bottom: 0;
    }

    /* ===== نقل قول ===== */
    .hn-quote {
      background: var(--hn-green-deep);
      color: #fff;
      text-align: center;
      padding: 100px 24px;
      position: relative;
      overflow: hidden;
    }

    .hn-quote::before {
      content: '';
      position: absolute;
      top: -160px;
      inset-inline-start: -160px;
      width: 460px;
      height: 460px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(223, 176, 90, 0.12), transparent 70%);
    }

    .hn-quote .mark {
      font-size: 4rem;
      line-height: 1;
      color: var(--hn-gold);
      font-family: serif;
      margin-bottom: 6px;
    }

    .hn-quote p {
      max-width: 720px;
      margin: 0 auto 14px;
      font-size: clamp(1.15rem, 2.2vw, 1.5rem);
      line-height: 2;
      color: rgba(255, 255, 255, 0.92);
    }

    .hn-quote .attr {
      color: var(--hn-sand);
      font-size: 0.9rem;
      letter-spacing: 2px;
      margin-top: 20px;
    }

    @media (max-width: 991px) {
      .hn-story,
      .hn-origin {
        padding: 60px 0;
      }

      .hn-story .pack-wrap {
        margin-bottom: 40px;
        padding: 0 0 0 18px;
      }

      .hn-quote {
        padding: 70px 20px;
      }

      .hn-spec-table th {
        width: 40%;
      }
    }
  </style>
  @include('site/master/header')
</head>

<body class="about-page">

  @include('site/master/headmenu')
  <!-- ===== بنر تمام‌عرض ===== -->
  <div class="hn-banner">
    <img src="/images/product_honey/banner.jpg" alt="عسل کوهستان گل‌بهار">
  </div>
  <!-- ===== سربرگ ===== -->
  <div class="hn-pagehead">
    <h1>عسل کوهستان</h1>
    <div class="tagline">عصاره بکر مراتع ییلاقی گیلان</div>
    <p class="intro">
      خام، تصفیه‌نشده و سرشار از آنزیم‌های زنده؛ حاصل گرده‌افشانی زنبورهای بومی در مراتع دست‌نخورده البرز
      شمالی، با ساکاروز تضمین‌شده زیر ۲ درصد.
    </p>
  </div>



  <!-- ===== داستان + شناسنامه ===== -->
  <section class="hn-story">
    <div class="container">
      <div class="row">
        <div class="col-lg-10 mx-auto">
          <span class="eyebrow">Unheated &amp; Raw</span>
          <h2>عسل طبیعی خام کوهستان «مزرعه گل‌بهار»</h2>
          <div class="subtitle">از گرده‌ی گل‌های داروییِ ارتفاعات تالش و دیلمان، تا سفره‌ی شما</div>
          <p>
            عسل طبیعی کوهستان «مزرعه گل‌بهار» حاصل گرده‌افشانی زنبورهای بومی در مراتع دست‌نخورده البرز شمالی
            است. این محصول با ساکاروز تضمین‌شده زیر ۲ درصد، بدون حرارت‌دیدگی و به صورت کاملاً خام (Raw)
            بسته‌بندی شده تا تمامی ریزمغذی‌ها، آنزیم‌ها و عطر اصیل گیاهان دارویی کوهستان را حفظ کند.
          </p>
          <table class="hn-spec-table">
            <tbody>
              <tr>
                <th>منشأ گیاهی</th>
                <td>مراتع کوهستانی و پوشش گیاهی دارویی (آویشن کوهی، گون، گل‌گاوزبان و پونه وحشی)</td>
              </tr>
              <tr>
                <th>خاستگاه جغرافیایی</th>
                <td>دامنه‌های ییلاقی و بکر استان گیلان (ارتفاعات تالش و دیلمان)</td>
              </tr>
              <tr>
                <th>نوع فرآوری</th>
                <td>عسل کاملاً خام (Unheated &amp; Raw) — بدون هیچ‌گونه حرارت‌دهی و فرآوری شیمیایی</td>
              </tr>
              <tr>
                <th>درصد ساکاروز</th>
                <td>زیر ۲٪ (مطابق با استانداردهای سخت‌گیرانه آزمایشگاهی)</td>
              </tr>
              <tr>
                <th>شناسه اصالت و آنالیز</th>
                <td>دارای QR Code اختصاصی برای مشاهده برگه آنالیز آزمایشگاهی هر پارت تولید (شامل فاکتورهای دیاستاز، پرولین و HMF)</td>
              </tr>
              <tr>
                <th>بسته‌بندی</th>
                <td>جار شیشه‌ای چندضلعی ضخیم با درب هوابند طلایی مات جهت جلوگیری از اکسیداسیون و حفظ ماندگاری خواص</td>
              </tr>
              <tr>
                <th>وزن خالص</th>
                <td>۵۰۰ گرم</td>
              </tr>
            </tbody>
          </table>
          <!-- <a href="/contact" class="hn-cta">
            ثبت سفارش
            <i class="fas fa-arrow-left"></i>
          </a> -->
        </div>
      </div>
    </div>
  </section>

  <!-- ===== عکس جار عسل خام ===== -->
  <!-- <section class="hn-jar" style="padding:0 0 90px;background:#fff;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-6">
          <div class="pack-wrap">
            <img src="/images/product_honey/jar.jpg" alt="عسل خام داخل جار شیشه‌ای گل‌بهار">
          </div>
        </div>
      </div>
    </div>
  </section> -->

  <!-- ===== منشأ گیاهی ===== -->
  <section class="hn-origin">
    <div class="container">
      <div class="head">
        <h2>از کدام گل‌ها؟</h2>
      </div>
      <div class="row g-4">
        <div class="col-lg-3 col-md-6">
          <div class="hn-plant">
            <div class="icon"><i class="fas fa-mountain"></i></div>
            <h3>آویشن کوهی</h3>
            <p>عطر تند و تلپذیر شیب‌های سنگی؛ ضدمیکروب و دوستِ سرفه‌های زمستانی</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="hn-plant">
            <div class="icon"><i class="fas fa-seedling"></i></div>
            <h3>گون</h3>
            <p>بوته‌ی خاردارِ مراتع گیلان؛ عسلی کهربایی با طعمی گرم و بی‌همتا</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="hn-plant">
            <div class="icon"><i class="fas fa-leaf"></i></div>
            <h3>گل‌گاوزبان</h3>
            <p>گلی آبی و مهربان برای آرامش؛ عطری ملایم و آشنای دمنوش‌های قدیمی</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="hn-plant">
            <div class="icon"><i class="fas fa-wind"></i></div>
            <h3>پونه وحشی</h3>
            <p>خنکیِ کنار جویبارها؛ رایحه‌ای خنک و نشاط‌آور در پایان‌بندی عسل</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== نقل قول ===== -->
  <section class="hn-quote">
    <div class="mark">&rdquo;</div>
    <p>
      عسل خوب شیرین نیست فقط؛ عسل خوب، خلاصه‌ی یک بهارِ کامل از کوهستان است.
    </p>
    <div class="attr">از مزرعه گل‌بهار</div>
  </section>

  @include('site/master/footer')

  @include('site/master/footerjs')

</body>

</html>
