<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscountAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'session_guest_id',
        'scope',
        'type',
        'value',
        'computed_amount',
        'internal_note',
        'applied_by_staff_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'computed_amount' => 'decimal:2',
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

    public function sessionGuest()
    {
        return $this->belongsTo(SessionGuest::class);
    }

    public function appliedByStaff()
    {
        return $this->belongsTo(Staff::class, 'applied_by_staff_id');
    }
}
