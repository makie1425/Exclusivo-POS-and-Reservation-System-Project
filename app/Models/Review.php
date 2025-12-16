<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'barber_id',       // the barber being reviewed
        'customer_name',   // the name of the customer leaving the review
        'rating',          // numeric rating (1-5)
        'comment',         // optional review comment
    ];

    // Establish a relationship with the Barber model
    public function barber()
    {
        return $this->belongsTo(Barber::class); // A review belongs to a barber
    }
}
