@extends('manage.layouts.admin')

@section('title', 'تنظیمات سایت | گلبهار')
@section('page_title', 'تنظیمات عمومی سایت')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-gear text-muted ms-1"></i> نام سایت و اطلاعات تماس</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('manage.basevalue.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">عنوان سایت *</label>
                        <input type="text" name="title" value="{{ old('title', $basevalue->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">آدرس</label>
                        <input type="text" name="address" value="{{ old('address', $basevalue->address ?? '') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">تلفن</label>
                        <input type="text" name="tel" value="{{ old('tel', $basevalue->tel ?? '') }}" class="form-control" dir="ltr">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ایمیل</label>
                        <input type="email" name="email" value="{{ old('email', $basevalue->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" dir="ltr">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">لوگو / تصویر سایت</label>
                        @include('manage.partials.image-uploader', [
                            'folder' => 'basevalue',
                            'existingImages' => $images ?? [],
                        ])
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-brand"><i class="fa-solid fa-check me-1"></i> ذخیره</button>
                </div>
            </form>
        </div>
    </div>
@endsection
