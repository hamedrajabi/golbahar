@extends('manage.layouts.admin')

@section('title', 'محصولات | گل بهار')
@section('page_title', 'مدیریت محصولات')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-box-open text-muted ms-1"></i> لیست محصولات</h5>
            <a href="{{ route('products.create') }}" class="btn btn-sm btn-brand"><i class="fa-solid fa-plus me-1"></i> محصول جدید</a>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="جستجو بر اساس عنوان...">
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-secondary btn-sm px-3"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>تصویر</th>
                            <th>عنوان</th>
                            <th>ترتیب</th>
                            <th>وضعیت</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>
                                    @if($item->image_name)
                                        <img src="{{ asset('images/product/' . $item->image_name) }}" class="rounded" style="width:48px;height:48px;object-fit:cover;" alt="">
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $item->title }}</td>
                                <td>{{ $item->order_id }}</td>
                                <td>
                                    <span class="badge {{ $item->state ? 'bg-success' : 'bg-secondary' }}">{{ $item->state ? 'فعال' : 'غیرفعال' }}</span>
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('products.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="ویرایش"><i class="fa-solid fa-pen"></i></a>
                                    <form action="{{ route('products.destroy', $item) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="حذف"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">محصولی ثبت نشده است.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $products->withQueryString()->links() }}
            </div>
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
