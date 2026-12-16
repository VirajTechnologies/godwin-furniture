<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellBackRequest extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'reference_code',
        'name',
        'phone',
        'address',
        'product_info',
        'bill_number',
        'bill_file_path',
        'branch',
        'purchase_date',
        'new_product_choice',
        'notes',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
        ];
    }
}
