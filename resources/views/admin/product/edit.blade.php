@extends('admin.master')

@section('content')

<div class="container">

<form action="{{ route('product.update',$product->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label>Category</label>

        <select name="category_id"
                class="form-control">

            @foreach($categories as $category)

            <option value="{{ $category->id }}"
                {{ $product->category_id == $category->id ? 'selected' : '' }}>

                {{ $category->category_name }}

            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Product Name</label>

        <input type="text"
               name="product_name"
               value="{{ $product->product_name }}"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Price</label>

        <input type="text"
               name="price"
               value="{{ $product->price }}"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Description</label>

        <textarea name="description"
                  class="form-control">{{ $product->description }}</textarea>

    </div>

    <div class="mb-3">

        <img src="{{ asset('uploads/product/'.$product->product_image) }}"
             width="100">

    </div>

    <div class="mb-3">

        <label>Change Image</label>

        <input type="file"
               name="product_image"
               class="form-control">

    </div>
    <div class="mb-3">

    <label>Status</label>

    <select name="status" class="form-control">

        <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>
            Active
        </option>

        <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>
            Inactive
        </option>

    </select>

</div>

    <button class="btn btn-primary">
        Update Product
    </button>

</form>

</div>

@endsection