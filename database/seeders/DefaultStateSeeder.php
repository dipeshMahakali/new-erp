<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DefaultStateSeeder extends Seeder
{
  public function run()
  {
    $states = [
      ['name' => 'Andaman & Nicobar Islands', 'code' => 'AN', 'gst_code' => 35, 'is_union_territory' => true],
      ['name' => 'Andhra Pradesh', 'code' => 'AP', 'gst_code' => 37],
      ['name' => 'Andhra Pradesh (Old)', 'code' => 'AP', 'gst_code' => 28],
      ['name' => 'Arunachal Pradesh', 'code' => 'AR', 'gst_code' => 12],
      ['name' => 'Assam', 'code' => 'AS', 'gst_code' => 18],
      ['name' => 'Bihar', 'code' => 'BR', 'gst_code' => 10],
      ['name' => 'Chandigarh', 'code' => 'CH', 'gst_code' => 4, 'is_union_territory' => true],
      ['name' => 'Chhattisgarh', 'code' => 'CG', 'gst_code' => 22],
      ['name' => 'Dadra and Nagar Haveli', 'code' => 'DN', 'gst_code' => 26, 'is_union_territory' => true],
      ['name' => 'Daman and Diu', 'code' => 'DD', 'gst_code' => 25, 'is_union_territory' => true],
      ['name' => 'Delhi', 'code' => 'DL', 'gst_code' => 7, 'is_union_territory' => true],
      ['name' => 'Goa', 'code' => 'GA', 'gst_code' => 30],
      ['name' => 'Gujarat', 'code' => 'GJ', 'gst_code' => 24],
      ['name' => 'Haryana', 'code' => 'HR', 'gst_code' => 6],
      ['name' => 'Himachal Pradesh', 'code' => 'HP', 'gst_code' => 2],
      ['name' => 'Jammu & Kashmir', 'code' => 'JK', 'gst_code' => 1, 'is_union_territory' => true],
      ['name' => 'Jharkhand', 'code' => 'JH', 'gst_code' => 20],
      ['name' => 'Karnataka', 'code' => 'KA', 'gst_code' => 29],
      ['name' => 'Kerala', 'code' => 'KL', 'gst_code' => 32],
      ['name' => 'Ladakh', 'code' => 'LA', 'gst_code' => 38, 'is_union_territory' => true],
      ['name' => 'Lakshadweep', 'code' => 'LD', 'gst_code' => 31, 'is_union_territory' => true],
      ['name' => 'Madhya Pradesh', 'code' => 'MP', 'gst_code' => 23],
      ['name' => 'Maharashtra', 'code' => 'MH', 'gst_code' => 27],
      ['name' => 'Manipur', 'code' => 'MN', 'gst_code' => 14],
      ['name' => 'Meghalaya', 'code' => 'ML', 'gst_code' => 17],
      ['name' => 'Mizoram', 'code' => 'MZ', 'gst_code' => 15],
      ['name' => 'Nagaland', 'code' => 'NL', 'gst_code' => 13],
      ['name' => 'Odisha', 'code' => 'OR', 'gst_code' => 21],
      ['name' => 'Puducherry', 'code' => 'PY', 'gst_code' => 34, 'is_union_territory' => true],
      ['name' => 'Punjab', 'code' => 'PB', 'gst_code' => 3],
      ['name' => 'Rajasthan', 'code' => 'RJ', 'gst_code' => 8],
      ['name' => 'Sikkim', 'code' => 'SK', 'gst_code' => 11],
      ['name' => 'Tamil Nadu', 'code' => 'TN', 'gst_code' => 33],
      ['name' => 'Telangana', 'code' => 'TS', 'gst_code' => 36],
      ['name' => 'Tripura', 'code' => 'TR', 'gst_code' => 16],
      ['name' => 'Uttarakhand', 'code' => 'UK', 'gst_code' => 5],
      ['name' => 'Uttar Pradesh', 'code' => 'UP', 'gst_code' => 9],
      ['name' => 'West Bengal', 'code' => 'WB', 'gst_code' => 19],
    ];


    foreach ($states as $state) {
      DB::table('states')->updateOrInsert(
        ['gst_code' => $state['gst_code']],
        array_merge([
          'country_id' => 1,
          'status' => true,
          'updated_at' => now(),
          'created_at' => now(),
        ], $state)
      );
    }
  }
}
