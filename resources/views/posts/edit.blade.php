@extends('layouts.AdminLTE.index')

@section('icon_page', 'plus')

@section('title', 'Add User')

@section('menu_pagina')
    <li role="presentation">
        <a href="{{ route('posts.index') }}" class="link_menu_page">
            <i class="fa fa-user"></i> Posts
        </a>
    </li>
@endsection

@section('content')

    <div class="box box-primary">
        <div class="box-body">
            <div class="row">
                <div class="col-md-12">
                    <form action="{{ route('posts.update') }}" method="post">
                        {{ csrf_field() }}>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group {{ $errors->has('title') ? 'has-error' : '' }}">
                                    <label for="nome">Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="title"
                                        required="" value="{{ $product->title }}" autofocus>
                                    @if ($errors->has('title'))
                                        <span class="help-block">
                                            <strong>{{ $errors-first('title') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group {{ $errors->has('summray') ? 'has-error' : '' }}">
                                    <label for="nome">summray</label>
                                    <input type="text" name="summray" class="form-control" placeholder="summray"
                                        required="" value="{{ $product->summary }}" autofocus>
                                    @if ($errors->has('summray'))
                                        <span class="help-block">
                                            <strong>{{ $errors-first('summray') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group {{ $errors->has('cover') ? 'has-error' : '' }}">
                                    <label>cover Image</label>
                                    <input type="file" class="form-control-file" name="cover_image">
                                    @if ($errors->has('cover_image'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('cover_image') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group {{ $errors->has('category') ? 'has-error' : '' }}">
                                    <label for="nome">category</label>
                                    <select name="category" class="form-control select2" data-placeholder="category" >
                                        <option value="{{ $product->category }}"> {{ $product->category}} </option>

                                        @foreach($categories as $category)                                   
                                                <option value="{{ $category->title }}"> {{ $category->title}} </option>
                                    @endforeach
                                    </select>
                                    @if($errors->has('category'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('category') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="form-group {{ $errors->has('content') ? 'has-error' : '' }}">
                                    <label for="nome">Content</label>
                                    <textarea type="text" name="content" class="form-control" placeholder="content" required="" value="">
                                    {{$product->content}}
                                    </textarea>
                                    @if ($errors->has('content'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('content') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>


                            <div class="col-lg-6"></div>
                            <div class="col-lg-6">
                                <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-fw fa-plus"></i>
                                    Add</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('layout_js')

    <script>
        $(function() {
            $('.select2').select2({
                "language": {
                    "noResults": function() {
                        return "Nenhum registro encontrado.";
                    }
                }
            });
        });
    </script>

@endsection
