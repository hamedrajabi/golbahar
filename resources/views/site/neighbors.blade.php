<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="description" content="همسایه‌های گل‌بهار؛ دیده‌شدن منصفانه صنایع دستی، محصولات لبنی، کشاورزی و هنرهای خانگی تولیدکنندگان محلی گیلان.">
    <meta name="keywords" content="همسایه های گل بهار, صنایع دستی, محصولات محلی, تولیدکنندگان خرد">
    <link rel="canonical" href="{{ url('/neighbors/همسایه-ها') }}">
    <meta property="og:title" content="همسایه‌های گل‌بهار" />
    <meta property="og:description" content="همسایه‌های گل‌بهار؛ دیده‌شدن منصفانه صنایع دستی، محصولات لبنی، کشاورزی و هنرهای خانگی تولیدکنندگان محلی گیلان." />
    <meta property="og:url" content="{{ url('/neighbors/همسایه-ها') }}" />
    <meta property="og:image" content="https://golbahar.net/images/product_rice/banner.jpg" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="fa" />
    <meta name="twitter:card" content="summary_large_image">
    <title>همسایه‌های گل‌بهار | صنایع دستی و محصولات محلی</title>

    <script type="application/ld+json">{
        "@context": "http://schema.org",
        "@type": "WebSite",
        "name": "گل بهار",
        "url": "https://golbahar.net",
        
        }</script>

    @include('site/master/header')

    <style>
        nav.navbar ul.nav>li>a {
            padding: 10px 15px !important;
        }

        .team-single-area .team-content-top img {
            border-radius: 50px;
        }
    </style>
        <style>
        .navbar-brand>img {
            display: block;
            height: 52px;
        }

        nav.navbar ul.nav>li>a {
            padding: 10px 15px !important;
        }

        /* ===== استایل اختصاصی همسایه‌ها ===== */
        .neighbors-hero {
            padding: 80px 0 60px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e8f5e9 100%);
            text-align: center;
            border-bottom: 3px solid #28a745;
        }

        .neighbors-hero h1 {
            font-size: 2.8rem;
            font-weight: 800;
            color: #1a3a0a;
            margin-bottom: 15px;
        }

        .neighbors-hero .subtitle {
            font-size: 1.2rem;
            color: #2c3e50;
            max-width: 700px;
            margin: 0 auto 20px;
            line-height: 1.8;
        }

        .neighbors-hero .philosophy {
            background: rgba(255,255,255,0.7);
            padding: 25px 30px;
            border-radius: 15px;
            max-width: 750px;
            margin: 0 auto;
            font-size: 1.05rem;
            color: #3d5a3d;
            line-height: 1.9;
        }

        .neighbors-hero .philosophy i {
            color: #28a745;
            margin-left: 8px;
        }

        /* کارت همسایه */
        .neighbor-list-area {
            padding: 60px 0;
            background-color: #f8f8f8;
        }

        .neighbor-list-area .section-title {
            margin-bottom: 40px;
        }

        .neighbor-list-area .section-title h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .neighbor-item {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
            margin-bottom: 25px;
            height: 260px;
            display: flex;
            align-items: stretch;
            border: 1px solid #f0f0f0;
        }

        .neighbor-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.10);
            border-color: #28a745;
        }

        .neighbor-item .neighbor-image {
            flex: 0 0 250px;
            height: 260px;
            overflow: hidden;
            background: #f0f4f0;
        }

        .neighbor-item .neighbor-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .neighbor-item:hover .neighbor-image img {
            transform: scale(1.05);
        }

        .neighbor-item .neighbor-info {
            flex: 1;
            padding: 25px 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .neighbor-item .neighbor-info .neighbor-category {
            font-size: 0.8rem;
            color: #28a745;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .neighbor-item .neighbor-info .neighbor-location {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 8px;
        }

        .neighbor-item .neighbor-info .neighbor-location i {
            color: #28a745;
            margin-left: 5px;
        }

        .neighbor-item .neighbor-info h3 {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .neighbor-item .neighbor-info h3 a {
            color: #2c3e50;
            text-decoration: none;
            transition: color 0.3s;
        }

        .neighbor-item .neighbor-info h3 a:hover {
            color: #28a745;
        }

        .neighbor-item .neighbor-info .neighbor-description {
            font-size: 0.95rem;
            color: #6c757d;
            line-height: 1.7;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .neighbor-item .neighbor-info .btn-detail {
            padding: 8px 30px;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 500;
            background: #28a745;
            color: #fff;
            border: none;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            align-self: flex-start;
        }

        .neighbor-item .neighbor-info .btn-detail:hover {
            background: #1e7e34;
            transform: translateX(-3px);
        }

        /* فیلتر */
        .filter-section {
            margin-bottom: 30px;
        }

        .filter-section .btn-filter {
            padding: 8px 22px;
            border-radius: 30px;
            border: 2px solid #ddd;
            background: transparent;
            color: #555;
            font-size: 0.9rem;
            margin: 0 4px 8px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .filter-section .btn-filter:hover,
        .filter-section .btn-filter.active {
            background: #28a745;
            border-color: #28a745;
            color: #fff;
        }

        /* فرم درخواست معرفی */
        .request-box {
            background: linear-gradient(135deg, #1a3a0a 0%, #2d5a1a 100%);
            padding: 50px 40px;
            border-radius: 20px;
            color: #fff;
            margin-top: 40px;
        }

        .request-box h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .request-box p {
            font-size: 1.05rem;
            opacity: 0.9;
            margin-bottom: 20px;
        }

        .request-box .btn-request {
            padding: 12px 40px;
            border-radius: 30px;
            background: #fff;
            color: #1a3a0a;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }

        .request-box .btn-request:hover {
            background: #f0f0f0;
            transform: scale(1.03);
        }

        /* ریسپانسیو */
        @media (max-width: 768px) {
            .neighbor-item {
                height: auto;
                flex-direction: column;
                border-radius: 15px;
            }

            .neighbor-item .neighbor-image {
                flex: 0 0 200px;
                height: 200px;
                width: 100%;
            }

            .neighbor-item .neighbor-info {
                padding: 20px;
            }

            .neighbor-item .neighbor-info h3 {
                font-size: 1.1rem;
            }

            .neighbors-hero h1 {
                font-size: 2rem;
            }

            .neighbors-hero .philosophy {
                padding: 18px 20px;
                font-size: 0.95rem;
            }

            .request-box {
                padding: 30px 20px;
            }
        }

        @media (max-width: 480px) {
            .neighbor-item .neighbor-image {
                height: 160px;
                flex: 0 0 160px;
            }

            .neighbor-item .neighbor-info {
                padding: 15px;
            }
        }

        .ble_path {
            fill: #fff;
            transition: fill 0.3s ease;
        }

        .header-social-links a {
            margin: 0px 5px;
        }
    </style>
    <!-- Favicons -->
    <link href="assets/img/favicon_m.png" rel="icon">
    <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
    <!-- =======================================================
  * Template Name: Kelly
  * Template URL: https://bootstrapmade.com/kelly-free-bootstrap-cv-resume-html-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>
<body>
    @include('site/master/headmenu')


    <!-- ====== Hero Section ====== -->
    <section class="neighbors-hero">
        <div class="container">
        <h1>همسایه‌های گل‌بهار</h1>
            
            <div class="philosophy">
                <i class="fas fa-quote-right"></i>
                در گل‌بَهار، آدم‌هایی هستند که با دست‌هایشان زندگی می‌سازند؛<br>
                از صنایع دستی و محصولات لبنی تا کشاورزی، هنر، مهارت و تولیدات خانگی.<br>
                در این بخش، ما فقط یک کار می‌کنیم: دیده‌شدنِ منصفانه  برای همسایه‌هایی که چیزی برای عرضه دارند.<br>
                
                
                <i class="fas fa-leaf"></i> ما باور داریم پشت هر محصول محلی، یک داستان زنده هست.
            </div>
        </div>
    </section>

    <!-- ====== Neighbors List ====== -->
    <div class="neighbor-list-area">
        <div class="container">
            <!-- <div class="section-title text-center">
               
                <p class="text-muted">آشنایی با تولیدکنندگان و هنرمندان محلی</p>
            </div> -->

            <!-- Filter -->
            <div class="filter-section text-center d-none">
                <button class="btn-filter active" data-filter="all">همه</button>
                <button class="btn-filter" data-filter="handicraft">صنایع دستی</button>
                <button class="btn-filter" data-filter="dairy">لبنیات</button>
                <button class="btn-filter" data-filter="farming">کشاورزی</button>
                <button class="btn-filter" data-filter="art">هنر</button>
                <button class="btn-filter" data-filter="homemade">تولیدات خانگی</button>
            </div>

            <div class="neighbors-list" id="neighborsList">
                <!-- همسایه 1 -->
                <div class="neighbor-item" data-category="handicraft">
                    <div class="neighbor-image">
                        <img src="/images/neighbors/zahramohamadi.png" alt="زهرا محمدی">
                    </div>
                    <div class="neighbor-info text-left">
                        <span class="neighbor-category">🧵 صنایع دستی</span>
                        <span class="neighbor-location"><i class="fas fa-map-marker-alt"></i> روستای پیشده</span>
                        <h3><a href="/neighbor/1/زهرا-محمدی">زهرا محمدی</a></h3>
                        <p class="neighbor-description">
                            تولید کننده گلیم و دستبافته‌های محلی با طرح‌های اصیل گیلانی
                        </p>
                        <div class="text-start">
                            <a href="/neighbor/1/زهرا-محمدی" class="btn-detail">داستان زهرا را بخوانید</a>
                        </div>       
                    </div>
                </div>

                <!-- همسایه 2 -->
                <div class="neighbor-item" data-category="dairy">
                    <div class="neighbor-image">
                        <img src="/images/neighbors/rezaahkarimi.png" alt="رضا کریمی">
                    </div>
                    <div class="neighbor-info text-left">
                        <span class="neighbor-category">🥛 لبنیات</span>
                        <span class="neighbor-location"><i class="fas fa-map-marker-alt"></i> روستای ماسوله</span>
                        <h3><a href="/neighbor/2/رضا-کریمی">رضا کریمی</a></h3>
                        <p class="neighbor-description">
                            تولید لبنیات سنتی شامل پنیر محلی، ماست، کره و دوغ
                        </p>
                        <div class="text-start">
                         <a href="/neighbor/2/رضا-کریمی" class="btn-detail">داستان رضا را بخوانید</a>
                        </div>    
                        
                    </div>
                </div>

                <!-- همسایه 3 -->
                <div class="neighbor-item" data-category="farming">
                    <div class="neighbor-image">
                        <img src="/images/neighbors/fatemehahmadi.png" alt="فاطمه احمدی">
                    </div>
                    <div class="neighbor-info text-left">
                        <span class="neighbor-category">🌾 کشاورزی</span>
                        <span class="neighbor-location"><i class="fas fa-map-marker-alt"></i> روستای پیشده</span>
                        <h3><a href="/neighbor/3/فاطمه-احمدی">فاطمه احمدی</a></h3>
                        <p class="neighbor-description">
                            کشت ارگانیک برنج صدری و سبزیجات محلی با روش‌های سنتی
                        </p>
                        <div class="text-start">
                            <a href="/neighbor/3/فاطمه-احمدی" class="btn-detail">داستان فاطمه را بخوانید</a>
                        </div>   
                       
                    </div>
                </div>

                <!-- همسایه 4 -->
                <div class="neighbor-item" data-category="art">
                    <div class="neighbor-image">
                        <img src="/images/neighbors/mohamadnori.png" alt="محمد نوری">
                    </div>
                    <div class="neighbor-info text-left">
                        <span class="neighbor-category">🎨 هنر</span>
                        <span class="neighbor-location"><i class="fas fa-map-marker-alt"></i> روستای گشت</span>
                        <h3><a href="/neighbor/4/محمد-نوری">محمد نوری</a></h3>
                        <p class="neighbor-description">
                            نقاشی روی سفال و چوب با الهام از طبیعت گیلان
                        </p>
                        <div class="text-start">
                            <a href="/neighbor/4/محمد-نوری" class="btn-detail">داستان محمد را بخوانید</a>
                        </div>   
                        
                    </div>
                </div>

                <!-- همسایه 5 -->
                <div class="neighbor-item" data-category="homemade">
                    <div class="neighbor-image">
                        <img src="/images/neighbors/sarahoseini.png" alt="سارا حسینی">
                    </div>
                    <div class="neighbor-info text-left">
                        <span class="neighbor-category">🍯 تولیدات خانگی</span>
                        <span class="neighbor-location"><i class="fas fa-map-marker-alt"></i> روستای رودبار</span>
                        <h3><a href="/neighbor/5/سارا-حسینی">سارا حسینی</a></h3>
                        <p class="neighbor-description">
                            تولید مربا، ترشی، لواشک و دمنوش‌های گیاهی خانگی
                        </p>
                        <div class="text-start">
                            <a href="/neighbor/5/سارا-حسینی" class="btn-detail">داستان سارا را بخوانید</a>
                        </div>   
                        
                    </div>
                </div>

                <!-- همسایه 6 -->
                <div class="neighbor-item" data-category="handicraft">
                    <div class="neighbor-image">
                        <img src="/images/neighbors/alirezaee.png" alt="علی رضایی">
                    </div>
                    <div class="neighbor-info text-left">
                        <span class="neighbor-category">🧵 صنایع دستی</span>
                        <span class="neighbor-location"><i class="fas fa-map-marker-alt"></i> روستای فومن</span>
                        <h3><a href="/neighbor/6/علی-رضایی">علی رضایی</a></h3>
                        <p class="neighbor-description">
                            ساخت سازهای سنتی گیلانی و تدریس موسیقی محلی
                        </p>
                        <div class="text-start">
                            <a href="/neighbor/6/علی-رضایی" class="btn-detail">داستان علی را بخوانید</a>
                        </div>  
                        
                    </div>
                </div>
            </div>

            <!-- ====== Request Box ====== -->
            <div class="request-box text-center d-none">
                <h3>✨ شما هم همسایه‌ای هستید؟</h3>
                <p>
                    اگر تولیدی، مهارتی یا هنری دارید و دوست دارید در گل‌بهار دیده شوید،<br>
                    ما خوشحال می‌شویم شما را به صورت رایگان معرفی کنیم.
                </p>
                <a href="/contact?subject=درخواست-معرفی-همسایه" class="btn-request">
                    <i class="fas fa-hand-peace"></i> درخواست معرفی
                </a>
            </div>

        </div>
    </div>

    @include('site/master/footer')

    @include('site/master/footerjs')

    <script>
        // فیلتر همسایه‌ها
        $(document).ready(function() {
            $('.btn-filter').click(function() {
                var filter = $(this).data('filter');
                $('.btn-filter').removeClass('active');
                $(this).addClass('active');

                if (filter === 'all') {
                    $('.neighbor-item').show();
                } else {
                    $('.neighbor-item').hide();
                    $('.neighbor-item[data-category="' + filter + '"]').show();
                }
            });
        });
    </script>

</body>
</html>