<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CouponCode extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'type',
        'discount_type',
        'discount_value',
        'discount_scope',
        'commission_rate',
        'max_uses',
        'max_uses_per_customer',
        'used_count',
        'min_session_total',
        'valid_from',
        'valid_to',
        'is_active',
        'influencer_name',
        'influencer_phone',
        'influencer_social',
        'influencer_notes',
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
            'discount_value' => 'decimal:2',
            'commission_rate' => 'decimal:2',
            'is_active' => 'boolean',
            'valid_from' => 'date',
            'valid_to' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function createdByStaff()
    {
        return $this->belongsTo(Staff::class, 'created_by_staff_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeValid($query)
    {
        $today = now()->toDateString();
        return $query->active()
            ->where(function ($q) use ($today) {
                $q->whereNull('valid_from')->orWhere('valid_from', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('valid_to')->orWhere('valid_to', '>=', $today);
            })
            ->where(function ($q) {
                $q->whereNull('max_uses')->orWhereColumn('used_count', '<', 'max_uses');
            });
    }

    public function scopeDiscount($query)
    {
        return $query->where('type', 'discount');
    }

    public function scopeReferral($query)
    {
        return $query->where('type', 'referral');
    }

    /*
    |--------------------------------------------------------------------------
    | Methods
    |--------------------------------------------------------------------------
    */

    public function isValid(): bool
    {
        $today = now()->toDateString();
        $is_valid_date = ($this->valid_from === null || $this->valid_from->toDateString() <= $today) &&
                         ($this->valid_to === null || $this->valid_to->toDateString() >= $today);
        $has_uses = ($this->max_uses === null || $this->used_count < $this->max_uses);

        return $this->is_active && $is_valid_date && $has_uses;
    }

    public function remainingUses(): ?int
    {
        if ($this->max_uses === null) return null;
        return max(0, $this->max_uses - $this->used_count);
    }

    public function isUsableByCustomer($customerId): bool
    {
        $uses = $this->usages()->where('customer_id', $customerId)->count();
        return $uses < $this->max_uses_per_customer;
    }
}
