<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'barber_id',
        'reservation_id',
        'source_type',  // 'walkin' or 'reservation'
        'status',       // 'waiting', 'in_progress', 'completed'
        'subtotal',
        'tip',
        'total',
        'payment_method',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    // ---------- RELATIONSHIPS ----------

    // Barber for walk-in and reservation orders
    public function barber()
    {
        return $this->belongsTo(Barber::class);
    }

    // Reservation is linked for reservation-based orders
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    // Order items (services linked to the order)
    public function items()
    {
        return $this->hasMany(PosOrderItem::class);
    }

    // ---------- HELPERS ----------

    // Recalculate order totals
    public function recalcTotals(): void
    {
        $subtotal = $this->items()->sum('price');
        $this->subtotal = $subtotal;
        $this->total    = $subtotal + ($this->tip ?? 0);
        $this->save();
    }

    // Function to check if the order is a walk-in
    public function isWalkin()
    {
        return $this->source_type === 'walkin';
    }

    // Function to check if the order is a reservation
    public function isReservation()
    {
        return $this->source_type === 'reservation';
    }

    // Function to handle the progression of order status
    public function progressStatus($newStatus)
    {
        $this->status = $newStatus;
        $this->save();
    }
}
