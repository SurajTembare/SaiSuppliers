@extends('front_end.master')

@section('content')

<section class="py-5" style="margin-top:120px;">

    <div class="container">

        <div class="row align-items-center">

            <!-- Product Image -->

            <div class="col-lg-6 mb-4">

                <div class="border rounded p-4 bg-light text-center shadow-sm">

                    <img id="mainImage"
                        src="{{ asset('uploads/product/'.$product->product_image) }}"
                        class="img-fluid"
                        style="height:500px;object-fit:contain;">

                </div>

            </div>

            <!-- Product Information -->

            <div class="col-lg-6">

                <h2 class="fw-bold mb-3">
                    {{ $product->product_name }}
                </h2>

                <h3 class="text-primary fw-bold mb-3">
                    ₹{{ number_format($product->price) }}
                </h3>

                <p class="text-muted mb-4">
                    {{ $product->description }}
                </p>

                <!-- Quantity -->

                <div class="mb-4">

                    <label class="fw-bold mb-2">
                        Quantity
                    </label>

                    <div class="d-flex align-items-center">

                        <button type="button"
                            class="btn btn-outline-secondary"
                            onclick="decreaseQty()">
                            -
                        </button>

                        <input type="text"
                            id="qty"
                            value="1"
                            class="form-control text-center mx-2"
                            style="width:80px;">

                        <button type="button"
                            class="btn btn-outline-secondary"
                            onclick="increaseQty()">
                            +
                        </button>

                    </div>

                </div>

                <!-- Action Buttons -->

                <div class="d-flex gap-3 flex-wrap">

                    <!-- Add To Cart -->

                    <form action="{{ route('cart.add',$product->id) }}"
                        method="POST">

                        @csrf

                        <input type="hidden"
                            name="quantity"
                            id="cartQty"
                            value="1">

                        <button type="submit"
                            class="btn btn-primary btn-lg">

                            <i class="bi bi-cart-plus"></i>

                            Add To Cart

                        </button>

                    </form>

                    <!-- Buy Now -->

                    <a href=""
                        target="_blank"
                        class="btn btn-success btn-lg">

                       

                        Buy Now

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Related Products -->

<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Related Products
            </h2>

        </div>

        <div class="row g-4">

            @foreach($relatedProducts as $item)

            <div class="col-lg-3 col-md-4 col-sm-6">

                <div class="card border-0 shadow-sm h-100">

                    <a href="{{ route('product.details',$item->id) }}">

                        <img src="{{ asset('uploads/product/'.$item->product_image) }}"
                            class="card-img-top p-3"
                            style="height:250px;object-fit:contain;">

                    </a>

                    <div class="card-body text-center">

                        <h6 class="fw-bold">
                            {{ $item->product_name }}
                        </h6>

                        <h5 class="text-primary">
                            ₹{{ number_format($item->price) }}
                        </h5>

                        <a href="{{ route('product.details',$item->id) }}"
                            class="btn btn-outline-primary">

                            View Details

                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<script>

function increaseQty()
{
    let qty = document.getElementById('qty');

    qty.value = parseInt(qty.value) + 1;

    document.getElementById('cartQty').value = qty.value;
}

function decreaseQty()
{
    let qty = document.getElementById('qty');

    if(parseInt(qty.value) > 1)
    {
        qty.value = parseInt(qty.value) - 1;
    }

    document.getElementById('cartQty').value = qty.value;
}

document.getElementById('qty').addEventListener('keyup', function()
{
    document.getElementById('cartQty').value = this.value;
});

</script>

@endsection