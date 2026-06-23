@extends('admin.master')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header">

            <h3>Order List</h3>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Customer</th>
                        <th>Mobile</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($orders as $order)

                    <tr>

                        <td>
                            {{ $order->id }}
                        </td>

                        <td>
                            {{ $order->customer_name }}
                        </td>

                        <td>
                            {{ $order->mobile }}
                        </td>

                        <td>
                            ₹{{ $order->total_amount }}
                        </td>

                        <td>
                            {{ $order->payment_method }}
                        </td>

                        <td>

                            <span class="badge bg-warning">

                                {{ $order->order_status }}

                            </span>

                        </td>

                        <td>

                            <a href="{{ route('admin.order.details',$order->id) }}"
                                class="btn btn-primary btn-sm">

                                View

                            </a>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection