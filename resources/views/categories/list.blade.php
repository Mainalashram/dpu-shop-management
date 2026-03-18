@extends('layouts.AdminLTE.index')

@section('icon_page', 'category')

@section('title', 'categories')

@section('menu_pagina')

    <li role="presentation">
        <a href="{{ route('categories.create') }}" class="link_menu_page">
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
                                    <th>ststus</th>
                                    <th class="text-center">date</th>
                                    <th class="text-center">user</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td>{{ $category->title }}</td>
                                        <td>
                                            @if ($category->status == 'active')
                                                <span class="label label-success">Active</span>
                                            @else
                                                <span class="label label-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $category->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-center">{{ $category->user_id }}</td>
                                        <td class="text-center">

                                            <a class="btn btn-warning  btn-xs"
                                                href="{{ route('categories.edit', $category->id) }}"
                                                title="Edit {{ $category->name }}"><i class="fa fa-pencil"></i></a>
                                            <a class="btn btn-danger  btn-xs" href="#"
                                                title="Delete {{ $category->name }}" data-toggle="modal"
                                                data-target="#modal-delete-{{ $category->id }}"><i
                                                    class="fa fa-trash"></i></a>

                                        </td>
                                    </tr>
                                    <div class="modal fade" id="modal-delete-{{ $category->id }}">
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
                                                    <p>Do you really want to delete ({{ $category->title }}) ?</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default pull-left"
                                                        data-dismiss="modal">Cancel</button>
                                                    <form id="delete-post" method="POST"
                                                        action="{{ route('categories.destroy', ['category' => $category->id]) }}"
                                                        class="form-inline form-delete">
                                                        @method('DELETE')
                                                        @csrf
                                                        <button
                                                            type="submit" class="btn btn-danger"><i
                                                                class="fa fa-trash" ></i> Delete</button>
                                                    </form>
                                                    {{-- <a href="{{ route('categories.destroy', $category->id) }}">a> --}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>title</th>
                                    <th>ststus</th>
                                    <th class="text-center">date</th>
                                    <th class="text-center">user</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="col-md-12 text-center">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>

@endsection
