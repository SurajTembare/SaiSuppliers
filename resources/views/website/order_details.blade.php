@extends('website.master')

@section('content')

<div class="container py-5 mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4"
        style="margin-top:100px;">

        <h2 class="fw-bold">
            Order Details
        </h2>

        <a href="{{ route('invoice',$order->id) }}"
            class="btn btn-success">

            <i class="fas fa-file-invoice me-2"></i>

            View Invoice

        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-white">

            <div class="d-flex justify-content-between align-items-center">

                <h4 class="mb-0">

                    Order #{{ $order->id }}

                </h4>

                @if($order->order_status=='Pending')

                    <span class="badge bg-warning fs-6">
                        Pending
                    </span>

                @elseif($order->order_status=='Confirmed')

                    <span class="badge bg-info fs-6">
                        Confirmed
                    </span>

                @elseif($order->order_status=='Shipped')

                    <span class="badge bg-primary fs-6">
                        Shipped
                    </span>

                @elseif($order->order_status=='Out For Delivery')

                    <span class="badge bg-secondary fs-6">
                        Out For Delivery
                    </span>

                @elseif($order->order_status=='Delivered')

                    <span class="badge bg-success fs-6">
                        Delivered
                    </span>

                @else

                    <span class="badge bg-danger fs-6">
                        Cancelled
                    </span>

                @endif

            </div>

        </div>

        <div class="card-body">

            <!-- Customer Details -->

            <div class="row g-3 mb-4">

                <div class="col-md-3">

                    <div class="border rounded p-3 h-100">

                        <h6 class="fw-bold">
                            Customer Name
                        </h6>

                        <p class="mb-0">
                            {{ $order->customer_name }}
                        </p>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="border rounded p-3 h-100">

                        <h6 class="fw-bold">
                            Mobile Number
                        </h6>

                        <p class="mb-0">
                            {{ $order->mobile }}
                        </p>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="border rounded p-3 h-100">

                        <h6 class="fw-bold">
                            Payment Method
                        </h6>

                        <p class="mb-0">
                            {{ $order->payment_method }}
                        </p>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="border rounded p-3 h-100">

                        <h6 class="fw-bold">
                            Transaction ID
                        </h6>

                        <p class="mb-0">
                            {{ $order->transaction_id ?? 'N/A' }}
                        </p>

                    </div>

                </div>

            </div>

            <!-- Delivery Address -->

            <div class="card mb-4">

                <div class="card-body">

                    <h6 class="fw-bold">
                        Delivery Address
                    </h6>

                    <p class="mb-0">
                        {{ $order->address }}
                    </p>

                </div>

            </div>

            <!-- Tracking Timeline -->

            <div class="card mb-4">

                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">

                        Order Tracking

                    </h5>

                </div>

                <div class="card-body">

                    <div class="row text-center g-3">

                        <div class="col">

                            <div class="p-3 rounded
                            {{ in_array($order->order_status,['Pending','Confirmed','Shipped','Out For Delivery','Delivered']) ? 'bg-success text-white' : 'bg-light' }}">

                                <i class="fas fa-shopping-cart fa-2x mb-2"></i>

                                <div>Placed</div>

                            </div>

                        </div>

                        <div class="col">

                            <div class="p-3 rounded
                            {{ in_array($order->order_status,['Confirmed','Shipped','Out For Delivery','Delivered']) ? 'bg-success text-white' : 'bg-light' }}">

                                <i class="fas fa-check-circle fa-2x mb-2"></i>

                                <div>Confirmed</div>

                            </div>

                        </div>

                        <div class="col">

                            <div class="p-3 rounded
                            {{ in_array($order->order_status,['Shipped','Out For Delivery','Delivered']) ? 'bg-success text-white' : 'bg-light' }}">

                                <i class="fas fa-truck fa-2x mb-2"></i>

                                <div>Shipped</div>

                            </div>

                        </div>

                        <div class="col">

                            <div class="p-3 rounded
                            {{ in_array($order->order_status,['Out For Delivery','Delivered']) ? 'bg-success text-white' : 'bg-light' }}">

                                <i class="fas fa-shipping-fast fa-2x mb-2"></i>

                                <div>Out For Delivery</div>

                            </div>

                        </div>

                        <div class="col">

                            <div class="p-3 rounded
                            {{ $order->order_status == 'Delivered' ? 'bg-success text-white' : 'bg-light' }}">

                                <i class="fas fa-box-open fa-2x mb-2"></i>

                                <div>Delivered</div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Product Table -->

            <table class="table table-bordered table-striped">

                <thead class="table-light">

                    <tr>

                        <th>Product Name</th>
                        <th width="120">Quantity</th>
                        <th width="150">Price</th>
                        <th width="150">Total</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($order->items as $item)

                    <tr>

                        <td>
                            {{ $item->product->product_name }}
                        </td>

                        <td>
                            {{ $item->quantity }}
                        </td>

                        <td>
                            ₹{{ number_format($item->price) }}
                        </td>

                        <td>
                            ₹{{ number_format($item->price * $item->quantity) }}
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

            <div class="text-end mt-4">

                <h3 class="fw-bold text-primary">

                    Grand Total :
                    ₹{{ number_format($order->total_amount) }}

                </h3>

            </div>

        </div>

    </div>

</div>

@endsection