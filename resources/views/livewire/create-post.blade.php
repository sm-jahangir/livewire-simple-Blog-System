<div class="container card">

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Create Post</h2>
            <a href="{{ route('blog.create') }}" class="btn btn-sm btn-primary">Create Post</a>
        </div>
    </div>
    <div class="card-body">
        <form wire:submit.prevent="store">
            <div class="form-group mb-3">
                <label for="title">Title</label>
                <input type="text" wire:model.live="title" class="form-control" id="title" name="title" required>
                @error('title')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="slug">Slug</label>
                <input type="text" wire:model="slug" class="form-control" id="slug" name="slug"
                    required>
                @error('slug')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="body">Body</label>
                <textarea wire:model="body" class="form-control" id="body" name="body" rows="4" required></textarea>
                @error('body')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Create
            </button>
        </form>
    </div>
</div>
