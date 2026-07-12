<?php

namespace App\Http\Controllers;

class OperatorOrderController extends Controller
{
    public function index()
    {
        // Ajusta esto cuando tengas el modelo Order
        return view('operator.orders');
    }
}