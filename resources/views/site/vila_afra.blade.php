<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="اقامتگاه بوم‌گردی افرا در روستای پیشده فومن؛ مکثی آرام در آغوش جنگل‌های هیرکانی با صبحانه اصیل مزرعه، سکوی یوگا در دل درختان و اقامتی بی‌واسطه در طبیعت بکر گیلان.">
  <meta name="keywords" content="اقامتگاه بوم‌گردی افرا, خانه محوطه جنگلی افرا, اقامتگاه جنگلی گیلان, بوم‌گردی فومن, اقامتگاه گل‌بهار, جنگل هیرکانی">
  <link rel="canonical" href="{{ url('/afra/خانه-محوطه-جنگلی-افرا') }}">
  <meta property="og:title" content="اقامتگاه بوم‌گردی افرا | مکثی آرام در جنگل‌های هیرکانی" />
  <meta property="og:description" content="صبحانه اصیل مزرعه، سکوی یوگا در دل درختان و اقامتی بی‌واسطه در طبیعت بکر گیلان." />
  <meta property="og:url" content="{{ url('/afra/خانه-محوطه-جنگلی-افرا') }}" />
  <meta property="og:image" content="https://golbahar.net/images/villa_afra/20261113_160736.jpg" />
  <meta property="og:type" content="website" />
  <meta property="og:locale" content="fa" />
  <meta name="twitter:card" content="summary_large_image">
  <title>اقامتگاه بوم‌گردی افرا | مکثی آرام در جنگل‌های هیرکانی</title>

  <script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "LodgingBusiness",
    "name": "اقامتگاه بوم‌گردی افرا",
    "description": "اقامتگاه بوم‌گردی افرا؛ مکثی آرام در آغوش جنگل‌های هیرکانی در روستای پیشده فومن، گیلان.",
    "url": "https://golbahar.net/afra/خانه-محوطه-جنگلی-افرا",
    "image": "https://golbahar.net/images/villa_afra/20261113_160736.jpg",
    "telephone": "+989120056720",
    "email": "info@golbahar.net",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "روستای پیشده، فومن",
      "addressRegion": "گیلان",
      "addressCountry": "IR"
    },
    "amenityFeature": [
      { "@type": "LocationFeatureSpecification", "name": "صبحانه اصیل و تازه مزرعه", "value": true },
      { "@type": "LocationFeatureSpecification", "name": "سکوی چوبی یوگا در دل درختان", "value": true }
    ]
  }</script>

  <!-- Favicons -->
  <link href="assets/img/favicon_m.png" rel="icon">
  <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">

  <!-- گالری لایت‌باکس -->
  <link rel="stylesheet" href="/assets/css/fancybox.css" />

  <style>
    :root {
      --rc-green-deep: #1e3325;
      --rc-green: #2f4a38;
      --rc-cream: #f7f4ec;
      --rc-sand: #e3dccb;
      --rc-clay: #a9906b;
      --rc-gold: #b07827;
      --rc-text: #4a4f45;
    }

    body {
      background: var(--rc-cream);
      color: var(--rc-text);
    }

    nav.navbar ul.nav>li>a {
      padding: 10px 15px !important;
    }

    /* ===== هیرو تمام‌صفحه ===== */
    .af-hero {
      position: relative;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-image:
        linear-gradient(180deg, rgba(17, 29, 21, 0.62) 0%, rgba(17, 29, 21, 0.25) 42%, rgba(17, 29, 21, 0.72) 100%),
        url('/images/villa_afra/20261113_160736.jpg');
      background-size: cover;
      background-position: center;
      overflow: hidden;
    }

    .af-hero-content {
      position: relative;
      z-index: 10;
      text-align: center;
      color: #fff;
      padding: 60px 20px 90px;
      max-width: 860px;
    }

    .af-hero-content .eyebrow {
      display: inline-block;
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 4px;
      color: var(--rc-sand);
      margin-bottom: 18px;
      direction: rtl;
    }

    .af-hero-content h1 {
      font-size: clamp(2.4rem, 6.5vw, 4.6rem);
      font-weight: 800;
      color: #fff;
      letter-spacing: -1px;
      margin-bottom: 14px;
      text-shadow: 0 4px 30px rgba(0, 0, 0, 0.45);
    }

    .af-hero-content .tagline {
      font-size: clamp(1.05rem, 2.4vw, 1.5rem);
      font-weight: 700;
      color: var(--rc-sand);
      margin-bottom: 22px;
      text-shadow: 0 2px 18px rgba(0, 0, 0, 0.4);
    }

    .af-hero-content .intro {
      font-size: 1.05rem;
      line-height: 2.1;
      color: rgba(255, 255, 255, 0.92);
      margin: 0 auto;
      max-width: 640px;
      text-align: center;
    }

    .af-scroll-hint {
      position: absolute;
      bottom: 26px;
      inset-inline: 0;
      z-index: 10;
      text-align: center;
      color: rgba(255, 255, 255, 0.85);
      font-size: 1.5rem;
      text-decoration: none;
      animation: af-bounce 1.8s infinite;
    }

    @keyframes af-bounce {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(10px);
      }
    }

    /* ===== بخش‌های محتوایی ===== */
    .rc-product {
      padding: 90px 0;
      overflow: hidden;
    }

    .rc-product.tinted {
      background: #fff;
    }

    .rc-product.plain {
      background: var(--rc-cream);
    }

    .rc-product .eyebrow {
      display: inline-block;
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--rc-clay);
      margin-bottom: 14px;
    }

    .rc-product h2 {
      color: var(--rc-green-deep);
      font-weight: 800;
      font-size: clamp(1.8rem, 3.8vw, 2.8rem);
      line-height: 1.5;
      margin-bottom: 8px;
    }

    .rc-product .subtitle {
      color: var(--rc-gold);
      font-weight: 700;
      font-size: 1.05rem;
      margin-bottom: 20px;
    }

    .rc-product p {
      line-height: 2.2;
      text-align: justify;
      font-size: 1.02rem;
      margin-bottom: 16px;
    }

    .rc-highlights {
      list-style: none;
      padding: 0;
      margin: 6px 0 10px;
    }

    .rc-highlights li {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 13px;
      line-height: 2.1;
      text-align: justify;
      font-size: 1rem;
    }

    .rc-highlights li i {
      color: var(--rc-green);
      font-size: 1.05rem;
      margin-top: 11px;
      flex-shrink: 0;
    }

    .rc-product .pack-wrap {
      position: relative;
      padding: 0 0 0 26px;
      height: 100%;
      display: flex;
      align-items: center;
    }

    .rc-product .pack-wrap::before {
      content: '';
      position: absolute;
      inset: 26px 0 26px 26px;
      border: 1px solid var(--rc-clay);
      pointer-events: none;
    }

    .rc-product .pack-wrap img {
      width: 100%;
      border-radius: 6px;
      position: relative;
      z-index: 1;
      box-shadow: 0 20px 55px rgba(30, 51, 37, 0.16);
      display: block;
    }

    /* ===== کارت‌های تجربه ===== */
    .rc-experience {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 28px;
      margin-top: 34px;
    }

    .rc-exp-card {
      background: #fff;
      border: 1px solid var(--rc-sand);
      border-radius: 16px;
      padding: 42px 34px 34px;
      box-shadow: 0 12px 30px rgba(30, 51, 37, 0.06);
    }

    .rc-exp-card .icon {
      width: 72px;
      height: 72px;
      margin: 0 auto 20px;
      border-radius: 50%;
      background: var(--rc-cream);
      border: 1px solid var(--rc-sand);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--rc-gold);
      font-size: 1.6rem;
    }

    .rc-exp-card h3 {
      color: var(--rc-green-deep);
      font-size: 1.3rem;
      font-weight: 800;
      margin-bottom: 14px;
      text-align: center;
    }

    .rc-exp-card p {
      margin-bottom: 0;
      font-size: 0.99rem;
    }

    .rc-exp-note {
      margin-top: 20px;
      background: var(--rc-cream);
      border-radius: 12px;
      padding: 14px 18px;
      font-size: 0.92rem;
      line-height: 2;
      text-align: justify;
      border-inline-start: 3px solid var(--rc-clay);
    }

    .rc-exp-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      justify-content: center;
      margin-top: 20px;
    }

    .rc-exp-tags span {
      border: 1px solid var(--rc-clay);
      color: var(--rc-gold);
      border-radius: 50px;
      padding: 5px 18px;
      font-size: 0.85rem;
      font-weight: 700;
    }

    /* ===== گالری ===== */
    .rc-gallery-grid {
      margin-top: 34px;
    }

    .rc-gallery-item {
      position: relative;
      overflow: hidden;
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
      transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
      background: var(--rc-cream);
      aspect-ratio: 16/9;
      margin-bottom: 24px;
    }

    .rc-gallery-item:hover {
      transform: translateY(-8px);
      box-shadow: 0 16px 45px rgba(0, 0, 0, 0.2);
    }

    .rc-gallery-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .rc-gallery-item:hover img {
      transform: scale(1.08);
    }

    .rc-gallery-item .zoom-badge {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 1.6rem;
      background: rgba(30, 51, 37, 0);
      transition: background 0.35s ease;
      opacity: 0;
    }

    .rc-gallery-item:hover .zoom-badge {
      background: rgba(30, 51, 37, 0.35);
      opacity: 1;
    }

    /* ===== بخش جنگل ===== */
    .rc-heritage {
      background: var(--rc-green-deep);
      color: #fff;
      padding: 100px 24px;
      position: relative;
      overflow: hidden;
    }

    .rc-heritage::before {
      content: '';
      position: absolute;
      top: -160px;
      inset-inline-start: -160px;
      width: 460px;
      height: 460px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(227, 220, 203, 0.08), transparent 70%);
    }

    .rc-heritage h2 {
      color: #fff;
      font-weight: 800;
      font-size: clamp(1.6rem, 3.2vw, 2.4rem);
      margin-bottom: 22px;
      text-align: center;
    }

    .rc-heritage p {
      max-width: 760px;
      margin: 0 auto 16px;
      line-height: 2.2;
      color: rgba(255, 255, 255, 0.88);
      text-align: justify;
      font-size: 1.05rem;
    }

    .rc-tree-chips {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 12px;
      margin-top: 30px;
    }

    .rc-tree-chips span {
      border: 1px solid rgba(227, 220, 203, 0.4);
      color: var(--rc-sand);
      padding: 8px 26px;
      border-radius: 50px;
      font-size: 0.95rem;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .rc-heritage .attr {
      text-align: center;
      color: var(--rc-sand);
      font-size: 0.9rem;
      letter-spacing: 2px;
      margin-top: 30px;
    }

    /* ===== فراخوان تماس ===== */
    .rc-contact {
      padding: 90px 20px;
      text-align: center;
      background: var(--rc-cream);
    }

    .rc-contact h2 {
      color: var(--rc-green-deep);
      font-weight: 800;
      font-size: clamp(1.6rem, 3.2vw, 2.3rem);
      margin-bottom: 12px;
    }

    .rc-contact p {
      color: #7c8074;
      margin-bottom: 28px;
    }

    .rc-contact .rc-cta {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: var(--rc-green);
      color: #fff;
      font-weight: 700;
      font-size: 1.1rem;
      padding: 16px 52px;
      border: none;
      border-radius: 50px;
      cursor: pointer;
      font-family: inherit;
      transition: all 0.3s ease;
      box-shadow: 0 10px 26px rgba(47, 74, 56, 0.28);
    }

    .rc-contact .rc-cta:hover {
      background: var(--rc-green-deep);
      color: #fff;
      transform: translateY(-3px);
    }

    @media (max-width: 991px) {
      .rc-product {
        padding: 60px 0;
      }

      .rc-product .pack-wrap {
        margin-bottom: 40px;
        padding: 0 0 0 18px;
      }

      .rc-experience {
        grid-template-columns: 1fr;
      }

      .rc-heritage {
        padding: 70px 20px;
      }

      .rc-contact {
        padding: 60px 20px;
      }

      .af-hero {
        min-height: 88vh;
      }
    }
  </style>
  @include('site/master/header')
</head>

<body class="about-page">

  @include('site/master/headmenu')

  <!-- ===== هیرو تمام‌صفحه ===== -->
  <div class="af-hero">
    <div class="af-hero-content">
      <span class="eyebrow">Golbahar Eco-Stay · گیلان، شفت، گنجار، به سمت امام زاده اسحاق</span>
      <h1>اقامتگاه بوم‌گردی افرا</h1>
      <div class="tagline">مکثی آرام در آغوش جنگل‌های هیرکانی</div>
      <p class="intro">
        اینجا خبری از هیاهوی شهر و شلوغی‌های مرسوم نیست. اقامتگاه افرا در میان انبوه درختان اصیل و کهن‌سال
        افرا، مازو، انجیلی، نمدار و توت آرام گرفته است تا تجربه‌ای بی‌واسطه از زیستن در طبیعت بکر گیلان بسازد.
      </p>
    </div>
    <a href="#af-intro" class="af-scroll-hint"><i class="fas fa-chevron-down"></i></a>
  </div>

  <!-- ===== معرفی افرا ===== -->
  <section class="rc-product tinted" id="af-intro">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5 order-lg-2">
          <div class="pack-wrap px-0">
            <img src="/images/villa_afra/2.jpg" alt="خانه چوبی دوطبقه اقامتگاه افرا با بالکن و گل‌های سرخ">
          </div>
        </div>
        <div class="col-lg-7 order-lg-1">
          <span class="eyebrow">Afra Eco-Stay · گیلان، شفت، گنجار، به سمت امام زاده اسحاق</span>
          <h2>جایی که مرز میان حیاط و جنگل گم می‌شود</h2>
          <div class="subtitle">تجلی یک زندگی روستایی واقعی و پایدار در دل ارتفاعات شفت</div>
          <p>
            «افرا» فقط یک اقامتگاه نیست؛ یک ملک وسیع است که در آغوش جنگل‌های باستانی هیرکانی آرام گرفته است.
            هسته مرکزی آن، خانه‌ای سنتی و دوطبقه است که با ۴۵۰۰ متر مربع باغ چای اختصاصی و درختان
            قامت‌کشیده محصور شده است. در افرا، زندگی روستایی یک دکور نیست؛ صدای زنگوله گله‌های همسایه،
            مهِ غلیظی که از کوه پایین می‌آید و عطر چای تازه‌دمِ هیزمی، بخشی از روزمرگی ماست.
          </p>
          <p>
            ما در افرا، آرامش عمیق و لمس بی‌واسطه طبیعت بکر را به سبک زندگی مدرن گره زده‌ایم.
          </p>
          <ul class="rc-highlights">
            <li><i class="fas fa-check-circle"></i><span>ملک اختصاصی هم‌مرز با پوشش جنگلی هیرکانی</span></li>
            <li><i class="fas fa-check-circle"></i><span>باغ چای اختصاصی و درختان بومی کهن‌سال</span></li>
            <li><i class="fas fa-check-circle"></i><span>بنای دوطبقه با معماری اصیل شمال</span></li>
            <li><i class="fas fa-check-circle"></i><span>ارتفاعات مه‌آلود و هم‌زیستی با حیات روستایی تالشی</span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== تجربه‌های افرا ===== -->
  <section class="rc-product plain">
    <div class="container">
      <div class="row">
        <div class="col-lg-10 mx-auto">
          <span class="eyebrow">The Afra Experience</span>
          <h2>صبحانه مزرعه، آرامش در دل درختان</h2>
          <div class="subtitle">آنچه اقامت در افرا را متفاوت می‌کند</div>
          <div class="rc-experience">
            <div class="rc-exp-card">
              <div class="icon"><i class="fas fa-utensils"></i></div>
              <h3>صبحانه اصیل و تازه مزرعه</h3>
              <p>
                روز خود را با تخم‌مرغ محلی چرای آزاد، عسل خام طبیعی، نان محلی و عطر چای دست‌چین بهاره
                سِوا آغاز کنید.
              </p>
              <div class="rc-exp-note">
                <i class="fas fa-circle-info" style="color: var(--rc-gold);"></i>
                اقامتگاه فاقد خدمات رستورانی ناهار و شام است تا آرامش و خلوت فضا حفظ شود.
              </div>
            </div>
            <div class="rc-exp-card">
              <div class="icon"><i class="fas fa-spa"></i></div>
              <h3>سکوی چوبی یوگا در دل درختان</h3>
              <p>
                سکویی اختصاصی از چوب طبیعی در میان درختان هیرکانی طراحی شده که فضایی امن و ساکت برای
                تمرین در هوای پاک جنگل فراهم می‌کند.
              </p>
              <div class="rc-exp-tags">
                <span>یوگا</span>
                <span>مدیتیشن</span>
                <span>تنفس</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== گالری ===== -->
  <section class="rc-product tinted" id="gallery">
    <div class="container">
      <div class="row">
        <div class="col-lg-9 mx-auto">
          <span class="eyebrow">Gallery</span>
          <h2>گالری تصاویر اقامتگاه افرا</h2>
          <div class="subtitle">برای مشاهده در اندازه کامل، روی تصاویر کلیک کنید</div>
          <div class="row rc-gallery-grid">
            <div class="col-lg-6 col-md-6">
              <div class="rc-gallery-item">
                <a data-fancybox="gallery" href="/images/villa_afra/20261113_160736.jpg"
                  data-caption="جنگل‌های هیرکانی در نور طلایی">
                  <img src="/images/villa_afra/20261113_160736.jpg" alt="جنگل‌های هیرکانی در نور طلایی">
                  <div class="zoom-badge"><i class="fas fa-magnifying-glass-plus"></i></div>
                </a>
              </div>
            </div>
            <div class="col-lg-6 col-md-6">
              <div class="rc-gallery-item">
                <a data-fancybox="gallery" href="/images/villa_afra/2.jpg"
                  data-caption="خانه چوبی دوطبقه اقامتگاه افرا">
                  <img src="/images/villa_afra/2.jpg" alt="خانه چوبی دوطبقه اقامتگاه افرا با بالکن و بالن‌های گل">
                  <div class="zoom-badge"><i class="fas fa-magnifying-glass-plus"></i></div>
                </a>
              </div>
            </div>
            <div class="col-lg-6 col-md-6">
              <div class="rc-gallery-item">
                <a data-fancybox="gallery" href="/images/villa_afra/3.jpg"
                  data-caption="نمای اقامتگاه در نور عصر">
                  <img src="/images/villa_afra/3.jpg" alt="نمای اقامتگاه افرا در نور طلایی عصر">
                  <div class="zoom-badge"><i class="fas fa-magnifying-glass-plus"></i></div>
                </a>
              </div>
            </div>
            <div class="col-lg-6 col-md-6">
              <div class="rc-gallery-item">
                <a data-fancybox="gallery" href="/images/villa_afra/4.jpg"
                  data-caption="معماری اصیل چوبی شمال در دل جنگل">
                  <img src="/images/villa_afra/4.jpg" alt="خانه چوبی با معماری اصیل شمال در دل جنگل">
                  <div class="zoom-badge"><i class="fas fa-magnifying-glass-plus"></i></div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== جنگل هیرکانی ===== -->
  <section class="rc-heritage">
    <h2>در آغوش جنگل‌های باستانی هیرکانی</h2>
    <p>
      جنگل‌های هیرکانی از کهن‌ترین جنگل‌های بازمانده زمین‌اند؛ میراثی از عصر یخبندان که در دامنه‌های
      جنوبی دریای خزر همچنان نفس می‌کشند. اقامتگاه افرا دقیقاً در همین پوشش کهن‌سال آرام گرفته؛
      جایی که صبح‌ها با نغمه پرندگان بیدار می‌شوید و شب‌ها، آسمان پرستاره بر فراز تاج درختان
      چراغانی است.
    </p>
    <div class="rc-tree-chips">
      <span>اَفرا</span>
      <span>مازو</span>
      <span>انجیلی</span>
      <span>نمدار</span>
      <span>توت</span>
    </div>
    <div class="attr">اقامتگاه بوم‌گردی مزرعه گل‌بهار</div>
  </section>

  <!-- ===== فراخوان تماس ===== -->
  <section class="rc-contact">
    <h2>مهمان فردای ما باشید</h2>
    <p>برای رزرو اقامتگاه و پرسش‌های خود، با پشتیبانی گل‌بهار در ارتباط باشید.</p>
    <button type="button" class="rc-cta" data-bs-toggle="modal" data-bs-target="#supportModal">
      تماس و رزرو اقامتگاه
      <i class="fas fa-headset"></i>
    </button>
  </section>

  <!-- ===== مودال تماس با پشتیبانی ===== -->
  <div class="modal fade" id="supportModal" tabindex="-1" aria-labelledby="supportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.2);">
        <div class="modal-header"
          style="border-bottom: none; padding-bottom: 0; background: linear-gradient(135deg, #f8f9fa, #e9ecef); border-radius: 20px 20px 0 0;">
          <h5 class="modal-title mx-auto" id="supportModalLabel" style="font-size: 1.5rem; color: #2c3e50;">
            <i class="fas fa-phone-alt ml-2" style="color: #28a745;"></i> ارتباط با پشتیبانی
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center p-4" style="background: #ffffff; border-radius: 0 0 20px 20px;">
          <p class="lead mb-4" style="color: #495057; font-weight: 300;">
            شما می‌توانید از طریق زیر با ما در ارتباط باشید.
          </p>
          <div class="row g-3 mb-4">
            <div class="col-12 col-lg-6 ltr">
              <a href="tel:09120056720" class="btn btn-outline-success w-100 py-2"
                style="border-radius: 30px; font-weight: 500; transition: all 0.3s;">
                <i class="fas fa-phone ml-1"></i> 0912 00 567 20
              </a>
            </div>
            <div class="col-12 col-lg-6 ltr">
              <a href="tel:09120056730" class="btn btn-outline-success w-100 py-2"
                style="border-radius: 30px; font-weight: 500; transition: all 0.3s;">
                <i class="fas fa-phone ml-1"></i> 0912 00 567 30
              </a>
            </div>
            <div class="col-12 col-lg-6 ltr">
              <a href="tel:09120056740" class="btn btn-outline-success w-100 py-2"
                style="border-radius: 30px; font-weight: 500; transition: all 0.3s;">
                <i class="fas fa-phone ml-1"></i> 0912 00 567 40
              </a>
            </div>
            <div class="col-12 col-lg-6 ltr">
              <a href="tel:09120056750" class="btn btn-outline-success w-100 py-2"
                style="border-radius: 30px; font-weight: 500; transition: all 0.3s;">
                <i class="fas fa-phone ml-1"></i> 0912 00 567 50
              </a>
            </div>
          </div>
          <hr class="my-4" style="opacity: 0.3;">
          <div class="mb-3">
            <i class="fas fa-map-marker-alt" style="color: #28a745; font-size: 1.3rem;"></i>
            <p class="d-inline-block mb-0 mr-2" style="font-weight: 500; color: #2c3e50;">موقعیت ما:</p>
            <p class="d-inline-block mb-0" style="color: #6c757d;">گیلان، فومن، روستای پیشده</p>
          </div>
          <div>
            <i class="fas fa-envelope" style="color: #28a745; font-size: 1.3rem;"></i>
            <p class="d-inline-block mb-0 mr-2" style="font-weight: 500; color: #2c3e50;">ایمیل رسمی:</p>
            <a href="mailto:info@golbahar.net" style="color: #28a745; text-decoration: none; font-weight: 500;">info@golbahar.net</a>
          </div>
          <div class="mt-4 p-3" style="background: #f8f9fa; border-radius: 15px;">
            <p class="mb-0" style="font-size: 0.9rem; color: #6c757d;">
              <i class="fas fa-clock ml-1"></i> پاسخگویی: ایام هفته، از طلوع تا غروب خورشید
            </p>
          </div>
        </div>
        <div class="modal-footer"
          style="border-top: none; justify-content: center; padding-top: 0; padding-bottom: 20px; background: #ffffff; border-radius: 0 0 20px 20px;">
          <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal" style="border-radius: 30px;">
            بستن
          </button>
        </div>
      </div>
    </div>
  </div>

  @include('site/master/footer')

  @include('site/master/footerjs')

  <!-- لایت‌باکس گالری -->
  <script src="/assets/js/fancybox.umd.js"></script>
  <script>
    Fancybox.bind("[data-fancybox]", {
      Toolbar: {
        display: { left: ["infobar"], middle: ["zoomIn", "zoomOut", "toggle1to1", "rotateCCW"], right: ["close"] },
      },
      Thumbs: { autoStart: true },
    });
  </script>

</body>

</html>
