<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Client;
use App\Models\User;
use App\Models\Order;

use Illuminate\Http\Request;

class AdminController extends Controller
{
      public function index()
    {
        $products=Product::count();
        $users=User::count();
        $orders=Order::count();
        $delivered=Order::where('order_status', 'delivered')->count();
        
        return view('admin.index', compact('products', 'users', 'orders', 'delivered'));
    }
}
