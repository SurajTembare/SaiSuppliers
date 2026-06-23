@extends('admin.master')

@section('content')

<div class="container">

<form action="{{ route('product.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label>Select Category</label>

        <select name="category_id"
                class="form-control">

            @foreach($categories as $category)

            <option value="{{ $category->id }}">
                {{ $category->category_name }}
            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Product Name</label>

        <input type="text"
               name="product_name"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Price</label>

        <input type="number"
               name="price"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Description</label>

        <textarea name="description"
                  class="form-control"></textarea>

    </div>

    <div class="mb-3">

        <label>Image</label>

        <input type="file"
               name="product_image"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Status</label>

        <select name="status"
                class="form-control">

            <option value="1">Active</option>
            <option value="0">Inactive</option>

        </select>

    </div>

    <button class="btn btn-success">
        Save Product
    </button>

</form>

</div>

@endsection