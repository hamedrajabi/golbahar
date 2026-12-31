<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="description" content="فروشگاه خانوادگی گل‌بهار؛ چای دست‌چین، برنج محلی، تخم‌مرغ روستایی، عسل طبیعی، ترشی‌ها و مرباهای خانگی.">
    <meta name="keywords" content="فروشگاه گل بهار, خرید محصولات ارگانیک, چای, برنج, عسل طبیعی">
    <link rel="canonical" href="{{ url('/golbahar_store/فروشگاه-گل-بهار') }}">
    <meta property="og:title" content="فروشگاه گل‌بهار" />
    <meta property="og:description" content="فروشگاه خانوادگی گل‌بهار؛ چای دست‌چین، برنج محلی، تخم‌مرغ روستایی، عسل طبیعی، ترشی‌ها و مرباهای خانگی." />
    <meta property="og:url" content="{{ url('/golbahar_store/فروشگاه-گل-بهار') }}" />
    <meta property="og:image" content="https://golbahar.net/images/product_rice/banner.jpg" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="fa" />
    <meta name="twitter:card" content="summary_large_image">
    <title>فروشگاه گل‌بهار | محصولات تازه و ارگانیک</title>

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
        .product-image img {
         aspect-ratio: 1; 
         object-fit: cover; 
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



    <!-- شروع تماس با ما 
============================================= -->
    <div class="team-single-area default-padding">
        <div class="container">
            <div class="team-content-top">
                <div class="row align-center">
                    <div class="col-lg-5 left-info mb-md-50 mb-xs-40">
                        <div class="thumb">
                            <img src="/images/golbahar_store/img_20260424_212009.jpg" alt="تصویر">
                        </div>
                    </div>
                    <div class="col-lg-7 right-info pl-md-15 pl-xs-15">
                        <h1 class="text-center text-md-end" style="font-weight: 700;"> فروشگاه گل‌بهار</h1>

                        <p style="text-align: justify;">
                            فروشگاه
                                گل‌بهار یک فروشگاه خانوادگی و صمیمی است که محصولات کاملاً تازه و تولیدی خودمان را عرضه
                                می‌کند. در اینجا می‌توانید چای دست‌چین، برنج محلی، تخم‌مرغ روستایی، سبزی‌های تازه‌ی
                                فرنگی و محلی، عسل طبیعی، ترشی‌ها و مرباهای خانگی را با خیال راحت تهیه کنید.
                                <br>
                           گل‌بهار
                                از دل مزرعه تا سفره، بر پایه‌ی سادگی، سلامت و اعتماد ساخته شده است؛ جایی که طعم واقعی
                                محصولات روستایی و دست‌ساز را می‌توانید با همان کیفیت اصیل تجربه کنید
                        </p>


                    </div>
                </div>
            </div>
            <div class="tab-content tab-content-info text-center mt-5" id="shop-tabContent">

                <!-- شروع نمایش شبکه‌ای محصولات -->
                <div class="tab-pane fade active show" id="grid-tab" role="tabpanel" aria-labelledby="grid-tab-control">
                    <ul class="vt-products columns-4">
                        @foreach($products as $item)
                        <!-- محصول تکی -->
                        <li class="product">
                            <div class="product-contents p-1">
                                <div class="product-image">
                                    <a href="/product/{{$item->id}}/{{ str_replace(' ', '-', $item->title) }}">
                                        <img src="/images/product/{{$item->image_name}}" alt="محصول" style="border-radius: 8px;">
                                    </a>
                                   
                                </div>
                                <div class="product-caption">
                                    
                                    <h4 class="product-title">
                                        <a href="/product/{{$item->id}}/{{ str_replace(' ', '-', $item->title) }}">{{$item->title}}</a>
                                    </h4>
                                    
                                    <a href="/product/{{$item->id}}/{{ str_replace(' ', '-', $item->title) }}" class="cart-btn" style="margin-top:8px;border-radius: 15px;">مشاهده</a>
                                </div>
                            </div>
                        </li>
                        @endforeach

                    </ul>
                </div>
                <!-- پایان نمایش شبکه‌ای محصولات -->

                <!-- شروع نمایش لیستی محصولات -->
                <div class="tab-pane fade" id="list-tab" role="tabpanel" aria-labelledby="list-tab-control">
                    <ul class="vt-products colums-2">

                        <!-- محصول تکی -->
                        <li class="product">
                            <div class="product-contents">
                                <div class="row align-center">
                                    <div class="col-lg-5 col-md-5">
                                        <div class="product-image">
                                            <a href="shop-single.html">
                                                <img src="assets/img/products/5.png" alt="محصول">
                                            </a>
                                            <div class="shop-action">
                                                <ul>
                                                    <li class="cart">
                                                        <a href="#"><span>افزودن به سبد خرید</span></a>
                                                    </li>
                                                    <li class="wishlist">
                                                        <a href="#"><span>افزودن به لیست علاقه‌مندی‌ها</span></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 col-md-7">
                                        <div class="product-caption">
                                            <div class="product-tags">
                                                <a href="#">ماهی</a>
                                                <a href="#">سلامتی</a>
                                            </div>
                                            <h4 class="product-title">
                                                <a href="shop-single.html">ماهی ارگانیک تازه</a>
                                            </h4>
                                            <div class="price">
                                                <span>۲۶٫۰۰ تومان</span>
                                            </div>
                                            <a href="#" class="cart-btn"><i class="fas fa-shopping-bag"></i> افزودن به
                                                سبد خرید</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- پایان محصول تکی -->

                        <!-- محصول تکی -->
                        <li class="product">
                            <div class="product-contents">
                                <div class="row align-center">
                                    <div class="col-lg-5 col-md-5">
                                        <div class="product-image">
                                            <a href="shop-single.html">
                                                <img src="assets/img/products/1.png" alt="محصول">
                                            </a>
                                            <div class="shop-action">
                                                <ul>
                                                    <li class="cart">
                                                        <a href="#"><span>افزودن به سبد خرید</span></a>
                                                    </li>
                                                    <li class="wishlist">
                                                        <a href="#"><span>افزودن به لیست علاقه‌مندی‌ها</span></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 col-md-7">
                                        <div class="product-caption">
                                            <div class="product-tags">
                                                <a href="#">محصول کشاورزی</a>
                                                <a href="#">ارگانیک</a>
                                            </div>
                                            <h4 class="product-title">
                                                <a href="shop-single.html">توت‌فرنگی</a>
                                            </h4>
                                            <div class="price">
                                                <span><del>۲۸٫۰۰ تومان</del></span>
                                                <span>۱۷٫۰۰ تومان</span>
                                            </div>
                                            <a href="#" class="cart-btn"><i class="fas fa-shopping-bag"></i> افزودن به
                                                سبد خرید</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- پایان محصول تکی -->

                    </ul>
                </div>
                <!-- پایان نمایش لیستی محصولات -->

            </div>
        </div>
    </div>
    <!-- پایان تماس -->

    @include('site/master/footer')

    @include('site/master/footerjs')

    <script>
        $(document).ready(function() {
            $('#contactus_form').on('submit', function(e) {
                $('.sent-message').hide();
                var form=$(this)[0];
                var formData=new FormData(form);
                e.preventDefault();
                // Validate required fields
                if(!$('#name').val()||!$('#email').val()||!$('#title').val()) {
                    alert('لطفا فیلدهای ضروری را پر کنید');
                    return;
                }
                $('.loading').show();
                $('#btnsend').prop('disabled', true).text('در حال ارسال...');

                $.ajax({
                    url: '/contactus/store', // <-- point to server-side PHP script
                    dataType: 'text',  // <-- what to expect back from the PHP script, if anything
                    cache: false,
                    data: {name: $("#name").val(), email: $("#email").val(), title: $("#title").val(), body: $("#body").val()},
                    type: 'post',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        // if (response.success) {
                        $('.loading').hide();
                        $('.sent-message').show();
                        $('#contactus_form')[0].reset();

                        setTimeout(function() {
                            //$('.sent-message').hide();
                        }, 5000);
                        //  } else {
                        //    alert(response.message || 'خطا در ارسال پیام');
                        // }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        alert('خطا در ارتباط با سرور');
                    },
                    complete: function() {
                        $('#btnsend').prop('disabled', false).text('ارسال');
                    }
                });
            });
        });
    </script>
</body>

</html>