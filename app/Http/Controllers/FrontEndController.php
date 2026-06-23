<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\Client;
use App\Models\Category;

use Illuminate\Http\Request;

class FrontEndController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('status', 1)->get();
         $clients = Client::where('status',1)->get();
         $categories = Category::where('status',1)->latest()->get();
        return view('Front_end.index', compact('sliders', 'clients', 'categories'));
    }

    public function about()
    {
        return view('Front_end.about');
    }

    public function aboutus()
    {
        return view('website.aboutus');
    }



    public function clients()
    {
        return view('Front_end.clients');
    }

    public function home()
    {
        return view('Front_end.home');
    }

    public function products()
    {
        $categories = Category::where('status',1)->latest()->get();
        return view('Front_end.products', compact('categories'));
    }
   
}
