<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasCompanyContext;

class AccountGroup extends Model
{
    use SoftDeletes, HasCompanyContext;

    protected $fillable = [
        'uuid',
        'name',
        'code',
        'type',
        'parent_id',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(AccountGroup::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(AccountGroup::class, 'parent_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }


    /**
     * Generate the next account code for a company and type.
     *
     * @param int $companyId
     * @param string $type
     * @return int
     */
    public static function nextCode(int $companyId, string $type): int
    {
        $prefixes = [
            'asset'     => 1000000,
            'liability' => 2000000,
            'income'    => 3000000,
            'expense'   => 4000000,
        ];

        $maxCode = self::withTrashed()->where('company_id', $companyId)->max('code');
        
        $prefix = $prefixes[$type] ?? 9000000;

        $maxCode = self::where('company_id', $companyId)
            ->max('code');

        if (!$maxCode || $maxCode < $prefix) {
            return $prefix + 1; 
        }
    
        return $maxCode + 1;

    }
    
}
