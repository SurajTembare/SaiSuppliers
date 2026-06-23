<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\Client;
use App\Models\Category;
use App\Models\Product;

use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('status', 1)->get();
        $clients = Client::where('status', 1)->get();
        $products = Product::latest()->take(8)
            ->get();

        $categories = Category::where('status', 1)->latest()->get();
        return view('website.index', compact('sliders', 'clients', 'categories', 'products'));
    }

    public function aboutus()
    {
        return view('website.aboutus');
    }

    public function productDetails($id)
    {
        $product = Product::findOrFail($id);

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $id)
            ->latest()
            ->take(4)
            ->get();

        return view('website.product_details', compact(
            'product',
            'relatedProducts'
        ));
    }


    public function productPage(Request $request)
    {
        $categories = Category::withCount('products')->get();

        $products = Product::query();

        // Filter by category
        if ($request->filled('category')) {
            $products->where('category_id', $request->category);
        }

        // Sorting
        if ($request->sort == 'low-high') {
            $products->orderBy('price', 'asc');
        } elseif ($request->sort == 'high-low') {
            $products->orderBy('price', 'desc');
        } else {
            $products->latest();
        }

        $products = $products->paginate(12)->withQueryString();

        return view('website.product', compact('categories', 'products'));
    }

    public function privacypolicy()
    {
        return view('website.privacypolicy');
    }

    public function terms(){
        return view('website.terms');
    }

    public function refundpolicy(){
        return view('website.refundpolicy');
    }
}
