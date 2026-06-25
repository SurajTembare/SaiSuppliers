@extends('website.master')

@section('content')

<div class="container py-5" style="margin-top:120px;">

    <div class="row">

        <div class="col-lg-3">

            @include('website.account.sidebar')

        </div>

        <div class="col-lg-9">

            <div class="card shadow-sm">

                <div class="card-header">

                    <h4>
                        Address Information
                    </h4>

                </div>

                <div class="card-body">

                    <textarea
                        class="form-control"
                        rows="5"></textarea>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection