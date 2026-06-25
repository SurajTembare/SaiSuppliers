<?php

namespace App\Http\Controllers;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout()
{
    $carts = Cart::with('product')->get();

    return view(
        'website.checkout',
        compact('carts')
    );
}

public function store(Request $request)
{
    $carts = Cart::with('product')->get();

    $total = 0;

    foreach($carts as $cart)
    {
        $total +=
        $cart->product->price *
        $cart->quantity;
    }
           $order = Order::create([

        'customer_name'=>$request->customer_name,

        'mobile'=>$request->mobile,

        'address'=>$request->address,

        'total_amount'=>$total,

        'payment_method'=>$request->payment_method,

        'payment_status'=>'Pending',

        'order_status'=>'Pending'
    ]);

       foreach($carts as $cart)
    {
        OrderItem::create([

            'order_id'=>$order->id,

            'product_id'=>$cart->product_id,

            'quantity'=>$cart->quantity,

            'price'=>$cart->product->price
        ]);
    }
   Cart::truncate();

    return redirect()->route(
        'order.success'
    );
}

public function success()
{
    return view(
        'website.order_success'
    );
}

public function adminOrders()
{
    $orders = Order::latest()->get();

    return view(
        'admin.order.index',
        compact('orders')
    );
}

public function orderDetails($id)
{
    $order = Order::with(
        'items.product'
    )->findOrFail($id);

    return view(
        'admin.order.details',
        compact('order')
    );
}

public function changeStatus(Request $request,$id)
{
    $order = Order::findOrFail($id);

    $order->order_status = $request->order_status;
   

    $order->save();

    return back();
}

public function myOrders()
{
    $orders = Order::latest()->get();

    return view(
        'website.my_orders',
        compact('orders')
    );
}



public function myOrderDetails($id)
{
    $order = Order::with('items.product')
        ->findOrFail($id);

    return view(
        'website.order_details',
        compact('order')
    );
}

public function invoice($id)
{
    $order = Order::with(
        'items.product'
    )->findOrFail($id);

    return view(
        'website.invoice',
        compact('order')
    );
}

public function downloadInvoice($id)
{
    $order = Order::with('items.product')
        ->findOrFail($id);

    $pdf = Pdf::loadView(
        'website.invoice_pdf',
        compact('order')
    );

    $pdf->setPaper('a4', 'portrait');

    return $pdf->download(
        'Invoice-'.$order->id.'.pdf'
    );
}
}