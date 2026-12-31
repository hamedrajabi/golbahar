<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="description" content="محصولات ارگانیک و سالم مزرعه گل‌بهار؛ برنج هاشمی و صدری، چای سوا، عسل طبیعی خام، روغن فرابکر کلزا، تخم‌مرغ محلی، توت‌فرنگی و گل و گیاه زینتی.">
    <meta name="keywords" content="محصولات گل بهار, محصولات ارگانیک, برنج هاشمی, چای سوا, عسل طبیعی, روغن کلزا, مزرعه گل بهار">
    <link rel="canonical" href="{{ url('/products') }}">
    <meta property="og:title" content="محصولات ارگانیک مزرعه گل‌بهار" />
    <meta property="og:description" content="برنج، چای، عسل، روغن کلزا و دیگر محصولات سالم و ارگانیک از مزرعه گل‌بهار." />
    <meta property="og:url" content="{{ url('/products') }}" />
    <meta property="og:image" content="https://golbahar.net/images/product_rice/banner.jpg" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="fa" />
    <meta name="twitter:card" content="summary_large_image">
    <title>محصولات ارگانیک مزرعه گل‌بهار | برنج، چای، عسل و بیشتر</title>

    <script type="application/ld+json">{
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "گل بهار",
        "url": "https://golbahar.net"

        }</script>

    @include('site/master/header')

    <style>
        :root {
            --pl-green-deep: #1e3325;
            --pl-green: #2f4a38;
            --pl-cream: #f7f4ec;
            --pl-sand: #e3dccb;
            --pl-clay: #a9906b;
            --pl-text: #4a4f45;
            --pl-text-light: #7c8074;
        }

        body {
            background: var(--pl-cream);
        }

        nav.navbar ul.nav>li>a {
            padding: 10px 15px !important;
        }

        /* ===== سربرگ صفحه ===== */
        .pl-hero {
            background: linear-gradient(145deg, #f3f6f0 0%, #e6ede4 100%);
            padding: 72px 20px 56px;
            text-align: center;
            border-bottom: 1px solid rgba(169, 144, 107, 0.2);
            position: relative;
            overflow: hidden;
        }

        .pl-hero::after {
            content: "🌿";
            position: absolute;
            left: 5%;
            bottom: 4px;
            font-size: 6rem;
            opacity: 0.07;
            transform: rotate(-12deg);
        }

        .pl-hero .eyebrow {
            display: inline-block;
            background: rgba(169, 144, 107, 0.12);
            padding: 6px 24px;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 2px;
            color: #6e5c45;
            margin-bottom: 18px;
            border: 1px solid rgba(169, 144, 107, 0.2);
        }

        .pl-hero h1 {
            color: var(--pl-green-deep);
            font-weight: 800;
            font-size: clamp(2rem, 4.5vw, 3.2rem);
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .pl-hero .sub {
            color: var(--pl-text-light);
            font-size: 1.05rem;
            max-width: 560px;
            margin: 0 auto;
            line-height: 2;
        }

        .pl-hero .count-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 18px;
            color: var(--pl-clay);
            font-weight: 700;
            font-size: 0.9rem;
        }

        /* ===== گرید محصولات ===== */
        .pl-grid {
            padding: 64px 0 90px;
        }

        .pl-card {
            background: #fff;
            border: 1px solid var(--pl-sand);
            border-radius: 20px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            margin-bottom: 30px;
            transition: transform 0.4s ease, box-shadow 0.4s ease, border-color 0.4s ease;
        }

        .pl-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 26px 60px rgba(30, 51, 37, 0.14);
            border-color: var(--pl-clay);
        }

        .pl-card .thumb {
            position: relative;
            overflow: hidden;
            height: 240px;
            background: #eef1ea;
        }

        .pl-card .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .pl-card:hover .thumb img {
            transform: scale(1.08);
        }

        /* لایه محو سبز روی عکس با هاور */
        .pl-card .thumb::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(30, 51, 37, 0.35), transparent 55%);
            opacity: 0;
            transition: opacity 0.45s ease;
        }

        .pl-card:hover .thumb::after {
            opacity: 1;
        }

        /* نشان شماره روی عکس */
        .pl-card .thumb .index {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(247, 244, 236, 0.92);
            color: var(--pl-green-deep);
            font-weight: 800;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
            transition: all 0.35s ease;
        }

        .pl-card:hover .thumb .index {
            background: var(--pl-green-deep);
            color: #fff;
        }

        .pl-card .body {
            padding: 24px 26px 28px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .pl-card .body .eyebrow {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--pl-clay);
            margin-bottom: 8px;
        }

        .pl-card .body h3 {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--pl-green-deep);
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .pl-card .body h3 a {
            color: inherit;
            text-decoration: none;
            transition: color 0.3s;
        }

        .pl-card .body h3 a:hover {
            color: var(--pl-clay);
        }

        .pl-card .body .desc {
            font-size: 0.92rem;
            color: var(--pl-text-light);
            line-height: 1.9;
            text-align: justify;
            margin-bottom: 20px;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pl-card .body .more {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            align-self: flex-start;
            color: var(--pl-green-deep);
            font-weight: 700;
            font-size: 0.92rem;
            text-decoration: none;
            padding-bottom: 5px;
            border-bottom: 2px solid var(--pl-green-deep);
            transition: all 0.3s ease;
        }

        .pl-card .body .more i {
            transition: transform 0.3s ease;
            font-size: 0.8rem;
        }

        .pl-card .body .more:hover {
            color: var(--pl-clay);
            border-color: var(--pl-clay);
        }

        .pl-card .body .more:hover i {
            transform: translateX(-5px);
        }

        /* ===== حالت خالی ===== */
        .pl-empty {
            text-align: center;
            padding: 80px 20px;
            color: var(--pl-text-light);
        }

        .pl-empty i {
            font-size: 3rem;
            color: var(--pl-sand);
            margin-bottom: 16px;
            display: block;
        }

        /* ===== افکت ظاهر شدن پله‌ای ===== */
        .reveal {
            opacity: 0;
            transform: translateY(45px);
            transition: opacity 0.85s ease, transform 0.85s ease;
        }

        .reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        /* هدر هماهنگ */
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

        @media (max-width: 768px) {
            .pl-hero {
                padding: 52px 16px 40px;
            }

            .pl-grid {
                padding: 40px 0 60px;
            }

            .pl-card .thumb {
                height: 200px;
            }

            .pl-card .body .desc {
                -webkit-line-clamp: 3;
            }
        }
    </style>
    <!-- Favicons -->
    <link href="assets/img/favicon_m.png" rel="icon">
    <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
</head>

<body class="contact-page">

    @include('site/master/headmenu')

    <!-- ===== سربرگ ===== -->
    <div class="pl-hero">
        <h1>محصولات ارگانیک گل‌بهار</h1>
        <p class="sub">طبیعت بکر گیلان در سفره شما؛ هر محصول، از زمینِ خودمان و با دستِ خودمان.</p>
    </div>

    <!-- ===== گرید محصولات ===== -->
    <div class="pl-grid">
        <div class="container">
            <div class="row">
                @forelse($products as $item)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="pl-card reveal">
                            <a href="/product/{{ str_replace(' ', '-', $item->title) }}" class="more">
                                <div class="thumb">
                                
                                        <img src="/images/product/{{ $item->image_name }}" alt="{{ $item->title }}">
                                
                                    <!-- <span class="index">{{ sprintf('%02d', $loop->iteration) }}</span> -->
                                </div>
                            </a>
                            <div class="body">
                                <!-- <span class="eyebrow">محصول مزرعه</span> -->
                                <h3><a href="/product/{{ str_replace(' ', '-', $item->title) }}">{{ $item->title }}</a></h3>
                                <p class="desc">{!! strip_tags($item->description) !!}</p>
                                <a href="/product/{{ str_replace(' ', '-', $item->title) }}" class="more">
                                    مشاهده جزئیات
                                    <i class="fas fa-arrow-left"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="pl-empty">
                            <i class="fas fa-seedling"></i>
                            هنوز محصولی ثبت نشده است.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    @include('site/master/footer')

    @include('site/master/footerjs')

    <script>
        // ظاهرشدن پله‌ای کارت‌ها هنگام اسکرول
        (function() {
            var items = document.querySelectorAll('.reveal');
            if (!items.length) return;
            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            var delay = parseInt(entry.target.dataset.revealDelay || 0, 10);
                            setTimeout(function() {
                                entry.target.classList.add('revealed');
                            }, delay);
                            io.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.1
                });
                items.forEach(function(item, i) {
                    item.dataset.revealDelay = (i % 3) * 150;
                    io.observe(item);
                });
            } else {
                items.forEach(function(item) {
                    item.classList.add('revealed');
                });
            }
        })();
    </script>

</body>

</html>
