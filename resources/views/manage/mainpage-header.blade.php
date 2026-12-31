@extends('manage.layouts.admin')

@section('title', 'هدر صفحه اصلی | گلبهار')
@section('page_title', 'هدر صفحه اصلی')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-heading text-muted ms-1"></i> محتوای هدر صفحه اصلی</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('manage.mainpage_header.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">تیتر اصلی</label>
                        <input type="text" name="header_1" value="{{ old('header_1', $header->header_1 ?? '') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">متن زیر تیتر</label>
                        <input type="text" name="p_1" value="{{ old('p_1', $header->p_1 ?? '') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">متن دکمه اول</label>
                        <input type="text" name="btn_1" value="{{ old('btn_1', $header->btn_1 ?? '') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">متن دکمه دوم</label>
                        <input type="text" name="btn_2" value="{{ old('btn_2', $header->btn_2 ?? '') }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">تصویر اصلی صفحه</label>
                        @include('manage.partials.image-uploader', [
                            'folder' => 'mainpage_header',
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
