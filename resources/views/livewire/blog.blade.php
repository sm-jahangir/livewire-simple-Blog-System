<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h2 class="mb-4">Livewire Post CRUD (Bootstrap 5)</h2>
            @if (session()->has('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h2>Posts</h2>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Content</th>
                                <th width="180px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posts as $post)
                                <tr>
                                    <td>{{ $post->id }}</td>
                                    <td>{{ $post->title }}</td>
                                    <td>{{ $post->body }}</td>
                                    <td>
                                        {{-- <button class="btn btn-sm btn-warning"
                                            wire:click="edit({{ $post->id }})">Edit</button> --}}

                                        <a href="{{ route('blog.edit', $post->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="{{ route('blog.show', $post->id) }}" class="btn btn-sm btn-info">Show</a>

                                        <button class="btn btn-sm btn-danger" wire:click="delete({{ $post->id }})"
                                            onclick="return confirm('Are you sure?')">Delete</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No posts found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2>Create Post</h2>
                        <a href="{{ route('blog.create') }}" class="btn btn-sm btn-primary">Create Post Page</a>
                    </div>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                        <div class="form-group mb-3">
                            <label for="title">Title</label>
                            <input type="text" wire:model.live="title" class="form-control" id="title" name="title"
                                required>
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

                        <button type="submit" class="btn btn-{{ $isEdit ? 'info' : 'primary' }}">
                            {{ $isEdit ? 'Update' : 'Create' }}
                        </button>
                        @if ($isEdit)
                            <button type="button" wire:click="resetFields" class="btn btn-secondary">Reset</button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
