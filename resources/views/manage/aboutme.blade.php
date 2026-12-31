@extends('manage.layouts.admin')

@section('title', 'درباره ما | گلبهار')
@section('page_title', 'مدیریت صفحه درباره ما')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-user-tie text-muted ms-1"></i> محتوای صفحه درباره ما</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('manage.aboutme.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">ستون راست *</label>
                        <textarea name="rights" class="form-control editor @error('rights') is-invalid @enderror" rows="7">{{ old('rights', $aboutme->rights ?? '') }}</textarea>
                        @error('rights')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ستون چپ *</label>
                        <textarea name="lefts" class="form-control editor @error('lefts') is-invalid @enderror" rows="7">{{ old('lefts', $aboutme->lefts ?? '') }}</textarea>
                        @error('lefts')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">تصویر</label>
                        @include('manage.partials.image-uploader', [
                            'folder' => 'aboutme',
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
