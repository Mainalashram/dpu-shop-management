@extends('layouts.AdminLTE.index')

@section('icon_page', 'plus')

@section('title', 'Add Product')

@section('menu_pagina')

    <li role="presentation">
        <a href="{{ route('products.index') }}" class="link_menu_page">
            <i class="fa fa-cube"></i> Products
        </a>
    </li>

@endsection

@section('content')

    @include('shop.form', ['action' => route('products.store'), 'item' => null])

@endsection
