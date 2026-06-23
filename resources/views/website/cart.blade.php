@extends('website.master')

@section('content')

<div class="container py-5 mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">
            Shopping Cart
        </h2>

        <a href="{{ route('website.product') }}" style="margin-top: 100px;"
            class="btn btn-outline-primary">

            Continue Shopping

        </a>

    </div>

    @php
        $grandTotal = 0;
    @endphp

    @if($carts->count() > 0)

    <div class="card shadow-sm">

        <div class="card-body">

            <table class="table table-bordered align-middle">

                <thead class="table-light">

                    <tr>

                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th width="220">Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($carts as $cart)

                    @php

                        $subtotal =
                        $cart->product->price *
                        $cart->quantity;

                        $grandTotal += $subtotal;

                    @endphp

                    <tr>

                        <td width="120">

                            <img src="{{ asset('uploads/product/'.$cart->product->product_image) }}"
                                width="80"
                                class="img-fluid">

                        </td>

                        <td>

                            <strong>
                                {{ $cart->product->product_name }}
                            </strong>

                        </td>

                        <td>

                            ₹{{ number_format($cart->product->price) }}

                        </td>

                        <td>

                            <form action="{{ route('cart.update',$cart->id) }}"
                                method="POST">

                                @csrf

                                <div class="input-group">

                                    <button type="button"
                                        class="btn btn-outline-secondary"
                                        onclick="decreaseQty(this)">
                                        -
                                    </button>

                                    <input type="number"
                                        name="quantity"
                                        value="{{ $cart->quantity }}"
                                        min="1"
                                        class="form-control text-center qty-input">

                                    <button type="button"
                                        class="btn btn-outline-secondary"
                                        onclick="increaseQty(this)">
                                        +
                                    </button>

                                    <button type="submit"
                                        class="btn btn-success">

                                        Update

                                    </button>

                                </div>

                            </form>

                        </td>

                        <td>

                            ₹{{ number_format($subtotal) }}

                        </td>

                        <td>

                            <a href="{{ route('cart.remove',$cart->id) }}"
                                class="btn btn-danger btn-sm">

                                Remove

                            </a>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    <div class="row mt-4">

        <div class="col-md-6"></div>

        <div class="col-md-6">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h4 class="fw-bold mb-3">

                        Cart Summary

                    </h4>

                    <div class="d-flex justify-content-between">

                        <span>
                            Grand Total
                        </span>

                        <strong>

                            ₹{{ number_format($grandTotal) }}

                        </strong>

                    </div>

                    <hr>

                    <a href="{{route('checkout')}}"
                        class="btn btn-success w-100">

                        Proceed To Checkout

                    </a>

                </div>

            </div>

        </div>

    </div>

    @else

    <div class="card shadow-sm">

        <div class="card-body text-center py-5">

            <h3 class="text-muted">

                Your Cart is Empty

            </h3>

            <p>

                Add some products to continue shopping.

            </p>

            <a href="{{ route('website.product') }}"
                class="btn btn-primary">

                Shop Now

            </a>

        </div>

    </div>

    @endif

</div>

<script>

function increaseQty(button)
{
    let input =
    button.parentElement.querySelector('.qty-input');

    input.value =
    parseInt(input.value) + 1;
}

function decreaseQty(button)
{
    let input =
    button.parentElement.querySelector('.qty-input');

    if(parseInt(input.value) > 1)
    {
        input.value =
        parseInt(input.value) - 1;
    }
}

</script>

@endsection