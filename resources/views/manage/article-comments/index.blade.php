@extends('manage.layouts.admin')

@section('title', 'نظرات مقالات | گلبهار')
@section('page_title', 'مدیریت نظرات مقالات')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-comments text-muted ms-1"></i> لیست نظرات</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr><th>#</th><th>مقاله</th><th>نویسنده</th><th>متن</th><th>تاریخ</th><th>وضعیت</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($comments as $comment)
                            <tr>
                                <td>{{ $comment->id }}</td>
                                <td class="fw-semibold">{{ $comment->article->title ?? '-' }}</td>
                                <td>{{ $comment->name }}</td>
                                <td class="small text-truncate" style="max-width:280px;">{{ \Illuminate\Support\Str::limit(strip_tags($comment->body), 80) }}</td>
                                <td>{{ $comment->fa_date }}</td>
                                <td>
                                    <span class="badge {{ $comment->active ? 'bg-success' : 'bg-warning text-dark' }}">{{ $comment->active ? 'تأییدشده' : 'در انتظار' }}</span>
                                </td>
                                <td class="text-nowrap">
                                    <form action="{{ route('article-comments.toggle', $comment) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-secondary" title="{{ $comment->active ? 'رد تأیید' : 'تأیید' }}">
                                            <i class="fa-solid {{ $comment->active ? 'fa-xmark' : 'fa-check' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('article-comments.destroy', $comment) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">نظری ثبت نشده است.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">{{ $comments->withQueryString()->links() }}</div>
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
