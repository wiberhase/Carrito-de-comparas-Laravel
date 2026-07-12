<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dashboard', compact('products'));
    }
    public function show(Product $product)
{
    $related = Product::where('id', '!=', $product->id)->inRandomOrder()->limit(4)->get();

    return view('products.show', compact('product', 'related'));
}
}