<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InsuranceProduct extends Model
{
    protected $fillable = [
        'code',
        'name',
        'category',
        'description',
        'premium',
        'coverage_amount',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'premium' => 'decimal:2',
            'coverage_amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
