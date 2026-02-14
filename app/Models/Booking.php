<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'customer_id',
        'start_time',
        'end_time',
        'party_size',
        'status',
        'over_soft_warning',
        'alternative_suggestions',
        'notes',
        'coupon_code_id',
        'confirmation_sent_at',
        'confirmation_sent_by_staff_id',
        'confirmation_decided_at',
        'confirmation_decided_by_staff_id',
        'created_by_staff_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'over_soft_warning' => 'boolean',
            'alternative_suggestions' => 'array',
            'confirmation_sent_at' => 'datetime',
            'confirmation_decided_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function couponCode()
    {
        return $this->belongsTo(CouponCode::class, 'coupon_code_id');
    }

    public function confirmationSentBy()
    {
        return $this->belongsTo(Staff::class, 'confirmation_sent_by_staff_id');
    }

    public function confirmationDecidedBy()
    {
        return $this->belongsTo(Staff::class, 'confirmation_decided_by_staff_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(Staff::class, 'created_by_staff_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeToday($query)
    {
        return $query->whereDate('start_time', now()->toDateString());
    }

    public function scopeFuture($query)
    {
        return $query->where('start_time', '>', now());
    }

    public function scopePendingOrConfirmed($query)
    {
        return $query->whereIn('status', ['pending', 'confirmed']);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeOverlapping($query, $room_id, $start, $end)
    {
        return $query->where('room_id', $room_id)
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_time', [$start, $end])
                    ->orWhereBetween('end_time', [$start, $end])
                    ->orWhere(function ($q2) use ($start, $end) {
                        $q2->where('start_time', '<=', $start)
                            ->where('end_time', '>=', $end);
                    });
            });
    }
}
