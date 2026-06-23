<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();

        return view('admin.product.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $image = '';

        if ($request->hasFile('product_image')) {
            $image = time() . '.' . $request->product_image->extension();

            $request->product_image->move(
                public_path('uploads/product'),
                $image
            );
        }

        Product::create([
            'category_id' => $request->category_id,
            'product_name' => $request->product_name,
            'product_image' => $image,
            'description' => $request->description,
            'price' => $request->price,
            'status' => $request->status
        ]);

        return redirect()->route('product.index');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $categories = Category::all();

        return view(
            'admin.product.edit',
            compact('product', 'categories')
        );
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($request->hasFile('product_image')) {
            $image = time() . '.' . $request->product_image->extension();

            $request->product_image->move(
                public_path('uploads/product'),
                $image
            );

            $product->product_image = $image;
        }

        $product->category_id = $request->category_id;
        $product->product_name = $request->product_name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->status = $request->status;

        $product->save();

        return redirect()->route('product.index');
    }

    public function destroy($id)
    {
        Product::destroy($id);

        return back();
    }

    public function categoryProducts($id)
    {
        $category = Category::findOrFail($id);

        $products = Product::where(  'category_id', $id
        )->where( 'status',
            1
        )->get();
           
           
          

        return view(
            'front_end.category_products',
            compact('category', 'products')
        );
    }

    public function productDetails($id)
{
    $product = Product::findOrFail($id);

    $relatedProducts = Product::where(
        'category_id',
        $product->category_id
    )
    ->where('id','!=',$id)
    ->latest()
    ->take(4)
    ->get();

    return view(
        'front_end.product_details',
        compact('product','relatedProducts')
    );
}

}
