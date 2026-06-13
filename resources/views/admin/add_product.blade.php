@extends('admin.master')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header text-danger">
            <h4>Add Product</h4>
        </div>

        <div class="card-body">
            <form action="{{url('upload_product')}}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Product Title -->
                <div class="form-group mb-3">
                    <label>Product Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter product title">
                </div>

                <!-- Description -->
                <div class="form-group mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Product description"></textarea>
                </div>

                <!-- Image -->
                <div class="form-group mb-3">
                    <label>Product Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="form-group mb-3">
                    <label>Additional Images</label>
                    <input type="file" name="product_images[]" class="form-control" multiple>
                </div>


                <!-- Price -->
                <div class="form-group mb-3">
                    <label>Price</label>
                    <input type="text" name="price" class="form-control" placeholder="Enter price">
                </div>

                <!-- Category -->
                <div class="form-group mb-3">
                    <label>Category</label>
                    <select name="category" required>
                        <option>Select a Option</option>
                        @foreach($category as $category)

                        <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Quantity -->
                <div class="form-group mb-3">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="form-control" placeholder="Enter quantity">
                </div>

                <!-- Submit -->
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        Add Product
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection