@extends("admin.master")
@section("content")

@if(session('category_updated_message'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('category_updated_message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<section class="py-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fa fa-plus"></i> Update Category</h4>
                    </div>

                    <div class="card-body">
                        <form action="" method="post">
                            @csrf
                            <div class="mb-3">
                                <label for="category" class="form-label">Category Name</label>
                                <input type="text" name="category" id="category" class="form-control" value="{{$category->category_name}}" required>
                            </div>
                            <button type="submit" class="btn btn-success" name="submit" value="update Category">
                                <i class="fa fa-save"></i> Update Category
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection