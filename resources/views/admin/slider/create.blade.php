@extends('admin.master')

@section('content')
@if ($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<div class="container-fluid">

    <div class="card">

        <div class="card-header">
            <h4>Add Slider</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('slider.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label>Slider Title</label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Slider Subtitle</label>

                    <textarea name="subtitle"
                              rows="4"
                              class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label>Slider Image</label>

                    <input type="file"
                           name="image"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Status</label>

                    <select name="status"
                            class="form-control">

                        <option value="1">
                            Active
                        </option>

                        <option value="0">
                            Inactive
                        </option>

                    </select>
                </div>

                <button type="submit"
                        class="btn btn-success">

                    Save Slider

                </button>

                <a href="{{ route('slider.index') }}"
                   class="btn btn-secondary">

                    Back

                </a>

            </form>

        </div>

    </div>

</div>

@endsection