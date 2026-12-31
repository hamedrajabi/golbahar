<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="description" content="محصولات ارگانیک مزرعه گل‌بهار.">
    <meta name="keywords" content="محصولات گل بهار">
    <meta name="robots" content="noindex, follow">
    <link rel="canonical" href="{{ url('/products2') }}">
    <meta property="og:title" content="محصولات گل‌بهار" />
    <meta property="og:description" content="محصولات ارگانیک مزرعه گل‌بهار." />
    <meta property="og:url" content="{{ url('/products2') }}" />
    <meta property="og:image" content="https://golbahar.net/images/product_rice/banner.jpg" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="fa" />
    <meta name="twitter:card" content="summary_large_image">
    <title>محصولات گل‌بهار</title>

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

        /* استایل‌های لیست محصولات */
        .products-list-area {
            padding: 60px 0;
            background-color: #f8f8f8;
        }

        .products-list-area .section-title {
            margin-bottom: 40px;
        }

        .products-list-area .section-title h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
        }

        /* کارت محصول در لیست */
        .product-list-item {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
            margin-bottom: 25px;
            height: 250px;
            display: flex;
            align-items: stretch;
            border: 1px solid #f0f0f0;
        }

        .product-list-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.10);
            border-color: #28a745;
        }

        /* سمت راست - عکس */
        .product-list-item .product-image {
            flex: 0 0 250px;
            height: 250px;
            overflow: hidden;
            background: #f0f4f0;
        }

        .product-list-item .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-list-item:hover .product-image img {
            transform: scale(1.05);
        }

        /* سمت چپ - توضیحات */
        .product-list-item .product-info {
            flex: 1;
            padding: 25px 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .product-list-item .product-info .product-category {
            font-size: 0.85rem;
            color: #28a745;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .product-list-item .product-info h3 {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .product-list-item .product-info h3 a {
            color: #2c3e50;
            text-decoration: none;
            transition: color 0.3s;
        }

        .product-list-item .product-info h3 a:hover {
            color: #28a745;
        }

        .product-list-item .product-info .product-description {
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

        .product-list-item .product-info .btn-detail {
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

        .product-list-item .product-info .btn-detail:hover {
            background: #1e7e34;
            transform: translateX(-3px);
        }

        /* ریسپانسیو */
        @media (max-width: 768px) {
            .product-list-item {
                height: auto;
                flex-direction: column;
                border-radius: 15px;
            }

            .product-list-item .product-image {
                flex: 0 0 200px;
                height: 200px;
                width: 100%;
            }

            .product-list-item .product-info {
                padding: 20px;
            }

            .product-list-item .product-info h3 {
                font-size: 1.1rem;
            }

            .product-list-item .product-info .product-description {
                font-size: 0.85rem;
                -webkit-line-clamp: 3;
            }
        }

        @media (max-width: 480px) {
            .product-list-item .product-image {
                height: 160px;
                flex: 0 0 160px;
            }

            .product-list-item .product-info {
                padding: 15px;
            }
        }

        /* استایل هدر و فوتر با صفحه اصلی هماهنگ */
        .ble_path {
            fill: #fff;
            transition: fill 0.3s ease;
        }

        .header-social-links a {
            margin: 0px 5px;
        }

        .top-bar-area .item-flex li {
            display: inline-flex;
            align-items: center;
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

<body class="contact-page">

    @include('site/master/headmenu')

    <!-- شروع لیست محصولات -->
    <div class="products-list-area">
        <div class="container">
            <!-- عنوان صفحه -->
            <div class="section-title text-center">
                <h2>محصولات ارگانیک گل بهار</h2>
                <p class="text-muted">طبیعت بکر گیلان در سفره شما</p>
            </div>

            <!-- لیست محصولات -->
            <div class="products-list">
                    @foreach($products as $item)
                        <div class="product-list-item ">
                            <div class="product-image">
                                <img src="/images/product/{{$item->image_name}}" alt="چای سوا">
                            </div>
                            <div class="product-info text-left">
                                <h3><a href="/product/{{ str_replace(' ', '-', $item->title) }}">{{$item->title}}</a></h3>
                                <p class="product-description">
                                {!! (strip_tags($item->description)) !!}
                                </p>
                                <div class="text-start">
                                <a href="/product/{{ str_replace(' ', '-', $item->title) }}" class="btn-detail">مشاهده جزئیات</a>
                                </div>
                                
                            </div>
                        </div>
                    @endforeach
               

            </div>
        </div>
    </div>
    <!-- پایان لیست محصولات -->

    @include('site/master/footer')

    @include('site/master/footerjs')


</body>

</html>