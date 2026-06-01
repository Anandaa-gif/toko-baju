<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'best_sellers' => Product::where('is_best_seller', true)->count(),
            'new_arrivals' => Product::where('is_new_arrival', true)->count(),
        ];

        $productsPerCategory = Category::withCount('products')->get();

        return view('livewire.admin.dashboard', compact('stats', 'productsPerCategory'))
            ->layout('layouts.admin');
    }
}
