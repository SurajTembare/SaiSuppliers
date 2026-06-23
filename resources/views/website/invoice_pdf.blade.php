<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Invoice #{{ $order->id }}</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:13px;
            color:#333;
            margin:20px;
        }

        .invoice-box{
            border:1px solid #ddd;
            padding:25px;
        }

        .header{
            width:100%;
            margin-bottom:20px;
        }

        .left{
            float:left;
            width:50%;
        }

        .right{
            float:right;
            width:50%;
            text-align:right;
        }

        .clear{
            clear:both;
        }

        .title{
            font-size:30px;
            font-weight:bold;
        }

        .info-box{
            border:1px solid #ddd;
            padding:10px;
            margin-top:15px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table th{
            background:#f2f2f2;
        }

        table th,
        table td{
            border:1px solid #ddd;
            padding:8px;
        }

        .text-right{
            text-align:right;
        }

        .grand-total{
            margin-top:20px;
            text-align:right;
            font-size:20px;
            font-weight:bold;
        }

        .footer{
            margin-top:30px;
            text-align:center;
            color:#666;
        }

    </style>

</head>

<body>

<div class="invoice-box">

    <div class="header">

        <div class="left">

            <div class="title">
                Sai Suppliers
            </div>

            <p>
                Agricultural & Industrial Products Supplier
            </p>

        </div>

        <div class="right">

            <h2>
                INVOICE
            </h2>

            <p>
                Invoice #{{ $order->id }}
            </p>

            <p>
                {{ $order->created_at->format('d-m-Y') }}
            </p>

        </div>

        <div class="clear"></div>

    </div>

    <div class="info-box">

        <strong>Customer Details</strong>

        <br><br>

        Name :
        {{ $order->customer_name }}

        <br>

        Mobile :
        {{ $order->mobile }}

        <br>

        Address :
        {{ $order->address }}

    </div>

    <div class="info-box">

        <strong>Order Information</strong>

        <br><br>

        Payment Method :
        {{ $order->payment_method }}

        <br>

        Order Status :
        {{ $order->order_status }}

    </div>

    <table>

        <thead>

            <tr>

                <th>Product</th>
                <th width="80">Qty</th>
                <th width="120">Price</th>
                <th width="150">Total</th>

            </tr>

        </thead>

        <tbody>

            @foreach($order->items as $item)

            <tr>

                <td>
                    {{ $item->product->product_name }}
                </td>

                <td class="text-right">
                    {{ $item->quantity }}
                </td>

                <td class="text-right">
                    ₹{{ number_format($item->price,2) }}
                </td>

                <td class="text-right">
                    ₹{{ number_format($item->price * $item->quantity,2) }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

    <div class="grand-total">

        Grand Total :
        ₹{{ number_format($order->total_amount,2) }}

    </div>

    <div class="footer">

        Thank you for shopping with Sai Suppliers.

        <br>

        This is a computer generated invoice.

    </div>

</div>

</body>

</html>