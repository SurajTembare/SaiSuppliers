@extends('website.master')

@section('content')

<div class="container py-5" style="margin-top:120px;">

    <div class="row">

        <div class="col-lg-3">

            @include('website.account.sidebar')

        </div>

        <div class="col-lg-9">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    <h4>

                        Edit Shipping Address

                    </h4>

                </div>

                <div class="card-body">

                    <form action="{{ route('shipping.update',$address->id) }}"
                        method="POST">

                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label>

                                    Full Name

                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ $address->name }}">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>

                                    Mobile

                                </label>

                                <input
                                    type="text"
                                    name="mobile"
                                    class="form-control"
                                    value="{{ $address->mobile }}">

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-3">

                                <label>

                                    Pincode

                                </label>

                                <input
                                    type="text"
                                    name="pincode"
                                    class="form-control"
                                    value="{{ $address->pincode }}">

                            </div>

                            <div class="col-md-3">

                                <label>

                                    State

                                </label>

                                <input
                                    type="text"
                                    name="state"
                                    class="form-control"
                                    value="{{ $address->state }}">

                            </div>

                            <div class="col-md-3">

                                <label>

                                    District

                                </label>

                                <input
                                    type="text"
                                    name="district"
                                    class="form-control"
                                    value="{{ $address->district }}">

                            </div>

                            <div class="col-md-3">

                                <label>

                                    Taluka

                                </label>

                                <input
                                    type="text"
                                    name="taluka"
                                    class="form-control"
                                    value="{{ $address->taluka }}">

                            </div>

                        </div>

                        <div class="mt-3">

                            <label>

                                Address

                            </label>

                            <textarea
                                name="address"
                                rows="4"
                                class="form-control">{{ $address->address }}</textarea>

                        </div>

                        <div class="mt-3">

                            <label>

                                Address Type

                            </label>

                            <select
                                name="address_type"
                                class="form-select">

                                <option value="Home"
                                    {{ $address->address_type=='Home' ? 'selected' : '' }}>

                                    Home

                                </option>

                                <option value="Work"
                                    {{ $address->address_type=='Work' ? 'selected' : '' }}>

                                    Work

                                </option>

                                <option value="Other"
                                    {{ $address->address_type=='Other' ? 'selected' : '' }}>

                                    Other

                                </option>

                            </select>

                        </div>

                        <div class="mt-4">

                            <button class="btn btn-success">

                                Update Address

                            </button>

                            <a href="{{ route('shipping.index') }}"
                                class="btn btn-secondary">

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection