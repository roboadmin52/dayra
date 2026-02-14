<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'product_id',
        'qty',
        'qty_remaining',
        'price_at_purchase',
        'added_by_staff_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_at_purchase' => 'decimal:2',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function addedByStaff()
    {
        return $this->belongsTo(Staff::class, 'added_by_staff_id');
    }

    public function allocations()
    {
        return $this->hasMany(OrderAllocation::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeWithRemaining($query)
    {
        return $query->where('qty_remaining', '>', 0);
    }
}
