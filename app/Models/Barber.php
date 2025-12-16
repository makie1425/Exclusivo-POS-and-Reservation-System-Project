<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barber extends Model
{
    use HasFactory;

    // Specify which fields are mass assignable
    protected $fillable = [
        'name',    // Barber's name
        'status',  // Barber's status (available / unavailable)
        'rating',  // Barber's rating (numeric 0–5)
        'avatar',  // Optional column if you have a barber's avatar image
    ];

    /**
     * Relationship to Reservation model.
     * A barber can have many reservations.
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class); // Establishes a "one-to-many" relationship
    }

    /**
     * Relationship to Review model.
     * A barber can have many reviews.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class); // Establishes a "one-to-many" relationship
    }
}
