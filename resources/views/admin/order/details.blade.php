@extends('admin.master')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">
            Order Details
        </h2>

        <a href="{{ route('invoice',$order->id) }}"
           target="_blank"
           class="btn btn-primary">

            <i class="fas fa-file-invoice me-2"></i>

            View Invoice

        </a>

    </div>

    <div class="card shadow">

        <div class="card-header bg-white">

            <div class="d-flex justify-content-between align-items-center">

                <h3 class="mb-0">

                    Order #{{ $order->id }}

                </h3>

                @if($order->order_status == 'Pending')

                    <span class="badge bg-warning fs-6">
                        Pending
                    </span>

                @elseif($order->order_status == 'Confirmed')

                    <span class="badge bg-info fs-6">
                        Confirmed
                    </span>

                @elseif($order->order_status == 'Shipped')

                    <span class="badge bg-primary fs-6">
                        Shipped
                    </span>

                @elseif($order->order_status == 'Delivered')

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

            <!-- Customer Information -->

            <div class="row g-3 mb-4">

                <div class="col-md-4">

                    <div class="card border h-100">

                        <div class="card-body">

                            <h6 class="fw-bold text-primary">
                                Customer Name
                            </h6>

                            <p class="mb-0">
                                {{ $order->customer_name }}
                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card border h-100">

                        <div class="card-body">

                            <h6 class="fw-bold text-primary">
                                Mobile Number
                            </h6>

                            <p class="mb-0">
                                {{ $order->mobile }}
                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card border h-100">

                        <div class="card-body">

                            <h6 class="fw-bold text-primary">
                                Payment Method
                            </h6>

                            <p class="mb-0">
                                {{ $order->payment_method }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Address -->

            <div class="card border mb-4">

                <div class="card-body">

                    <h5 class="fw-bold">

                        Delivery Address

                    </h5>

                    <p class="mb-0">

                        {{ $order->address }}

                    </p>

                </div>

            </div>

            <!-- Update Status -->

            <div class="card border mb-4">

                <div class="card-body">

                    <h5 class="fw-bold mb-3">

                        Update Order Status

                    </h5>

                    <form action="{{ route('admin.order.status',$order->id) }}"
                          method="POST">

                        @csrf

                        <div class="row">

                            <div class="col-md-4">

                                <select name="order_status"
                                        class="form-select">

                                    <option value="Pending"
                                        {{ $order->order_status == 'Pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="Confirmed"
                                        {{ $order->order_status == 'Confirmed' ? 'selected' : '' }}>
                                        Confirmed
                                    </option>

                                    <option value="Shipped"
                                        {{ $order->order_status == 'Shipped' ? 'selected' : '' }}>
                                        Shipped
                                    </option>

                                     <option value="Out For Delivery"
                                        {{ $order->order_status == 'Out For Delivery' ? 'selected' : '' }}>
                                        Out For Delivery
                                    </option>
                                  
                                  
                                    <option value="Delivered"
                                        {{ $order->order_status == 'Delivered' ? 'selected' : '' }}>
                                        Delivered
                                    </option>
                                    

                                    <option value="Cancelled"
                                        {{ $order->order_status == 'Cancelled' ? 'selected' : '' }}>
                                        Cancelled
                                    </option>

                                </select>

                            </div>

                            <div class="col-md-2">

                                <button type="submit"
                                        class="btn btn-success">

                                    Update Status

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

            <!-- Products -->

            <div class="card border">

                <div class="card-header bg-light">

                    <h5 class="mb-0">
                        Ordered Products
                    </h5>

                </div>

                <div class="card-body p-0">

                    <table class="table table-bordered table-striped mb-0">

                        <thead>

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

                </div>

            </div>

            <!-- Grand Total -->

            <div class="text-end mt-4">

                <h2 class="fw-bold text-success">

                    Grand Total :
                    ₹{{ number_format($order->total_amount) }}

                </h2>

            </div>

        </div>

    </div>

</div>

@endsection