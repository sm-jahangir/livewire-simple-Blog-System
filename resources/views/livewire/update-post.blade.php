<div class="container py-4">
    <h2>Edit Post</h2>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="update">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" wire:model.live="title" class="form-control">
            @error('title') <span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group mb-3">
            <label for="slug">Slug</label>
            <input type="text" wire:model="slug" class="form-control" id="slug" name="slug"
                required>
            @error('slug')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Body</label>
            <textarea wire:model="body" class="form-control"></textarea>
            @error('body') <span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Update Post</button>
        <a href="{{ route('blog.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
