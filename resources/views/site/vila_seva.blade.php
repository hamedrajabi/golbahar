<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta name="description" content="باغ چای سِوا گل‌بهار؛ اقامت در دل باغ‌های چای فومن، چای‌کاری سنتی و تجربه‌ای اصیل از زندگی شمال ایران.">
    <meta name="keywords" content="باغ چای سوا, اقامتگاه باغ چای, بوم‌گردی گل بهار, باغ چای فومن">
    <link rel="canonical" href="{{ url('/seva/باغ-چای-سوا') }}">
    <meta property="og:title" content="باغ چای سِوا" />
    <meta property="og:description" content="باغ چای سِوا گل‌بهار؛ اقامت در دل باغ‌های چای فومن، چای‌کاری سنتی و تجربه‌ای اصیل از زندگی شمال ایران." />
    <meta property="og:url" content="{{ url('/seva/باغ-چای-سوا') }}" />
    <meta property="og:image" content="https://golbahar.net/images/product_seva/banner.jpg" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="fa" />
    <meta name="twitter:card" content="summary_large_image">
    <title>باغ چای سِوا | اقامتگاه‌های گل‌بهار</title>

    <script type="application/ld+json">{
        "@context": "http://schema.org",
        "@type": "WebSite",
        "name": "گل بهار",
        "url": "https://golbahar.net",
        
        }</script>
    <!-- Favicons -->
    <link href="assets/img/favicon_m.png" rel="icon">
    <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
    <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">

    <style>
        .breadcrumb-area {
            min-height: 100px;
        }

        @media (min-width: 992px) {
            .breadcrumb-area {
                min-height: 300px;
            }
        }

        nav.navbar ul.nav>li>a {
            padding: 10px 15px !important;
        }
    </style>






    <!-- Fancybox CSS -->
    <link rel="stylesheet" href="/assets/css/fancybox.css" />

    <!-- Fancybox JS -->
    <script src="/assets/js/fancybox.umd.js"></script>
    @include('site/master/header')

    <style>
        /* استایل گالری */
        .gallery-grid {
            margin-top: 2rem;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            background: #f8f9fa;
            aspect-ratio: 4/3;
        }

        .gallery-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 45px rgba(0, 0, 0, 0.2);
        }

        .gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .gallery-item:hover .gallery-img {
            transform: scale(1.08);
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            /*background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);*/
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.4s ease;
            border-radius: 16px;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .overlay-content {
            color: white;
            text-align: center;
            transform: scale(0.8);
            transition: transform 0.4s ease;
        }

        .gallery-item:hover .overlay-content {
            transform: scale(1);
        }

        .overlay-content i {
            display: block;
            color: white;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .overlay-content span {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 1px;
            margin-top: 8px;
            color: white;
        }

        /* دکوراسیون عنوان بخش */
        .section-title .divider {
            transition: width 0.5s ease;
        }

        .section-title:hover .divider {
            width: 120px !important;
        }

        /* استایل دکمه مشاهده بیشتر (اختیاری) */
        .gallery-more-btn {
            display: inline-block;
            padding: 12px 35px;
            background: linear-gradient(135deg, #65b98c, #2d5a1e);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(101, 185, 140, 0.35);
            border: none;
        }

        .gallery-more-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(101, 185, 140, 0.5);
            color: white;
        }

        /* ریسپانسیو */
        @media (max-width: 768px) {
            .gallery-item {
                aspect-ratio: 4/3;
                border-radius: 12px;
            }

            .overlay-content i {
                font-size: 2rem !important;
            }

            .section-title h3 {
                font-size: 1.5rem;
            }
        }
    </style>

    <!-- =======================================================
  * Template Name: Kelly
  * Template URL: https://bootstrapmade.com/kelly-free-bootstrap-cv-resume-html-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="about-page">

    @include('site/master/headmenu')

    <!-- شروع مسیر راهنما 
    ============================================= -->
    <div class="breadcrumb-area text-center shadow dark-hard bg-cover text-light"
        style="background-image: url(/images/villa_seva/slide_seva.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h1>باغ چای سِوا</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li><a href="/"><i class="fas fa-home"></i> خانه</a></li>
                            <li class="active">باغ چای سِوا</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- پایان مسیر راهنما -->

    <!-- شروع وبلاگ
============================================= -->
    <div class="blog-area single full-blog">
        <div class="container mb-12 mt-12">
            <div class="blog-items">
                <div class="row">
                    <div class="blog-content col-lg-10 mx-auto col-md-12">

                        <div class="blog-style-two item">
                            <div class="thumb">
                                <a><img src="/images/villa_seva/5.jpg" style="border-radius: 10px;" alt="تصویر"></a>
                                <div class="date"><strong>باغ چای سِوا</strong> <!--<span>فروردین ۱۴۰۳</span>--></div>
                            </div>
                            <div class="info">

                                <!-- <h3>آیا رفتار پاسخ داده شده هدایت شده است؟</h3> -->
                                <p>باغ چای سِوا فضایی دنج و آرام در دل بخش فومن است؛ جایی که سکوت عمیق و آرامش کم‌نظیر
                                    آن، مهم‌ترین دارایی‌اش به شمار می‌رود. این باغ با آلاچیق و آبنما و یک کلبه‌ی کوچک و
                                    دوست‌داشتنی، پناهگاهی ایده‌آل برای استراحت، خلوت‌کردن و دور شدن از شلوغی روزمره است.
                                </p>
                                <p>محوطه‌ی سرسبز باغ، میان ردیف‌های زیبای چای قرار گرفته و همین منظره، آن را به یکی از
                                    بهترین لوکیشن‌ها برای عکاسی طبیعی، آتلیه‌ای و ثبت لحظه‌های خاص تبدیل کرده است. نسیم
                                    خنک کوهپایه‌های فومن، صدای پرندگان و چشم‌انداز آرام‌بخش باغ چای، تجربه‌ای متفاوت و
                                    ماندگار برای مهمانان رقم می‌زند</p>
                                <p>
                                    در ادیان هندی و یوگا (سانسکریت): کلمه «سوا» (Seva) به معنای خدمت فداکارانه، کار خیر
                                    بی‌دریغ و تلاش خودخواسته برای رفاه دیگران بدون چشم‌داشت مالی یا پاداش است.
                                    همچنین در متون کهن به معنای برابری و عدالت نیز آمده است
                                </p>

                            </div>
                        </div>
                        <!-- شروع بخش تصاویر بیشتر -->
                        <div class="row mt-5">
                            <div class="col-md-12">
                                <div class="section-title text-center mb-5">
                                    <h3 class="display-6 fw-bold" style="color: #2d5a1e;">
                                        <!-- <i class="bi bi-images me-2" style="color: #65b98c;"></i> -->
                                        گالری تصاویر باغ چای سِوا
                                    </h3>
                                    <div class="divider mx-auto"
                                        style="width: 80px; height: 3px; background: linear-gradient(90deg, #65b98c, #2d5a1e); border-radius: 10px;">
                                    </div>
                                    <p class="text-muted mt-3">لحظاتی آرام و دلنشین در دل طبیعت بکر فومن</p>
                                </div>

                                <!-- گالری با گرید زیبا -->
                                <div class="gallery-grid">
                                    <div class="row g-4">
                                        <!-- تصویر 1 -->
                                        <div class="col-lg-4 col-md-6">
                                            <div class="gallery-item">
                                                <a href="/images/villa_seva/1.jpg" class="gallery-link"
                                                    data-fancybox="gallery">
                                                    <img src="/images/villa_seva/1.jpg" alt="منظره باغ چای سِوا"
                                                        class="img-fluid gallery-img">
                                                    <div class="gallery-overlay">
                                                        <!-- <div class="overlay-content">
                                                            <i class="bi bi-search-plus display-4"></i>
                                                            <span class="mt-2">مشاهده</span>
                                                        </div> -->
                                                    </div>
                                                </a>
                                            </div>
                                        </div>

                                        <!-- تصویر 2 -->
                                        <div class="col-lg-4 col-md-6">
                                            <div class="gallery-item">
                                                <a href="/images/villa_seva/2.jpg" class="gallery-link"
                                                    data-fancybox="gallery">
                                                    <img src="/images/villa_seva/2.jpg" alt="نمایی از محوطه باغ"
                                                        class="img-fluid gallery-img">
                                                    <div class="gallery-overlay">
                                                        <!-- <div class="overlay-content">
                                                            <i class="bi bi-search-plus display-4"></i>
                                                            <span class="mt-2">مشاهده</span>
                                                        </div> -->
                                                    </div>
                                                </a>
                                            </div>
                                        </div>

                                        <!-- تصویر 3 -->
                                        <div class="col-lg-4 col-md-6">
                                            <div class="gallery-item">
                                                <a href="/images/villa_seva/3.jpg" class="gallery-link"
                                                    data-fancybox="gallery">
                                                    <img src="/images/villa_seva/3.jpg" alt="آلاچیق و آبنما"
                                                        class="img-fluid gallery-img">
                                                    <div class="gallery-overlay">
                                                        <!-- <div class="overlay-content">
                                                            <i class="bi bi-search-plus display-4"></i>
                                                            <span class="mt-2">مشاهده</span>
                                                        </div> -->
                                                    </div>
                                                </a>
                                            </div>
                                        </div>

                                        <!-- تصویر 4 -->
                                        <div class="col-lg-4 col-md-6">
                                            <div class="gallery-item">
                                                <a href="/images/villa_seva/4.jpg" class="gallery-link"
                                                    data-fancybox="gallery">
                                                    <img src="/images/villa_seva/4.jpg" alt="کلبه دوست‌داشتنی باغ"
                                                        class="img-fluid gallery-img">
                                                    <div class="gallery-overlay">
                                                        <!-- <div class="overlay-content">
                                                            <i class="bi bi-search-plus display-4"></i>
                                                            <span class="mt-2">مشاهده</span>
                                                        </div> -->
                                                    </div>
                                                </a>
                                            </div>
                                        </div>

                                        <!-- تصویر 5 -->
                                        <div class="col-lg-4 col-md-6">
                                            <div class="gallery-item">
                                                <a href="/images/villa_seva/5.jpg" class="gallery-link"
                                                    data-fancybox="gallery">
                                                    <img src="/images/villa_seva/5.jpg" alt="چشم‌انداز باغ چای"
                                                        class="img-fluid gallery-img">
                                                    <div class="gallery-overlay">
                                                        <!-- <div class="overlay-content">
                                                            <i class="bi bi-search-plus display-4"></i>
                                                            <span class="mt-2">مشاهده</span>
                                                        </div> -->
                                                    </div>
                                                </a>
                                            </div>
                                        </div>

                                        <!-- تصویر 6 -->
                                        <div class="col-lg-4 col-md-6">
                                            <div class="gallery-item">
                                                <a href="/images/villa_seva/6.jpg" class="gallery-link"
                                                    data-fancybox="gallery">
                                                    <img src="/images/villa_seva/6.jpg" alt="نسیم خنک کوهپایه"
                                                        class="img-fluid gallery-img">
                                                    <div class="gallery-overlay">
                                                        <!-- <div class="overlay-content">
                                                            <i class="bi bi-search-plus display-4"></i>
                                                            <span class="mt-2">مشاهده</span>
                                                        </div> -->
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="gallery-item">
                                                <a href="/images/villa_seva/7.jpg" class="gallery-link"
                                                    data-fancybox="gallery">
                                                    <img src="/images/villa_seva/7.jpg" alt="نسیم خنک کوهپایه"
                                                        class="img-fluid gallery-img">
                                                    <div class="gallery-overlay">
                                                        <!-- <div class="overlay-content">
                                                            <i class="bi bi-search-plus display-4"></i>
                                                            <span class="mt-2">مشاهده</span>
                                                        </div> -->
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- پایان بخش تصاویر بیشتر -->

                        <!-- پایان نویسنده پست -->


                        <!-- شروع بخش تماس با پشتیبانی -->
                        <div class="container my-5">
                            <div class="row justify-content-center">
                                <div class="col-lg-8 text-center">
                                    <!-- دکمه باز کردن مودال -->
                                    <button type="button" class="btn btn-success btn-lg px-5 py-3 shadow-lg"
                                        data-bs-toggle="modal" data-bs-target="#supportModal"
                                        style="border-radius: 50px; font-size: 1.2rem; background: linear-gradient(135deg, #28a745, #20c997); border: none;">
                                        <i class="fas fa-headset ml-2"></i> تماس با پشتیبانی
                                    </button>
                                    <p class="mt-3 text-muted">ایام هفته،از طلوع تا غروب خورشید</p>
                                </div>
                            </div>
                        </div>

                        <!-- مودال تماس با پشتیبانی -->
                        <div class="modal fade" id="supportModal" tabindex="-1" aria-labelledby="supportModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content"
                                    style="border-radius: 20px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.2);">
                                    <div class="modal-header"
                                        style="border-bottom: none; padding-bottom: 0; background: linear-gradient(135deg, #f8f9fa, #e9ecef); border-radius: 20px 20px 0 0;">
                                        <h5 class="modal-title mx-auto" id="supportModalLabel"
                                            style="font-size: 1.5rem; color: #2c3e50;">
                                            <i class="fas fa-phone-alt ml-2" style="color: #28a745;"></i> ارتباط با
                                            پشتیبانی
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center p-4"
                                        style="background: #ffffff; border-radius: 0 0 20px 20px;">
                                        <!-- متن بالای اطلاعات -->
                                        <p class="lead mb-4" style="color: #495057; font-weight: 300;">
                                            شما می‌توانید از طریق زیر با ما در ارتباط باشید.
                                        </p>

                                        <!-- شماره تماس‌ها به صورت دکمه‌های قابل کلیک -->
                                        <div class="row g-3 mb-4">
                                            <div class="col-12  col-lg-6 ltr">
                                                <a href="tel:09120056720" class="btn btn-outline-success w-100 py-2"
                                                    style="border-radius: 30px; font-weight: 500; transition: all 0.3s;">
                                                    <i class="fas fa-phone ml-1"></i> 0912 00 567 20
                                                </a>
                                            </div>
                                            <div class="col-12  col-lg-6 ltr">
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

                                        <!-- خط جداکننده -->
                                        <hr class="my-4" style="opacity: 0.3;">

                                        <!-- آدرس -->
                                        <div class="mb-3">
                                            <i class="fas fa-map-marker-alt"
                                                style="color: #28a745; font-size: 1.3rem;"></i>
                                            <p class="d-inline-block mb-0 mr-2"
                                                style="font-weight: 500; color: #2c3e50;">موقعیت ما:</p>
                                            <p class="d-inline-block mb-0" style="color: #6c757d;">گیلان، فومن، روستای
                                                پیشده</p>
                                        </div>

                                        <!-- ایمیل رسمی -->
                                        <div>
                                            <i class="fas fa-envelope" style="color: #28a745; font-size: 1.3rem;"></i>
                                            <p class="d-inline-block mb-0 mr-2"
                                                style="font-weight: 500; color: #2c3e50;">ایمیل رسمی:</p>
                                            <a href="mailto:info@golbahar.net"
                                                style="color: #28a745; text-decoration: none; font-weight: 500;">info@golbahar.net</a>
                                        </div>

                                        <!-- پیام پایانی -->
                                        <div class="mt-4 p-3" style="background: #f8f9fa; border-radius: 15px;">
                                            <p class="mb-0" style="font-size: 0.9rem; color: #6c757d;">
                                                <i class="fas fa-clock ml-1"></i> پاسخگویی: ایام هفته،از طلوع تا غروب
                                                خورشید
                                            </p>
                                        </div>
                                    </div>
                                    <div class="modal-footer"
                                        style="border-top: none; justify-content: center; padding-top: 0; padding-bottom: 20px; background: #ffffff; border-radius: 0 0 20px 20px;">
                                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal"
                                            style="border-radius: 30px;">
                                            بستن
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- پایان بخش تماس با پشتیبانی -->




                    </div>
                </div>
            </div>
        </div>
        <!-- پایان وبلاگ -->



        <!-- شروع چرا ما 
    ============================================= -->
        <!-- <div class="choose-us-style-three-area default-padding bg-dark text-light">
        <div class="illustration-bottom">
            <img src="assets/img/illustration/17.png" alt="تصویر یافت نشد">
        </div>
        <div class="shape" style="background-image: url(assets/img/800x800.png);"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset6 pl-60 pl-md-15 pl-xs-15 pr-80">
                    <h2 class="title">زندگی سالم با <br> محصولات تازه</h2>
                    <p>
                        مصرف لورم ایپسوم درد نشسته است، اما با لذت همراه است. حقیقت و فرار را در خود دارد. بزرگی را کم
                        می‌کند! عدالت شبیه نفرت زمانی است.
                    </p>
                    <div class="list-grid">

                        <div class="achivement-content">
                            <div class="item">
                                <div class="progressbar">
                                    <div class="circle" data-percent="87">
                                        <strong></strong>
                                    </div>
                                </div>
                                <h4>راه‌حل‌های ارگانیک</h4>
                            </div>
                        </div>
                        <ul class="list-item">
                            <li>غذای بیودینامیک</li>
                            <li>باغبانی ارگانیک</li>
                            <li>گواهینامه غذای ارگانیک</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
        <!-- پایان چرا ما 
    ============================================= -->
        <!-- <div class="team-style-one-area"> 
        <div class="container">
            <div class="row align-center mb-12 mt-12">
                <div class="col-lg-4">
                    <h4 class="sub-title">کشاورزان ما</h4>
                    <h2 class="title">با کارشناسان حرفه‌ای مزرعه ما آشنا شوید</h2>
                    <a class="btn btn-theme secondary mt-10 btn-md radius animation" href="about-us.html">دیدار با همه
                        کشاورزان</a>
                </div>
                <div class="col-lg-7 mx-auto">
                    <div class="team-style-one-carousel swiper">
                        <!-- Additional required wrapper 
                        <div class="swiper-wrapper">

                            <!-- آیتم تکی 
                            <div class="swiper-slide">
                                <div class="farmer-style-one-item">
                                    <div class="thumb">
                                        <img src="assets/img/800x800.png" alt="تصویر یافت نشد">
                                        <div class="social">
                                            <i class="fas fa-share-alt"></i>
                                            <ul>
                                                <li class="facebook">
                                                    <a href="#">
                                                        <i class="fab fa-facebook-f"></i>
                                                    </a>
                                                </li>
                                                <li class="twitter">
                                                    <a href="#">
                                                        <i class="fab fa-twitter"></i>
                                                    </a>
                                                </li>
                                                <li class="linkedin">
                                                    <a href="#">
                                                        <i class="fab fa-linkedin-in"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="info">
                                        <span>کشاورز گوجه‌فرنگی</span>
                                        <h4><a href="#">عالیشه براون</a></h4>
                                    </div>
                                </div>
                            </div>
                            <!-- پایان آیتم تکی 
                            <!-- آیتم تکی 
                            <div class="swiper-slide">
                                <div class="farmer-style-one-item">
                                    <div class="thumb">
                                        <img src="assets/img/800x800.png" alt="تصویر یافت نشد">
                                        <div class="social">
                                            <i class="fas fa-share-alt"></i>
                                            <ul>
                                                <li class="facebook">
                                                    <a href="#">
                                                        <i class="fab fa-facebook-f"></i>
                                                    </a>
                                                </li>
                                                <li class="twitter">
                                                    <a href="#">
                                                        <i class="fab fa-twitter"></i>
                                                    </a>
                                                </li>
                                                <li class="linkedin">
                                                    <a href="#">
                                                        <i class="fab fa-linkedin-in"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="info">
                                        <span>کشاورز گیلاس</span>
                                        <h4><a href="#">کوین مارتین</a></h4>
                                    </div>
                                </div>
                            </div>
                            <!-- پایان آیتم تکی 
                            <!-- آیتم تکی 
                            <div class="swiper-slide">
                                <div class="farmer-style-one-item">
                                    <div class="thumb">
                                        <img src="assets/img/800x800.png" alt="Image Not Found">
                                        <div class="social">
                                            <i class="fas fa-share-alt"></i>
                                            <ul>
                                                <li class="facebook">
                                                    <a href="#">
                                                        <i class="fab fa-facebook-f"></i>
                                                    </a>
                                                </li>
                                                <li class="twitter">
                                                    <a href="#">
                                                        <i class="fab fa-twitter"></i>
                                                    </a>
                                                </li>
                                                <li class="linkedin">
                                                    <a href="#">
                                                        <i class="fab fa-linkedin-in"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="info">
                                        <span>کشاورز سیب‌زمینی</span>
                                        <h4><a href="#">سارا آلبرت</a></h4>
                                    </div>
                                </div>
                            </div>
                            <!-- پایان آیتم تکی 
                        </div>
                    </div>
                </div>
            </div>
        </div>-->


        @include('site/master/footer')

        @include('site/master/footerjs')
        <script>
            // فعال‌سازی Fancybox
            Fancybox.bind('[data-fancybox="gallery"]', {
                // تنظیمات دلخواه
                Toolbar: {
                    display: {
                        left: ["infobar"],
                        middle: [
                            "zoomIn",
                            "zoomOut",
                            /*"toggle1to1",
                            "rotateCCW",
                            "rotateCW",
                            "flipX",
                            "flipY",*/
                        ],
                        right: ["slideshow", "download", "thumbs", "close"],
                    },
                },
                Thumbs: {
                    autoStart: true,
                },
            });
        </script>

</body>

</html>