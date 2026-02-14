<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoyaltyTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'session_id',
        'payment_id',
        'type',
        'points',
        'balance_after',
        'description',
        'created_by_staff_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'created_by_staff_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeEarned($query)
    {
        return $query->where('type', 'earned');
    }

    public function scopeRedeemed($query)
    {
        return $query->where('type', 'redeemed');
    }

    public function scopeExpired($query)
    {
        return $query->where('type', 'expired');
    }

    public function scopeForCustomer($query, $id)
    {
        return $query->where('customer_id', $id);
    }
}
