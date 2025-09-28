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

            ['name' => 'Assets', 'type' => 'asset', 'code' => 100, 'parent_code' => null, 'f_v' => 'f_v_1'],
            
            ['name' => 'Current Assets', 'type' => 'asset', 'code' => 110, 'parent_code' => null, 'f_v' => 'f_v_1'],
            ['name' => 'Cash-in-Hand', 'type' => 'asset', 'code' => 120, 'parent_code' => 100, 'f_v' => 'f_v_1'],
            ['name' => 'Bank Accounts', 'type' => 'asset', 'code' => 130, 'parent_code' => 100, 'f_v' => 'f_v_1'],
            ['name' => 'Stock-in-Hand', 'type' => 'asset', 'code' => 140, 'parent_code' => 100, 'f_v' => 'f_v_1'],
            ['name' => 'Loans & Advances (Assets)', 'type' => 'asset', 'code' => 150, 'parent_code' => 100, 'f_v' => 'f_v_1'],
            ['name' => 'Securities & Deposits (Assets)', 'type' => 'asset', 'code' => 160, 'parent_code' => 100, 'f_v' => 'f_v_1'],
            ['name' => 'Sundry Debtors', 'type' => 'asset', 'code' => 170, 'parent_code' => 100, 'f_v' => 'f_v_2'],

            ['name' => 'Investments', 'type' => 'asset', 'code' => 200, 'parent_code' => null, 'f_v' => 'f_v_1'],
            ['name' => 'Fixed Assets', 'type' => 'asset', 'code' => 210, 'parent_code' => null, 'f_v' => 'f_v_1'],

            ['name' => 'Liabilities', 'type' => 'liability', 'code' => 220, 'parent_code' => null, 'f_v' => 'f_v_1'],
            ['name' => 'Bank O/D Accounts', 'type' => 'liability', 'code' => 230, 'parent_code' => 220, 'f_v' => 'f_v_1'],
            
            ['name' => 'Current Liabilities', 'type' => 'liability', 'code' => 240, 'parent_code' => null, 'f_v' => 'f_v_1'],
            ['name' => 'Provisions / Expenses Payable', 'type' => 'liability', 'code' => 250, 'parent_code' => 240, 'f_v' => 'f_v_1'],
            ['name' => 'Duties & Taxes', 'type' => 'liability', 'code' => 260, 'parent_code' => 240, 'f_v' => 'f_v_1'],
            ['name' => 'Sundry Creditors', 'type' => 'liability', 'code' => 270, 'parent_code' => 240, 'f_v' => 'f_v_2'],

            
            ['name' => 'Loans(Liability)', 'type' => 'liability', 'code' => 310, 'parent_code' => null, 'f_v' => 'f_v_1'],
            ['name' => 'Secured Loans', 'type' => 'liability', 'code' => 320, 'parent_code' => 310, 'f_v' => 'f_v_1'],
            ['name' => 'Unsecured Loans', 'type' => 'liability', 'code' => 330, 'parent_code' => 310, 'f_v' => 'f_v_1'],

            ['name' => 'Capital Account', 'type' => 'liability', 'code' => 340, 'parent_code' => null, 'f_v' => 'f_v_1'],
            ['name' => 'Reserves & Surplus', 'type' => 'liability', 'code' => 350, 'parent_code' => 340, 'f_v' => 'f_v_1'],
            
            ['name' => 'Profit & Loss', 'type' => 'liability', 'code' => 360, 'parent_code' => null, 'f_v' => 'f_v_1'],

            ['name' => 'Pre-operative Expenses', 'type' => 'expense', 'code' => 370, 'parent_code' => null, 'f_v' => 'f_v_3'],

            ['name' => 'Revenue Accounts', 'type' => 'income', 'code' => 380, 'parent_code' => null, 'f_v' => 'f_v_3'],
            ['name' => 'Sales', 'type' => 'income', 'code' => 390, 'parent_code' => 380, 'f_v' => 'f_v_3'],
            ['name' => 'Direct Income (Operational)', 'type' => 'income', 'code' => 400, 'parent_code' => 380, 'f_v' => 'f_v_3'],
            ['name' => 'Indirect Income', 'type' => 'income', 'code' => 410, 'parent_code' => 380, 'f_v' => 'f_v_3'],
            ['name' => 'Indirect / Administrative Expenses', 'type' => 'expense', 'code' => 420, 'parent_code' => 380, 'f_v' => 'f_v_3'],
            ['name' => 'Direct / Manufacturing Expenses', 'type' => 'expense', 'code' => 440, 'parent_code' => 380, 'f_v' => 'f_v_3'],
            ['name' => 'Purchase', 'type' => 'expense', 'code' => 450, 'parent_code' => 380, 'f_v' => 'f_v_3'],

            ['name' => 'Suspense Account', 'type' => 'liability', 'code' => 460, 'parent_code' => null, 'f_v' => 'f_v_1'],
            
        ];

        DB::table('default_account_groups')->insert($groups);

        // foreach ($groups as $group) {


        //     $existing = DB::table('account_groups')
        //         ->where('code', $group['code'])
        //         ->first();

        //     $parentId = null;
        //     if ($group['parent_code'] !== null) {
        //         $parentId = DB::table('account_groups')
        //             ->where('code', $group['parent_code'])
        //             ->value('id');
        //     }

        //     $data = [
        //         'uuid' => $existing->uuid ?? Str::uuid(),
        //         'company_id' => 1,
        //         'name' => $group['name'],
        //         'code' => $group['code'],
        //         'type' => $group['type'],
        //         'parent_id' => $parentId,
        //         'f_v' => $group['f_v'],
        //         'is_system' => true,
        //         'status' => 1,
        //         'updated_at' => now(),
        //     ];

            

        //     if ($existing) {
        //         DB::table('account_groups')->where('id', $existing->id)->update($data);
        //         // DB::table
        //     } else {
        //         $id = DB::table('account_groups')->insertGetId($data);
        //         $seqCode = [
        //             'account_group_id' => $id,
        //             'last_code' => $group['code'] * 100,
        //             'company_id' => 1,
        //         ];
                
        //         DB::table('account_code_sequences')->insert($seqCode);
        //     }
        // }
    }
}
