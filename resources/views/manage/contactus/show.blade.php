@extends('manage.layouts.admin')

@section('title', 'مشاهده پیام | گلبهار')
@section('page_title', 'مشاهده پیام')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5><i class="fa-solid fa-envelope-open text-muted ms-1"></i> پیام از: {{ $contact->name }}</h5>
            <a href="{{ route('contactus.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-right me-1"></i> بازگشت</a>
        </div>
        <div class="card-body">
            <div class="mb-3 small text-muted">
                <span class="ms-3"><i class="fa-solid fa-user ms-1"></i> {{ $contact->name }}</span>
                <span class="ms-3" dir="ltr"><i class="fa-solid fa-at ms-1"></i> {{ $contact->email }}</span>
                <span class="ms-3"><i class="fa-solid fa-calendar ms-1"></i> {{ $contact->fa_date }}</span>
            </div>
            <h6 class="fw-bold mb-3">{{ $contact->title }}</h6>
            <div class="border rounded-3 p-3 bg-light" style="line-height:2;">
                {{ $contact->body }}
            </div>
        </div>
    </div>
@endsection
