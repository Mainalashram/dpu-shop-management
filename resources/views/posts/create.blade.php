@extends('layouts.AdminLTE.index')

@section('icon_page', 'plus')

@section('title', 'Add Post')

@section('menu_pagina')

    <li role="presentation">
        <a href="{{ route('posts.index') }}" class="link_menu_page">
            <i class="fa fa-newspaper-o"></i> Posts
        </a>
    </li>

@endsection

@section('content')

    @include('shop.form', ['action' => route('posts.store'), 'item' => null])

@endsection
