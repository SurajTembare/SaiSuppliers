@extends('admin.master')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">

        <h3>Product List</h3>

        <a href="{{ route('product.create') }}"
           class="btn btn-success">
           Add Product
        </a>

    </div>

    <table class="table table-bordered">

        <thead>

            <tr>

                <th>ID</th>
                <th>Image</th>
                <th>Category</th>
                <th>Name</th>
                <th>Price</th>
                <th>Status</th>
                <th>Action</th>

            </tr>

        </thead>

        <tbody>

            @foreach($products as $product)

            <tr>

                <td>{{ $product->id }}</td>

                <td>

                    <img src="{{ asset('uploads/product/'.$product->product_image) }}"
                         width="80">

                </td>

                <td>{{ $product->category->category_name }}</td>

                <td>{{ $product->product_name }}</td>

                <td>₹{{ $product->price }}</td>

                <td>

                    @if($product->status==1)
                        Active
                    @else
                        Inactive
                    @endif

                </td>

                <td>

                    <a href="{{ route('product.edit',$product->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="{{ route('product.delete',$product->id) }}"
                       class="btn btn-danger btn-sm">
                        Delete
                    </a>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection