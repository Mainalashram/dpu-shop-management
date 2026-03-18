@extends('layouts.AdminLTE.index')

@section('icon_page', 'plus')

@section('title', 'Add User')

@section('menu_pagina')

    <li role="presentation">
        <a href="{{ route('categories.index') }}" class="link_menu_page">
            <i class="fa fa-user"></i> categories
        </a>
    </li>

@endsection

@section('content')

    <div class="box box-primary">
        <div class="box-body">
            <div class="row">
                <div class="col-md-12">
                    <form action="{{ route('categories.update') }}" method="post">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group {{ $errors->has('title') ? 'has-error' : '' }}">
                                    <label for="nome">Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="title"
                                        required="" value="{{ $category->title }}" autofocus>
                                    @if ($errors->has('title'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('title') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group {{ $errors->has('cover') ? 'has-error' : '' }}">
                                    <label>cover Image</label>
                                    <input type="file" class="form-control-file" name="cover_image" val>
                                    @if ($errors->has('cover_image'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('cover_image') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="form-group {{ $errors->has('content') ? 'has-error' : '' }}">
                                    <label for="nome">Content</label>
                                    <textarea type="text" name="content" class="form-control" placeholder="content" required="" value="{{$category->content}}">
                                    {{$category->content}}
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
