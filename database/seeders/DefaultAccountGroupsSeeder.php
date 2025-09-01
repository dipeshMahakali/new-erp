<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DefaultAccountGroupsSeeder extends Seeder
{
    public function run()
    {
        $groups = [
            // Assets
            ['name' => 'Assets', 'type' => 'asset', 'code' => 1000, 'parent_code' => null],
            ['name' => 'Current Assets', 'type' => 'asset', 'code' => 1100, 'parent_code' => 1000],
            ['name' => 'Cash', 'type' => 'asset', 'code' => 1110, 'parent_code' => 1100],
            ['name' => 'Bank Accounts', 'type' => 'asset', 'code' => 1120, 'parent_code' => 1100],
            ['name' => 'Accounts Receivable', 'type' => 'asset', 'code' => 1130, 'parent_code' => 1100],
            ['name' => 'Inventory/Stock', 'type' => 'asset', 'code' => 1140, 'parent_code' => 1100],
            ['name' => 'Loans & Advances (Current)', 'type' => 'asset', 'code' => 1150, 'parent_code' => 1100],
            ['name' => 'Fixed Assets', 'type' => 'asset', 'code' => 1200, 'parent_code' => 1000],
            ['name' => 'Land & Building', 'type' => 'asset', 'code' => 1210, 'parent_code' => 1200],
            ['name' => 'Plant & Machinery', 'type' => 'asset', 'code' => 1220, 'parent_code' => 1200],
            ['name' => 'Furniture & Fixtures', 'type' => 'asset', 'code' => 1230, 'parent_code' => 1200],
            ['name' => 'Vehicles', 'type' => 'asset', 'code' => 1240, 'parent_code' => 1200],
            ['name' => 'Intangible Assets', 'type' => 'asset', 'code' => 1250, 'parent_code' => 1200],
            ['name' => 'Investments', 'type' => 'asset', 'code' => 1300, 'parent_code' => 1000],

            // Liabilities
            ['name' => 'Liabilities', 'type' => 'liability', 'code' => 2000, 'parent_code' => null],
            ['name' => 'Current Liabilities', 'type' => 'liability', 'code' => 2100, 'parent_code' => 2000],
            ['name' => 'Accounts Payable', 'type' => 'liability', 'code' => 2110, 'parent_code' => 2100],
            ['name' => 'Accrued Expenses', 'type' => 'liability', 'code' => 2120, 'parent_code' => 2100],
            ['name' => 'Taxes Payable', 'type' => 'liability', 'code' => 2130, 'parent_code' => 2100],
            ['name' => 'Short-term Loans & Borrowings', 'type' => 'liability', 'code' => 2140, 'parent_code' => 2100],
            ['name' => 'Long-term Liabilities', 'type' => 'liability', 'code' => 2200, 'parent_code' => 2000],
            ['name' => 'Long-term Loans', 'type' => 'liability', 'code' => 2210, 'parent_code' => 2200],
            ['name' => 'Bonds / Debentures', 'type' => 'liability', 'code' => 2220, 'parent_code' => 2200],

            // Income
            ['name' => 'Income', 'type' => 'income', 'code' => 3000, 'parent_code' => null],
            ['name' => 'Sales / Revenue', 'type' => 'income', 'code' => 3100, 'parent_code' => 3000],
            ['name' => 'Domestic Sales', 'type' => 'income', 'code' => 3110, 'parent_code' => 3100],
            ['name' => 'Export Sales', 'type' => 'income', 'code' => 3120, 'parent_code' => 3100],
            ['name' => 'Service Income', 'type' => 'income', 'code' => 3130, 'parent_code' => 3100],
            ['name' => 'Other Income', 'type' => 'income', 'code' => 3200, 'parent_code' => 3000],
            ['name' => 'Interest Received', 'type' => 'income', 'code' => 3210, 'parent_code' => 3200],
            ['name' => 'Commission Received', 'type' => 'income', 'code' => 3220, 'parent_code' => 3200],
            ['name' => 'Dividend Income', 'type' => 'income', 'code' => 3230, 'parent_code' => 3200],

            // Expenses
            ['name' => 'Expenses', 'type' => 'expense', 'code' => 4000, 'parent_code' => null],
            ['name' => 'Direct Expenses (COGS)', 'type' => 'expense', 'code' => 4100, 'parent_code' => 4000],
            ['name' => 'Purchase of Goods', 'type' => 'expense', 'code' => 4110, 'parent_code' => 4100],
            ['name' => 'Direct Labour', 'type' => 'expense', 'code' => 4120, 'parent_code' => 4100],
            ['name' => 'Freight Inwards', 'type' => 'expense', 'code' => 4130, 'parent_code' => 4100],
            ['name' => 'Operating / Indirect Expenses', 'type' => 'expense', 'code' => 4200, 'parent_code' => 4000],
            ['name' => 'Rent', 'type' => 'expense', 'code' => 4210, 'parent_code' => 4200],
            ['name' => 'Utilities', 'type' => 'expense', 'code' => 4220, 'parent_code' => 4200],
            ['name' => 'Salaries & Wages', 'type' => 'expense', 'code' => 4230, 'parent_code' => 4200],
            ['name' => 'Repairs & Maintenance', 'type' => 'expense', 'code' => 4240, 'parent_code' => 4200],
            ['name' => 'Printing & Stationery', 'type' => 'expense', 'code' => 4250, 'parent_code' => 4200],
            ['name' => 'Insurance', 'type' => 'expense', 'code' => 4260, 'parent_code' => 4200],
            ['name' => 'Financial Expenses', 'type' => 'expense', 'code' => 4300, 'parent_code' => 4000],
            ['name' => 'Bank Charges', 'type' => 'expense', 'code' => 4310, 'parent_code' => 4300],
            ['name' => 'Interest Paid', 'type' => 'expense', 'code' => 4320, 'parent_code' => 4300],
        ];

        foreach ($groups as $group) {
            $existing = DB::table('default_account_groups')
                ->where('code', $group['code'])
                ->first();


            $data = [
                'uuid' => $existing->uuid ?? Str::uuid(),
                'name' => $group['name'],
                'code' => $group['code'],
                'type' => $group['type'],
                'parent_code' => $group['parent_code'],
                'status' => 1,
                'updated_at' => now(),
            ];

            if ($existing) {
                
                DB::table('default_account_groups')
                    ->where('code', $group['code'])
                    ->update($data);
            } else {
                
                $data['created_at'] = now();
                DB::table('default_account_groups')->insert($data);
            }
        }
    }
}
