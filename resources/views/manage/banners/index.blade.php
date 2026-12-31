@extends('manage.layouts.admin')

@section('title', 'بنرها | گلبهار')
@section('page_title', 'مدیریت بنرها')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-image text-muted ms-1"></i> لیست بنرها</h5>
            <a href="{{ route('banners.create') }}" class="btn btn-sm btn-brand"><i class="fa-solid fa-plus me-1"></i> بنر جدید</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr><th>#</th><th>تصویر</th><th>محصول مرتبط</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($banners as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>
                                    @if($item->image)
                                        <img src="{{ asset('images/banner/' . $item->image) }}" class="rounded" style="width:80px;height:44px;object-fit:cover;" alt="">
                                    @endif
                                </td>
                                <td>{{ $item->product->title ?? 'بدون محصول' }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('banners.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                                    <form action="{{ route('banners.destroy', $item) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">بنری ثبت نشده است.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">{{ $banners->links() }}</div>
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
