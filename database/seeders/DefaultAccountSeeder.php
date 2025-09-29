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
            ['name' => 'Cash','group_code' => 120],
            ['name' => 'Sale', 'group_code' => 390],
            ['name' => 'Purchase','group_code' => 450],
        ];

        DB::table('default_accounts')->upsert(
            $accounts,
            ['name'],
            ['name','group_code']
        );


    }
}
