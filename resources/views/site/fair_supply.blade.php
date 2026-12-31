<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="زنجیره تأمین عادلانه در مزرعه گل‌بهار؛ تجارت منصفانه، توان‌افزایی اقتصاد بومی، توانمندسازی زنان روستایی و اشتغال پایدار.">
  <meta name="keywords" content="زنجیره تامین عادلانه, تجارت منصفانه, مسئولیت اجتماعی, مزرعه گل بهار">
  <link rel="canonical" href="{{ url('/social_responsibility/زنجیره-تامین-عادلانه') }}">
  <meta property="og:title" content="زنجیره تأمین عادلانه | مزرعه گل‌بهار" />
  <meta property="og:description" content="تجارت منصفانه، توان‌افزایی اقتصاد بومی و اشتغال پایدار." />
  <meta property="og:url" content="{{ url('/social_responsibility/زنجیره-تامین-عادلانه') }}" />
  <meta property="og:image" content="https://golbahar.net/images/nature/golbahar-animals-main.jpg" />
  <meta property="og:type" content="website" />
  <meta property="og:locale" content="fa" />
  <meta name="twitter:card" content="summary_large_image">
  <title>زنجیره تأمین عادلانه | مزرعه گل‌بهار</title>

  <link href="assets/img/favicon_m.png" rel="icon">
  <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">

  <meta name="Robots" content="all, index, follow">
  <link href="/assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <link href="/assets/css/bootstrap.min.css" rel="stylesheet" />
  <link href="/assets/css/font-awesome.min.css" rel="stylesheet" />
  <link href="/assets/css/magnific-popup.css" rel="stylesheet" />
  <link href="/assets/css/flaticon-set.css" rel="stylesheet" />
  <link href="/assets/css/swiper-bundle.min.css" rel="stylesheet" />
  <link href="/assets/css/animate.min.css" rel="stylesheet" />
  <link href="/assets/css/validnavs.css?v=2" rel="stylesheet" />
  <link href="/assets/css/helper.css" rel="stylesheet" />
  <link href="/assets/css/unit-test.css" rel="stylesheet" />
  <link href="/assets/css/shop.css" rel="stylesheet" />
  <link href="/assets/css/style.css?v=1" rel="stylesheet" />
  <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* ====== بهبودهای کلی ====== */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #fcfcf9;
      color: #1e2b2a;
    }

    .navbar-brand>img {
      display: block;
      height: 52px;
    }

    /* ====== هدر اصلی ====== */
    .csr-hero {
      background: linear-gradient(145deg, #f3f6f0 0%, #e6ede4 100%);
      padding: 100px 0 70px;
      text-align: center;
      border-bottom: 1px solid rgba(169, 144, 107, 0.2);
      position: relative;
      overflow: hidden;
    }
    .csr-hero::after {
      content: "🌱";
      position: absolute;
      left: 5%;
      bottom: 10px;
      font-size: 6rem;
      opacity: 0.08;
      transform: rotate(-15deg);
    }
    .csr-hero .eyebrow {
      display: inline-block;
      background: #a9906b20;
      padding: 6px 24px;
      border-radius: 40px;
      font-size: 0.8rem;
      font-weight: 700;
      letter-spacing: 2px;
      color: #6e5c45;
      margin-bottom: 20px;
      border: 1px solid #a9906b30;
    }
    .csr-hero h1 {
      color: #1e3325;
      font-weight: 800;
      font-size: clamp(2rem, 4vw, 3rem);
      margin-bottom: 16px;
    }
    .csr-hero h1 small {
      font-size: 0.5em;
      color: #a9906b;
      font-weight: 400;
      display: inline-block;
      margin-right: 8px;
    }
    .csr-hero .focus-line {
      color: #3d4a3d;
      max-width: 700px;
      margin: 0 auto;
      line-height: 2.1;
      font-size: 1.05rem;
      background: rgba(255,255,255,0.5);
      padding: 12px 30px;
      border-radius: 60px;
      backdrop-filter: blur(2px);
    }

    /* ====== کارت‌ها ====== */
    .csr-card {
      background: #ffffff;
      border: none;
      border-radius: 28px;
      padding: 38px 32px 40px;
      height: 100%;
      transition: all 0.3s ease;
      box-shadow: 0 6px 24px rgba(0,0,0,0.04);
      border: 1px solid #f0ede6;
    }
    .csr-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 24px 60px rgba(30, 51, 37, 0.10);
      border-color: #d6cfbc;
    }
    .csr-card .icon {
      width: 68px;
      height: 68px;
      border-radius: 20px;
      background: #eef3ec;
      color: #1e3325;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      margin-bottom: 22px;
      transition: all 0.3s ease;
    }
    .csr-card:hover .icon {
      background: #1e3325;
      color: #fff;
      transform: rotate(-4deg) scale(1.02);
    }
    .csr-card h3 {
      color: #1e3325;
      font-weight: 700;
      font-size: 1.4rem;
      margin-bottom: 14px;
      letter-spacing: -0.3px;
    }
    .csr-card p {
      color: #3f4a3f;
      line-height: 2;
      text-align: justify;
      font-size: 0.98rem;
    }

    /* ====== ریسپانسیو ====== */
    @media (max-width: 768px) {
      .csr-hero {
        padding: 60px 0 40px;
      }
      .csr-hero .focus-line {
        padding: 10px 18px;
        font-size: 0.95rem;
      }
      .csr-card {
        padding: 28px 20px;
      }
    }

    /* ====== هدر بالا (top-bar) ====== */
    .top-bar-area {
      background: #65b98c !important;
    }
    .top-bar-area .item-flex li {
      color: #f5faf7;
      font-weight: 400;
    }
    .top-bar-area a {
      color: #f5faf7;
      transition: color 0.2s;
    }
    .top-bar-area a:hover {
      color: #ffffff;
      text-decoration: underline;
    }
    .header-social-links a {
      color: #f5faf7;
      transition: all 0.2s;
      margin: 0 4px;
      display: inline-block;
    }
    .header-social-links a:hover {
      color: #fff;
      transform: scale(1.1);
    }
    .ble_path {
      fill: #f5faf7;
      transition: fill 0.3s ease;
    }
    .header-social-links a:hover .ble_path {
      fill: #ffffff;
    }

    /* ====== فوتر ====== */
    footer.bg-dark {
      background-color: #1a3a0a !important;
      background-image: url(/assets/img/shape/8.png);
      background-position: left bottom;
      background-repeat: no-repeat;
      background-size: 300px;
    }
    footer .footer-item h4 {
      color: #e3dccb;
      font-weight: 600;
    }
    footer .footer-item a {
      color: #d4d9cb;
      transition: color 0.2s;
    }
    footer .footer-item a:hover {
      color: #fff;
      text-decoration: none;
    }
    footer .footer-bottom {
      border-top: 1px solid #3f5a3a;
      padding: 20px 0;
      margin-top: 10px;
    }
    footer .footer-bottom p {
      color: #bcc9b0;
      margin: 0;
    }
    footer .footer-bottom a {
      color: #e3dccb;
    }

    /* ====== اسکرول تاپ ====== */
    #scroll-top {
      background: #1e3325;
      color: #fff;
      border-radius: 50%;
      width: 44px;
      height: 44px;
      transition: all 0.3s;
    }
    #scroll-top:hover {
      background: #a9906b;
      transform: translateY(-4px);
    }
  </style>
