@extends('manage.layouts.admin')

@section('title', $pageTitle . ' | گلبهار')
@section('page_title', $pageTitle)

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="{{ $icon }} text-muted ms-1"></i> {{ $pageTitle }}</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                @csrf

                @hasSection('extra_fields')
                    @yield('extra_fields')
                @endif

                @yield('form_fields')

                <div class="row g-3 mt-0">
                    @unlessisset($noImage)
                    <div class="col-12">
                        <label class="form-label">{{ $imageLabel ?? 'تصویر' }}</label>
                        @include('manage.partials.image-uploader', [
                            'folder' => $folder,
                            'existingImages' => $images ?? [],
                        ])
                    </div>
                    @endunless
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-brand"><i class="fa-solid fa-check me-1"></i> ذخیره</button>
                </div>
            </form>
        </div>
    </div>
@endsection
