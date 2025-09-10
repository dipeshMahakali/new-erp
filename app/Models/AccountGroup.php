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

    public function accountCodeSequence()
    {
        return $this->hasOne(AccountCodeSequence::class, 'account_group_id');
    }

    public function accounts(){
        return $this->hasMany(Account::class, 'account_group_id');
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
            'asset'     => 1000,
            'liability' => 2000,
            'income'    => 3000,
            'expense'   => 4000,
        ];

        $maxLimits = [
            'asset'     => 1999,
            'liability' => 2999,
            'income'    => 3999,
            'expense'   => 4999,
        ];

        $prefix = $prefixes[$type] ?? 9000;
        $maxLimit = $maxLimits[$type] ?? 9999;

        
        $maxCode = self::withTrashed()
            ->where('company_id', $companyId)
            ->where('code', '>=', $prefix)
            ->where('code', '<=', $maxLimit)
            ->max('code');

        if (!$maxCode || $maxCode < $prefix) {
            return $prefix + 1;
        }

        if ($maxCode >= $maxLimit) {
            throw new \Exception("Maximum code limit reached for type: $type");
        }

        return $maxCode + 1;
    }

    
}
