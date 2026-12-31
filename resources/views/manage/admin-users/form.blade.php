@extends('manage.layouts.admin')

@section('title', $title . ' | گلبهار')
@section('page_title', $title)

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-user-shield text-muted ms-1"></i> {{ $title }}</h5>
            <a href="{{ route('admin-users.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-right me-1"></i> بازگشت</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $action }}">
                @csrf
                @if(isset($user))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">نام کاربری *</label>
                        <input type="text" name="username" value="{{ old('username', $user->username ?? '') }}" class="form-control @error('username') is-invalid @enderror" dir="ltr">
                        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">رمز عبور {{ isset($user) ? '(برای تغییر، پر کنید)' : '*' }}</label>
                        <input type="password" name="password" class="form-control" dir="ltr" minlength="6">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">نقش *</label>
                        <select name="role_id" class="form-select">
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id', $user->role_id ?? 1) == $role->id ? 'selected' : '' }}>{{ $role->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label d-block">وضعیت</label>
                        <div class="form-check form-switch pt-1">
                            <input class="form-check-input" type="checkbox" name="state" id="state" value="1" {{ old('state', $user->state ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="state">فعال</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-brand"><i class="fa-solid fa-check me-1"></i> ذخیره</button>
                </div>
            </form>
        </div>
    </div>
@endsection
