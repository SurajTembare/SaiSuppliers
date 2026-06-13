@extends('admin.master')

@section('content')

<div class="container">

<form action="{{ route('client.update',$client->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Client Name</label>
        <input type="text"
               name="client_name"
               value="{{ $client->client_name }}"
               class="form-control">
    </div>

    <div class="mb-3">

        <img src="{{ asset('uploads/clients/'.$client->client_logo) }}"
             width="100">

        <input type="file"
               name="client_logo"
               class="form-control mt-2">
    </div>

    <div class="mb-3">

        <select name="status" class="form-control">

            <option value="1" {{ $client->status==1?'selected':'' }}>
                Active
            </option>

            <option value="0" {{ $client->status==0?'selected':'' }}>
                Inactive
            </option>

        </select>

    </div>

    <button class="btn btn-success">
        Update
    </button>

</form>

</div>

@endsection