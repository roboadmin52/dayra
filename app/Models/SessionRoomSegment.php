<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionRoomSegment extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'room_id',
        'start_time',
        'end_time',
        'price_per_hour_snapshot',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'price_per_hour_snapshot' => 'decimal:2',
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

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
