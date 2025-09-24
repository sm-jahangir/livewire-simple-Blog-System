<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use Illuminate\Support\Str;

class UpdatePost extends Component
{

    public $post_id, $title, $slug, $body;
    public $post;

    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    // load the post by ID when the component mounts
    public function mount($id)
    {
        $this->post = Post::findOrFail($id);

        $this->post_id = $this->post->id;
        $this->title   = $this->post->title;
        $this->slug    = $this->post->slug;
        $this->body    = $this->post->body;
    }

    protected $rules = [
        'title' => 'required',
        'body'  => 'required',
    ];

    public function update()
    {
        $this->validate();

        $this->post->update([
            'title' => $this->title,
            'slug'  => Str::slug($this->title),
            'body'  => $this->body,
        ]);

        session()->flash('success', 'Post updated successfully ✅');

        return redirect()->route('blog.index');
    }

    public function render()
    {
        return view('livewire.update-post');
    }

}
