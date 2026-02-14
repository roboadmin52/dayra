<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'qr_key',
        'customer_code',
        'is_member',
        'membership_discount_rate',
        'notes',
        'total_visits',
        'total_spending',
        'last_visit_at',
        'loyalty_points',
        'lifetime_points',
        'points_last_activity_at',
        'no_show_count',
        'is_blacklisted',
        'blacklist_reason',
        'blacklisted_at',
        'blacklisted_by_staff_id',
        'unblacklisted_at',
        'unblacklisted_by_staff_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_member' => 'boolean',
            'is_blacklisted' => 'boolean',
            'membership_discount_rate' => 'decimal:2',
            'blacklisted_at' => 'datetime',
            'last_visit_at' => 'datetime',
            'points_last_activity_at' => 'datetime',
            'total_spending' => 'decimal:2',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }

    public function loyaltyTransactions()
    {
        return $this->hasMany(LoyaltyTransaction::class);
    }

    public function couponUsages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeMembers($query)
    {
        return $query->where('is_member', true);
    }

    public function scopeBlacklisted($query)
    {
        return $query->where('is_blacklisted', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_blacklisted', false);
    }

    /*
    |--------------------------------------------------------------------------
    | Methods
    |--------------------------------------------------------------------------
    */

    public function isBlacklisted(): bool
    {
        return $this->is_blacklisted;
    }

    public function qrImageUrl(): string
    {
        return url("/qr/{$this->qr_key}.png");
    }

    public function refreshStats(): void
    {
        $this->total_visits = $this->sessions()->where('status', 'closed')->count();
        $this->total_spending = $this->sessions()->where('status', 'closed')->sum('total');
        $this->save();
    }
}
