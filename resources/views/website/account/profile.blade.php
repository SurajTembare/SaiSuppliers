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
                        Personal Details
                    </h4>

                </div>

                <div class="card-body">

                    <form>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label>Name</label>

                                <input type="text"
                                    class="form-control">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Email</label>

                                <input type="email"
                                    class="form-control">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Mobile</label>

                                <input type="text"
                                    class="form-control">

                            </div>

                        </div>

                        <button class="btn btn-primary">

                            Update Profile

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection