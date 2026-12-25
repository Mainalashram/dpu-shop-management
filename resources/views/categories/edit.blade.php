@extends('layouts.AdminLTE.index')

@section('icon_page', 'pencil')

@section('title', 'Edit Category')

@section('menu_pagina')

    <li role="presentation">
        <a href="{{ route('categories.index') }}" class="link_menu_page">
            <i class="fa fa-tags"></i> Categories
        </a>
    </li>

@endsection

@section('content')

    @include('shop.form', ['action' => route('categories.update', $category), 'item' => $category])

@endsection
