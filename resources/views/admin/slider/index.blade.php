@extends('admin.master')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Slider List</h3>

        <a href="{{ route('slider.create') }}" class="btn btn-primary">
            Add Slider
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Subtitle</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            @forelse($sliders as $slider)

            <tr>

                <td>{{ $slider->id }}</td>

                <td>
                    <img src="{{ asset('uploads/sliders/'.$slider->image) }}"
                         width="120">
                </td>

                <td>{{ $slider->title }}</td>

                <td>{{ $slider->subtitle }}</td>

                <td>
                    @if($slider->status == 1)
                        Active
                    @else
                        Inactive
                    @endif
                </td>

                <td>

                    <a href="{{ route('slider.edit',$slider->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="{{ route('slider.delete',$slider->id) }}"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this slider?')">
                        Delete
                    </a>

                </td>

            </tr>

            @empty

            <tr>
                <td colspan="6" class="text-center">
                    No Slider Found
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection