@extends('admin.master')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Product List</h4>
        <a href="{{ url('/add_product') }}" class="btn btn-success">
            + Add Product
        </a>
    </div>

    <form action="{{url('product_search')}}" method="get">
        @csrf
        <input type="search" name="search" id="" style="width: 300px; height:43px">
        <input type="submit" class="btn btn-success" value="Search">
    </form>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Product Title</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>category</th>
                        <th>Quantity</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($product as $products)
                    
                    <tr>
                        <td>{{$products->id}}</td>
                        <td>{{$products->title}}</td>
                        <td>{!! Str::limit($products->description, 50) !!}</td>
                        <td>
                            {{-- Main Image --}}
                            <img src="{{ asset('products/'.$products->image) }}" width="80">

                            {{-- Extra Images --}}
                            @if($products->product_images)
                            @foreach(explode(',', $products->product_images) as $img)
                            <img src="{{ asset('products/'.trim($img)) }}" width="60" style="margin-top:5px;">
                            @endforeach
                            @endif
                        </td>

                        <td>{{$products->price}}</td>
                        <td>{{$products->category}}</td>
                        <td>{{$products->quantity}}</td>
                        <td>
                            <a href="{{ url('update_product/'.$products->slug) }}" class="btn btn-sm btn-success">
                                <i class="fa fa-edit"></i> Edit
                            </a>

                            <a href="{{ url('delete_product/'.$products->id) }}"
                                class="btn btn-sm btn-danger" style="margin-left: 10px;"
                                onclick="return confirmation(event);">
                                <i class="fa fa-trash"></i> Delete
                            </a>

                        </td>
                    </tr>



                    @endforeach

                </tbody>

            </table>


        </div>
        <div class="d-flex justify-content-center">
            {{$product->onEachSide(3)->links()}}
        </div>

    </div>
</div>
@endsection


<script type="text/javascript">
    function confirmation(ev) {
        event.preventDefault();
        var urlToRedirect = ev.currentTarget.getAttribute('href');
        console.log(urlToRedirect);
        swal({
            title: "Are you sure to delete this product?",
            text: "If you delete this, it will be gone forever.",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                window.location.href = urlToRedirect;
            } else {
                swal("Your product is safe!");
            }
        });

    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>