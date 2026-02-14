<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionGuest extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'label',
        'joined_at',
        'left_at',
        'is_paid',
        'unpaid_note',
        'closed_by_staff_id',
        'closed_at',
        'time_cost',
        'products_cost',
        'discount_amount',
        'total',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
            'left_at' => 'datetime',
            'closed_at' => 'datetime',
            'is_paid' => 'boolean',
            'time_cost' => 'decimal:2',
            'products_cost' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total' => 'decimal:2',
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

    public function closedByStaff()
    {
        return $this->belongsTo(Staff::class, 'closed_by_staff_id');
    }

    public function allocations()
    {
        return $this->hasMany(OrderAllocation::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
