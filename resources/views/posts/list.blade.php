@extends('layouts.AdminLTE.index')

@section('icon_page', 'post')

@section('title', 'posts')

@section('menu_pagina')

    <li role="presentation">
        <a href="{{ route('posts.create') }}" class="link_menu_page">
            <i class="fa fa-plus"></i> Add
        </a>
    </li>

@endsection

@section('content')

    <div class="box box-primary">
        <div class="box-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table id="tabelapadrao" class="table table-condensed table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>title</th>
                                    <th>category</th>
                                    <th class="text-center">date</th>
                                    <th class="text-center">user</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($posts as $post)
                                    <tr>
                                        <td>{{ $post->title }}</td>
                                        <td>
                                            {{$post->category}}
                                        </td>
                                        <td class="text-center">{{ $post->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-center">{{ $post->user_id }}</td>
                                        <td class="text-center">

                                            <a class="btn btn-warning  btn-xs"
                                                href="{{ route('posts.edit', $post->id) }}"
                                                title="Edit {{ $post->title }}"><i class="fa fa-pencil"></i></a>
                                            <a class="btn btn-danger  btn-xs" href="#"
                                                title="Delete {{ $post->title }}" data-toggle="modal"
                                                data-target="#modal-delete-{{ $post->id }}"><i
                                                    class="fa fa-trash"></i></a>

                                        </td>
                                    </tr>
                                    <div class="modal fade" id="modal-delete-{{ $post->id }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">×</span>
                                                    </button>
                                                    <h4 class="modal-title"><i class="fa fa-warning"></i> Caution!!</h4>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Do you really want to delete ({{ $post->title }}) ?</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default pull-left"
                                                        data-dismiss="modal">Cancel</button>
                                                    <form id="delete-post" method="POST"
                                                        action="{{ route('posts.destroy', ['post' => $post->id]) }}"
                                                        class="form-inline form-delete">
                                                        @method('DELETE')
                                                        @csrf
                                                        <button
                                                            type="submit" class="btn btn-danger"><i
                                                                class="fa fa-trash" ></i> Delete</button>
                                                    </form>
                                                    {{-- <a href="{{ route('posts.destroy', $post->id) }}">a> --}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>title</th>
                                    <th>category</th>
                                    <th class="text-center">date</th>
                                    <th class="text-center">user</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="col-md-12 text-center">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>

@endsection
