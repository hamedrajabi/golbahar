@extends('manage.layouts.admin')

@section('title', 'داشبورد | گلبهار')
@section('page_title', 'داشبورد')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl">
            <div class="stat-card">
                <div class="stat-icon badge-brand"><i class="fa-solid fa-box-open"></i></div>
                <div>
                    <div class="stat-value">{{ $stats['active_products'] }}</div>
                    <div class="stat-label">محصولات فعال</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="stat-card">
                <div class="stat-icon badge-brand"><i class="fa-solid fa-newspaper"></i></div>
                <div>
                    <div class="stat-value">{{ $stats['articles'] }}</div>
                    <div class="stat-label">مقالات</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="stat-card">
                <div class="stat-icon badge-brand"><i class="fa-solid fa-image"></i></div>
                <div>
                    <div class="stat-value">{{ $stats['site_users'] }}</div>
                    <div class="stat-label">کاربران سایت</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="stat-card">
                <div class="stat-icon badge-warning"><i class="fa-solid fa-comments"></i></div>
                <div>
                    <div class="stat-value">{{ $stats['pending_comments'] }}</div>
                    <div class="stat-label">نظرات در انتظار</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="stat-card">
                <div class="stat-icon badge-danger"><i class="fa-solid fa-envelope"></i></div>
                <div>
                    <div class="stat-value">{{ $stats['unread_messages'] }}</div>
                    <div class="stat-label">پیام‌های خوانده‌نشده</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fa-solid fa-envelope text-muted ms-1"></i> آخرین پیام‌ها</h5>
                    <a href="{{ route('contactus.index') }}" class="btn btn-sm btn-outline-brand">مشاهده همه</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>نام</th>
                                <th>موضوع</th>
                                <th>تاریخ</th>
                                <th>وضعیت</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($latestMessages as $message)
                                <tr>
                                    <td>{{ $message->name }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($message->title, 35) }}</td>
                                    <td>{{ $message->fa_date }}</td>
                                    <td>
                                        @if($message->isread)
                                            <span class="badge badge-secondary">خوانده‌شده</span>
                                        @else
                                            <span class="badge badge-warning">جدید</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">پیامی ثبت نشده است.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fa-solid fa-box-open text-muted ms-1"></i> آخرین محصولات</h5>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-brand">مشاهده همه</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>تصویر</th>
                                <th>عنوان</th>
                                <th>وضعیت</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($latestProducts as $product)
                                <tr>
                                    <td>
                                        @if($product->image_name)
                                            <img src="{{ asset('images/product/' . $product->image_name) }}" class="thumb" alt="">
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->title }}</td>
                                    <td>
                                        @if($product->state)
                                            <span class="badge badge-success">فعال</span>
                                        @else
                                            <span class="badge badge-secondary">غیرفعال</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">محصولی ثبت نشده است.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
