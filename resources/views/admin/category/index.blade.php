@extends('admin.master')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">

        <h3>Category List</h3>

        <a href="{{ route('category.create') }}"
           class="btn btn-primary">
            Add Category
        </a>

    </div>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Description</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>

            @foreach($categories as $category)

            <tr>

                <td>{{ $category->id }}</td>

                <td>

                    <img src="{{ asset('uploads/category/'.$category->category_image) }}"
                         width="80">

                </td>

                <td>{{ $category->category_name }}</td>

                <td>{{ $category->category_description }}</td>

                <td>

                    @if($category->status==1)
                        Active
                    @else
                        Inactive
                    @endif

                </td>

                <td>

                    <a href="{{ route('category.edit',$category->id) }}"
                       class="btn btn-warning btn-sm">
                       Edit
                    </a>

                    <a href="{{ route('category.delete',$category->id) }}"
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