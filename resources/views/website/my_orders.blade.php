@extends('website.master')

@section('content')

<div class="container py-5 mt-5">

    <h2 class="fw-bold mb-4" style="margin-top:100px;">
        My Orders
    </h2>

    <div class="card shadow-sm">

        <div class="card-body">

            <table class="table table-bordered">

                <thead class="table-light">

                    <tr>

                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($orders as $order)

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

                            @if($order->order_status=='Pending')
                                <span class="badge bg-warning">
                                    Pending
                                </span>

                            @elseif($order->order_status=='Confirmed')
                                <span class="badge bg-info">
                                    Confirmed
                                </span>

                            @elseif($order->order_status=='Shipped')
                                <span class="badge bg-primary">
                                    Shipped
                                </span>

                            @elseif($order->order_status=='Out For Delivery')
                                <span class="badge bg-secondary">
                                    Out For Delivery
                                </span>

                            @elseif($order->order_status=='Delivered')
                                <span class="badge bg-success">
                                    Delivered
                                </span>

                            @else
                                <span class="badge bg-danger">
                                    Cancelled
                                </span>
                            @endif

                        </td>

                        <td>

                            <a href="{{ route('my.order.details',$order->id) }}"
                                class="btn btn-primary btn-sm">

                                View

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="text-center">

                            No Orders Found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection