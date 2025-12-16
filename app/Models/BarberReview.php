<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarberReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'barber_id',
        'customer_name',
        'rating',
        'comment',
    ];

    public function barber()
    {
        return $this->belongsTo(Barber::class);
    }
}
