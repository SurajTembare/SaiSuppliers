@extends('Front_end.master')
@section('content')
<section class="py-5 mt-5">
    <div class="container">

        <div class="text-center mb-5" style="margin-top:120px;">
            <h2 class="fw-bold">
                Our Product Categories
            </h2>

            <p class="text-muted">
                Explore our wide range of quality products.
            </p>
        </div>

        <div class="row g-4">

            @foreach($categories as $category)

            <div class="col-lg-3 col-md-4 col-sm-6">

                <div class="card border-0 shadow h-100">

                    <img src="{{ asset('uploads/category/'.$category->category_image) }}"
                         class="card-img-top"
                         style="height:200px;object-fit:cover;">

                    <div class="card-body text-center">

                        <h5>
                            {{ $category->category_name }}
                        </h5>

                        <p>
                            {{ Str::limit($category->category_description,50) }}
                        </p>

                        <a href="{{ route('category.products',$category->id) }}"
                           class="btn btn-primary">

                           View Products

                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>
</section>
@endsection