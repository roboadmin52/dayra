<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponUsage extends Model
{
    use HasFactory;

    protected $fillable = [
        'coupon_code_id',
        'session_id',
        'session_guest_id',
        'customer_id',
        'discount_applied',
        'commission_amount',
        'commission_paid',
        'commission_paid_at',
        'commission_paid_by_staff_id',
        'applied_by_staff_id',
        'used_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'discount_applied' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'commission_paid' => 'boolean',
            'commission_paid_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function couponCode()
    {
        return $this->belongsTo(CouponCode::class);
    }

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function appliedByStaff()
    {
        return $this->belongsTo(Staff::class, 'applied_by_staff_id');
    }
}
