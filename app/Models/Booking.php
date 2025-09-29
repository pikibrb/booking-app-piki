<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'sub_field_id',
        'customer_name',
        'booking_date',
        'start_time',
        'end_time',
        'status',
        'payment_status',
        'payment_amount',
        'payment_method',
        'payment_reference',
    ];

    public function subField()
    {
        return $this->belongsTo(SubField::class);
    }
}
