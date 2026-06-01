<?php

namespace App\Livewire\Admin\Product;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithPagination;
    use WithFileUploads;

    // Form state
    public $productId;
    public $name;
    public $description;
    public $price;
    public $category_id;
    public $image_url;
    public $new_image;
    public $is_best_seller = false;
    public $is_new_arrival = false;
    
    public $isModalOpen = false;
    public $isEditMode = false;
    public $productToDelete = null;

    protected $rules = [
        'name' => 'required|min:3|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|exists:categories,id',
        'image_url' => 'nullable|string',
        'new_image' => 'nullable|image|max:2048', // 2MB Max
        'is_best_seller' => 'boolean',
        'is_new_arrival' => 'boolean',
    ];

    public function openModal($id = null)
    {
        $this->resetValidation();
        
        if ($id) {
            $product = Product::findOrFail($id);
            $this->productId = $product->id;
            $this->name = $product->name;
            $this->description = $product->description;
            $this->price = $product->price;
            $this->category_id = $product->category_id;
            $this->image_url = $product->image_url;
            $this->is_best_seller = $product->is_best_seller;
            $this->is_new_arrival = $product->is_new_arrival;
            $this->isEditMode = true;
        } else {
            $this->productId = null;
            $this->name = '';
            $this->description = '';
            $this->price = '';
            $this->category_id = '';
            $this->image_url = '';
            $this->is_best_seller = false;
            $this->is_new_arrival = false;
            $this->isEditMode = false;
        }
        
        $this->new_image = null;
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function save()
    {
        $this->validate();

        $slug = Str::slug($this->name);
        $count = Product::where('slug', $slug)->where('id', '!=', $this->productId)->count();
        if ($count > 0) {
            $slug = $slug . '-' . time();
        }

        $imagePath = $this->image_url;

        if ($this->new_image) {
            // Delete old image if it was a file upload
            if ($this->isEditMode && $this->image_url && !Str::startsWith($this->image_url, 'http')) {
                Storage::disk('public')->delete($this->image_url);
            }
            $imagePath = $this->new_image->store('products', 'public');
        }

        Product::updateOrCreate(
            ['id' => $this->productId],
            [
                'name' => $this->name,
                'slug' => $slug,
                'description' => $this->description,
                'price' => $this->price,
                'category_id' => $this->category_id,
                'image_url' => $imagePath,
                'is_best_seller' => $this->is_best_seller,
                'is_new_arrival' => $this->is_new_arrival,
            ]
        );

        $this->closeModal();
        
        $this->dispatch('toast', [
            'message' => $this->isEditMode ? 'Product updated successfully!' : 'Product created successfully!',
            'type' => 'success'
        ]);
    }

    public function confirmDelete($id)
    {
        $this->productToDelete = $id;
    }

    public function delete()
    {
        if ($this->productToDelete) {
            $product = Product::find($this->productToDelete);
            
            if ($product) {
                if ($product->image_url && !Str::startsWith($product->image_url, 'http')) {
                    Storage::disk('public')->delete($product->image_url);
                }
                
                $product->delete();
                
                $this->dispatch('toast', [
                    'message' => 'Product deleted successfully!',
                    'type' => 'success'
                ]);
            }
            
            $this->productToDelete = null;
        }
    }

    public function render()
    {
        $products = Product::with('category')->latest()->paginate(10);
        $categories = Category::all();

        return view('livewire.admin.product.index', [
            'products' => $products,
            'categories' => $categories,
        ])->layout('layouts.admin');
    }
}
