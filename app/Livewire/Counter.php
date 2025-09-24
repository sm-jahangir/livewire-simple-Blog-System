<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public $count = 0;
    public $min = 0;
    public $max = 20;

    public function increment()
    {
        if ($this->count < $this->max) {
            $this->count++;
        }
    }
    public function decrement()
    {
        if ($this->count > $this->min) {
            $this->count--;
        }
    }

    public function render()
    {
        return view('livewire.counter');
    }
}
