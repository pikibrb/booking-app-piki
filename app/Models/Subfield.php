<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Subfield extends Model
{
    protected $table = 'sub_fields';
     protected $fillable = ['field_id', 'name'];

    public function field()
    {
        return $this->belongsTo(Field::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
