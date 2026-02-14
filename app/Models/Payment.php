<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'session_guest_id',
        'shift_id',
        'method',
        'amount',
        'reference',
        'received_by_staff_id',
        'paid_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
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

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function receivedByStaff()
    {
        return $this->belongsTo(Staff::class, 'received_by_staff_id');
    }
}
