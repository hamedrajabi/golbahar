@extends('manage.products.form')

@section('title', 'ویرایش محصول | گل بهار')
@php($title = 'ویرایش: ' . $product->title)
@php($action = route('products.update', $product))

