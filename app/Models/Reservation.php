<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\User;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'contact_number',
        'address',
        'barber_id',
        'date',
        'time',
        'status',
        'user_id',
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime:H:i',   // treat as time-only
    ];

    public function barber()
    {
        return $this->belongsTo(Barber::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class)
                    ->withPivot('price_at_booking')
                    ->withTimestamps();
    }

    /**
     * The customer account that owns this reservation (optional).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
