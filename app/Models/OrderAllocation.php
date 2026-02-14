<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'session_guest_id',
        'order_id',
        'qty_allocated',
        'unit_price_snapshot',
        'allocated_by_staff_id',
        'allocated_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unit_price_snapshot' => 'decimal:2',
            'allocated_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    public function sessionGuest()
    {
        return $this->belongsTo(SessionGuest::class);
    }

    public function allocatedByStaff()
    {
        return $this->belongsTo(Staff::class, 'allocated_by_staff_id');
    }
}
