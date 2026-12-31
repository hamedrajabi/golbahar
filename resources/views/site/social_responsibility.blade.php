<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="مسئولیت اجتماعی مزرعه گل‌بهار؛ فراتر از ترازنامه‌ها — مدرسه، تنوع زیستی، زنجیره تأمین عادلانه و سرمایه اجتماعی.">
  <meta name="keywords" content="مسئولیت اجتماعی گل بهار, توسعه پایدار, مسئولیت اجتماعی شرکتی, مزرعه گل بهار">
  <link rel="canonical" href="{{ url('/social_responsibility') }}">
  <meta property="og:title" content="مسئولیت اجتماعی | مزرعه گل‌بهار" />
  <meta property="og:description" content="مسئولیت اجتماعی مزرعه گل‌بهار؛ مدرسه، تنوع زیستی، زنجیره تأمین عادلانه و سرمایه اجتماعی." />
  <meta property="og:url" content="{{ url('/social_responsibility') }}" />
  <meta property="og:image" content="https://golbahar.net/images/nature/golbahar-animals-main.jpg" />
  <meta property="og:type" content="website" />
  <meta property="og:locale" content="fa" />
  <meta name="twitter:card" content="summary_large_image">
  <title>مسئولیت اجتماعی | مزرعه گل‌بهار</title>

  <script type="application/ld+json">{
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "گل بهار",
        "url": "https://golbahar.net"

        }</script>
  <!-- Favicons -->
  <link href="assets/img/favicon_m.png" rel="icon">
  <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  @include('site/master/header')

  <style>
    .myinfo {
      margin-top: 10px;
    }

    @media (min-width: 992px) {

      /* Styles for screens smaller than 992px */
      .myinfo {
        margin: 0;
        position: absolute;
        top: 50%;
        -ms-transform: translateY(-50%);
        transform: translateY(-50%);
      }
    }
  </style>
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">


  <style>
    /* استایل‌های مخصوص صفحه مسئولیت اجتماعی */

    /* بهبود ظاهر کلی */
    .social-content {
      line-height: 1.8;
      font-size: 18px;
      color: #444;
      text-align: justify;
    }

    /* استایل برای عنوان اصلی */
    .page-main-title {
      color: #2c3e50;
      font-weight: 700;
      margin-bottom: 2rem;
      position: relative;
      padding-bottom: 15px;
    }

    .page-main-title::after {
      content: '';
      position: absolute;
      bottom: 0;
      right: 0;
      width: 100px;
      height: 4px;
      background: linear-gradient(to left, #3498db, #2ecc71);
      border-radius: 2px;
    }

    /* استایل برای بخش‌های مختلف */
    .social-section {
      background: #ffffff;
      padding: 2rem;
      margin: 2rem 0;
      border-radius: 15px;
      /* box-shadow: 0 5px 20px rgba(0,0,0,0.08); */
      box-shadow: -2px 0px 20px 12px rgba(0, 0, 0, 0.08);
      /* border-right: 4px solid #3498db; */
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .social-section::before {
      /* content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 5px;
    height: 100%;
    background: linear-gradient(to bottom, #3498db, #2ecc71); */
    }

    .social-section:hover {
      transform: translateX(-5px);
      /*box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);*/
    }

    /* استایل برای شماره بخش */
    .section-number {
      display: inline-block;
      background: linear-gradient(135deg, #3498db, #2ecc71);
      color: white;
      width: 36px;
      height: 36px;
      text-align: center;
      line-height: 36px;
      border-radius: 50%;
      margin-left: 10px;
      font-weight: bold;
      box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
    }

    /* استایل برای نقل‌قول‌ها */
    .social-quote {
      font-style: italic;
      color: #2c3e50;
      padding: 1.5rem;
      margin: 1.5rem 0;
      background: linear-gradient(to left, #f8f9fa, #e9ecef);
      /* border-right: 4px solid #e74c3c; */
      font-size: 1.2rem;
      line-height: 1.8;
      border-radius: 10px;
      position: relative;
    }

    .social-quote::before {
      /*content: '"';
      font-size: 4rem;
      color: #e74c3c;
      opacity: 0.3;
      position: absolute;
      top: -10px;
      right: 15px;
      font-family: serif;*/
    }

    /* استایل برای عناوین بخش */
    .section-title {
      color: #2c3e50;
      font-weight: 600;
      margin-bottom: 1rem;
      font-size: 1.5rem;
    }

    /* استایل برای جداکننده */
    .social-divider {
      height: 2px;
      background: linear-gradient(to right, transparent, #3498db, transparent);
      margin: 2.5rem 0;
      border: none;
    }

    /* استایل‌های ریسپانسیو */
    @media (max-width: 768px) {
      .social-content {
        font-size: 16px;
        line-height: 1.7;
      }

      .social-section {
        padding: 1.5rem;
        margin: 1.5rem 0;
      }

      .social-quote {
        padding: 1rem;
        font-size: 1.1rem;
      }

      .page-main-title {
        font-size: 1.8rem;
      }
    }

    /* انیمیشن‌های ملایم */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .social-section {
      animation: fadeInUp 0.6s ease-out;
    }

    /* تأخیر در انیمیشن‌های مختلف */
    .social-section:nth-child(1) {
      animation-delay: 0.1s;
    }

    .social-section:nth-child(2) {
      animation-delay: 0.2s;
    }

    .social-section:nth-child(3) {
      animation-delay: 0.3s;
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

  <main class="main">

    <section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h1 class="text-center page-main-title">مسئولیت اجتماعی: فراتر از ترازنامه‌ها</h1>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 justify-content-center">
          <div class="col-lg-4 text-center">
            <img src="/images/social_responsibility/202601010635167492.jpg" class="img-fluid rounded shadow"
              alt="مسئولیت اجتماعی مسعود ندائی"
              style="max-height: 500px; object-fit: cover; margin-top: 18px;              ">
          </div>
          <div class="col-lg-8 content social-content">

            <div class="mt-md-1">

              <p class="mb-4">
                در دنیای حرفه‌ای من، عددها و گزارش‌ها حرف اول را می‌زنند؛ اما باور دارم که پشت هر ردیف مالی، نبض زندگی
                یک انسان می‌تپد. مسئولیت اجتماعی برای من یک تعهد اخلاقی است تا دانش مالی را از اتاق‌های دربسته خارج کرده
                و به سفره‌های مردم و بطن جامعه بیاورم.
              </p>

              <div class="social-section" style="    padding-bottom: 10px;">
                <h3 class="section-title">
                  <!-- <span class="section-number">۱</span> -->
                  عدالت در دانش؛ سواد مالی برای همه
                </h3>
                <div class="social-quote">
                  "اعداد نباید ترسناک باشند؛ ما آن‌ها را به زبان ساده ترجمه می‌کنیم."
                </div>
                <p>
                  تلاش من بر این است که با همگانی کردن سواد مالی و ارائه مشاوره‌های مالیاتی به کسب‌وکارهای نوپا، مسیری
                  را هموار کنم که در آن هیچ ایده‌ای به دلیل پیچیدگی‌های اداری و مالی شکست نخورد.
                </p>
              </div>


            </div>
          </div>

          <div class=" content social-content">

            <div class="mt-md-1">
              <div class="social-section">
                <h3 class="section-title">
                  <!-- <span class="section-number">۲</span> -->
                  احیای اصالت؛ حمایت از اقتصاد بومی
                </h3>
                <div class="social-quote">
                  "ریشه‌ها سرمایه‌های ما هستند؛ حمایت از اقتصاد روستا، حمایت از اصالت است."
                </div>
                <p>
                  من با ارائه مشاوره‌های تخصصی مالی و مالیاتی، به احیای باغ‌های چای، مزارع و زمین‌های پدری کمک می‌کنم.
                  هدف
                  من این است که با ایجاد اشتغال پایدار و حفظ بافت روستایی، انگیزه‌ای برای ماندن و درخشیدن جوانان در
                  زادگاهشان ایجاد کنم.
                </p>
              </div>

              <div class="social-section">
                <h3 class="section-title">
                  <!-- <span class="section-number">۳</span> -->
                  طرح حامی هوشمند؛ سرمایه‌گذاری برای فردا
                </h3>
                <div class="social-quote">
                  "دانش‌آموز امروز، مدیر فرداست."
                </div>
                <p>
                  معتقدم بزرگترین سرمایه‌گذاری، آموزش صحیح است. در قالب طرح «حامی هوشمند»، فراتر از کمک‌های سنتی، بر
                  تجهیز
                  آزمایشگاه‌ها، فراهم کردن ابزارهای آموزشی مدرن و تامین دسترسی به منابع و اکانت‌های آموزشی بین‌المللی
                  برای
                  مناطق محروم تمرکز دارم تا عدالت آموزشی محقق شود.
                </p>
              </div>
            </div>
          </div>


        </div>

      </div>

    </section><!-- /About Section -->

  </main>


  @include('site/master/footer')

  @include('site/master/footerjs')

</body>

</html>