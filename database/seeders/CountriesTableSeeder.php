<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CountriesTableSeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run(): void
    {
        DB::table('countries')->insert([
            [
                'name'       => 'India',
                'code'       => 'IND', // ISO 3166-1 alpha-3 code
                'gst_code'   => 1,     // You can keep 1 for India
                'status'     => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
