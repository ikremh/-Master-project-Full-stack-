<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; 

class DashboardController extends Controller
{
    
    public function index()
    {
        if (auth()->check()) {
            $orders = Order::where('user_id', auth()->id())
                           ->withCount('items') 
                           ->latest()
                           ->get();
        } else {
            $orders = collect([]);
        }

        return view('dashboard.index', compact('orders'));
    }
}