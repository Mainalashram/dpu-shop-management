@extends('layouts.AdminLTE.index')

@section('icon_page', 'product')

@section('title', 'products')

@section('menu_pagina')

    <li role="presentation">
        <a href="{{ route('products.create') }}" class="link_menu_page">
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
                                @foreach ($products as $product)
                                    <tr>
                                        <td>{{ $product->title }}</td>
                                        <td>
                                            {{$product->category}}
                                        </td>
                                        <td class="text-center">{{ $product->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-center">{{ $product->user_id }}</td>
                                        <td class="text-center">

                                            <a class="btn btn-warning  btn-xs"
                                                href="{{ route('products.edit', $product->id) }}"
                                                title="Edit {{ $product->title }}"><i class="fa fa-pencil"></i></a>
                                            <a class="btn btn-danger  btn-xs" href="#"
                                                title="Delete {{ $product->title }}" data-toggle="modal"
                                                data-target="#modal-delete-{{ $product->id }}"><i
                                                    class="fa fa-trash"></i></a>

                                        </td>
                                    </tr>
                                    <div class="modal fade" id="modal-delete-{{ $product->id }}">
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
                                                    <p>Do you really want to delete ({{ $product->title }}) ?</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default pull-left"
                                                        data-dismiss="modal">Cancel</button>
                                                    <form id="delete-post" method="POST"
                                                        action="{{ route('products.destroy', ['product' => $product->id]) }}"
                                                        class="form-inline form-delete">
                                                        @method('DELETE')
                                                        @csrf
                                                        <button
                                                            type="submit" class="btn btn-danger"><i
                                                                class="fa fa-trash" ></i> Delete</button>
                                                    </form>
                                                    {{-- <a href="{{ route('products.destroy', $product->id) }}">a> --}}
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
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>

@endsection
