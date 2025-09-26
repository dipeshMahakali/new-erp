<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class FinancialYear extends BaseMaster
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'is_active',
    ];

    /**
     * Scope for active years.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
