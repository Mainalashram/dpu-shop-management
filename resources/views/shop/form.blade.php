{{--
    One form for categories, products and posts, to add and to edit.
    $action: the address that saves it. $item: the row to edit, or null to add one. $categories: missing on the page of a category.
    نموذج واحد للتصنيفات والمنتجات والمقالات، للإضافة وللتعديل
--}}
<div class="box box-primary">
    <div class="box-body">
        <form action="{{ $action }}" method="post" enctype="multipart/form-data">
            @csrf
            @if ($item)
                @method('PUT')
            @endif

            <div class="form-group {{ $errors->has('title') ? 'has-error' : '' }}">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" class="form-control" maxlength="255" required autofocus
                    value="{{ old('title', optional($item)->title) }}">
                @error('title')
                    <span class="help-block"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            @isset($categories)
                <div class="form-group {{ $errors->has('summary') ? 'has-error' : '' }}">
                    <label for="summary">Summary</label>
                    <input type="text" name="summary" id="summary" class="form-control" maxlength="255" required
                        value="{{ old('summary', optional($item)->summary) }}">
                    @error('summary')
                        <span class="help-block"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('category_id') ? 'has-error' : '' }}">
                    <label for="category_id">Category</label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        <option value="">Choose a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @if (old('category_id', optional($item)->category_id) == $category->id) selected @endif>{{ $category->title }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="help-block"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            @endisset

            <div class="form-group {{ $errors->has('content') ? 'has-error' : '' }}">
                <label for="content">Content</label>
                <textarea name="content" id="content" class="form-control" rows="6" required>{{ old('content', optional($item)->content) }}</textarea>
                @error('content')
                    <span class="help-block"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="form-group {{ $errors->has('cover_image') ? 'has-error' : '' }}">
                <label for="cover_image">Cover Image</label>
                @if (optional($item)->cover_image)
                    <p><img src="{{ asset($item->cover_image) }}" alt="Current cover image" style="max-height: 120px;"></p>
                @endif
                <input type="file" name="cover_image" id="cover_image" accept="image/jpeg,image/png,image/gif,image/webp">
                @error('cover_image')
                    <span class="help-block"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary pull-right">
                <i class="fa fa-fw fa-{{ $item ? 'save' : 'plus' }}"></i> {{ $item ? 'Save' : 'Add' }}
            </button>
        </form>
    </div>
</div>
