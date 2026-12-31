@extends('manage.layouts.admin')

@section('title', 'اسلایدرها | گل بهار')
@section('page_title', 'مدیریت اسلایدرها')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-sliders text-muted ms-1"></i> لیست اسلایدرها</h5>
            <a href="{{ route('sliders.create') }}" class="btn btn-sm btn-brand"><i class="fa-solid fa-plus me-1"></i> اسلایدر جدید</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr><th>#</th><th>تصویر</th><th>عنوان</th><th>لینک</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($sliders as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>
                                    @if($item->image_name)
                                        <img src="{{ asset('images/slider/' . $item->image_name) }}" class="rounded" style="width:64px;height:40px;object-fit:cover;" alt="">
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $item->title }}</td>
                                <td class="small text-truncate" style="max-width:220px;">{{ $item->link ?: '-' }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('sliders.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                                    <form action="{{ route('sliders.destroy', $item) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">اسلایدری ثبت نشده است.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">{{ $sliders->links() }}</div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('.delete-form').on('submit', function (e) {
                if (! confirm('آیا از حذف این مورد مطمئن هستید؟')) e.preventDefault();
            });
        });
    </script>
@endpush
