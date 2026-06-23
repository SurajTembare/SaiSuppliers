@extends('website.master')

@section('content')

<div class="container py-5 text-center" style="margin-top: 150px;">

    <h1 class="text-success">

        Order Placed Successfully

    </h1>

    <a href="{{route('website.product')}}"
       class="btn btn-primary">

        Continue Shopping

    </a>

</div>

@endsection