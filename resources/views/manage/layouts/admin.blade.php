<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'گلبهار | مدیریت')</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.rtl.5.3.3.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/Vazirmatn-font-face.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome6.4.0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/jodit.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">

<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <span class="brand-icon"><i class="fa-solid fa-seedling"></i></span>
            <span>گلبهار | مدیریت</span>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('manage.dashboard') }}"
               class="admin-menu-link {{ request()->routeIs('manage.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i><span>داشبورد</span>
            </a>

            <div class="sidebar-group">فروشگاه</div>

            <a href="{{ route('products.index') }}"
               class="admin-menu-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="fa-solid fa-box-open"></i><span>محصولات</span>
            </a>
            <a href="{{ route('banners.index') }}"
               class="admin-menu-link {{ request()->routeIs('banners.*') ? 'active' : '' }}">
                <i class="fa-solid fa-image"></i><span>بنرها</span>
            </a>

            <div class="sidebar-group">محتوا</div>

            <a href="{{ route('articles.index') }}"
               class="admin-menu-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">
                <i class="fa-solid fa-newspaper"></i><span>مقالات</span>
            </a>
            <a href="{{ route('article-comments.index') }}"
               class="admin-menu-link {{ request()->routeIs('article-comments.*') ? 'active' : '' }}">
                <i class="fa-solid fa-comments"></i><span>نظرات مقالات</span>
            </a>
            <a href="{{ route('sliders.index') }}"
               class="admin-menu-link {{ request()->routeIs('sliders.*') ? 'active' : '' }}">
                <i class="fa-solid fa-sliders"></i><span>اسلایدرها</span>
            </a>

            <div class="sidebar-group">صفحات</div>

            <a href="{{ route('manage.aboutme') }}"
               class="admin-menu-link {{ request()->routeIs('manage.aboutme') ? 'active' : '' }}">
                <i class="fa-solid fa-user-tie"></i><span>درباره ما</span>
            </a>
            <a href="{{ route('manage.social_responsibility') }}"
               class="admin-menu-link {{ request()->routeIs('manage.social_responsibility') ? 'active' : '' }}">
                <i class="fa-solid fa-handshake"></i><span>مسئولیت اجتماعی</span>
            </a>

            <div class="sidebar-group">ارتباط</div>

            <a href="{{ route('contactus.index') }}"
               class="admin-menu-link {{ request()->routeIs('contactus.*') ? 'active' : '' }}">
                <i class="fa-solid fa-envelope"></i><span>پیام‌های تماس</span>
                @php($unread = \App\Models\ContactUs::where('isread', 0)->count())
                @if($unread)
                    <span class="menu-badge">{{ $unread }}</span>
                @endif
            </a>

            <div class="sidebar-group">تنظیمات</div>

            <a href="{{ route('manage.basevalue') }}"
               class="admin-menu-link {{ request()->routeIs('manage.basevalue') ? 'active' : '' }}">
                <i class="fa-solid fa-gear"></i><span>تنظیمات سایت</span>
            </a>
            <a href="{{ route('manage.mainpage_header') }}"
               class="admin-menu-link {{ request()->routeIs('manage.mainpage_header') ? 'active' : '' }}">
                <i class="fa-solid fa-heading"></i><span>هدر صفحه اصلی</span>
            </a>

            <div class="sidebar-group">کاربران</div>

            <a href="{{ route('admin-users.index') }}"
               class="admin-menu-link {{ request()->routeIs('admin-users.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-shield"></i><span>مدیران</span>
            </a>
            <a href="{{ route('site-users.index') }}"
               class="admin-menu-link {{ request()->routeIs('site-users.*') ? 'active' : '' }}">
                <i class="fa-solid fa-mobile"></i><span>کاربران سایت</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <i class="fa-solid fa-circle-user"></i>
                <span>{{ auth()->user()->username }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> خروج از حساب</button>
            </form>
        </div>
    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="admin-main">
        <header class="admin-topbar">
            <button type="button" class="topbar-toggle" id="sidebarToggle" aria-label="منو">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h2 class="topbar-title">@yield('page_title', 'داشبورد')</h2>
            <div class="topbar-spacer"></div>
            @yield('topbar_actions')
        </header>

        <main class="admin-content">
            @yield('content')
        </main>

        <footer class="admin-footer">
            &copy; {{ jdate()->format('Y') }} گلبهار — پنل مدیریت
        </footer>
    </div>
</div>

<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap5.3.3.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/notify.min.js') }}"></script>
<script src="{{ asset('assets/js/jodit.min.js') }}"></script>

<script>
    $(function () {
        // Sidebar toggle (offcanvas on mobile)
        $('#sidebarToggle').on('click', function () {
            $('#adminSidebar').toggleClass('open');
            $('#sidebarBackdrop').toggleClass('show');
        });
        $('#sidebarBackdrop').on('click', function () {
            $('#adminSidebar').removeClass('open');
            $('#sidebarBackdrop').removeClass('show');
        });

        // WYSIWYG editors
        $('.editor').each(function () {
            Jodit.make(this, { height: 320 });
        });

        // Flash toasts
        @if(session('success'))
        $.notify(@json(session('success')), { className: 'success', position: 'bottom left', autoHideDelay: 5000 });
        @endif
        @if(session('error'))
        $.notify(@json(session('error')), { className: 'error', position: 'bottom left', autoHideDelay: 6000 });
        @endif
    });
</script>

@stack('scripts')

</body>
</html>
