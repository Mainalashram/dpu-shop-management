@extends('layouts.AdminLTE.index')

@section('icon_page', 'cube')

@section('title', 'Products')

@section('menu_pagina')

    @can('create-product')
        <li role="presentation">
            <a href="{{ route('products.create') }}" class="link_menu_page">
                <i class="fa fa-plus"></i> Add
            </a>
        </li>
    @endcan

@endsection

@section('content')

    @include('shop.list', ['items' => $products, 'name' => 'product', 'plural' => 'products'])

@endsection
