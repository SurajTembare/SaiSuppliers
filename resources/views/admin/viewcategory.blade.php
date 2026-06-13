

@extends('admin.master')
@section('content')

<!-- @if(session('deletecategory_message'))
<div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
    <i class="fa fa-check-circle"></i> {{ session('deletecategory_message') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif -->

<section class="py-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fa fa-list"></i> Category List</h4>
                        <a href="{{ url('add_category') }}" class="btn btn-light btn-sm">
                            <i class="fa fa-plus"></i> Add New Category
                        </a>
                    </div>

                    <div class="card-body p-3">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered align-middle mb-0">
                                <thead class="table-dark text-center">
                                    <tr>
                                        <th style="width: 80px;">ID</th>
                                        <th>Category Name</th>
                                        <th style="width: 220px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($category as $cat)
                                    <tr>
                                        <td class="text-center">{{ $cat->id }}</td>
                                        <td>{{ $cat->category_name }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ url('update_category/'.$cat->id) }}" 
                                                   class="btn btn-sm btn-success">
                                                    <i class="fa fa-edit"></i> Update
                                                </a>
                                                <a href="{{ url('delete_category/'.$cat->id) }}" 
                                                   class="btn btn-sm btn-danger" style="margin-left: 10px;"
                                                   onclick="return confirmation(event);">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">
                                            <i class="fa fa-exclamation-circle"></i> No categories found.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
                
            </div>
        </div>
    </div>
</section>

@endsection

<script type="text/javascript">
    function confirmation(ev){
    event.preventDefault();
    var urlToRedirect = ev.currentTarget.getAttribute('href');
    console.log(urlToRedirect);
    swal({
        title: "Are you sure to delete this category?",
        text: "If you delete this, it will be gone forever.",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            window.location.href = urlToRedirect;
        } else {
            swal("Your category is safe!");
        }
    });
    
    }
    
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>