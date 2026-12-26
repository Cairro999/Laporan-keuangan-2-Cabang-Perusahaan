<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Buat role
        Role::firstOrCreate(['name' => 'owner']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'staff_jatiwaringin']);
        Role::firstOrCreate(['name' => 'staff_umbulharjo']);

        // Buat akun owner
        $owner = User::firstOrCreate(
            ['email' => 'sadewo@ampera.com'],
            ['name' => 'Owner Ampera', 'password' => Hash::make('ampera123')]
        );
        $owner->assignRole('owner');
    }
}