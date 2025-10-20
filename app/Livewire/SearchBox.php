<?php

namespace App\Livewire;

use Livewire\Component;

class SearchBox extends Component
{
    public $searchTerm = 'Hello. This is a Livewire Search Box';

    public function updateSearchTerm()
    {
        
    }
    public function render()
    {
        $results = $this->searchTerm;
        return view('livewire.search-box', ['results' => $results]);
    }
}
