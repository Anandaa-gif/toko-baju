<?php

namespace App\Livewire\Admin\Category;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Component;

class Index extends Component
{
    public $categories;
    
    // Form state
    public $categoryId;
    public $name;
    
    public $isModalOpen = false;
    public $isEditMode = false;
    public $categoryToDelete = null;

    protected $rules = [
        'name' => 'required|min:3|max:255',
    ];

    public function mount()
    {
        $this->loadCategories();
    }

    public function loadCategories()
    {
        $this->categories = Category::withCount('products')->latest()->get();
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        
        if ($id) {
            $category = Category::findOrFail($id);
            $this->categoryId = $category->id;
            $this->name = $category->name;
            $this->isEditMode = true;
        } else {
            $this->categoryId = null;
            $this->name = '';
            $this->isEditMode = false;
        }
        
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
        
        // Ensure slug uniqueness
        $count = Category::where('slug', $slug)->where('id', '!=', $this->categoryId)->count();
        if ($count > 0) {
            $slug = $slug . '-' . time();
        }

        Category::updateOrCreate(
            ['id' => $this->categoryId],
            [
                'name' => $this->name,
                'slug' => $slug
            ]
        );

        $this->loadCategories();
        $this->closeModal();
        
        $this->dispatch('toast', [
            'message' => $this->isEditMode ? 'Category updated successfully!' : 'Category created successfully!',
            'type' => 'success'
        ]);
    }

    public function confirmDelete($id)
    {
        $this->categoryToDelete = $id;
    }

    public function delete()
    {
        if ($this->categoryToDelete) {
            $category = Category::find($this->categoryToDelete);
            
            if ($category) {
                if ($category->products()->count() > 0) {
                    $this->dispatch('toast', [
                        'message' => 'Cannot delete category with products.',
                        'type' => 'error'
                    ]);
                } else {
                    $category->delete();
                    $this->loadCategories();
                    
                    $this->dispatch('toast', [
                        'message' => 'Category deleted successfully!',
                        'type' => 'success'
                    ]);
                }
            }
            
            $this->categoryToDelete = null;
        }
    }

    public function render()
    {
        return view('livewire.admin.category.index')->layout('layouts.admin');
    }
}
