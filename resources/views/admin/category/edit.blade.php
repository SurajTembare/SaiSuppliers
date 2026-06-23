@extends('admin.master')

@section('content')

<div class="container">

<form action="{{ route('category.update',$category->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label>Category Name</label>

        <input type="text"
               name="category_name"
               value="{{ $category->category_name }}"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Description</label>

        <textarea name="category_description"
                  class="form-control">{{ $category->category_description }}</textarea>

    </div>

    <div class="mb-3">

        <img src="{{ asset('uploads/category/'.$category->category_image) }}"
             width="100">

    </div>

    <div class="mb-3">

        <label>Change Image</label>

        <input type="file"
               name="category_image"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Status</label>

        <select name="status"
                class="form-control">

            <option value="1"
                {{ $category->status==1 ? 'selected' : '' }}>
                Active
            </option>

            <option value="0"
                {{ $category->status==0 ? 'selected' : '' }}>
                Inactive
            </option>

        </select>

    </div>

    <button class="btn btn-primary">
        Update Category
    </button>

</form>

</div>

@endsection