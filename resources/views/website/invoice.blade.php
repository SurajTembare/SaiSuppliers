<!DOCTYPE html>
<html>

<head>

    <title>Invoice #{{ $order->id }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        @media print {

            .no-print {
                display: none !important;
            }

        }

        body {
            background: #f8f9fa;
        }

        .invoice-box {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,.1);
        }

    </style>

</head>

<body>

<div class="container mt-5 mb-5">

    <div class="invoice-box">

        <!-- Buttons -->

        <div class="text-end mb-4 no-print">

            <a href="{{ route('invoice.pdf',$order->id) }}"
                class="btn btn-success">

                Download PDF

            </a>

            <button onclick="window.print()"
                class="btn btn-primary">

                Print Invoice

            </button>

        </div>

        <!-- Company Header -->

        <div class="text-center mb-5">

            <h1 class="fw-bold">
                Sai Suppliers
            </h1>

            <p class="mb-0">
                Agricultural & Industrial Products Supplier
            </p>

            <small>
                Invoice Copy
            </small>

        </div>

        <!-- Invoice Details -->

        <div class="row mb-4">

            <div class="col-md-6">

                <h5 class="fw-bold">
                    Customer Details
                </h5>

                <p class="mb-1">
                    <strong>Name:</strong>
                    {{ $order->customer_name }}
                </p>

                <p class="mb-1">
                    <strong>Mobile:</strong>
                    {{ $order->mobile }}
                </p>

                <p class="mb-0">
                    <strong>Address:</strong>
                    {{ $order->address }}
                </p>

            </div>

            <div class="col-md-6 text-end">

                <h5 class="fw-bold">
                    Invoice #{{ $order->id }}
                </h5>

                <p class="mb-1">
                    <strong>Date:</strong>
                    {{ $order->created_at->format('d-m-Y') }}
                </p>

                <p class="mb-1">
                    <strong>Payment:</strong>
                    {{ $order->payment_method }}
                </p>

                <p class="mb-0">
                    <strong>Status:</strong>
                    {{ $order->order_status }}
                </p>

            </div>

        </div>

        <!-- Products -->

        <table class="table table-bordered">

            <thead class="table-light">

                <tr>

                    <th>Product</th>
                    <th width="100">Qty</th>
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
                        ₹{{ number_format($item->price,2) }}
                    </td>

                    <td>
                        ₹{{ number_format($item->price * $item->quantity,2) }}
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

        <!-- Grand Total -->

        <div class="text-end mt-4">

            <h3 class="fw-bold text-primary">

                Grand Total :
                ₹{{ number_format($order->total_amount,2) }}

            </h3>

        </div>

        <hr>

        <!-- Footer -->

        <div class="text-center mt-4">

            <p class="mb-0">

                Thank you for shopping with Sai Suppliers.

            </p>

            <small class="text-muted">

                This is a computer generated invoice.

            </small>

        </div>

    </div>

</div>

</body>

</html>