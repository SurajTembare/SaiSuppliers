@extends('admin.master')

@section('content')

<div class="container">

<form action="{{ route('category.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label>Category Name</label>

        <input type="text"
               name="category_name"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Description</label>

        <textarea name="category_description"
                  class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Image</label>

        <input type="file"
               name="category_image"
               class="form-control">
    </div>

    <div class="mb-3">

        <label>Status</label>

        <select name="status" class="form-control">

            <option value="1">Active</option>

            <option value="0">Inactive</option>

        </select>

    </div>

    <button class="btn btn-success">
        Save Category
    </button>

</form>

</div>

@endsection