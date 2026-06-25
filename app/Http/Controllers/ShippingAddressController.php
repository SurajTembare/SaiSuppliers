<?php

namespace App\Http\Controllers;
use App\Models\ShippingAddress;

use Illuminate\Http\Request;

class ShippingAddressController extends Controller
{
    public function index()
{
    $addresses = ShippingAddress::latest()->get();

    return view(
        'website.account.shipping',
        compact('addresses')
    );
}

public function create()
{
    return view(
        'website.account.shipping_create'
    );
}

public function store(Request $request)
{
    ShippingAddress::create([

        'name' => $request->name,
        'mobile' => $request->mobile,
        'pincode' => $request->pincode,
        'state' => $request->state,
        'district' => $request->district,
        'taluka' => $request->taluka,
        'address' => $request->address,
        'address_type' => $request->address_type

    ]);
 return redirect()
        ->route('shipping.index')
        ->with('success','Address Saved');
}

public function delete($id)
{
    ShippingAddress::find($id)->delete();

    return back();
}

public function edit($id)
{
    $address = ShippingAddress::findOrFail($id);

    return view(
        'website.account.shipping_edit',
        compact('address')
    );
}

public function update(Request $request, $id)
{
    $address = ShippingAddress::findOrFail($id);

    $address->update([

        'name'         => $request->name,
        'mobile'       => $request->mobile,
        'pincode'      => $request->pincode,
        'state'        => $request->state,
        'district'     => $request->district,
        'taluka'       => $request->taluka,
        'address'      => $request->address,
        'address_type' => $request->address_type,

    ]);

    return redirect()
            ->route('shipping.index')
            ->with('success','Address Updated Successfully.');
}

}
