<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserTableSeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run(): void
  {
      // Ensure Root role exists
      $rootRole = Role::firstOrCreate(['name' => 'Root', 'guard_name' => 'web']);

      // Create or get the System user
      $user = User::firstOrCreate(
          ['email' => 'root@gmail.com'],
          [
              'name' => 'System',
              'password' => Hash::make('root@123'),
              'is_approved' => true,
          ]
      );

      // Assign Root role to the user
      $user->assignRole($rootRole);
      $user_id = $user->id;
      // Inserting some data so there can be one row present for updation.
      UserProfile::firstOrCreate(['user_id' => $user_id, 'joining_date' => now()->format('Y-m-d')]);
  }
}
