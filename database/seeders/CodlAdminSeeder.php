<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CodlAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'codl.admin@utem.edu.my'],
            [
                'name' => 'CODL Admin',
                'password' => Hash::make('ChangeMe123!'),
                'role' => 'codl_admin',
            ]
        );
    }
}