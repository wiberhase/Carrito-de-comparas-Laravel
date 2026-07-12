<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function show()
    {
        $cart = Cart::where('user_id', auth()->id())->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('users.cart.index')->with('error', 'Tu carrito está vacío.');
        }

        return view('cash.checkout', compact('cart'));
    }

    public function pay(Request $request)
    {
        $data = $request->validate([
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'payment_method' => 'required|in:efectivo,tarjeta',
        ]);

        $cart = Cart::where('user_id', auth()->id())->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Tu carrito está vacío.');
        }

        $order = DB::transaction(function () use ($cart, $data) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'total' => $cart->total(),
                'address' => $data['address'],
                'phone' => $data['phone'],
                'payment_method' => $data['payment_method'],
                'status' => 'paid', // simulado, se marca pagado directo
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                // opcional: descontar stock
                $item->product->decrement('stock', $item->quantity);
            }

            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('cash.success', $order)->with('success', '¡Pedido realizado con éxito!');
    }

    public function success(Order $order)
    {
        return view('cash.success', compact('order'));
    }
}