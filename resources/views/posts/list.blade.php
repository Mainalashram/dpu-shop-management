@extends('layouts.AdminLTE.index')

@section('icon_page', 'newspaper-o')

@section('title', 'Posts')

@section('menu_pagina')

    @can('create-post')
        <li role="presentation">
            <a href="{{ route('posts.create') }}" class="link_menu_page">
                <i class="fa fa-plus"></i> Add
            </a>
        </li>
    @endcan

@endsection

@section('content')

    @include('shop.list', ['items' => $posts, 'name' => 'post', 'plural' => 'posts'])

@endsection
