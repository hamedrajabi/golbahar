@extends('manage.layouts.admin')

@section('title', 'پیام‌های تماس | گلبهار')
@section('page_title', 'پیام‌های تماس با ما')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-envelope text-muted ms-1"></i> پیام‌های دریافتی</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr><th>#</th><th>نام</th><th>ایمیل</th><th>عنوان</th><th>تاریخ</th><th>وضعیت</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $message)
                            <tr class="{{ $message->isread ? '' : 'fw-bold' }}">
                                <td>{{ $message->id }}</td>
                                <td>{{ $message->name }}</td>
                                <td dir="ltr">{{ $message->email }}</td>
                                <td class="text-truncate" style="max-width:220px;">{{ $message->title }}</td>
                                <td>{{ $message->fa_date }}</td>
                                <td>
                                    <span class="badge {{ $message->isread ? 'bg-secondary' : 'bg-danger' }}">{{ $message->isread ? 'خوانده‌شده' : 'جدید' }}</span>
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('contactus.show', $message) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-eye"></i></a>
                                    <form action="{{ route('contactus.destroy', $message) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">پیامی دریافت نشده است.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">{{ $messages->withQueryString()->links() }}</div>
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
