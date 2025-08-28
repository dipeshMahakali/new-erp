<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    User::create([
      'name' => 'System',
      'email' => 'root@gmail.com',
      'password' => Hash::make('root@123'),
      'is_approved' => true,
    ]);
  }
}
