<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"  dir="rtl" lang="fa-IR">


<head>
@php
                        $Basevalue = App\Models\Basevalue::all();
                        $Basevalue = $Basevalue[0];
                    @endphp
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="{{$Page_Construction->description_seo}}">
    <meta name="Keywords" content="{{$Page_Construction->keywords}}">
    <meta property="og:title" content="{{$Page_Construction->page_title_seo}}" />
    <meta property="og:description" content="{{$Page_Construction->description_seo}}"/>
    <title>{{$Page_Construction->page_title_seo}} </title>
    
    

    @include('site/master/header')




</head>

<body>



        @include('site/master/headmenu')


    <main>
    <section class="page-header" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('/images/page_construction/{{$Page_Construction->image_name}}'); background-size: cover; background-position: center; color: white;">
            <div class="container">
                <h1 style="color: white;">{{$Page_Construction->title}}</h1>
                <p style="color: rgba(255, 255, 255, 0.9);">{{$Page_Construction->p1}}</p>
                <p style="color: rgba(255, 255, 255, 0.9);">{{$Page_Construction->p2}}</p>
            </div>
        </section>

        <section class="section-lg">
            <div class="container">
                <div class="section-header">
                    <h2>خدمات ما</h2>
                    <p>ارائه دهنده خدمات جامع و تخصصی در زمینه ساخت و ساز.</p>
                </div>
                <div class="grid grid-2">
                @foreach ($Construction_Services as $item)
                <div class="card fade-in">
                        <div class="card-content">
                            <h3><i class="fas fa-building"></i> {{$item->title}}</h3>
                            <p>{{$item->short_description}}</p>
                        </div>
                    </div>
                @endforeach
                  

                </div>
            </div>
        </section>

        <section class="section-lg">
            <div class="container">
                <div class="section-header">
                    <h2>پروژه‌های ما</h2>
                    <p>نمونه‌ای از پروژه‌های موفق و برجسته مهر ویلا.</p>
                </div>
                <div class="grid grid-3">
                @foreach ($Projects as $Project)
                    <div class="card fade-in">
                        <img src="images/project/{{$Project->image_name}}" alt="{{$Project->title}}" class="card-image">
                        <div class="card-content">
                            <h3>{{$Project->title}}</h3>
                            <p> {!! nl2br(e($Project->short_description)) !!}</p>
                           
                            <a href="#" class="btn btn-outline btn-small mt-md">مشاهده جزئیات</a>
                        </div>
                    </div>
                @endforeach
                    <!-- <div class="card fade-in">
                        <img src="images/project1.jpg" alt="پروژه ویلایی ساحلی" class="card-image">
                        <div class="card-content">
                            <h3>پروژه ویلایی ساحلی</h3>
                            <p>موقعیت: منطقه آزاد انزلی</p>
                            <p>متراژ: 300 متر مربع</p>
                            <a href="#" class="btn btn-outline btn-small mt-md">مشاهده جزئیات</a>
                        </div>
                    </div>
                    <div class="card fade-in">
                        <img src="images/project2.jpg" alt="مجتمع مسکونی گلسار" class="card-image">
                        <div class="card-content">
                            <h3>مجتمع مسکونی گلسار</h3>
                            <p>موقعیت: رشت</p>
                            <p>تعداد واحد: 12</p>
                            <a href="#" class="btn btn-outline btn-small mt-md">مشاهده جزئیات</a>
                        </div>
                    </div>
                    <div class="card fade-in">
                        <img src="images/project3.jpg" alt="بازسازی عمارت قدیمی" class="card-image">
                        <div class="card-content">
                            <h3>بازسازی عمارت قدیمی</h3>
                            <p>موقعیت: لاهیجان</p>
                            <p>نوع کاربری: اقامتی</p>
                            <a href="#" class="btn btn-outline btn-small mt-md">مشاهده جزئیات</a>
                        </div>
                    </div> -->
                </div>
                <div class="text-center mt-2xl">
                    <a href="#" class="btn btn-primary btn-large">مشاهده تمام پروژه‌ها (به زودی)</a>
                </div>
            </div>
        </section>

        <section class="section-lg bg-gray-100">
            <div class="container text-center">
                <div class="section-header">
                    <h2>دعوت به سرمایه‌گذاری</h2>
                    <p>فرصت‌های بی‌نظیر سرمایه‌گذاری در پروژه‌های ساختمانی شمال کشور را از دست ندهید.</p>
                </div>
                <a href="/contact" class="btn btn-primary btn-large">تماس با ما</a>
            </div>
        </section>    
    </main>

        @include('site/master/footer')



    @include('site/master/footerjs')
</body>


</html>     