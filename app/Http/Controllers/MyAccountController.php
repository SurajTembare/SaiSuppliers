<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;

class MyAccountController extends Controller
{
    public function dashboard()
    {
        return view('website.account.dashboard');
    }

   public function orders()
{
    $orders = Order::latest()->get();

    return view(
        'website.account.orders',
        compact('orders')
    );
}

    public function profile()
    {
        return view('website.account.profile');
    }

    public function address()
    {
        return view('website.account.address');
    }

    // public function shipping()
    // {
    //     return view('website.account.shipping');
    // }

//     public function shipping()
// {
//     $order = Order::latest()->first();

//     return view(
//         'website.account.shipping',
//         compact('order')
//     );
// }

    public function password()
    {
        return view('website.account.password');
    }
}