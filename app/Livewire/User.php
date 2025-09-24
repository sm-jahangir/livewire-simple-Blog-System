<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class User extends Component
{
    public $authNameApp;

    public function mount()
    {
        $this->authNameApp = Auth::check() ? Auth::user()->name : 'Guest';
    }

    public function render()
    {
        return view('livewire.user');
    }
}
