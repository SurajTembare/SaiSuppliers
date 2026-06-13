@extends('admin.master')

@section('content')

<style>
    .orders-table {
        font-size: 13px;
        table-layout: fixed;
    }

    .orders-table th,
    .orders-table td {
        vertical-align: middle;
        word-wrap: break-word;
        white-space: normal;
    }

    .orders-table img {
        border-radius: 6px;
    }

    .badge {
        font-size: 12px;
        padding: 6px 8px;
    }

    .btn-sm {
        font-size: 12px;
        padding: 4px 6px;
    }
</style>

<div class="container-fluid px-3">
    <h4 class="mb-3 fw-bold">Orders</h4>

    <div class="table-responsive">
        <table class="table table-bordered table-hover orders-table w-100">

            <thead class="table-dark text-center">
                <tr>
                    <th style="width:5%">ID</th>
                    <th style="width:10%">Customer</th>
                    <th style="width:14%">Address</th>
                    <th style="width:10%">Phone</th>
                    <th style="width:12%">Product</th>
                    <th style="width:7%">Image</th>
                    <th style="width:5%">Qty</th>
                    <th style="width:7%">Price</th>
                    <th style="width:8%">Total</th>
                    <th style="width:8%">Status</th>
                    <th style="width:10%">Change Status</th>
                    <th style="width:8%">Payment</th>
                    <th style="width:7%">Print</th>
                </tr>
            </thead>

            <tbody>
                @foreach($orders as $order)
                <tr>

                    <td class="text-center fw-bold">{{ $order->id }}</td>

                    <td>{{ $order->name }}</td>

                    <td>{{ $order->receiver_address }}</td>

                    <td class="text-center">{{ $order->phone }}</td>

                    <td>{{ $order->product->title }}</td>

                    <td class="text-center">
                        <img src="{{ asset('products/'.$order->product->image) }}" width="55">
                    </td>

                    <td class="text-center">{{ $order->quantity }}</td>

                    <td class="text-center">₹{{ $order->product->price }}</td>

                    <td class="text-center fw-bold">₹{{ $order->total_price }}</td>

                    <td class="text-center">
                        @if($order->status == 'inprogress')
                        <span class="badge bg-warning text-dark">In Progress</span>
                        @elseif($order->status == 'On the way')
                        <span class="badge bg-info text-dark">On the way</span>
                        @elseif($order->status == 'Delivered')
                        <span class="badge bg-success text-dark">Delivered</span>
                        @elseif($order->status == 'Cancelled')
                        <span class="badge bg-danger">Cancelled</span>

                        @else
                        <span class="badge bg-secondary">{{ $order->status }}</span>
                        @endif


                    </td>

                    <td class="text-center">
                        <a class="btn btn-primary btn-sm mb-1 w-100"
                            href="{{ url('on_the_way', $order->id) }}">
                            On the way
                        </a>
                        <a class="btn btn-success btn-sm w-100 text-dark"
                            href="{{ url('delivered', $order->id) }}">
                            Delivered
                        </a>
                    </td>


                    <td class="text-center">
                        <span class="badge 
                            {{ $order->payment_status == 'Paid' ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>

                    <td class="text-center">
                        <a class="btn btn-secondary btn-sm"
                            href="{{ url('print_pdf', $order->id) }}">
                            PDF
                        </a>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
 <br>
    <div class="d-flex justify-content-center">
        {{$orders->onEachSide(6)->links()}}
    </div>
</div>

@endsection