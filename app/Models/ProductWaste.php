<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductWaste extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'qty',
        'reason',
        'recorded_by_staff_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function recordedByStaff()
    {
        return $this->belongsTo(Staff::class, 'recorded_by_staff_id');
    }
}
