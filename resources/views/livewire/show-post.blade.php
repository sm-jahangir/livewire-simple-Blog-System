<div class="container">
    {{-- Knowing others is intelligence; knowing yourself is true wisdom. --}}
    <h1>{{ $post->title }}</h1>
    <p>{{ $post->body }}</p>
    <a href="{{ route('blog.index') }}" class="btn btn-sm btn-primary">Back to index</a>

    <livewire:post-comments :post="$post" />
</div>
