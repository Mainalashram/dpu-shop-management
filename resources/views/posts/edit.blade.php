@extends('layouts.AdminLTE.index')

@section('icon_page', 'pencil')

@section('title', 'Edit Post')

@section('menu_pagina')

    <li role="presentation">
        <a href="{{ route('posts.index') }}" class="link_menu_page">
            <i class="fa fa-newspaper-o"></i> Posts
        </a>
    </li>

@endsection

@section('content')

    @include('shop.form', ['action' => route('posts.update', $post), 'item' => $post])

@endsection
