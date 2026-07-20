@extends('website.master')

@section('content')

<div class="container py-5" style="margin-top:120px;">

    <div class="row">

        <!-- Sidebar -->

        <div class="col-lg-3 mb-4">

            @include('website.account.sidebar')

        </div>

        <!-- Add Address Form -->

        <div class="col-lg-9">

            <div class="card border-0 shadow">

                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">

                        <i class="fas fa-map-marker-alt me-2"></i>

                        Add New Shipping Address

                    </h4>

                    <a href="{{ route('shipping.index') }}"
                        class="btn btn-light btn-sm">

                        <i class="fas fa-arrow-left me-2"></i>

                        Back

                    </a>

                </div>

                <div class="card-body">

                    <form action="{{ route('shipping.store') }}"
                        method="POST">

                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-bold">

                                    Full Name

                                </label>

                                <input type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Enter Full Name"
                                    value="{{ old('name') }}"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-bold">

                                    Mobile Number

                                </label>

                                <input type="text"
                                    name="mobile"
                                    class="form-control"
                                    placeholder="Enter Mobile Number"
                                    value="{{ old('mobile') }}"
                                    required>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-3 mb-3">

                                <label class="form-label fw-bold">

                                    Pincode

                                </label>

                                <input type="text"
                                    name="pincode"
                                    class="form-control"
                                    placeholder="Pincode"
                                    value="{{ old('pincode') }}"
                                    required>

                            </div>

                            <div class="col-md-3 mb-3">

                                <label class="form-label fw-bold">

                                    State

                                </label>

                                <input type="text"
                                    name="state"
                                    class="form-control"
                                    placeholder="State"
                                    value="{{ old('state') }}"
                                    required>

                                    

                            </div>

                            <div class="col-md-3 mb-3">

                                <label class="form-label fw-bold">

                                    District

                                </label>

                                <input type="text"
                                    name="district"
                                    class="form-control"
                                    placeholder="District"
                                    value="{{ old('district') }}"
                                    required>

                            </div>

                            <div class="col-md-3 mb-3">

                                <label class="form-label fw-bold">

                                    Taluka

                                </label>

                                <input type="text"
                                    name="taluka"
                                    class="form-control"
                                    placeholder="Taluka"
                                    value="{{ old('taluka') }}">

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Street Address

                            </label>

                            <textarea
                                name="address"
                                rows="4"
                                class="form-control"
                                placeholder="Enter Complete Address"
                                required>{{ old('address') }}</textarea>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-bold d-block">

                                Address Type

                            </label>

                            <div class="btn-group w-100">

                                <input type="radio"
                                    class="btn-check"
                                    name="address_type"
                                    id="home"
                                    value="Home"
                                    checked>

                                <label class="btn btn-outline-primary"
                                    for="home">

                                    <i class="fas fa-home me-2"></i>

                                    Home

                                </label>

                                <input type="radio"
                                    class="btn-check"
                                    name="address_type"
                                    id="work"
                                    value="Work">

                                <label class="btn btn-outline-primary"
                                    for="work">

                                    <i class="fas fa-building me-2"></i>

                                    Work

                                </label>

                                <input type="radio"
                                    class="btn-check"
                                    name="address_type"
                                    id="other"
                                    value="Other">

                                <label class="btn btn-outline-primary"
                                    for="other">

                                    <i class="fas fa-map-pin me-2"></i>

                                    Other

                                </label>

                            </div>

                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('shipping.index') }}"
                                class="btn btn-outline-secondary">

                                Cancel

                            </a>

                            <button type="submit"
                                class="btn btn-primary px-5">

                                <i class="fas fa-save me-2"></i>

                                Save Address

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection