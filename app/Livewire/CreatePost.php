<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use Illuminate\Support\Str;

class CreatePost extends Component
{
    public $posts, $title, $slug, $body, $post_id;
    protected $rules = [
        'title' => 'required',
        'body' => 'required',
    ];


    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    public function store(){
        $this->validate();
        Post::create([
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'body' => $this->body,
        ]);
        session()->flash('success', 'Post created successfully');
        return redirect()->route('blog.index');

    }

    public function render()
    {
        return view('livewire.create-post');
    }
}
