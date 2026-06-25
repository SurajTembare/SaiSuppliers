@extends('website.master')

@section('content')

<div class="container py-5" style="margin-top:120px;">

    <div class="row g-4">

        <!-- Sidebar -->

        <div class="col-lg-3  text-white ">

            

            @include('website.account.sidebar')

        </div>
        <!-- Orders Section -->

        <div class="col-lg-9 col-md-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">

                        <i class="fas fa-shopping-bag me-2"></i>

                        My Orders

                    </h4>

                </div>

                <div class="card-body">

                    @if(isset($orders) && count($orders) > 0)

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-light">

                                <tr>

                                    <th>Order ID</th>

                                    <th>Date</th>

                                    <th>Total</th>

                                    <th>Payment</th>

                                    <th>Status</th>

                                    <!-- <th>Action</th> -->

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($orders as $order)

                                <tr>

                                    <td>

                                        #{{ $order->id }}

                                    </td>

                                    <td>

                                        {{ $order->created_at->format('d M Y') }}

                                    </td>

                                    <td>

                                        ₹{{ number_format($order->total_amount) }}

                                    </td>

                                    <td>

                                        {{ $order->payment_method }}

                                    </td>

                                    <td>

                                        @if($order->order_status == 'Pending')

                                        <span class="badge bg-warning">

                                            Pending

                                        </span>

                                        @elseif($order->order_status == 'Confirmed')

                                        <span class="badge bg-info">

                                            Confirmed

                                        </span>

                                        @elseif($order->order_status == 'Shipped')

                                        <span class="badge bg-primary">

                                            Shipped

                                        </span>

                                        @elseif($order->order_status == 'Out For Delivery')

                                        <span class="badge bg-secondary">

                                            Out For Delivery

                                        </span>

                                        @elseif($order->order_status == 'Delivered')

                                        <span class="badge bg-success">

                                            Delivered

                                        </span>

                                        @else

                                        <span class="badge bg-danger">

                                            Cancelled

                                        </span>

                                        @endif

                                    </td>

                                    <!-- <td>

                                        <a href=""
                                            class="btn btn-success btn-sm">

                                            <i class="fas fa-eye me-1"></i>

                                            View

                                        </a>

                                    </td> -->

                                </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    @else

                    <div class="text-center py-5">

                        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>

                        <h4 class="mb-3">

                            No Orders Found

                        </h4>

                        <p class="text-muted">

                            You have not placed any orders yet.

                        </p>

                        <a href="{{ url('/website/products') }}"
                            class="btn btn-primary">

                            Continue Shopping

                        </a>

                    </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection