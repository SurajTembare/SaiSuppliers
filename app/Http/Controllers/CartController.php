<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Add Product To Cart
     */
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $quantity = $request->quantity ?? 1;

        // Check product already exists in current user's cart
        $cart = Cart::where('user_id', Auth::id())
                    ->where('product_id', $id)
                    ->first();

        if ($cart) {

            $cart->quantity += $quantity;

            $cart->save();

        } else {

            Cart::create([
                'user_id'    => Auth::id(),
                'product_id' => $product->id,
                'quantity'   => $quantity,
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product added to cart successfully.');
    }

    /**
     * Show Current User Cart
     */
    public function index()
    {
        $carts = Cart::with('product')
                    ->where('user_id', Auth::id())
                    ->latest()
                    ->get();

        return view('website.cart', compact('carts'));
    }

    /**
     * Remove Cart Item
     */
    public function remove($id)
    {
        $cart = Cart::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->firstOrFail();

        $cart->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product removed from cart.');
    }

    /**
     * Update Cart Quantity
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = Cart::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->firstOrFail();

        $cart->quantity = $request->quantity;

        $cart->save();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cart updated successfully.');
    }
}