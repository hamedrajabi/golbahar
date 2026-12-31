<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="برنج ممتاز هاشمی و صدری دم‌سیاه گل‌بهار - ۱۰۰٪ خالص، عطر اصیل شالیزارهای گیلان">
  <meta name="Keywords" content="برنج هاشمی، برنج صدری دم‌سیاه، گل بهار، برنج گیلان">
  <link rel="canonical" href="{{ url('/product/برنج') }}">
  <meta property="og:title" content="برنج ممتاز گل‌بهار" />
  <meta property="og:description" content="هاشمی و صدری دم‌سیاه — ۱۰۰٪ خالص از شالیزارهای گیلان" />
  <meta property="og:url" content="{{ url('/product/برنج') }}" />
  <meta property="og:image" content="https://golbahar.net/images/product_rice/banner.jpg" />
  <meta property="og:type" content="product" />
  <meta property="og:locale" content="fa" />
  <meta name="twitter:card" content="summary_large_image">
  <title>برنج ممتاز گل‌بهار | هاشمی و صدری</title>

  <!-- Favicons -->
  <link href="assets/img/favicon_m.png" rel="icon">
  <link href="assets/img/apple-touch-icon_m.png" rel="apple-touch-icon">
  <link href="/assets/css/font-awesome6.4.0.min.css" rel="stylesheet">

  <style>
    :root {
      --rc-green-deep: #1e3325;
      --rc-green: #2f4a38;
      --rc-cream: #f7f4ec;
      --rc-sand: #e3dccb;
      --rc-clay: #a9906b;
      --rc-gold: #b07827;
      --rc-text: #4a4f45;
      --rc-text-light: #7c8074;
    }

    body {
      background: var(--rc-cream);
      color: var(--rc-text);
    }

    nav.navbar ul.nav>li>a {
      padding: 10px 15px !important;
    }

    /* ===== سربرگ ===== */
    .rc-pagehead {
      padding: 64px 20px 46px;
      text-align: center;
      background: var(--rc-cream);
    }

    .rc-pagehead h1 {
      font-size: clamp(2.4rem, 6vw, 4.2rem);
      font-weight: 800;
      color: var(--rc-green-deep);
      letter-spacing: -1px;
      margin-bottom: 10px;
    }

    .rc-pagehead .tagline {
      color: var(--rc-clay);
      font-weight: 700;
      letter-spacing: 2px;
      font-size: 0.95rem;
      margin-bottom: 28px;
    }

    .rc-pagehead .intro {
      max-width: 700px;
      margin: 0 auto;
      font-size: 1.1rem;
      line-height: 2.2;
      color: var(--rc-text);
    }

    /* ===== بنر ===== */
    .rc-banner {
      width: 100%;
      overflow: hidden;
    }

    .rc-banner img {
      width: 100%;
      height: auto;
      display: block;
    }

    /* ===== بخش محصول ===== */
    .rc-product {
      padding: 90px 0;
      overflow: hidden;
    }

    .rc-product.tinted {
      background: #fff;
    }

    .rc-product.plain {
      background: var(--rc-cream);
    }

    .rc-product .eyebrow {
      display: inline-block;
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--rc-clay);
      margin-bottom: 14px;
    }

    .rc-product h2 {
      color: var(--rc-green-deep);
      font-weight: 800;
      font-size: clamp(1.8rem, 3.8vw, 2.8rem);
      line-height: 1.5;
      margin-bottom: 8px;
    }

    .rc-product .subtitle {
      color: var(--rc-gold);
      font-weight: 700;
      font-size: 1.05rem;
      margin-bottom: 20px;
    }

    .rc-product p {
      line-height: 2.2;
      text-align: justify;
      font-size: 1.02rem;
      margin-bottom: 16px;
    }

    /* جدول شناسنامه محصول */
    .rc-spec-table {
      width: 100%;
      border-collapse: collapse;
      background: var(--rc-cream);
      border: 1px solid var(--rc-sand);
      border-radius: 14px;
      overflow: hidden;
      margin-top: 10px;
    }

    .rc-spec-table th {
      background: var(--rc-green-deep);
      color: #fff;
      padding: 14px 18px;
      font-weight: 700;
      text-align: right;
      width: 34%;
    }

    .rc-spec-table td {
      padding: 13px 18px;
      border-bottom: 1px solid var(--rc-sand);
      color: var(--rc-text);
      line-height: 1.9;
      text-align: justify;
    }

    .rc-spec-table tr:last-child td {
      border-bottom: none;
    }

    .rc-product .rc-cta {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: var(--rc-green);
      color: #fff;
      font-weight: 700;
      padding: 15px 44px;
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 10px 26px rgba(47, 74, 56, 0.28);
      margin-top: 26px;
    }

    .rc-product .rc-cta:hover {
      background: var(--rc-green-deep);
      color: #fff;
      transform: translateY(-3px);
    }

    .rc-product .pack-wrap {
      position: relative;
      padding: 0 0 0 26px;
      height: 100%;
      display: flex;
      align-items: center;
    }

    .rc-product .pack-wrap::before {
      content: '';
      position: absolute;
      inset: 26px 0 26px 26px;
      border: 1px solid var(--rc-clay);
      pointer-events: none;
    }

    .rc-product .pack-wrap img {
      width: 100%;
      border-radius: 6px;
      position: relative;
      z-index: 1;
      box-shadow: 0 20px 55px rgba(30, 51, 37, 0.16);
      display: block;
    }

    /* ===== بخش میراث (سبز تیره) ===== */
    .rc-heritage {
      background: var(--rc-green-deep);
      color: #fff;
      padding: 100px 24px;
      position: relative;
      overflow: hidden;
    }

    .rc-heritage::before {
      content: '';
      position: absolute;
      top: -160px;
      inset-inline-start: -160px;
      width: 460px;
      height: 460px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(227, 220, 203, 0.08), transparent 70%);
    }

    .rc-heritage h2 {
      color: #fff;
      font-weight: 800;
      font-size: clamp(1.6rem, 3.2vw, 2.4rem);
      margin-bottom: 22px;
      text-align: center;
    }

    .rc-heritage p {
      max-width: 760px;
      margin: 0 auto 16px;
      line-height: 2.2;
      color: rgba(255, 255, 255, 0.88);
      text-align: justify;
      font-size: 1.05rem;
    }

    .rc-heritage .attr {
      text-align: center;
      color: var(--rc-sand);
      font-size: 0.9rem;
      letter-spacing: 2px;
      margin-top: 26px;
    }

    @media (max-width: 991px) {
      .rc-product {
        padding: 60px 0;
      }

      .rc-product .pack-wrap {
        margin-bottom: 40px;
        padding: 0 0 0 18px;
      }

      .rc-heritage {
        padding: 70px 20px;
      }

      .rc-spec-table th {
        width: 42%;
      }
    }
  </style>
  @include('site/master/header')
