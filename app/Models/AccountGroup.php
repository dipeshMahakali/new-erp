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
        'f_v'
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
    public static function nextCode(int $companyId): int
    {
        $maxCode = self::withTrashed()
            ->where('company_id', $companyId)
            ->max('code');

        if (!$maxCode) {
            return $maxCode + 10;
        }

        return $maxCode + 10;
    }

    
}
