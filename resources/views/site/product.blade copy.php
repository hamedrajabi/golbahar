<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="description" content=" ویلا جنگلی- اقامتگاه کوهستانی-محصولات ارگانیک-چای-برنج">
    <meta name=" Keywords" content=" ویلا جنگلی- اقامتگاه کوهستانی-محصولات ارگانیک-چای-برنج">
    <meta property=" og:title" content="گل بهار" />
    <meta property="og:description" content="  ویلا جنگلی- اقامتگاه کوهستانی-محصولات ارگانیک-چای-برنج "/>
    <meta property="og:url" content="https://golbahar.net" />
    <meta property="og:image:width" content="1400" />
    <meta property="og:image:height" content="585" />
    <meta property="og:image" content="https://golbahar.net/assets/img/favicon.png?w=1400&amp;h=585&amp;fit=crop" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="fa" />
    <title>گل بهار</title>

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
        /* استایل‌های جدید برای گالری محصول */
        .product-gallery {
            margin-top: 20px;
        }
        .product-gallery .thumb {
            border-radius: 15px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 3px solid transparent;
            opacity: 0.7;
        }
        .product-gallery .thumb:hover {
            opacity: 1;
            transform: scale(1.02);
        }
        .product-gallery .thumb.active {
            border-color: #28a745;
            opacity: 1;
            box-shadow: 0 0 15px rgba(40, 167, 69, 0.3);
        }
        .product-gallery .thumb img {
            width: 100%;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
        }
        .product-gallery .col-3 {
            padding: 0 5px;
        }
        .main-image-wrapper {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }
        .main-image-wrapper img {
            width: 100%;
            height: 450px;
            object-fit: cover;
            transition: all 0.4s ease;
        }
        @media (max-width: 768px) {
            .main-image-wrapper img {
                height: 300px;
            }
            .product-gallery .thumb img {
                height: 60px;
            }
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
    <div class="team-single-area default-padding" style="background-color:#f8f8f8;">
        <div class="container">
            <div class="team-content-top">
            <div class="product-more-description p-4 p-md-5" style="background:#f9fbf7; border:1px solid #e3dccb; border-radius:18px;"><!--align-center-->
                    <div class="left-info mb-md-50 mb-xs-40">
                        
                        <!-- بخش گالری محصول -->
                        <div class="main-image-wrapper">
                            <img id="mainProductImage" src="/images/product/{{$Product->image_name}}" alt="تصویر اصلی محصول">
                        </div>
                        
                        <!-- گالری تصاویر کوچک -->
                        <div class="product-gallery">
                            <div class="row">
                                 @php
                                    $items = json_decode($Product->image_other, true);
                                @endphp
                                 @if(count($items) > 1)
                                    @foreach($items as $item)
                                    <div class="col-3">
                                        <div class="thumb active" onclick="changeMainImage('/images/product/{{$item['id']}}', this)">
                                            <img src="/images/product/{{$item['id']}}" alt="تصویر ۱">
                                        </div>
                                    </div>
                                @endforeach
                               @endif
                            </div>
                        </div>
                        <!-- پایان گالری -->
                    </div>
                    <div class="right-info pl-md-15 pl-xs-15">
                        <h2 class="text-center text-md-end"> {{$Product->title}}</h2>

                        <p>
                            {!!$Product->description!!}
                        </p>

                        <!-- <ul>
                        <li>
                            <strong>ایمیل:</strong>
                            <a href="mailto:support@digital.com">support@digital.com</a>
                        </li>
                        <li>
                            <strong>تلفن:</strong>
                            <a href="tel:123-456-7890">+44-20-7328-4499</a>
                        </li>
                    </ul> -->
                        <!-- <div class="social">
                        <a class="btn circle btn-sm btn-dark animation" href="contact-us.html">با من تماس بگیرید</a>
                        <div class="share-link">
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
                                <li class="youtube">
                                    <a href="#">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div> -->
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
                                                <i class="fas fa-clock ml-1"></i> پاسخگویی: ایام هفته،از طلوع تا غروب خورشید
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
    </div>
    <!-- پایان تماس -->

    <!-- شروع توضیحات بیشتر -->
    @if(!empty(trim(strip_tags($Product->description_more ?? ''))))
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="product-more-description p-4 p-md-5"
                    style="background:#f9fbf7; border:1px solid #e3dccb; border-radius:18px;">
                    <h3 class="mb-4"
                        style="color:#1e3325; font-weight:700; font-size:1.4rem; border-bottom:2px solid #a9906b; padding-bottom:12px; display:inline-block;">
                        توضیحات بیشتر</h3>
                    <div style="line-height:2.1; color:#4a4f45; text-align:justify;">
                        {!! $Product->description_more !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    <!-- پایان توضیحات بیشتر -->

    @include('site/master/footer')

    @include('site/master/footerjs')

    <script>
         // ===== تابع تغییر تصویر اصلی محصول =====
    function changeMainImage(imageUrl, element) {
        // تغییر تصویر اصلی
        document.getElementById('mainProductImage').src = imageUrl;
        
        // حذف کلاس active از همه تصاویر کوچک
        document.querySelectorAll('.product-gallery .thumb').forEach(function(thumb) {
            thumb.classList.remove('active');
        });
        
        // افزودن کلاس active به تصویر کلیک شده
        element.classList.add('active');
    }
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