<?php

namespace App\Http\Controllers;

use App\Models\ShippingAddress;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class ShippingAddressController extends Controller
{
    public function index()
    {
        $addresses = ShippingAddress::where('user_id', Auth::id())
            ->latest()
            ->get();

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

            'user_id' => Auth::id(),

            'name' => $request->name,

            'mobile' => $request->mobile,

            'pincode' => $request->pincode,

            'state' => $request->state,

            'district' => $request->district,

            'taluka' => $request->taluka,

            'address' => $request->address,

            'address_type' => $request->address_type,

        ]);

        return redirect()
            ->route('shipping.index')
            ->with('success', 'Address Saved');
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
            ->with('success', 'Address Updated Successfully.');
    }

    public function setDefault($id)
    {
        // Remove old default address
        ShippingAddress::where('user_id', Auth::id())
            ->update([
                'is_default' => false
            ]);

        // Set new default
        $address = ShippingAddress::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $address->update([
            'is_default' => true
        ]);

        return back()->with(
            'success',
            'Default Address Updated Successfully.'
        );
    }


    public function selectAddress(Request $request)
    {
        session([
            'shipping_address_id' => $request->address_id
        ]);

        return response()->json([
            'success' => true
        ]);
    }
}
