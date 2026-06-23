<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $cart = Cart::where(
            'product_id',
            $id
        )->first();

        if($cart)
        {
            $cart->quantity += $request->quantity ?? 1;

            $cart->save();
        }
        else
        {
            Cart::create([
                'product_id' => $id,
                'quantity' => $request->quantity ?? 1
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success','Product added to cart');
    }

    public function index()
    {
        $carts = Cart::with('product')->get();

        return view(
            'website.cart',
            compact('carts')
        );
    }

    public function remove($id)
    {
        Cart::destroy($id);

        return back();
    }

    public function update(Request $request, $id)
{
    $cart = Cart::findOrFail($id);

    $cart->quantity = $request->quantity;

    $cart->save();

    return back();
}
}