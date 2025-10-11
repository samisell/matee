<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'owner_id',
        'title',
        'description',
        'address',
        'nightly_rate',
        'min_nights',
        'max_nights',
        'checkin_time',
        'checkout_time',
        'amenities',
        'images',
    ];
}