<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DefaultAccountSeeder extends Seeder
{
    public function run()
    {
        $accounts = [
            ['name' => 'Cash','party_type' => 'account','group_code' => 120],
            ['name' => 'Sale','party_type' => 'account', 'group_code' => 390],
            ['name' => 'Purchase','party_type' => 'account','group_code' => 450],
            ['name' => 'Self','party_type' => 'broker','group_code' => 270],
        ];

        $accounts = array_map(function ($account) {
            $account['slug'] = Str::slug($account['name']);
            return $account;
        }, $accounts);

        DB::table('default_accounts')->upsert(
            $accounts,
            ['slug'],
            ['name','group_code','party_type']
        );


    }
}
