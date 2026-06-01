<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = 0;
        $itemsText = "";

        foreach ($cart as $id => $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
            $itemsText .= "- {$item['name']} (x{$item['quantity']}) = Rp" . number_format($subtotal, 0, ',', '.') . "\n";
        }

        // Save order to database
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $total,
            'status' => 'pending',
            'notes' => 'Checkout via WhatsApp',
        ]);

        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        // Send email notification to admins
        $admins = \App\Models\User::where('is_admin', true)->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\NewOrderNotification($order));

        $totalText = "Rp" . number_format($total, 0, ',', '.');
        
        $message = "Halo yStore, saya ingin memesan:\n\n";
        $message .= "Order ID: #" . str_pad($order->id, 5, '0', STR_PAD_LEFT) . "\n";
        $message .= $itemsText;
        $message .= "\nTotal: " . $totalText;
        $message .= "\n\nMohon informasi selanjutnya untuk pembayaran. Terima kasih.";

        $whatsappNumberSetting = \App\Models\Setting::where('key', 'whatsapp_number')->first();
        $whatsappNumber = $whatsappNumberSetting ? $whatsappNumberSetting->value : '6281234567890';
        $url = "https://wa.me/" . $whatsappNumber . "?text=" . urlencode($message);

        // Clear cart after checkout
        session()->forget('cart');

        return redirect()->away($url);
    }
}
