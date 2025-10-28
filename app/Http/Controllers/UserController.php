<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; 

class UserController extends Controller
{
    
    public function showOrdersList()
    {
        $orders = Order::where('user_id', auth()->id())
                       ->orderBy('order_date', 'desc')
                       ->get();

        return view('user.orders_list', compact('orders')); 
    }

 
    public function showOrderDetails(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403); 
        }

        return view('user.order_details', compact('order'));
    }
}
