<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingAddress extends Model
{
    protected $fillable = [

        'user_id',
        'name',
        'mobile',
        'pincode',
        'state',
        'district',
        'taluka',
        'address',
        'address_type',
        'is_default'

    ];
}