<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $studentRole = Role::firstOrCreate(['name' => 'student']);

        $student1 = User::firstOrCreate(
            ['email' => 'student1@ktx.vn'],
            [
                'name' => 'Sinh viên 1',
                'password' => Hash::make('password'),
                'role' => 'student',
                'status' => true,
            ]
        );
        $student1->assignRole($studentRole);

        $student2 = User::firstOrCreate(
            ['email' => 'student2@ktx.vn'],
            [
                'name' => 'Sinh viên 2',
                'password' => Hash::make('password'),
                'role' => 'student',
                'status' => true,
            ]
        );
        $student2->assignRole($studentRole);
    }
}
