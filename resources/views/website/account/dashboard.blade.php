@extends('website.master')

@section('content')

<div class="container py-5" style="margin-top:120px;">

    <div class="row">

        <div class="col-lg-3">

            @include('website.account.sidebar')

        </div>

        <div class="col-lg-9">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h3>
                        Welcome To My Account
                    </h3>

                    <p>
                        Manage profile, orders and addresses.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection