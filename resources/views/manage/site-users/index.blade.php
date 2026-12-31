@extends('manage.layouts.admin')

@section('title', 'کاربران سایت | گل بهار')
@section('page_title', 'کاربران سایت')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-mobile text-muted ms-1"></i> لیست کاربران سایت</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="جستجو بر اساس نام یا ایمیل...">
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-secondary btn-sm px-3"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr><th>#</th><th>شناسه کاربر</th><th>نام</th><th>ایمیل</th><th>تاریخ ثبت</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($siteUsers as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td dir="ltr">{{ $user->user_id }}</td>
                                <td>{{ $user->firstname ?: ($user->username ?: '-') }}</td>
                                <td dir="ltr">{{ $user->email ?: '-' }}</td>
                                <td>{{ $user->create_date }}</td>
                                <td>
                                    <form action="{{ route('site-users.destroy', $user) }}" method="POST" class="d-inline delete-form">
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
            <div class="d-flex justify-content-center mt-3">{{ $siteUsers->withQueryString()->links() }}</div>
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
