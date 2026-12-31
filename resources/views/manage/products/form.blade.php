@extends('manage.layouts.admin')

@section('title', $title . ' | گل بهار')
@section('page_title', $title)

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-box-open text-muted ms-1"></i> {{ $title }}</h5>
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-right me-1"></i> بازگشت</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                @csrf
                @if(isset($product))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">عنوان *</label>
                        <input type="text" name="title" value="{{ old('title', $product->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ترتیب نمایش</label>
                        <input type="number" name="order_id" value="{{ old('order_id', $product->order_id ?? 1) }}" class="form-control" min="1">
                    </div>
                    <div class="col-12">
                        <label class="form-label">توضیحات کامل *</label>
                        <textarea name="description" class="form-control editor @error('description') is-invalid @enderror" rows="6">{{ old('description', $product->description ?? '') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">تصویر بنر</label>
                        <div class="form-text mb-2">در صفحه جزییات محصول، زیر عکس و توضیحات نمایش داده می‌شود. با Ajax آپلود می‌شود؛ پس قبل از ذخیره، صبر کنید آپلود تمام شود.</div>
                        @include('manage.partials.banner-uploader', [
                            'folder' => 'product',
                            'existing' => $product->banner_image ?? null,
                        ])
                        @error('banner_image')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">تصاویر (اولین تصویر، تصویر اصلی است) *</label>
                        @include('manage.partials.image-uploader', [
                            'folder' => 'product',
                            'existingImages' => $images ?? [],
                        ])
                    </div>
                    <div class="col-md-6">
                        <label class="form-label d-block">وضعیت</label>
                        <div class="form-check form-switch pt-1">
                            <input class="form-check-input" type="checkbox" name="state" id="state" value="1" {{ old('state', $product->state ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="state">فعال (نمایش در سایت)</label>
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
