<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="description" content="مقالات و دانستنی‌های مزرعه گل‌بهار درباره کشاورزی ارگانیک، محصولات سالم و زندگی پایدار.">
    <meta name="robots" content="noindex, follow">
    <link rel="canonical" href="{{ url('/articles') }}">
    <meta property="og:title" content="مقالات | مزرعه گل‌بهار" />
    <meta property="og:description" content="مقالات و دانستنی‌های مزرعه گل‌بهار." />
    <meta property="og:url" content="{{ url('/articles') }}" />
    <meta property="og:image" content="https://golbahar.net/images/product_rice/banner.jpg" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="fa" />
    <title>مقالات | مزرعه گل‌بهار</title>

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
    @include('site/master/header')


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

    <style>
        body {
            background: #f4f7fc;
            font-family: system-ui, 'Segoe UI', 'Tahoma', 'Roboto', sans-serif;
        }

        /* فضای کلی کانتینر */
        .articles-section {
            padding: 3rem 0 4rem 0;
        }

        /* کارت مقالات با سایه ملایم و حاشیه گرد */
        .article-card {
            border: none;
            border-radius: 24px;
            background: #ffffff;
            transition: transform 0.25s ease, box-shadow 0.3s ease;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.02), 0 6px 6px rgba(0, 0, 0, 0.05);
        }

        .article-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.15);
        }

        /* تصویر کارت: ثابت و nice fit */
        .card-img-top {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: transform 0.4s ease;
        }

        .article-card:hover .card-img-top {
            transform: scale(1.02);
        }

        /* بدنه کارت */
        .card-body {
            padding: 1.5rem 1.3rem 1.2rem;
        }

        /* عنوان مقاله */
        .article-title {
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 0.75rem;
            color: #1a2c3e;
            transition: color 0.2s;
        }

        .article-card:hover .article-title {
            color: #0d6efd;
        }

        /* متن کوتاه (توضیح مختصر) */
        .article-excerpt {
            font-size: 0.9rem;
            line-height: 1.55;
            color: #4a5b6e;
            margin-bottom: 1.2rem;
        }

        /* پایین کارت: تاریخ + دکمه ادامه مطلب */
        .card-footer-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 0.75rem;
            border-top: 1px solid #e9ecef;
            margin-top: 0.2rem;
            flex-wrap: wrap;
            gap: 10px;
        }

        .article-date {
            font-size: 0.8rem;
            color: #7c8b9c;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .article-date i {
            font-size: 0.9rem;
        }

        .btn-readmore {
            background: transparent;
            border: 1px solid #0d6efd;
            border-radius: 40px;
            padding: 0.3rem 1rem;
            font-size: 0.8rem;
            font-weight: 500;
            color: #0d6efd;
            transition: all 0.25s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-readmore:hover {
            background: #0d6efd;
            color: white;
            border-color: #0d6efd;
            box-shadow: 0 4px 8px rgba(13, 110, 253, 0.2);
        }

        /* هدر و فوتر کوچک صفحه (اختیاری) */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-header h1 {
            font-weight: 800;
            color: #1f3a4b;
            font-size: 2.3rem;
        }

        .page-header p {
            color: #5c6f87;
            font-size: 1.1rem;
        }

        /* تنظیم ردیف 3 ستونی در دسکتاپ و 2 ستون در تبلت و 1 در موبایل */
        @media (max-width: 768px) {
            .article-card .card-img-top {
                height: 180px;
            }

            .card-body {
                padding: 1.2rem;
            }

            .article-title {
                font-size: 1.2rem;
            }
        }

        /* دسترسی بهتر */
        a {
            text-decoration: none;
        }

        footer {
            background: #eef2f6;
            text-align: center;
            padding: 1.5rem;
            margin-top: 2rem;
            font-size: 0.85rem;
            color: #5e6f8d;
        }
    </style>

    <div class="container articles-section">
        <!-- هدر صفحه -->
        <div class="page-header">
            <h1><i class="bi bi-newspaper"></i> تازه‌ترین نوشته‌ها</h1>
            <p>مجموعه‌ای از مقالات کاربردی و به‌روز دنیای فناوری، طراحی و کسب‌وکار</p>
            <hr class="w-25 mx-auto opacity-25">
        </div>

        <!-- ردیف اصلی مقالات: با grid سیستم Bootstrap 5 -->
        <div class="row g-4">
            <!-- مقاله شماره 1 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card article-card h-100">
                    <img src="/assets/img/service_aseman.jpg" class="card-img-top" alt="طبیعت و فناوری" loading="lazy">
                    <div class="card-body d-flex flex-column">
                        <h3 class="article-title">دگرگونی هوش مصنوعی در صنعت محتوا</h3>
                        <p class="article-excerpt">
                            هوش مصنوعی نحوه تولید، ویرایش و انتشار محتوا را متحول کرده است. ابزارهای مدرن به نویسندگان
                            کمک می‌کنند تا ایده‌های خلاقانه را سریع‌تر پیاده کنند...
                        </p>
                        <div class="card-footer-custom mt-auto">
                            <span class="article-date"><i class="bi bi-calendar-week"></i> ۲۱ اردیبهشت ۱۴۰۴</span>
                            <a href="#" class="btn-readmore">ادامه مطلب <i class="bi bi-arrow-left-short"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- مقاله شماره 2 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card article-card h-100">
                    <img src="/assets/img/service_aseman.jpg" class="card-img-top" alt="طراحی ریسپانسیو" loading="lazy">
                    <div class="card-body d-flex flex-column">
                        <h3 class="article-title">۱۰ اصل طلایی طراحی ریسپانسیو در Bootstrap 5</h3>
                        <p class="article-excerpt">
                            با رشد استفاده از موبایل، طراحی واکنش‌گرا دیگر یک مزیت نیست؛ یک ضرورت است. در این مقاله با
                            اصول کلیدی grid سیستم و کامپوننت‌های مدرن آشنا می‌شوید...
                        </p>
                        <div class="card-footer-custom mt-auto">
                            <span class="article-date"><i class="bi bi-calendar-week"></i> ۱۲ فروردین ۱۴۰۴</span>
                            <a href="#" class="btn-readmore">ادامه مطلب <i class="bi bi-arrow-left-short"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- مقاله شماره 3 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card article-card h-100">
                    <img src="/assets/img/service_aseman.jpg" class="card-img-top" alt="برنامه نویسی وب" loading="lazy">
                    <div class="card-body d-flex flex-column">
                        <h3 class="article-title">آینده جاوااسکریپت؛ از ES14 تا WebAssembly</h3>
                        <p class="article-excerpt">
                            جاوااسکریپت هر سال قوی‌تر می‌شود. با معرفی ویژگی‌های جدید و همگرایی با WASM، اپلیکیشن‌های وب
                            performance فوق‌العاده‌ای خواهند داشت...
                        </p>
                        <div class="card-footer-custom mt-auto">
                            <span class="article-date"><i class="bi bi-calendar-week"></i> ۲۸ اسفند ۱۴۰۳</span>
                            <a href="#" class="btn-readmore">ادامه مطلب <i class="bi bi-arrow-left-short"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- مقاله شماره 4 (نمونه چهارم) -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card article-card h-100">
                    <img src="/assets/img/service_aseman.jpg" class="card-img-top" alt="کار تیمی و بهره وری"
                        loading="lazy">
                    <div class="card-body d-flex flex-column">
                        <h3 class="article-title">مدیریت تیم‌های دورکاری: چالش‌ها و راهکارها</h3>
                        <p class="article-excerpt">
                            با گسترش کار از راه دور، ابزارهای همزمان و ناهمزمان اهمیت زیادی پیدا کرده‌اند. روش‌های
                            افزایش همبستگی و بهره‌وری تیمی را بررسی می‌کنیم...
                        </p>
                        <div class="card-footer-custom mt-auto">
                            <span class="article-date"><i class="bi bi-calendar-week"></i> ۵ اسفند ۱۴۰۳</span>
                            <a href="#" class="btn-readmore">ادامه مطلب <i class="bi bi-arrow-left-short"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- مقاله شماره 5 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card article-card h-100">
                    <img src="/assets/img/service_aseman.jpg" class="card-img-top" alt="گل و گیاه و آرامش"
                        loading="lazy">
                    <div class="card-body d-flex flex-column">
                        <h3 class="article-title">تاثیر طراحی بیوفیلیک در افزایش خلاقیت</h3>
                        <p class="article-excerpt">
                            ارتباط با طبیعت در محیط کار و زندگی دیجیتال، استرس را کاهش و تمرکز را افزایش می‌دهد.
                            نمونه‌های واقعی از معماری بیوفیلیک در دفاتر مشهور دنیا...
                        </p>
                        <div class="card-footer-custom mt-auto">
                            <span class="article-date"><i class="bi bi-calendar-week"></i> ۱۸ بهمن ۱۴۰۳</span>
                            <a href="#" class="btn-readmore">ادامه مطلب <i class="bi bi-arrow-left-short"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- مقاله شماره 6 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card article-card h-100">
                    <img src="/assets/img/service_aseman.jpg" class="card-img-top" alt="عکاسی و نور" loading="lazy">
                    <div class="card-body d-flex flex-column">
                        <h3 class="article-title">بهبود سئو با معماری اطلاعات و ساختار لینک‌دهی</h3>
                        <p class="article-excerpt">
                            سئو فقط کلمات کلیدی نیست، بلکه چیدمان هوشمندانه محتوا و لینک‌دهی داخلی می‌تواند رتبه سایت را
                            تا ۴۰ درصد ارتقا دهد. نکات کاربردی به همراه مثال...
                        </p>
                        <div class="card-footer-custom mt-auto">
                            <span class="article-date"><i class="bi bi-calendar-week"></i> ۲۹ دی ۱۴۰۳</span>
                            <a href="#" class="btn-readmore">ادامه مطلب <i class="bi bi-arrow-left-short"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- پایان ردیف مقالات 3 ستونه در دسکتاپ (هر ردیف 3 تایی) -->

        <!-- بخش پیشنهاد پوچ برای زیبایی (اختیاری) -->
        <div class="text-center mt-5 pt-3">
            <a href="#" class="btn btn-outline-primary rounded-pill px-4 py-2"><i class="bi bi-journal-richtext"></i>
                مشاهده همه مقالات</a>
        </div>
    </div>

    @include('site/master/footer')

    @include('site/master/footerjs')
</body>

</html>