@extends('website.master')

@section('content')

<div class="container py-5" style="margin-top:120px;">

    <div class="row">

        <!-- Sidebar -->

        <div class="col-lg-3 mb-4">

            @include('website.account.sidebar')

        </div>

        <!-- Main Content -->

        <div class="col-lg-9">

            <div class="card border-0 shadow">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <div>

                            <h2 class="fw-bold mb-1">

                                Shipping Addresses

                            </h2>

                            <p class="text-muted mb-0">

                                Manage your delivery addresses

                            </p>

                        </div>

                        <a href="{{ route('shipping.create') }}"
                            class="btn btn-primary">

                            <i class="fas fa-plus me-2"></i>

                            Add New Address

                        </a>

                    </div>

                    @if(session('success'))

                    <div class="alert alert-success">

                        {{ session('success') }}

                    </div>

                    @endif

                    @if($addresses->count()==0)

                    <div class="text-center py-5">

                        <i class="fas fa-map-marker-alt fa-5x text-secondary mb-4"></i>

                        <h3 class="fw-bold">

                            No Shipping Address Found

                        </h3>

                        <p class="text-muted mb-4">

                            Add your first shipping address for faster checkout.

                        </p>

                        <a href="{{ route('shipping.create') }}"
                            class="btn btn-primary btn-lg">

                            <i class="fas fa-plus me-2"></i>

                            Add New Address

                        </a>

                    </div>

                    @else

                    <div class="row">

                        @foreach($addresses as $address)

                        <div class="col-md-6 mb-4">

                            <div class="card border-0 shadow-sm h-100">

                                <div class="card-header bg-white d-flex justify-content-between">

                                    <span class="badge bg-primary">

                                        {{ $address->address_type }}

                                    </span>

                                    <div>

                                        <a href="{{ route('shipping.edit',$address->id) }}"
                                            class="btn btn-sm btn-outline-primary">

                                            <i class="fas fa-edit"></i>

                                        </a>

                                        <a href="{{ route('shipping.delete',$address->id) }}"
                                            onclick="return confirm('Delete this address?')"
                                            class="btn btn-sm btn-outline-danger">

                                            <i class="fas fa-trash"></i>

                                        </a>

                                    </div>

                                </div>

                                <div class="card-body">

                                    <h5 class="fw-bold">

                                        {{ $address->name }}

                                    </h5>

                                    <p class="mb-2">

                                        <i class="fas fa-phone text-primary me-2"></i>

                                        {{ $address->mobile }}

                                    </p>

                                    <p class="mb-2">

                                        <i class="fas fa-map-marker-alt text-danger me-2"></i>

                                        {{ $address->address }}

                                    </p>

                                    <p class="mb-1">

                                        <strong>Taluka :</strong>

                                        {{ $address->taluka }}

                                    </p>

                                    <p class="mb-1">

                                        <strong>District :</strong>

                                        {{ $address->district }}

                                    </p>

                                    <p class="mb-1">

                                        <strong>State :</strong>

                                        {{ $address->state }}

                                    </p>

                                    <p class="mb-0">

                                        <strong>Pincode :</strong>

                                        {{ $address->pincode }}

                                    </p>

                                </div>

                            </div>

                        </div>

                        @endforeach

                    </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection