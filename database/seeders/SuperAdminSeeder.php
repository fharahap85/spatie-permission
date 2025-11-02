<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create the superadmin user
        $user = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@admin.com',
            'password' => Hash::make('superadmin'),
        ]);

        // Create the 'superadmin' role manually
        $role = Role::create([
            'name' => 'superadmin',
            'guard_name' => 'web',
        ]);

        // Attach the superadmin role to the user
        $user->assignRole($role); // You can also use $user->roles()->attach($role->id);

        // Optionally, you can print a success message
        $this->command->info('Super Admin has been created successfully!');
    }
}
