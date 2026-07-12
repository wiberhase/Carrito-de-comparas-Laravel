<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalVendedores = User::where('role', 'vendedor')->count();

        return view('admin.dashboard', compact('totalUsers', 'totalProducts', 'totalVendedores'));
    }
}