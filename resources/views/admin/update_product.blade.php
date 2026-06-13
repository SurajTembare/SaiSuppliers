@extends('admin.master') 

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header text-warning">
            <h4>Update Product</h4>
        </div>

        <div class="card-body">
            <form action="{{ url('postUpdateProduct/'.$product->id) }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Product Title -->
                <div class="form-group mb-3">
                    <label>Product Title</label>
                    <input type="text" 
                           name="title" 
                           class="form-control"
                           value="{{ old('title', $product->title) }}">
                </div>

                <!-- Description -->
                <div class="form-group mb-3">
                    <label>Description</label>
                    <textarea name="description" 
                              class="form-control" 
                              rows="4">{{ old('description', $product->description) }}</textarea>
                </div>

                <!-- Current Main Image -->
                <div class="form-group mb-3">
                    <label>Current Image</label><br>
                    <img src="{{ asset('products/'.$product->image) }}" 
                         width="120" 
                         class="mb-2"
                         style="border:1px solid #ddd; padding:4px;">
                </div>

                <!-- Existing Additional Images -->
                @if($product->product_images)
                <div class="form-group mb-3">
                    <label>Current Additional Images</label><br>

                    @foreach(explode(',', $product->product_images) as $img)
                        <img src="{{ asset('products/'.trim($img)) }}" 
                             width="90" 
                             style="margin:5px; border:1px solid #ddd; padding:3px;">
                    @endforeach
                </div>
                @endif

                <!-- Change Main Image -->
                <div class="form-group mb-3">
                    <label>Change Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <!-- Replace Additional Images -->
                <div class="form-group mb-3">
                    <label>Replace Additional Images</label>
                    <input type="file" name="product_images[]" class="form-control" multiple>
                </div>

                <!-- Price -->
                <div class="form-group mb-3">
                    <label>Price</label>
                    <input type="text" 
                           name="price" 
                           class="form-control"
                           value="{{ old('price', $product->price) }}">
                </div>

                <!-- Category -->
                <div class="form-group mb-3">
                    <label>Category</label>
                    <select name="category" class="form-control" required>
                        @foreach($category as $category)
                            <option value="{{ $category->category_name }}"
                                {{ $category->category_name == $product->category ? 'selected' : '' }}>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Quantity -->
                <div class="form-group mb-3">
                    <label>Quantity</label>
                    <input type="number" 
                           name="quantity" 
                           class="form-control"
                           value="{{ old('quantity', $product->quantity) }}">
                </div>

                <!-- Submit -->
                <div class="form-group">
                    <button type="submit" class="btn btn-warning">
                        Update Product
                    </button>

                    <a href="{{ url('view_product') }}" class="btn btn-secondary ms-2">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
