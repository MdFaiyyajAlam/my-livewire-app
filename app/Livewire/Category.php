<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class Category extends Component
{


    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $categories = $this->loadCategories();
        return view('livewire.category' , ['categories' => $categories]);
    }

    public function loadCategories(){
        $categories = \App\Models\Category::paginate(5);
        return $categories;
    }
}
