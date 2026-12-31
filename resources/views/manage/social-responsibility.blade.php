@extends('manage.layouts.admin')

@section('title', 'مسئولیت اجتماعی | گلبهار')
@section('page_title', 'مدیریت صفحه مسئولیت اجتماعی')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-handshake text-muted ms-1"></i> محتوای مسئولیت اجتماعی</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('manage.social_responsibility.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">تیتر *</label>
                        <input type="text" name="h2" value="{{ old('h2', $social->h2 ?? '') }}" class="form-control @error('h2') is-invalid @enderror">
                        @error('h2')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">متن *</label>
                        <textarea name="p" class="form-control editor @error('p') is-invalid @enderror" rows="7">{{ old('p', $social->p ?? '') }}</textarea>
                        @error('p')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">تصویر</label>
                        @include('manage.partials.image-uploader', [
                            'folder' => 'social',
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
