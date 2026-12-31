@extends('manage.layouts.admin')

@section('title', $title . ' | گلبهار')
@section('page_title', $title)

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-newspaper text-muted ms-1"></i> {{ $title }}</h5>
            <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-right me-1"></i> بازگشت</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                @csrf
                @if(isset($article))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">عنوان *</label>
                        <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">شناسه دسته (اختیاری)</label>
                        <input type="number" name="category_id" value="{{ old('category_id', $article->category_id ?? 0) }}" class="form-control" min="0">
                    </div>
                    <div class="col-12">
                        <label class="form-label">متن مقاله *</label>
                        <textarea name="body" class="form-control editor @error('body') is-invalid @enderror" rows="8">{{ old('body', $article->body ?? '') }}</textarea>
                        @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">کلمات کلیدی</label>
                        <input type="text" name="key_word" value="{{ old('key_word', $article->key_word ?? '') }}" class="form-control" placeholder="با کاما جدا کنید">
                    </div>
                    <div class="col-12">
                        <label class="form-label">تصویر شاخص *</label>
                        @include('manage.partials.image-uploader', [
                            'folder' => 'article',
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
