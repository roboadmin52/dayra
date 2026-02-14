<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_category_id',
        'product_id',
        'description',
        'amount',
        'qty',
        'unit_cost',
        'payment_method',
        'supplier_name',
        'receipt_image_path',
        'purchase_date',
        'notes',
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
            'amount' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'purchase_date' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function expenseCategory()
    {
        return $this->belongsTo(ExpenseCategory::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function addedByStaff()
    {
        return $this->belongsTo(Staff::class, 'added_by_staff_id');
    }
}
