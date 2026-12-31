<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ورود | گلبهار</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.rtl.5.3.3.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/Vazirmatn-font-face.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome6.4.0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="login-body">

<div class="login-card">
    <div class="login-logo"><i class="fa-solid fa-seedling"></i></div>
    <h1>گلبهار | مدیریت</h1>
    <p class="login-sub">برای ادامه وارد حساب کاربری خود شوید</p>

    @if($errors->any())
        <div class="login-errors mb-3">
            <div class="alert alert-danger mb-2">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="username" class="form-label">نام کاربری</label>
            <input type="text" name="username" id="username"
                   value="{{ old('username') }}"
                   class="form-control @error('username') is-invalid @enderror"
                   placeholder="نام کاربری" autofocus>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">رمز عبور</label>
            <input type="password" name="password" id="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="رمز عبور">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="remember" value="1" id="remember"
                   class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
            <label for="remember" class="form-check-label">مرا به خاطر بسپار</label>
        </div>

        <button type="submit" class="btn btn-brand">
            <i class="fa-solid fa-right-to-bracket me-1"></i> ورود به پنل
        </button>
    </form>
</div>

</body>
</html>
