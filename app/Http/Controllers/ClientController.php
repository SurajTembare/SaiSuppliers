<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->get();
        return view('admin.client.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.client.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_name' => 'required',
            'client_logo' => 'required|image'
        ]);

        $image = '';

        if ($request->hasFile('client_logo')) {

            $file = $request->file('client_logo');
            $image = time().'.'.$file->getClientOriginalExtension();

            $file->move(public_path('uploads/clients'), $image);
        }

        Client::create([
            'client_name' => $request->client_name,
            'client_logo' => $image,
            'status' => $request->status
        ]);

        return redirect()->route('client.index');
    }

    public function edit($id)
    {
        $client = Client::findOrFail($id);

        return view('admin.client.edit', compact('client'));
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $image = $client->client_logo;

        if ($request->hasFile('client_logo')) {

            if(file_exists(public_path('uploads/clients/'.$client->client_logo)))
            {
                unlink(public_path('uploads/clients/'.$client->client_logo));
            }

            $file = $request->file('client_logo');

            $image = time().'.'.$file->getClientOriginalExtension();

            $file->move(public_path('uploads/clients'), $image);
        }

        $client->update([
            'client_name' => $request->client_name,
            'client_logo' => $image,
            'status' => $request->status
        ]);

        return redirect()->route('client.index');
    }

    public function destroy($id)
    {
        $client = Client::findOrFail($id);

        if(file_exists(public_path('uploads/clients/'.$client->client_logo)))
        {
            unlink(public_path('uploads/clients/'.$client->client_logo));
        }

        $client->delete();

        return back();
    }
}