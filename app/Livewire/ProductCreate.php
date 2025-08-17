<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;


class ProductCreate extends Component
{
    use WithFileUploads;
    use WithPagination;
    public $name, $price, $description, $image, $category, $status, $vendor = [], $isFeatured, $reason;
    protected $paginationTheme = 'bootstrap';
    public $categories = [];
    public function render()
    {
        $products = Product::paginate(5);

        return view('livewire.product-create', ['products' => $products]);
    }

    public function loadCategories(){
        $this->categories = Category::all();
    }



    public function submit()
    {
        sleep(3);
        $this->validate([
            'name' => 'required',
            'price' => 'required|min:5|numeric',
            'description' => 'required',
            'image' => 'required|mimes:jpg,jpeg,png,gif',
            'category' => 'required',
            'status' => 'required',
            'vendor' => 'required|array|min:1',
            'vendor.*' => 'required',
            'isFeatured' => 'required',
            'reason' => 'required',

        ]);


        $filepath = $this->image->store('products', 'public');


        $product = Product::create([
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'image' => $filepath,
            'category' => $this->category,
            'status' => $this->status,

            'vendor' => json_encode($this->vendor),
            'isFeatured' => $this->isFeatured,
            'reason' => $this->reason,
        ]);
        $this->reset();

        if ($product) {
            session()->flash('success', 'Product created successfully');
            return redirect()->route('success');
        } else {
            session()->flash('error', 'Something went wrong');
        }

    }

    public function download($path)
    {
        $url = route('product.download', ['path' => $path]); // builds /product/download/products/xxx.jpg
        $this->redirect($url); // performs a full browser redirect to the route -> triggers download
    }

    public function resetForm()
    {
        $this->reset(['name', 'price', 'description', 'image']);
    }
}
