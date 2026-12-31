@extends('manage.layouts.admin')

@section('title', $title . ' | گلبهار')
@section('page_title', $title)

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-image text-muted ms-1"></i> {{ $title }}</h5>
            <a href="{{ route('banners.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-right me-1"></i> بازگشت</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                @csrf
                @if(isset($banner))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">محصول مرتبط</label>
                        <select name="product_id" class="form-select">
                            <option value="0">بدون محصول</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id', $banner->product_id ?? 0) == $product->id ? 'selected' : '' }}>{{ $product->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">تصویر بنر *</label>
                        @include('manage.partials.image-uploader', [
                            'folder' => 'banner',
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
