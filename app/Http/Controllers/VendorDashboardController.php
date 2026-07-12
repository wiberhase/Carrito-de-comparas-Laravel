<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class VendorDashboardController extends Controller
{
    public function index()
    {
        $products = Product::where('user_id', auth()->id())->latest()->get();

        return view('vendor.dashboard', compact('products'));
    }
}