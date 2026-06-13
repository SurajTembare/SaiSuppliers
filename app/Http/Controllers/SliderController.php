<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::latest()->get();
        return view('admin.slider.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.slider.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image'
        ]);

        $imageName = time().'.'.$request->image->extension();

        $request->image->move(
            public_path('uploads/sliders'),
            $imageName
        );

        Slider::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => $imageName,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('slider.index')
            ->with('success','Slider Added Successfully');
    }

    public function edit($id)
    {
        $slider = Slider::findOrFail($id);
        return view('admin.slider.edit', compact('slider'));
    }

    public function update(Request $request,$id)
    {
        $slider = Slider::findOrFail($id);

        $data = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'status' => $request->status
        ];

        if($request->hasFile('image'))
        {
            if(file_exists(public_path('uploads/sliders/'.$slider->image)))
            {
                unlink(public_path('uploads/sliders/'.$slider->image));
            }

            $imageName = time().'.'.$request->image->extension();

            $request->image->move(
                public_path('uploads/sliders'),
                $imageName
            );

            $data['image'] = $imageName;
        }

        $slider->update($data);

        return redirect()->route('slider.index')
            ->with('success','Slider Updated Successfully');
    }

    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);

        if(file_exists(public_path('uploads/sliders/'.$slider->image)))
        {
            unlink(public_path('uploads/sliders/'.$slider->image));
        }

        $slider->delete();

        return back()->with('success','Slider Deleted Successfully');
    }
}