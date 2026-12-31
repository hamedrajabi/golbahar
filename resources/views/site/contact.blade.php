<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <meta name="description" content="تماس با مزرعه گل‌بهار؛ آدرس، تلفن و راه‌های ارتباطی برای سفارش محصولات ارگانیک و رزرو اقامتگاه‌های بوم‌گردی.">
    <meta name="keywords" content="تماس با گل بهار, آدرس گل بهار, سفارش محصولات ارگانیک, رزرو اقامتگاه">
    <link rel="canonical" href="{{ url('/contact') }}">
    <meta property="og:title" content="تماس با ما | مزرعه گل‌بهار" />
    <meta property="og:description" content="راه‌های ارتباطی مزرعه گل‌بهار برای سفارش محصولات و رزرو اقامتگاه." />
    <meta property="og:url" content="{{ url('/contact') }}" />
    <meta property="og:image" content="https://golbahar.net/images/product_rice/banner.jpg" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="fa" />
    <meta name="twitter:card" content="summary_large_image">
    <title>تماس با ما | مزرعه گل‌بهار</title>

    <script type="application/ld+json">{
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "گل بهار",
        "url": "https://golbahar.net"

        }</script>

  @include('site/master/header')

  <style>
     nav.navbar ul.nav>li>a 
    {
      padding: 10px 15px !important;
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

    <!-- شروع مسیر راهنما 
    ============================================= -->
    <div class="breadcrumb-area text-center shadow dark-hard bg-cover text-light" style="background-image: url(assets/img/28.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h1>تماس با ما</h1>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li><a href="/"><i class="fas fa-home"></i> خانه</a></li>
        <li class="active">تماس</li>
    </ol>
</nav>
</div>
</div>
</div>
</div>
<!-- پایان مسیر راهنما -->

<!-- شروع تماس با ما 
============================================= -->
<div class="contact-area contact-page overflow-hidden bg-gray default-padding">
    <div class="sahpe-right-bottom">
        <img src="assets/img/shape/16.png" alt="تصویر یافت نشد">
    </div>
    <div class="container">
        <div class="row align-center">
            
            <div class="col-tact-stye-one col-xl-7 col-lg-7">
                <div class="contact-form-style-one mb-md-50">
                    <!-- <img src="assets/img/illustration/10.png" alt="تصویر یافت نشد"> -->
                    <h5 class="sub-title">سوالی دارید؟</h5>
                    <h2 class="heading">برای ما پیام بفرستید</h2>
                    <form action="assets/mail/contact.php" method="POST" class="contact-form contact-form">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <input class="form-control" id="name" name="name" placeholder="نام" type="text">
                                    <span class="alert-error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input class="form-control" id="email" name="email" placeholder="ایمیل*" type="email">
                                    <span class="alert-error"></span>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input class="form-control" id="phone" name="phone" placeholder="تلفن" type="text">
                                    <span class="alert-error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group comments">
                                    <textarea class="form-control" id="comments" name="comments" placeholder="پیام خود را بنویسید"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 text-center">
                                <button type="submit" name="submit" id="submit">
                                    <i class="fa fa-paper-plane"></i> ارسال 
                                </button>
                            </div>
                        </div>
                        <!-- پیام هشدار -->
                        <div class="col-lg-12 alert-notification">
                            <div id="message" class="alert-msg"></div>
                        </div>
                    </form>
                </div>
            </div>
<style>
  .contact-style-one-info li
  {
    justify-content: center;
  }
</style>
            <div class="col-tact-stye-one col-xl-5 col-lg-5 pl-80 pl-md-15 pl-xs-15">
                <div class="contact-style-one-info text-center">
                    <h2>
                    اطلاعات       
                        <span>
                        تماس 
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 150" preserveAspectRatio="none"><path d="M14.4,111.6c0,0,202.9-33.7,471.2,0c0,0-194-8.9-397.3,24.7c0,0,141.9-5.9,309.2,0" style="animation-play-state: running;"></path></svg>
                        </span>
                    </h2>
                    <p>
                       شما می توانید از طریق زیر با ما در ارتباط باشید.
                    </p>
                    <ul>
                        <li>
                            <div class="content">
                                <h5 class="title">خط تماس</h5>
                                <div style="direction: ltr;">
                                    <a href="tel:09120056720">0912 00 567 20 </a>
                                    <br>
                                    <a href="tel:09120056730">0912 00 567 30</a>
                                    <br>
                                    <a href="tel:09120056740">0912 00 567 40</a>
                                    <br>
                                    <a href="tel:09120056750">0912 00 567 50</a>
                                </div>

                              
                                
                            </div>
                        </li>
                        <li>
                            <div class="info">
                                <h5 class="title">موقعیت ما</h5>
                                <p>  گیلان، فومن، روستای پیشده </p>
                            </div>
                        </li>
                        <li>
                            <div class="info">
                                <h5 class="title">ایمیل رسمی</h5>
                                <a href="mailto:info@golbahar.net">info@golbahar.net</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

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
                    var form = $(this)[0];
                    var formData = new FormData(form);
                    e.preventDefault();
                    // Validate required fields
                    if (!$('#name').val() || !$('#email').val() || !$('#title').val()) {
                        alert('لطفا فیلدهای ضروری را پر کنید');
                        return;
                    }
                    $('.loading').show();
                    $('#btnsend').prop('disabled', true).text('در حال ارسال...');
                    
                    $.ajax({
                      url: '/contactus/store', // <-- point to server-side PHP script
                        dataType: 'text',  // <-- what to expect back from the PHP script, if anything
                        cache: false,
                        data: {name:$("#name").val(),email:$("#email").val(),title:$("#title").val(),body:$("#body").val()},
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