<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'booking_id',
        'status',
        'opened_at',
        'closed_at',
        'opened_by_staff_id',
        'closed_by_staff_id',
        'party_size',
        'notes',
        'total_minutes',
        'billable_minutes',
        'time_cost',
        'member_discount_amount',
        'manual_discount_amount',
        'coupon_discount_amount',
        'points_discount_amount',
        'products_cost',
        'total',
        'points_earned',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
            'time_cost' => 'decimal:2',
            'member_discount_amount' => 'decimal:2',
            'manual_discount_amount' => 'decimal:2',
            'coupon_discount_amount' => 'decimal:2',
            'points_discount_amount' => 'decimal:2',
            'products_cost' => 'decimal:2',
            'total' => 'decimal:2',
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

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function openedByStaff()
    {
        return $this->belongsTo(Staff::class, 'opened_by_staff_id');
    }

    public function closedByStaff()
    {
        return $this->belongsTo(Staff::class, 'closed_by_staff_id');
    }

    public function segments()
    {
        return $this->hasMany(SessionRoomSegment::class);
    }

    public function guests()
    {
        return $this->hasMany(SessionGuest::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function discountAdjustments()
    {
        return $this->hasMany(DiscountAdjustment::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeStale($query, $hours = 8)
    {
        return $query->where('status', 'open')
            ->where('opened_at', '<', now()->subHours($hours));
    }
}
