<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\Client;

use Illuminate\Http\Request;

class FrontEndController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('status', 1)->get();
         $clients = Client::where('status',1)->get();
        return view('Front_end.index', compact('sliders', 'clients'));
    }

    public function about()
    {
        return view('Front_end.about');
    }

    public function clients()
    {
        return view('Front_end.clients');
    }
}
