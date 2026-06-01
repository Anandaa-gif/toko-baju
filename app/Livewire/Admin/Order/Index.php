<?php

namespace App\Livewire\Admin\Order;

use App\Models\Order;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function mount()
    {
    }

    public function updateOrderStatus($orderId, $newStatus)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->update(['status' => $newStatus]);
            
            // Dispatch Alpine/Livewire event for the toast
            $this->dispatch('toast', [['message' => 'Status updated successfully', 'type' => 'success']]);
        }
    }

    public function render()
    {
        $orders = Order::with('user', 'items.product')->latest()->paginate(10);
        
        return view('livewire.admin.order.index', compact('orders'))
            ->layout('layouts.admin');
    }
}
