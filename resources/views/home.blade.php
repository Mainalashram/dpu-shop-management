@extends('layouts.AdminLTE.index')

@section('icon_page', 'dashboard')

@section('title', 'Dashboard ')

@section('content')

    {{--
        The real numbers of the shop. Each part appears only for an account that may open the page behind it.
        أعداد المتجر الحقيقية، ولا يظهر جزء إلا لحساب يحق له فتح صفحته
    --}}
    <div class="row">
        @can('show-product')
            @include('shop.count', ['number' => $products, 'label' => 'Products', 'color' => 'aqua', 'icon' => 'cube', 'link' => route('products.index')])
        @endcan
        @can('show-category')
            @include('shop.count', ['number' => $categories, 'label' => 'Categories', 'color' => 'green', 'icon' => 'tags', 'link' => route('categories.index')])
        @endcan
        @can('show-post')
            @include('shop.count', ['number' => $posts, 'label' => 'Posts', 'color' => 'yellow', 'icon' => 'newspaper-o', 'link' => route('posts.index')])
        @endcan
        @can('show-user')
            @include('shop.count', ['number' => $users, 'label' => 'Users', 'color' => 'red', 'icon' => 'users', 'link' => route('user')])
        @endcan
    </div>

    @canany(['show-product', 'show-category', 'show-post', 'show-user'])
        <div class="row">
            @can('show-product')
                <div class="col-md-7">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Latest Products</h3>
                        </div>
                        <div class="box-body">
                            <ul class="products-list product-list-in-box shop-latest">
                                @forelse ($latestProducts as $product)
                                    <li class="item">
                                        <div class="product-img">
                                            <img src="{{ asset($product->cover_image ?? 'img/config/nopic.png') }}" alt="">
                                        </div>
                                        <div class="product-info">
                                            <span class="product-title">{{ $product->title }}</span>
                                            <span class="label label-info pull-right">{{ optional($product->category)->title ?? 'No category' }}</span>
                                            <span class="product-description">{{ $product->summary }}</span>
                                        </div>
                                    </li>
                                @empty
                                    <li class="item text-center text-muted">Nothing here yet.</li>
                                @endforelse
                            </ul>
                        </div>
                        <div class="box-footer text-center">
                            <a href="{{ route('products.index') }}">All products</a>
                        </div>
                    </div>
                </div>
            @endcan

            <div class="col-md-5">
                @can('show-category')
                    <div class="box box-success">
                        <div class="box-header with-border">
                            <h3 class="box-title">Products by Category</h3>
                        </div>
                        <div class="box-body">
                            @forelse ($biggestCategories as $category)
                                <div class="progress-group">
                                    <span class="progress-text">{{ $category->title }}</span>
                                    <span class="progress-number"><b>{{ $category->products_count }}</b>/{{ $products }}</span>
                                    <div class="progress sm">
                                        <div class="progress-bar progress-bar-green" style="width: {{ $products ? round($category->products_count / $products * 100) : 0 }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-muted">Nothing here yet.</p>
                            @endforelse
                        </div>
                    </div>
                @endcan

                @can('show-post')
                    <div class="box box-warning">
                        <div class="box-header with-border">
                            <h3 class="box-title">Latest Posts</h3>
                        </div>
                        <div class="box-body">
                            <ul class="nav nav-stacked shop-posts">
                                @forelse ($latestPosts as $post)
                                    <li>{{ $post->title }} <span class="text-muted pull-right">{{ optional($post->created_at)->format('d/m/Y') }}</span></li>
                                @empty
                                    <li class="text-center text-muted">Nothing here yet.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                @endcan
            </div>
        </div>
    @else
        <div class="callout callout-info">
            <h4>Welcome, {{ Auth::user()->name }}</h4>
            <p>Your account has no role yet, so there is nothing to show. Ask an administrator to give you one.</p>
        </div>
    @endcanany

@endsection
