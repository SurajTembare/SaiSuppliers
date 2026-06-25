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
                        Change Password
                    </h4>

                </div>

                <div class="card-body">

                    <form>

                        <div class="mb-3">

                            <label>
                                Current Password
                            </label>

                            <input type="password"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label>
                                New Password
                            </label>

                            <input type="password"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label>
                                Confirm Password
                            </label>

                            <input type="password"
                                class="form-control">

                        </div>

                        <button class="btn btn-success">

                            Change Password

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection