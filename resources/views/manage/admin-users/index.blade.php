@extends('manage.layouts.admin')

@section('title', 'مدیران | گلبهار')
@section('page_title', 'مدیریت کاربران پنل')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-user-shield text-muted ms-1"></i> لیست مدیران</h5>
            <a href="{{ route('admin-users.create') }}" class="btn btn-sm btn-brand"><i class="fa-solid fa-plus me-1"></i> مدیر جدید</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr><th>#</th><th>نام کاربری</th><th>نقش</th><th>وضعیت</th><th>تاریخ ایجاد</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td class="fw-semibold">{{ $user->username }}</td>
                                <td>{{ $user->role->title ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $user->state ? 'bg-success' : 'bg-secondary' }}">{{ $user->state ? 'فعال' : 'غیرفعال' }}</span>
                                </td>
                                <td>{{ $user->createdate ?: '-' }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin-users.edit', $user) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                                    <form action="{{ route('admin-users.destroy', $user) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">کاربری ثبت نشده است.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">{{ $users->links() }}</div>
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
