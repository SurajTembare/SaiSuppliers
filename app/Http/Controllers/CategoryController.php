<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();

        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $image = '';

        if ($request->hasFile('category_image')) {
            $image = time() . '.' . $request->category_image->extension();

            $request->category_image->move(
                public_path('uploads/category'),
                $image
            );
        }

        Category::create([
            'category_name' => $request->category_name,
            'category_image' => $image,
            'category_description' => $request->category_description,
            'status' => $request->status
        ]);

        return redirect()->route('category.index');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        if ($request->hasFile('category_image')) {
            $image = time() . '.' . $request->category_image->extension();

            $request->category_image->move(
                public_path('uploads/category'),
                $image
            );

            $category->category_image = $image;
        }

        $category->category_name = $request->category_name;
        $category->category_description = $request->category_description;
        $category->status = $request->status;

        $category->save();

        return redirect()->route('category.index');
    }

    public function destroy($id)
    {
        Category::destroy($id);

        return back();
    }
}
