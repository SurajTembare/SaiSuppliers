<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingAddress;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // ===========================
    // Checkout
    // ===========================
    public function checkout()
    {
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $addresses = ShippingAddress::where('user_id', Auth::id())
            ->orderByDesc('is_default')
            ->get();

        return view('website.checkout', compact('carts', 'addresses'));
    }

    // ===========================
    // Place Order
    // ===========================
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address_id' => 'required|exists:shipping_addresses,id',
            'payment_method' => 'required',
        ]);

        $shipping = ShippingAddress::where('id', $request->shipping_address_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($carts->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        $total = 0;

        foreach ($carts as $cart) {

            $total += $cart->product->price * $cart->quantity;

        }

        // Create Order
        $order = Order::create([

            'user_id' => Auth::id(),

            'customer_name' => $shipping->name,

            'mobile' => $shipping->mobile,

            'address' => $shipping->address . ', ' .
                         $shipping->taluka . ', ' .
                         $shipping->district . ', ' .
                         $shipping->state . ' - ' .
                         $shipping->pincode,

            'total_amount' => $total,

            'payment_method' => $request->payment_method,

            'payment_status' => 'Pending',

            'order_status' => 'Pending',

        ]);

        // Save Order Items
        foreach ($carts as $cart) {

            OrderItem::create([

                'order_id' => $order->id,

                'product_id' => $cart->product_id,

                'quantity' => $cart->quantity,

                'price' => $cart->product->price,

            ]);

        }

        // Clear Current User Cart
        Cart::where('user_id', Auth::id())->delete();

        return redirect()
            ->route('order.success')
            ->with('success', 'Order placed successfully.');
    }

    // ===========================
    // Success
    // ===========================
    public function success()
    {
        return view('website.order_success');
    }

    // ===========================
    // Admin Orders
    // ===========================
    public function adminOrders()
    {
        $orders = Order::with('user')
            ->latest()
            ->get();

        return view('admin.order.index', compact('orders'));
    }

    // ===========================
    // Admin Order Details
    // ===========================
    public function orderDetails($id)
    {
        $order = Order::with('user', 'items.product')
            ->findOrFail($id);

        return view('admin.order.details', compact('order'));
    }

    // ===========================
    // Change Status
    // ===========================
    public function changeStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required'
        ]);

        $order = Order::findOrFail($id);

        $order->order_status = $request->order_status;

        $order->save();

        return back()->with('success', 'Order status updated successfully.');
    }

    // ===========================
    // My Orders
    // ===========================
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('website.my_orders', compact('orders'));
    }

    // ===========================
    // My Order Details
    // ===========================
    public function myOrderDetails($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->findOrFail($id);

        return view('website.order_details', compact('order'));
    }

    // ===========================
    // Invoice
    // ===========================
    public function invoice($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->findOrFail($id);

        return view('website.invoice', compact('order'));
    }

    // ===========================
    // Download Invoice
    // ===========================
    public function downloadInvoice($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->findOrFail($id);

        $pdf = Pdf::loadView(
            'website.invoice_pdf',
            compact('order')
        );

        return $pdf->download('Invoice-' . $order->id . '.pdf');
    }
}