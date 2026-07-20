@extends('website.master')

@section('content')

<div class="container py-5" style="margin-top:120px;">

    <form action="{{ route('order.store') }}" method="POST">

        @csrf

        <div class="row">

            <!-- LEFT SIDE -->

            <div class="col-lg-8">

                <!-- Shipping Address -->

                <div class="card shadow border-0 mb-4">

                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                        <h4 class="mb-0">

                            <i class="fas fa-map-marker-alt me-2"></i>

                            Select Delivery Address

                        </h4>

                        <a href="{{ route('shipping.create') }}"
                            class="btn btn-light btn-sm">

                            <i class="fas fa-plus"></i>

                            Add New Address

                        </a>

                    </div>

                    <div class="card-body">

                        @forelse($addresses as $address)

                        <div class="border rounded-3 p-3 mb-3">

                            <div class="form-check">

                                <input
                                    class="form-check-input mt-2"
                                    type="radio"
                                    name="shipping_address_id"
                                    value="{{ $address->id }}"
                                    {{ $address->is_default ? 'checked' : '' }}
                                    required>

                                <label class="form-check-label w-100">

                                    <div class="d-flex justify-content-between">

                                        <div>

                                            <h5 class="mb-1">

                                                {{ $address->name }}

                                                @if($address->is_default)

                                                <span class="badge bg-success">

                                                    Default

                                                </span>

                                                @endif

                                            </h5>

                                            <strong>

                                                {{ $address->mobile }}

                                            </strong>

                                            <br>

                                            {{ $address->address }}

                                            <br>

                                            {{ $address->taluka }},
                                            {{ $address->district }},
                                            {{ $address->state }}

                                            -

                                            {{ $address->pincode }}

                                        </div>

                                        <div>

                                            <a href="{{ route('shipping.edit',$address->id) }}"
                                                class="btn btn-outline-primary btn-sm">

                                                Edit

                                            </a>

                                        </div>

                                    </div>

                                </label>

                            </div>

                        </div>

                        @empty

                        <div class="text-center py-5">

                            <i class="fas fa-map-marker-alt fa-4x text-muted mb-3"></i>

                            <h4>

                                No Shipping Address Found

                            </h4>

                            <p>

                                Please add your shipping address first.

                            </p>

                            <a href="{{ route('shipping.create') }}"
                                class="btn btn-primary">

                                Add Address

                            </a>

                        </div>

                        @endforelse

                    </div>

                </div>

                <!-- Payment -->

                <div class="card shadow border-0">

                    <div class="card-header bg-dark text-white">

                        <h4 class="mb-0">

                            <i class="fas fa-credit-card me-2"></i>

                            Payment Method

                        </h4>

                    </div>

                    <div class="card-body">

                        <div class="form-check mb-3">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="payment_method"
                                id="cod"
                                value="COD"
                                checked>

                            <label class="form-check-label" for="cod">

                                Cash On Delivery

                            </label>

                        </div>

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="payment_method"
                                id="upi"
                                value="UPI">

                            <label class="form-check-label" for="upi">

                                UPI Payment

                            </label>

                        </div>

                        <div id="upiBox"
                            class="text-center mt-4"
                            style="display:none;">

                            <img src="{{ asset('front_end/img/qr.jfif') }}"
                                width="220"
                                class="img-fluid border rounded">

                            <h5 class="mt-3">

                                UPI ID

                            </h5>

                            <strong>

                                saisuppliers@okaxis

                            </strong>

                            <div class="mt-3">

                                <input
                                    type="text"
                                    name="transaction_id"
                                    class="form-control"
                                    placeholder="Enter Transaction ID">

                            </div>

                        </div>

                    </div>

                </div>

            </div>

                        <!-- RIGHT SIDE -->

            <div class="col-lg-4">

                <div class="card shadow border-0 sticky-top" style="top:120px;">

                    <div class="card-header bg-success text-white">

                        <h4 class="mb-0">

                            <i class="fas fa-shopping-cart me-2"></i>

                            Order Summary

                        </h4>

                    </div>

                    <div class="card-body">

                        @php
                            $grandTotal = 0;
                        @endphp

                        @foreach($carts as $cart)

                        @php
                            $subtotal = $cart->product->price * $cart->quantity;
                            $grandTotal += $subtotal;
                        @endphp

                        <div class="d-flex mb-3">

                            <img src="{{ asset('uploads/product/'.$cart->product->product_image) }}"
                                 width="70"
                                 height="70"
                                 class="border rounded p-1">

                            <div class="ms-3 flex-grow-1">

                                <h6 class="mb-1">

                                    {{ $cart->product->product_name }}

                                </h6>

                                <small class="text-muted">

                                    Qty : {{ $cart->quantity }}

                                </small>

                                <br>

                                <strong>

                                    ₹{{ number_format($subtotal,2) }}

                                </strong>

                            </div>

                        </div>

                        <hr>

                        @endforeach

                        <div class="d-flex justify-content-between">

                            <span>

                                Sub Total

                            </span>

                            <strong>

                                ₹{{ number_format($grandTotal,2) }}

                            </strong>

                        </div>

                        <div class="d-flex justify-content-between mt-2">

                            <span>

                                Delivery Charge

                            </span>

                            <strong class="text-success">

                                FREE

                            </strong>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">

                            <h5>

                                Grand Total

                            </h5>

                            <h4 class="text-success">

                                ₹{{ number_format($grandTotal,2) }}

                            </h4>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-success btn-lg w-100 mt-4">

                            <i class="fas fa-check-circle me-2"></i>

                            Place Order

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const cod = document.getElementById('cod');

    const upi = document.getElementById('upi');

    const upiBox = document.getElementById('upiBox');

    function toggleUPI()
    {
        if(upi.checked)
        {
            upiBox.style.display = 'block';
        }
        else
        {
            upiBox.style.display = 'none';
        }
    }

    cod.addEventListener('change', toggleUPI);

    upi.addEventListener('change', toggleUPI);

    toggleUPI();

});

</script>

@endsection
