@extends('website.master')

@section('content')

<div class="container py-5" style="margin-top:100px;">

    <div class="row">

        <!-- Billing Details -->

        <div class="col-lg-7">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">

                        Billing Details

                    </h4>

                </div>

                <div class="card-body">

                    <form action="{{ route('order.store') }}"
                          method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Full Name

                            </label>

                            <input type="text"
                                   name="customer_name"
                                   class="form-control"
                                   placeholder="Enter Full Name"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Mobile Number

                            </label>

                            <input type="text"
                                   name="mobile"
                                   class="form-control"
                                   placeholder="Enter Mobile Number"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Delivery Address

                            </label>

                            <textarea
                                name="address"
                                rows="4"
                                class="form-control"
                                placeholder="Enter Complete Address"
                                required></textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Payment Method

                            </label>

                            <select name="payment_method"
                                    id="payment_method"
                                    class="form-select">

                                <option value="COD">

                                    Cash On Delivery

                                </option>

                                <option value="UPI">

                                    UPI Payment

                                </option>

                            </select>

                        </div>

                        <!-- UPI Section -->

                        <div id="upiBox"
                             class="border rounded p-3 mb-3 text-center"
                             style="display:none;">

                            <h5 class="fw-bold">

                                Scan QR Code

                            </h5>

                            <img src="{{ asset('front_end/img/qr.jfif') }}"
                                 class="img-fluid border rounded p-2"
                                 width="250">

                            <p class="mt-3 mb-1">

                                <strong>
                                    UPI ID :
                                </strong>

                                saisuppliers@okaxis

                            </p>

                            <small class="text-muted">

                                Complete payment before placing order

                            </small>

                        </div>

                        <!-- Transaction ID -->

                        <div id="transactionBox"
                             style="display:none;">

                            <label class="form-label fw-bold">

                                UPI Transaction ID

                            </label>

                            <input type="text"
                                   name="transaction_id"
                                   class="form-control"
                                   placeholder="Enter Transaction ID">

                        </div>

                        <button type="submit"
                                class="btn btn-success btn-lg w-100 mt-3">

                            Place Order

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- Order Summary -->

        <div class="col-lg-5">

            <div class="card shadow border-0">

                <div class="card-header bg-dark text-white">

                    <h4 class="mb-0">

                        Order Summary

                    </h4>

                </div>

                <div class="card-body">

                    @php
                        $grandTotal = 0;
                    @endphp

                    @foreach($carts as $cart)

                    @php
                        $subtotal =
                        $cart->product->price *
                        $cart->quantity;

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

                                Qty :
                                {{ $cart->quantity }}

                            </small>

                            <br>

                            <strong>

                                ₹{{ number_format($subtotal) }}

                            </strong>

                        </div>

                    </div>

                    <hr>

                    @endforeach

                    <div class="d-flex justify-content-between">

                        <h5 class="fw-bold">

                            Grand Total

                        </h5>

                        <h4 class="text-success fw-bold">

                            ₹{{ number_format($grandTotal) }}

                        </h4>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const paymentMethod =
        document.getElementById('payment_method');

    const upiBox =
        document.getElementById('upiBox');

    const transactionBox =
        document.getElementById('transactionBox');

    paymentMethod.addEventListener('change', function () {

        if(this.value === 'UPI')
        {
            upiBox.style.display = 'block';
            transactionBox.style.display = 'block';
        }
        else
        {
            upiBox.style.display = 'none';
            transactionBox.style.display = 'none';
        }

    });

});

</script>

@endsection