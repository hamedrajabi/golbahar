@extends('manage.layouts.admin')

@section('title', $title . ' | گل بهار')
@section('page_title', $title)

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-sliders text-muted ms-1"></i> {{ $title }}</h5>
            <a href="{{ route('sliders.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-right me-1"></i> بازگشت</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                @csrf
                @if(isset($slider))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">عنوان *</label>
                        <input type="text" name="title" value="{{ old('title', $slider->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">لینک</label>
                        <input type="text" name="link" value="{{ old('link', $slider->link ?? '') }}" class="form-control" dir="ltr">
                    </div>
                    <div class="col-12">
                        <label class="form-label">تصویر *</label>
                        @include('manage.partials.image-uploader', [
                            'folder' => 'slider',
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
