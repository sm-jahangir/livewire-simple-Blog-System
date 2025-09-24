<div class="mt-4">
    <h5>Comments</h5>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="submit">
        <div class="mb-2">
            <input type="text" wire:model="name" placeholder="Your Name" class="form-control">
            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-2">
            <textarea wire:model="body" placeholder="Write a comment..." class="form-control" rows="3"></textarea>
            @error('body') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Add Comment</button>
    </form>

    <hr>

    @forelse($comments as $comment)
        <div class="mb-2 border p-2 rounded">
            <strong>{{ $comment->name }}</strong> <small>{{ $comment->created_at->diffForHumans() }}</small>
            <p>{{ $comment->body }}</p>
        </div>
    @empty
        <p>No comments yet</p>
    @endforelse
</div>