</head>

<body class="about-page">

  @include('site/master/headmenu')
  <!-- ===== بنر تمام‌عرض ===== -->
  <div class="rc-banner">
    <img src="/images/product_rice/banner.jpg" alt="برنج ممتاز گل‌بهار">
  </div>

  <!-- ===== سربرگ ===== -->
  <div class="rc-pagehead">
    <h1>برنج گل‌بهار</h1>
    <div class="tagline">از شالیزارهای تالش و جلگه گیلان</div>
    <p class="intro">
      هاشمی و صدری دم‌سیاه؛ دو رقم اصیل برنج گیلان که در شالیزارهای خودِ گل‌بهار کشت، با دقت صنعتی فرآوری و
      بدون حتی یک درصد اختلاط به دست شما می‌رسند.
    </p>
  </div>


  <!-- ===== برنج هاشمی ===== -->
  <section class="rc-product tinted">
    <div class="container">

      <div class="row align-items-center g-5">
        
        <div >
          <div class="row" >
            <div class="col-lg-5 order-lg-2">
              <div class="pack-wrap px-0">
                <img src="/images/product_rice/rice3.jpg" alt="شالیزارهای گیلان">
              </div>
            </div>
            <div class="col-lg-7 order-lg-1" >
              <span class="eyebrow">Golbahar Hashemi Aromatic Rice</span>
          <h2>برنج ممتاز هاشمی گل‌بهار</h2>
          <div class="subtitle">عطر سرمست‌کننده شالیزارهای گیلان؛ دانه کشیده، یکدست و ۱۰۰٪ خالص.</div>
          <p>
            برنج ممتاز هاشمی «مزرعه گل‌بهار» حاصل شالیزارهای حاصلخیز گیلان (بجارسرا) است که به شیوه سنتی با
            تلفیق دقت صنعتی فرآوری و سورت شده است. این برنج بدون اختلاط حتی یک درصد با ارقام دیگر، تضمین‌کننده
            عطر پایدار، قدکشیدگی فوق‌العاده و بافت نرم و پنبه‌ای حتی ساعت‌ها پس از پخت است.
          </p>
            </div>
          </div>
          
          <table class="rc-spec-table">
            <tbody>
              <tr>
                <th>گونه شلتوک</th>
                <td>ارقام بومی هاشمی گیلان (کشت اول)</td>
              </tr>
              <tr>
                <th>منطقه کشت</th>
                <td>شالیزارهای تالش و جلگه مرغوب گیلان</td>
              </tr>
              <tr>
                <th>درصد خلوص</th>
                <td>۱۰۰٪ خالص و یکدست (تضمین عدم اختلاط با دستگاه سورتینگ)</td>
              </tr>
              <tr>
                <th>درصد شکستگی</th>
                <td>خرده برنج زیر ۱٪</td>
              </tr>
              <tr>
                <th>عطر و طعم</th>
                <td>عطر قوی و اصیل ایرانی، طعم شیرین و بافت ماندگار نرم</td>
              </tr>
              <tr>
                <th>شناسه اصالت</th>
                <td>مجهز به QR Code جهت استعلام پارت برداشت، آنالیز بوجاری و خاستگاه مزرعه</td>
              </tr>
              <tr>
                <th>بسته‌بندی</th>
                <td>پاکت نفوذناپذیر زیپ‌دار (Aroma-Lock) چندلایه جهت حفاظت در برابر رطوبت، آفت و حفظ عطر اولیه</td>
              </tr>
              <tr>
                <th>وزن</th>
                <td>۱ کیلوگرم / ۵ کیلوگرم / ۱۰ کیلوگرم</td>
              </tr>
            </tbody>
          </table>
          <!-- <a href="/contact" class="rc-cta">
            ثبت سفارش
            <i class="fas fa-arrow-left"></i>
          </a> -->
        </div>
      </div>
    </div>
  </section>

  <!-- ===== توضیح تکمیلی هاشمی ===== -->
  <section class="rc-product plain" style="padding-top:0; padding-bottom:60px;">
    <div class="container">
      <div class="row">
        <div class="col-lg-9 mx-auto">
          <h2 style="font-size:clamp(1.5rem,3vw,2.1rem);">اصالت سفره ایرانی با عطر بی‌بدیل شالیزار</h2>
          <p>
            برنج هاشمی بی‌تردید محبوب‌ترین برنج سفره‌های ایرانی است؛ اما دستیابی به برنجی که واقعاً «هاشمی
            اصیل» باشد و با ارقام پرمحصول مخلوط نشده باشد، چالشی همیشگی است. در «مزرعه گل‌بهار»، دانه‌های
            شلتوک پس از رسیدگی کامل و خشک‌کردن تدریجی در دمای کنترل‌شده (جهت جلوگیری از بندافتادگی دانه)،
            پوست‌کنی و با مدرن‌ترین فناوری سورتینگ اپتیکال جداسازی می‌شوند. نتیجه، دانه‌هایی بلوری، بدون دانه‌های
            گچی یا شکسته و با قد عالی است.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== برنج صدری دم‌سیاه ===== -->
  <section class="rc-product tinted">
    <div class="container">
      <div class="row">
        <div class="col-lg-10 mx-auto">
          <span class="eyebrow">Golbahar Sadri Dum-Siah Rice</span>
          <h2>برنج صدری دم‌سیاه گل‌بهار</h2>
          <div class="subtitle">اشرافی‌ترین دانه برنج ایران؛ انتخابی برای مجلل‌ترین ضیافت‌ها.</div>
          <p>
            برنج صدری دم‌سیاه مزرعه گل‌بهار، نادرترین و فاخرترین واریته شالیزارهای شمال است. این برنج با دانه
            بسیار باریک، کشیده و قدکشیدگی استثنایی هنگام طبخ، اوج هنر شالیکاری سنتی ایران را به نمایش
            می‌گذارد. بافتی سبک، هضمی آسان و طعمی ملایم و دلنشین، دم‌سیاه گل‌بهار را برازنده خاص‌ترین
            میزبانی‌ها می‌سازد.
          </p>
          <table class="rc-spec-table">
            <tbody>
              <tr>
                <th>واریته</th>
                <td>صدری اصیل دم‌سیاه (بومی گیلان)</td>
              </tr>
              <tr>
                <th>خصوصیات ظاهری شلتوک</th>
                <td>ریشک مشکی‌رنگ دانه شلتوک (معیار اصالت نژادی)</td>
              </tr>
              <tr>
                <th>ویژگی پس از پخت</th>
                <td>قدکشیدگی کم‌نظیر (تا بیش از ۱۴ میلی‌متر)، دانه دانه شدن عالی و عدم چسبندگی</td>
              </tr>
              <tr>
                <th>بافت گوارشی</th>
                <td>فوق‌العاده سبک، نشاسته سبک با هضم سریع</td>
              </tr>
              <tr>
                <th>فرآوری</th>
                <td>بوجاری دوبل، سن‌زدایی نوری، بدون استفاده از مواد نگه‌دارنده شیمیایی یا واکس نشاسته</td>
              </tr>
              <tr>
                <th>بسته‌بندی</th>
                <td>پاکت کرافت پریمیوم عاجی با زیپ‌کیپ و سوپاپ تهویه، مقاوم در برابر نور و بو</td>
              </tr>
              <tr>
                <th>وزن</th>
                <td>۲ کیلوگرم / ۵ کیلوگرم</td>
              </tr>
            </tbody>
          </table>
          <!-- <a href="/contact" class="rc-cta">
            ثبت سفارش
            <i class="fas fa-arrow-left"></i>
          </a> -->
        </div>
      </div>
    </div>
  </section>

  <!-- ===== میراث کم‌یاب دم‌سیاه ===== -->
  <section class="rc-heritage">
    <h2>میراث کم‌یاب طعم؛ چرا دم‌سیاه خاص است؟</h2>
    <p>
      برنج صدری دم‌سیاه به دلیل طول دوره رشد بیشتر، حساسیت بالا به شرایط اقلیمی و عملکرد محصول کمتر در هکتار
      نسبت به سایر واریته‌ها، توسط شالیکاران کمتری کشت می‌شود. اما دانه‌های این برنج پس از دم کشیدن، جلوه‌ای
      مرواریدی و قدی کشیده دارند که در هیچ برنج دیگری تکرار نمی‌شود.
    </p>
    <p>
      چربی طبیعی این دانه مانع از خشک یا سفت شدن برنج حتی در صورت نگهداری و مصرف مجدد می‌گردد.
    </p>
    <div class="attr">از مزرعه گل‌بهار</div>
  </section>

  @include('site/master/footer')

  @include('site/master/footerjs')

</body>

</html>