</head>

<body class="about-page">

  <!-- ===== Preloader ===== -->
  <div id="preloader">
    <div id="agrica-preloader" class="agrica-preloader">
      <div class="animation-preloader">
        <div class="spinner"></div>
      </div>
      <div class="loader">
        <div class="row">
          <div class="col-3 loader-section section-left"><div class="bg"></div></div>
          <div class="col-3 loader-section section-left"><div class="bg"></div></div>
          <div class="col-3 loader-section section-right"><div class="bg"></div></div>
          <div class="col-3 loader-section section-right"><div class="bg"></div></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== Top Bar ===== -->
  <div class="top-bar-area top-bar-style-one bg-dark text-light" style="background-color: #65b98c !important;">
    <div class="container">
      <div class="row align-center">
        <div class="col-lg-8">
          <ul class="item-flex" style="list-style:none; padding:0; display:flex; flex-wrap:wrap; gap:8px 20px;">
            <li><i class="fas fa-clock ml-2"></i> روزهای کاری: ایام هفته، از طلوع تا غروب</li>
            <li><a href="tel:09120056720"><i class="fas fa-phone-alt ml-2"></i> <span style="direction:ltr;display:inline-block;">0912 00 567 | 20-30-40-50</span></a></li>
          </ul>
        </div>
        <div class="col-lg-4 text-start">
          <div class="social">
            <div class="header-social-links">
              <a href="https://x.com/MasoudNdi?s=08" class="twitter"><i class="bi bi-twitter-x"></i></a>
              <a href="https://t.me/MasoudNedaei" class="facebook"><i class="bi bi-telegram"></i></a>
              <a href="https://api.whatsapp.com/send?phone=+989361405458" class="instagram"><i class="bi bi-whatsapp"></i></a>
              <a href="https://www.linkedin.com/in/masoud-nedaei/" class="linkedin"><i class="bi bi-linkedin"></i></a>
              <a href="https://ble.ir/masoudndi" class="linkedin" style="width:24px;display:inline-block;width:20px;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 999.63" style="position:relative;top:-3px;overflow:visible;">
                  <path class="ble_path" d="M1009.65,466.44c-1.3-21.39-5-42.79-9.7-63.78C987.56,346,964.66,291.8,933.47,242.91,863.09,132.24,747.53,51,619,24a411.57,411.57,0,0,0-57.28-9.1,443.14,443.14,0,0,0-76.38-1.7,388.45,388.45,0,0,0-61.88,7.2c-18.7,2.6-36.89,7.8-55,12.69-16.9,5.3-33.69,11.3-50.09,18.2a469.62,469.62,0,0,0-45.78,22.09,437.61,437.61,0,0,0-42.69,26.29,100.06,100.06,0,0,1-10.6,6.8c-34.19-26-68.78-51.38-104.77-74.77-9.89-6.1-19.49-13-30.59-16.7-18.19-6.4-39.48-1.5-53.78,11.5C16.55,38.57,10.66,57.37,12.26,75.26c.1,23.79-.1,47.69.2,71.48-.3,24-.1,48.18-.2,72.18s-.1,48,.1,72q-.3,42,0,83.87-.3,40.78.1,81.57c.2,34-1.6,68.18,2.19,102.07,2.7,34.89,9.9,69.48,20.3,102.77,47.38,154.85,175.24,283,330.8,328.3l.1.6c32.39,9.6,65.68,16.7,99.27,19.29,37.28,3.6,75.07,3.5,112.16-2.19,19.9-1.5,39.39-6.4,58.88-10.7A566.24,566.24,0,0,0,702,974.59c20.1-8.6,40-17.9,58.89-29.1a455,455,0,0,0,48.38-31.59,496.83,496.83,0,0,0,51.28-43.48,486.75,486.75,0,0,0,35.19-38A500,500,0,0,0,926.27,792c8.6-12.79,16.6-26.09,24.3-39.49,7.89-15.19,15.49-30.39,22.29-46.08,7.4-18.8,14.7-37.69,19.89-57.18,4.4-16,9.2-32,10.8-48.49,4.2-17.39,6.1-35.69,6.8-53.48A412.52,412.52,0,0,0,1009.65,466.44ZM826.51,400.86c-6.1,16.2-16.8,30.09-29.5,41.69-11.09,11-22.09,22.09-33.19,33.19-11.79,11.79-23.59,23.49-35.28,35.39-11.3,11.19-22.6,22.39-33.89,33.79-12.3,12.29-24.7,24.59-36.89,36.89-14,14.09-28.09,28-42.09,42.08-13.2,13.3-26.49,26.49-39.79,39.79s-26.79,26.69-40.09,40.09c-12.29,11.79-23.49,24.89-37.38,35a105.49,105.49,0,0,1-57.89,16c-23.59-1.5-46.68-10.79-63.68-27.39q-78.42-78.42-156.95-157c-12.79-12.7-21.39-29.09-26-46.39-4.8-23.89-2-49.48,10.3-70.77,9.39-16.5,23.79-29.6,40.18-39a107.88,107.88,0,0,1,57.89-9.7c21.39,3.2,41.88,13,56.88,28.79,28.39,28.39,56.68,56.88,85.27,85.18,8.6-8.2,16.9-16.8,25.1-25.3,12-11.49,23.79-23.29,35.28-35.39,11.4-10.59,22.3-21.79,33.09-33.09,7.7-6.89,14.7-14.49,22.1-21.79,12-11.7,23.69-23.59,35.39-35.49,11.29-10.79,22.19-22,33.09-33,11.79-11.49,23.29-23.29,35-34.89a106.64,106.64,0,0,1,42.18-26.39A107.77,107.77,0,0,1,768,274.5c25.7,9.8,46.29,30,57.59,54.88C833.9,352.28,834.9,377.87,826.51,400.86Z" transform="translate(-12 -12.19)"></path>
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== Header / Navbar ===== -->
  <header>
    <nav class="navbar mobile-sidenav inc-shape navbar-sticky navbar-default validnavs dark">
      <div class="container d-flex justify-content-between align-items-center">
        <div class="navbar-brand-left">
          <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
              <i class="fa fa-bars"></i>
            </button>
            <a class="navbar-brand" href="/">
              <img src="/assets/img/logo6.png" class="logo" alt="لوگو" />
            </a>
          </div>
        </div>
        <div class="collapse navbar-collapse" id="navbar-menu">
          <img src="/assets/img/logo6.png" alt="لوگو" />
          <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
            <i class="fa fa-times"></i>
          </button>
          <ul class="nav navbar-nav navbar-right" data-in="fadeInDown" data-out="fadeOutUp">
            <li class="dropdown"><a href="/" class="dropdown" data-toggle="dropdown">خانه</a></li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">اقامتگاه</a>
              <ul class="dropdown-menu">
                <li><a href="/seva/باغ-چای-سوا"> باغ چای سِوا</a></li>
                <li><a href="/tooka/باغ-جنگلی-توکا">باغ جنگلی توکا</a></li>
                <li><a href="/afra/خانه-محوطه-جنگلی-افرا"> خانه محوطه جنگلی افرا</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">فروشگاه‌ها</a>
              <ul class="dropdown-menu">
                <li><a href="/golbahar_store/فروشگاه-گل-بهار">فروشگاه گل‌بهار</a></li>
                <li><a href="/kamrouz_store/فروشگاه-اینترنتی-کامروز">فروشگاه اینترنتی کامروز</a></li>
              </ul>
            </li>
            <li class="dropdown"><a href="/products/محصولات-گل-بهار" class="dropdown" data-toggle="dropdown">محصولات</a></li>
            <li class="dropdown"><a href="/neighbors/همسایه-ها" class="dropdown" data-toggle="dropdown">همسایه‌های ما</a></li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">مسئولیت اجتماعی</a>
              <ul class="dropdown-menu">
                <li><a href="/social_responsibility/گل-بهار-و-مدرسه"> گل بهار و مدرسه</a></li>
                <li><a href="/social_responsibility/زمین-و-تنوع-زیستی">زمین و تنوع زیستی</a></li>
                <li><a href="/social_responsibility/زنجیره-تامین-عادلانه">زنجیره تامین عادلانه</a></li>
                <li><a href="/social_responsibility/سرمایه-اجتماعی">سرمایه اجتماعی</a></li>
              </ul>
            </li>
            <li class="dropdown"><a href="/about" class="dropdown" data-toggle="dropdown">درباره ما </a></li>
            <li class="dropdown"><a href="/contact" class="dropdown" data-toggle="dropdown">تماس </a></li>
          </ul>
        </div>
      </div>
      <div class="overlay-screen"></div>
    </nav>
  </header>

  <!-- ===== Hero Section ===== -->
  <div class="csr-hero">
    <div class="container">
      <!-- <span class="eyebrow">مسئولیت اجتماعی</span> -->
      <h1>توان‌افزایی اقتصاد بومی و اشتغال پایدار </h1>
      <small>(زنجیره تأمین عادلانه)</small>
      <p class="focus-line">
        تجارت منصفانه (Fair Trade)، توانمندسازی زنان روستایی و تولیدکنندگان خرد.
      </p>
    </div>
  </div>

  <!-- ===== Cards ===== -->
  <div class="csr-body" style="padding: 40px 0 70px; background:#fff;">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="csr-card">
            <div class="icon"><i class="fas fa-handshake"></i></div>
            <h3>تجارت منصفانه با شالیکاران و چای‌کاران</h3>
            <p>
              خرید محصول با قیمت تضمینی و منصفانه، حذف واسطه‌های غیرضروری و تأمین نقدینگی به‌موقع برای
              کشاورزان زحمتکش بومی.
            </p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="csr-card">
            <div class="icon"><i class="fas fa-people-carry"></i></div>
            <h3>شبکه زنان ارزش‌آفرین</h3>
            <p>
              برون‌سپاری تولید سبزیجات محلی، خشک‌بار، مرباها، چاشنی‌ها و صنایع‌دستی به زنان سرپرست خانوار یا
              بانوان روستایی با ارائه استانداردهای بهداشتی و کنترل کیفیت.
            </p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="csr-card">
            <div class="icon"><i class="fas fa-user-graduate"></i></div>
            <h3>اشتغال جوانان بومی در گردشگری و بوم‌گردی</h3>
            <p>
              آموزش و به‌کارگیری نیروهای محلی در بخش اقامت، راهنمای بومی (تورلیدری) و لجستیک.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== Footer ===== -->
  <footer class="bg-dark text-light" style="background-color: #1a3a0a !important; background-image: url(/assets/img/shape/8.png); background-position: left bottom; background-repeat: no-repeat; background-size: 300px;">
    <div class="container">
      <div class="f-items default-padding">
        <div class="row">
          <div class="col-lg-4 col-md-6 item text-center">
            <div class="footer-item about" style="padding:0;margin-left:0;">
              <img class="logo" src="/assets/img/logo_white_6.png" alt="لوگو" style="max-height:60px;" />
              <p style="margin-top:16px; color:#d4d9cb;">
                در گل بهار اقامتی دلنشین و خاطرانگیز همراه با محصولات طبیعی را تجربه کنید
              </p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 item text-center">
            <div class="footer-item link">
              <h4 class="widget-title" style="color:#e3dccb;">دسترسی سریع</h4>
              <ul style="list-style:none; padding:0;">
                <li><a href="/about">درباره ما</a></li>
                <li><a href="#">خدمات</a></li>
                <li><a href="/contact">تماس با ما</a></li>
              </ul>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 item">
            <div class="footer-item contact">
              <h4 class="widget-title text-center" style="color:#e3dccb;">اطلاعات تماس</h4>
              <ul style="list-style:none; padding:0; text-align:right;">
                <li style="display:flex; gap:8px; align-items:start; margin-bottom:12px;">
                  <i class="fas fa-home" style="color:#a9906b; margin-top:4px;"></i>
                  <span><strong>آدرس:</strong> گیلان، فومن، روستای پیشده</span>
                </li>
                <li style="display:flex; gap:8px; align-items:start; margin-bottom:12px;">
                  <i class="fas fa-envelope" style="color:#a9906b; margin-top:4px;"></i>
                  <span><strong>ایمیل:</strong> <a href="mailto:info@golbahar.net" style="color:#d4d9cb;">info@golbahar.net</a></span>
                </li>
                <li style="display:flex; gap:8px; align-items:start;">
                  <i class="fas fa-phone" style="color:#a9906b; margin-top:4px;"></i>
                  <span><strong>تلفن:</strong><br>
                    <span style="direction:ltr;display:inline-block;">
                      <a href="tel:09120056720" style="color:#d4d9cb;">0912 00 567 20</a><br>
                      <a href="tel:09120056730" style="color:#d4d9cb;">0912 00 567 30</a><br>
                      <a href="tel:09120056740" style="color:#d4d9cb;">0912 00 567 40</a><br>
                      <a href="tel:09120056750" style="color:#d4d9cb;">0912 00 567 50</a>
                    </span>
                  </span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="footer-bottom text-center" style="border-top:1px solid #3f5a3a; padding:20px 0; margin-top:10px;">
        <div class="row">
          <div class="col-lg-12">
            <div class="social">
              <div class="header-social-links">
                <a href="https://x.com/MasoudNdi?s=08" class="twitter"><i class="bi bi-twitter-x"></i></a>
                <a href="https://t.me/MasoudNedaei" class="facebook"><i class="bi bi-telegram"></i></a>
                <a href="https://api.whatsapp.com/send?phone=+989361405458" class="instagram"><i class="bi bi-whatsapp"></i></a>
                <a href="https://www.linkedin.com/in/masoud-nedaei/" class="linkedin"><i class="bi bi-linkedin"></i></a>
                <a href="https://ble.ir/masoudndi" class="linkedin" style="width:24px;display:inline-block;width:20px;">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 999.63" style="position:relative;top:-3px;overflow:visible;">
                    <path class="ble_path" d="M1009.65,466.44c-1.3-21.39-5-42.79-9.7-63.78C987.56,346,964.66,291.8,933.47,242.91,863.09,132.24,747.53,51,619,24a411.57,411.57,0,0,0-57.28-9.1,443.14,443.14,0,0,0-76.38-1.7,388.45,388.45,0,0,0-61.88,7.2c-18.7,2.6-36.89,7.8-55,12.69-16.9,5.3-33.69,11.3-50.09,18.2a469.62,469.62,0,0,0-45.78,22.09,437.61,437.61,0,0,0-42.69,26.29,100.06,100.06,0,0,1-10.6,6.8c-34.19-26-68.78-51.38-104.77-74.77-9.89-6.1-19.49-13-30.59-16.7-18.19-6.4-39.48-1.5-53.78,11.5C16.55,38.57,10.66,57.37,12.26,75.26c.1,23.79-.1,47.69.2,71.48-.3,24-.1,48.18-.2,72.18s-.1,48,.1,72q-.3,42,0,83.87-.3,40.78.1,81.57c.2,34-1.6,68.18,2.19,102.07,2.7,34.89,9.9,69.48,20.3,102.77,47.38,154.85,175.24,283,330.8,328.3l.1.6c32.39,9.6,65.68,16.7,99.27,19.29,37.28,3.6,75.07,3.5,112.16-2.19,19.9-1.5,39.39-6.4,58.88-10.7A566.24,566.24,0,0,0,702,974.59c20.1-8.6,40-17.9,58.89-29.1a455,455,0,0,0,48.38-31.59,496.83,496.83,0,0,0,51.28-43.48,486.75,486.75,0,0,0,35.19-38A500,500,0,0,0,926.27,792c8.6-12.79,16.6-26.09,24.3-39.49,7.89-15.19,15.49-30.39,22.29-46.08,7.4-18.8,14.7-37.69,19.89-57.18,4.4-16,9.2-32,10.8-48.49,4.2-17.39,6.1-35.69,6.8-53.48A412.52,412.52,0,0,0,1009.65,466.44ZM826.51,400.86c-6.1,16.2-16.8,30.09-29.5,41.69-11.09,11-22.09,22.09-33.19,33.19-11.79,11.79-23.59,23.49-35.28,35.39-11.3,11.19-22.6,22.39-33.89,33.79-12.3,12.29-24.7,24.59-36.89,36.89-14,14.09-28.09,28-42.09,42.08-13.2,13.3-26.49,26.49-39.79,39.79s-26.79,26.69-40.09,40.09c-12.29,11.79-23.49,24.89-37.38,35a105.49,105.49,0,0,1-57.89,16c-23.59-1.5-46.68-10.79-63.68-27.39q-78.42-78.42-156.95-157c-12.79-12.7-21.39-29.09-26-46.39-4.8-23.89-2-49.48,10.3-70.77,9.39-16.5,23.79-29.6,40.18-39a107.88,107.88,0,0,1,57.89-9.7c21.39,3.2,41.88,13,56.88,28.79,28.39,28.39,56.68,56.88,85.27,85.18,8.6-8.2,16.9-16.8,25.1-25.3,12-11.49,23.79-23.29,35.28-35.39,11.4-10.59,22.3-21.79,33.09-33.09,7.7-6.89,14.7-14.49,22.1-21.79,12-11.7,23.69-23.59,35.39-35.49,11.29-10.79,22.19-22,33.09-33,11.79-11.49,23.29-23.29,35-34.89a106.64,106.64,0,0,1,42.18-26.39A107.77,107.77,0,0,1,768,274.5c25.7,9.8,46.29,30,57.59,54.88C833.9,352.28,834.9,377.87,826.51,400.86Z" transform="translate(-12 -12.19)"></path>
                  </svg>
                </a>
              </div>
            </div>
            <p style="color:#bcc9b0; margin-top:12px;">
              © کپی‌رایت ۱۴۰۵. تمامی حقوق محفوظ است توسط
              <a href="#" style="color:#e3dccb;">گل بهار</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- ===== Scroll Top ===== -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- ===== Scripts ===== -->
  <script src="/assets/js/jquery-3.6.0.min.js"></script>
  <script src="/assets/js/bootstrap.bundle.min.js"></script>
  <script src="/assets/js/jquery.appear.js"></script>
  <script src="/assets/js/swiper-bundle.min.js"></script>
  <script src="/assets/js/progress-bar.min.js"></script>
  <script src="/assets/js/circle-progress.js"></script>
  <script src="/assets/js/isotope.pkgd.min.js"></script>
  <script src="/assets/js/imagesloaded.pkgd.min.js"></script>
  <script src="/assets/js/magnific-popup.min.js"></script>
  <script src="/assets/js/count-to.js"></script>
  <script src="/assets/js/jquery.scrolla.min.js"></script>
  <script src="/assets/js/ScrollOnReveal.js"></script>
  <script src="/assets/js/validnavs.js?v=2"></script>
  <script src="/assets/js/gsap.js"></script>
  <script src="/assets/js/ScrollTrigger.min.js"></script>
  <script src="/assets/js/SplitText.min.js"></script>
  <script src="/assets/js/main.js?v=2"></script>
  <script src="/assets/js/main.js"></script>

</body>
</html>
