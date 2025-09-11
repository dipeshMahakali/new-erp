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
            
            
            ['name' => 'Assets', 'type' => 'asset', 'code' => 1000, 'parent_code' => null, 'f_v' => 'f_v_1'],
            
            ['name' => 'Current Assets', 'type' => 'asset', 'code' => 1100, 'parent_code' => null, 'f_v' => 'f_v_1'],
            ['name' => 'Cash-in-Hand', 'type' => 'asset', 'code' => 1110, 'parent_code' => 1100, 'f_v' => 'f_v_1'],
            ['name' => 'Bank Accounts', 'type' => 'asset', 'code' => 1120, 'parent_code' => 1100, 'f_v' => 'f_v_1'],
            ['name' => 'Sundry Debtors', 'type' => 'asset', 'code' => 1130, 'parent_code' => 1100, 'f_v' => 'f_v_2'],
            ['name' => 'Stock-in-Hand', 'type' => 'asset', 'code' => 1140, 'parent_code' => 1100, 'f_v' => 'f_v_1'],
            ['name' => 'Loans & Advances (Assets)', 'type' => 'asset', 'code' => 1150, 'parent_code' => 1100, 'f_v' => 'f_v_1'],
            ['name' => 'Securities & Deposits (Assets)', 'type' => 'asset', 'code' => 1160, 'parent_code' => 1100, 'f_v' => 'f_v_1'],
            
            
            
            ['name' => 'Investments', 'type' => 'asset', 'code' => 1200, 'parent_code' => null, 'f_v' => 'f_v_1'],
            
            
            ['name' => 'Fixed Assets', 'type' => 'asset', 'code' => 1300, 'parent_code' => null, 'f_v' => 'f_v_1'],
            
            
            ['name' => 'Liabilities', 'type' => 'liability', 'code' => 1400, 'parent_code' => null, 'f_v' => 'f_v_1'],
            ['name' => 'Bank O/D Accounts', 'type' => 'liability', 'code' => 1410, 'parent_code' => 1400, 'f_v' => 'f_v_1'],
            
            ['name' => 'Current Liabilities', 'type' => 'liability', 'code' => 1500, 'parent_code' => null, 'f_v' => 'f_v_1'],
            ['name' => 'Sundry Creditors', 'type' => 'liability', 'code' => 1510, 'parent_code' => 1500, 'f_v' => 'f_v_2'],
            ['name' => 'Duties & Taxes', 'type' => 'liability', 'code' => 1520, 'parent_code' => 1500, 'f_v' => 'f_v_1'],
            ['name' => 'Provisions / Expenses Payable', 'type' => 'liability', 'code' => 1530, 'parent_code' => 1500, 'f_v' => 'f_v_1'],

            
            
            
            ['name' => 'Loans(Liability)', 'type' => 'liability', 'code' => 1600, 'parent_code' => null, 'f_v' => 'f_v_1'],
            ['name' => 'Secured Loans', 'type' => 'liability', 'code' => 1610, 'parent_code' => 1600, 'f_v' => 'f_v_1'],
            ['name' => 'Unsecured Loans', 'type' => 'liability', 'code' => 1620, 'parent_code' => 1600, 'f_v' => 'f_v_1'],

            ['name' => 'Capital Account', 'type' => 'liability', 'code' => 1700, 'parent_code' => null, 'f_v' => 'f_v_1'],
            ['name' => 'Reserves & Surplus', 'type' => 'liability', 'code' => 1710, 'parent_code' => 1700, 'f_v' => 'f_v_1'],
            
            ['name' => 'Profit & Loss', 'type' => 'liability', 'code' => 1800, 'parent_code' => null, 'f_v' => 'f_v_1'],

            ['name' => 'Pre-operative Expenses', 'type' => 'expense', 'code' => 1900, 'parent_code' => null, 'f_v' => 'f_v_3'],

            ['name' => 'Revenue Accounts', 'type' => 'income', 'code' => 2000, 'parent_code' => null, 'f_v' => 'f_v_3'],
            ['name' => 'Sales', 'type' => 'income', 'code' => 2010, 'parent_code' => 2000, 'f_v' => 'f_v_3'],
            ['name' => 'Direct Income (Operational)', 'type' => 'income', 'code' => 2020, 'parent_code' => 2000, 'f_v' => 'f_v_3'],
            ['name' => 'Indirect Income', 'type' => 'income', 'code' => 2030, 'parent_code' => 2000, 'f_v' => 'f_v_3'],
            ['name' => 'Indirect / Administrative Expenses', 'type' => 'expense', 'code' => 2040, 'parent_code' => 2000, 'f_v' => 'f_v_3'],
            ['name' => 'Direct / Manufacturing Expenses', 'type' => 'expense', 'code' => 2050, 'parent_code' => 2000, 'f_v' => 'f_v_3'],
            ['name' => 'Purchase', 'type' => 'expense', 'code' => 2060, 'parent_code' => 2000, 'f_v' => 'f_v_3'],

            ['name' => 'Suspense Account', 'type' => 'liability', 'code' => 2100, 'parent_code' => null, 'f_v' => 'f_v_1'],
            
        ];

        foreach ($groups as $group) {
            $existing = DB::table('account_groups')
                ->where('code', $group['code'])
                ->first();

            $parentId = null;
            if ($group['parent_code'] !== null) {
                $parentId = DB::table('account_groups')
                    ->where('code', $group['parent_code'])
                    ->value('id');
            }

            $data = [
                'uuid' => $existing->uuid ?? Str::uuid(),
                'company_id' => 1,
                'name' => $group['name'],
                'code' => $group['code'],
                'type' => $group['type'],
                'parent_id' => $parentId,
                'f_v' => $group['f_v'],
                'is_system' => true,
                'status' => 1,
                'updated_at' => now(),
            ];

            if ($existing) {
                DB::table('account_groups')->where('id', $existing->id)->update($data);
            } else {
                DB::table('account_groups')->insert($data);
            }
        }
    }
}
