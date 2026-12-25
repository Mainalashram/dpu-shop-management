@extends('layouts.AdminLTE.index')

@section('icon_page', 'plus')

@section('title', 'Add Category')

@section('menu_pagina')

    <li role="presentation">
        <a href="{{ route('categories.index') }}" class="link_menu_page">
            <i class="fa fa-tags"></i> Categories
        </a>
    </li>

@endsection

@section('content')

    @include('shop.form', ['action' => route('categories.store'), 'item' => null])

@endsection
