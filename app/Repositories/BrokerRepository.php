<?php

namespace App\Repositories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BrokerRepository extends BaseRepository
{
    public function __construct(Item $item)
    {
        parent::__construct($item);
    }

    /**
     * Create new item.
     */
    public function create(array $data): Item
    {
        return DB::transaction(function () use ($data) {
            // dd($data);

            $lastSku = $this->model->where('company_id', $data['company_id'])->max('sku');

            $nextNumber = $lastSku ? intval(preg_replace('/[^0-9]/', '', $lastSku)) + 1 : 1;

            $data['sku'] = 'SKU-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

            
            $item = $this->model->create($data);

            // Set opening balances
            $openingQty   = (float) ($data['opening_qty'] ?? 0);
            $openingValue = (float) ($data['opening_value'] ?? 0);
            $openingRate  = ($openingQty > 0 && $openingValue > 0) ? $openingValue / $openingQty : 0;

            $item->yearBalances()->create([
                ...Arr::only($data, ['opening_value', 'opening_qty']),
                'financial_year_id' => $data['financial_year_id'],
                'opening_rate'      => $openingRate,
                'company_id'        => $item->company_id,
            ]);

            return $item;
        });
    }

    /**
     * Update existing item.
     */
    public function update(Model $item, array $data): Model
    {
        return DB::transaction(function () use ($item, $data) {
            $item->update($data);

            $openingQty   = (float) ($data['opening_qty'] ?? 0);
            $openingValue = (float) ($data['opening_value'] ?? 0);
            $openingRate  = ($openingQty > 0 && $openingValue > 0)
                ? $openingValue / $openingQty
                : 0;

            $financialYearId = session('financial_year_id');


            $yearBalance = $item->yearBalances()
                ->where('financial_year_id', $financialYearId)
                ->first();

            if ($yearBalance) {
                $yearBalance->update([
                    ...Arr::only($data, ['opening_value', 'opening_qty']),
                    'opening_rate' => $openingRate,
                ]);
            }

            return $item->fresh();
        });
    }

    public function hasAccounts(Item $item): bool
    {
        return $item->accounts()->exists();
    }
}
