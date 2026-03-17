<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class ManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $managerRole = Role::firstOrCreate(['name' => 'manager']);

        $manager = User::firstOrCreate(
            ['email' => 'manager@ktx.vn'],
            [
                'name' => 'Cán bộ KTX',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'status' => true,
            ]
        );

        if (!$manager->hasRole('manager')) {
            $manager->assignRole($managerRole);
        }
    }
}
