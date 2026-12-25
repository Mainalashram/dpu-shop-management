@extends('layouts.AdminLTE.index')

@section('icon_page', 'tags')

@section('title', 'Categories')

@section('menu_pagina')

    @can('create-category')
        <li role="presentation">
            <a href="{{ route('categories.create') }}" class="link_menu_page">
                <i class="fa fa-plus"></i> Add
            </a>
        </li>
    @endcan

@endsection

@section('content')

    @include('shop.list', ['items' => $categories, 'name' => 'category', 'plural' => 'categories'])

@endsection
