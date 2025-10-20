<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public $count = 0;
     protected $rules = [
        'count' => 'required|min:0|max:10',
    ];
    public function increment()
    {
        $this->count++;
        if($this->count > 10){
            $this->count = 10;
            session()->flash('error','Maximum count reached');
        }
    }
    public function decrement()
    {
        $this->count--;
        if($this->count < 0){
            $this->count = 0;
            session()->flash('error','Minimum count reached');
        }
    }
    public function render()
    {
        return view('livewire.counter');
    }
}
