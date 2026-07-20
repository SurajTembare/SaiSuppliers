@extends('admin.master')



@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Contact Messages</h4>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th width="60">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th width="100">Action</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($contacts as $contact)

                    <tr>

                        <td>{{ $contact->id }}</td>

                        <td>{{ $contact->name }}</td>

                        <td>{{ $contact->email }}</td>

                        <td style="max-width:300px;">
                            {{ Str::limit($contact->message,100) }}
                        </td>

                        <td>{{ $contact->created_at->format('d M Y h:i A') }}</td>

                        <td>

                            <form action="{{ route('admin.contacts.destroy',$contact->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this message?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center">
                            No Contact Messages Found
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

           

        </div>

    </div>

</div>

@endsection