@extends('admin.master')

@section('content')

<div class="container">

    <a href="{{ route('client.create') }}" class="btn btn-primary mb-3">
        Add Client
    </a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Logo</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        @foreach($clients as $client)

        <tr>

            <td>{{ $client->id }}</td>

            <td>{{ $client->client_name }}</td>

            <td>
                <img src="{{ asset('uploads/clients/'.$client->client_logo) }}"
                     width="100">
            </td>

            <td>
                {{ $client->status == 1 ? 'Active' : 'Inactive' }}
            </td>

            <td>

                <a href="{{ route('client.edit',$client->id) }}"
                   class="btn btn-warning">
                    Edit
                </a>

                <form action="{{ route('client.delete',$client->id) }}"
                      method="POST"
                      style="display:inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Delete
                    </button>
                </form>

            </td>

        </tr>

        @endforeach

    </table>

</div>

@endsection