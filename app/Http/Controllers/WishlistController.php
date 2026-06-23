<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    public function add($id)
    {
        $exists = Wishlist::where(
            'product_id',
            $id
        )->first();

        if (!$exists) {

            Wishlist::create([
                'product_id' => $id
            ]);
        }

        return back()->with(
            'success',
            'Product added to wishlist'
        );
    }

    public function index()
    {
        $wishlists = Wishlist::with(
            'product'
        )->latest()->get();

        return view(
            'website.wishlist',
            compact('wishlists')
        );
    }

    public function remove($id)
    {
        Wishlist::destroy($id);

        return back();
    }
}