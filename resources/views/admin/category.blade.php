@extends("admin.master")
@section("content")

@if(session('category_message'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('category_message') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<section class="py-4">

    <div class="container-fluid text-center my-4">
        <h1 class="m-0 text-primary fw-bold">
            <i class="fa fa-tags me-2"></i> Category Management
        </h1>
        <p class="text-muted">
            <i class="fa fa-info-circle me-1"></i> Manage and organize all categories effectively
        </p>
    </div>


    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div style="margin-left: 1200px;">
                    <a href="{{ route('viewcategory') }}"><h4 class="mb-0"><i class="fa fa-list"></i> view category</h4></a>
                </div>
                <div class="card shadow-lg border-0 rounded-3 mt-3">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fa fa-plus"></i> Add Category</h4>
                    </div>

                    <div class="card-body">
                        <form action="{{url('post_category')}}" method="post">
                            @csrf
                            <div class="mb-3">
                                <label for="category" class="form-label">Category Name</label>
                                <input type="text" name="category" id="category" class="form-control" placeholder="Enter Category Name" required>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-save"></i> Add Category
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection