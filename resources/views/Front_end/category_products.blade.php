@extends('front_end.master')

@section('content')

<section class="py-5">
    <div class="container">

        <h2 class="mb-4" style="margin-top:120px;">
            {{ $category->category_name }}
        </h2>

        <div class="row">

            @foreach($products as $product)

            <div class="col-md-3 mb-4">

                <div class="card h-100">

                    <a href="{{ route('product.details',$product->id) }}">

                        <img src="{{ asset('uploads/product/'.$product->product_image) }}"
                            class="card-img-top"
                            style="height:250px;object-fit:cover;">

                    </a>

                    <div class="card-body text-center">

                        <h5>{{ $product->product_name }}</h5>

                        <h6>₹{{ $product->price }}</h6>

                        <a href="{{ route('product.details',$product->id) }}"
                            class="btn btn-primary mt-2">
                            View Details
                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>
</section>

@endsection