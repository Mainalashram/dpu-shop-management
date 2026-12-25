{{--
    One table for categories, products and posts.
    $items: the rows of this page. $name and $plural: "product" and "products", as in the permissions and the routes.
    جدول واحد للتصنيفات والمنتجات والمقالات، ولا يظهر زر إلا لمن يملك صلاحيته
--}}
<div class="box box-primary">
    <div class="box-body">
        <div class="table-responsive">
            <table class="table table-condensed table-bordered table-hover shop-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>{{ $name === 'category' ? 'Status' : 'Category' }}</th>
                        <th class="text-center">Date</th>
                        <th class="text-center">User</th>
                        @canany(["edit-$name", "destroy-$name"])
                            <th class="text-center">Actions</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                @if ($item->cover_image)
                                    <img src="{{ asset($item->cover_image) }}" alt="">
                                @endif
                                {{ $item->title }}
                            </td>
                            <td>
                                @if ($name === 'category')
                                    <span class="label label-{{ $item->status === 'active' ? 'success' : 'danger' }}">{{ ucfirst($item->status) }}</span>
                                @else
                                    {{ optional($item->category)->title ?? 'No category' }}
                                @endif
                            </td>
                            <td class="text-center">{{ optional($item->created_at)->format('d/m/Y H:i') }}</td>
                            <td class="text-center">{{ optional($item->user)->name }}</td>
                            @canany(["edit-$name", "destroy-$name"])
                                <td class="text-center">
                                    @can("edit-$name")
                                        <a class="btn btn-warning btn-xs" href="{{ route("$plural.edit", $item) }}" title="Edit {{ $item->title }}"><i class="fa fa-pencil"></i></a>
                                    @endcan
                                    @can("destroy-$name")
                                        <a class="btn btn-danger btn-xs" href="#" title="Delete {{ $item->title }}" data-toggle="modal" data-target="#modal-delete-{{ $item->id }}"><i class="fa fa-trash"></i></a>
                                    @endcan
                                </td>
                            @endcanany
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Nothing here yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-center">
            {{ $items->links() }}
        </div>
    </div>
</div>

@can("destroy-$name")
    @foreach ($items as $item)
        <div class="modal fade" id="modal-delete-{{ $item->id }}">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                        <h4 class="modal-title"><i class="fa fa-warning"></i> Caution!!</h4>
                    </div>
                    <div class="modal-body">
                        <p>Do you really want to delete ({{ $item->title }}) ?</p>
                    </div>
                    <div class="modal-footer">
                        <form method="POST" action="{{ route("$plural.destroy", $item) }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger"><i class="fa fa-trash"></i> Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endcan
