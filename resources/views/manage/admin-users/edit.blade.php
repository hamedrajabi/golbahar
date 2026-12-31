@extends('manage.admin-users.form')

@section('title', 'ویرایش مدیر | گلبهار')
@php($title = 'ویرایش مدیر: ' . $user->username)
@php($action = route('admin-users.update', $user))

