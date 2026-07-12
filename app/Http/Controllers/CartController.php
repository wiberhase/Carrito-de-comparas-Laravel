<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);
        $cart->load('items.product');

        return view('users.cart.index', compact('cart'));
    }

    public function add(Product $product)
    {
        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);

        $item = CartItem::firstOrNew([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
        ]);

        $item->quantity = ($item->quantity ?? 0) + 1;
        $item->save();

        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function remove(CartItem $item)
    {
        $item->delete();

        return back()->with('success', 'Producto eliminado del carrito.');
    }
    public function update(Request $request, CartItem $item)
{
    $request->validate(['quantity' => 'required|integer|min:1']);

    $item->update(['quantity' => $request->quantity]);

    return back()->with('success', 'Cantidad actualizada.');
}
public function buyNow(Request $request, \App\Models\Product $product)
{
    $cart = \App\Models\Cart::firstOrCreate(['user_id' => auth()->id()]);

    $item = \App\Models\CartItem::firstOrNew([
        'cart_id' => $cart->id,
        'product_id' => $product->id,
    ]);

    $item->quantity = ($item->quantity ?? 0) + 1;
    $item->save();

    return redirect()->route('cash.checkout');
}
}