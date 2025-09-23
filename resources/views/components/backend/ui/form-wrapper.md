Basic POST form

<x-backend.form.form-wrapper action="{{ route('app.tags.store') }}">
    <x-backend.form.input name="tag_name" label="Tag Name" placeholder="Enter tag" required />
    <button type="submit" class="btn btn-primary mt-3">Save Tag</button>
</x-backend.form.form-wrapper>

PUT form

<x-backend.form.form-wrapper action="{{ route('app.tags.update', $tag->id) }}" method="PUT">
    <x-backend.form.input name="tag_name" label="Tag Name" value="{{ $tag->name }}" required />
    <button type="submit" class="btn btn-success mt-3">Update Tag</button>
</x-backend.form.form-wrapper>

Form with file upload

<x-backend.form.form-wrapper action="{{ route('app.products.store') }}" enctype="multipart/form-data">
    <x-backend.form.input name="product_name" label="Product Name" required />
    <x-backend.form.file-upload name="product_images" label="Upload Images" multiple accept=".jpg,.png"/>
    <button type="submit" class="btn btn-primary mt-3">Create Product</button>
</x-backend.form.form-wrapper>
