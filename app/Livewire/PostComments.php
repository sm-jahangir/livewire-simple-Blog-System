<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;

class PostComments extends Component
{
    public $post;
    public $name;
    public $body;

    protected $rules = [
        'name' => 'required|min:3',
        'body' => 'required|min:2',
    ];

    public function mount(Post $post)
    {
        $this->post = $post;
    }

    public function submit()
    {
        $this->validate();

        $this->post->comments()->create([
            'name' => $this->name,
            'body' => $this->body,
        ]);

        $this->name = '';
        $this->body = '';

        session()->flash('success', 'Comment added successfully!');
    }

    public function render()
    {
        $comments = $this->post->comments()->latest()->get();
        return view('livewire.post-comments', compact('comments'));
    }
}
