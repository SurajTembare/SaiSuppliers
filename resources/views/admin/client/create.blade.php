@extends('admin.master')

@section('content')

<div class="container">

    <h3>Add Client</h3>

    <form action="{{ route('client.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Client Name</label>
            <input type="text" name="client_name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Logo</label>
            <input type="file" name="client_logo" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>

            <select name="status" class="form-control">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <button class="btn btn-success">Save</button>

    </form>

</div>

@endsection