<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border: 1px solid #ddd;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .invoice-header h1 {
            margin: 0;
            font-size: 28px;
            color: #333;
        }

        .invoice-header .order-id {
            font-size: 14px;
            color: #555;
        }

        .customer-details {
            margin-bottom: 25px;
        }

        .customer-details h3 {
            margin-bottom: 8px;
            color: #333;
        }

        .customer-details p {
            margin: 4px 0;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        table thead {
            background: #333;
            color: #fff;
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        table td img {
            width: 80px;
            border: 1px solid #ccc;
            padding: 4px;
        }

        .total-box {
            display: flex;
            justify-content: flex-end;
        }

        .total-box table {
            width: 300px;
        }

        .total-box td {
            padding: 10px;
        }

        .total-box tr:last-child td {
            font-weight: bold;
            font-size: 16px;
        }

        .invoice-footer {
            margin-top: 30px;
            text-align: center;
            color: #777;
            font-size: 13px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
    </style>
</head>
<body>

    <div class="invoice-box">
        <!-- Header -->
        <div class="invoice-header">
            <h1>INVOICE</h1>
            <div class="order-id">
                Order ID: <strong>#{{ $order->id }}</strong>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="customer-details">
            <h3>Bill To:</h3>
            <p><strong>Name:</strong> {{ $order->name }}</p>
            <p><strong>Address:</strong> {{ $order->receiver_address }}</p>
            <p><strong>Phone:</strong> {{ $order->phone }}</p>
        </div>

        <!-- Product Table -->
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $order->product->title }}</td>
                    <td>
                        <img src="{{ asset('products/' . $order->product->image) }}" alt="Product">
                    </td>
                    <td>{{ $order->quantity }}</td>
                    <td>{{ $order->product->price }}</td>
                    <td>{{ $order->quantity * $order->product->price }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Total -->
        <div class="total-box">
            <table>
                <tr>
                    <td>Subtotal</td>
                    <td>{{ $order->quantity * $order->product->price }}</td>
                </tr>
                <tr>
                    <td>Shipping</td>
                    <td>Free</td>
                </tr>
                <tr>
                    <td>Grand Total</td>
                    <td>{{ $order->quantity * $order->product->price }}</td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="invoice-footer">
            Thank you for your purchase! <br>
            This is a system generated invoice.
        </div>
    </div>

</body>
</html>
