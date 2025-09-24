<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use Illuminate\Support\Str;

class Blog extends Component
{
    public $posts, $title, $slug, $body, $post_id;
    public $isEdit = false;

    public function rules()
    {
        return [
            'title' => 'required',
            'slug' => 'required|unique:posts,slug,' . ($this->post_id ?? ''),
            'body' => 'required',
        ];
    }

    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }
    public function render()
    {
        $this->posts = Post::latest()->get();
        return view('livewire.blog');
    }

    public function resetFields() {
        $this->title = '';
        $this->body = '';
    }

    public function store(){
        $this->validate();
        Post::create([
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'body' => $this->body,
        ]);
        session()->flash('success', 'Post created successfully');
        $this->resetFields();
    }

    public function edit($id) {
        $post = Post::findOrFail($id);
        $this->title = $post->title;
        $this->body = $post->body;
        $this->post_id = $post->id;
        $this->isEdit = true;
    }
    public function update() {
        $this->validate();
        $post = Post::findOrFail($this->post_id);
        $post->update([
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'body' => $this->body,
        ]);
        session()->flash('success', 'Post updated successfully');
        $this->resetFields();
        $this->isEdit = false;
    }

    public function delete($id) {
        $post = Post::findOrFail($id);
        $post->delete();
        session()->flash('success', 'Post deleted successfully');
    }


}
