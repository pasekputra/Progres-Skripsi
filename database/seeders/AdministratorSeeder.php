<?php

namespace Database\Seeders;

use App\Models\Administrator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdministratorSeeder extends Seeder
{
    public function run(): void
    {
        Administrator::updateOrCreate(
            ['username' => 'AdministratorPutriayuRent'],   // kunci pencarian
            ['password' => Hash::make('rahasia123')]
        );
    }
}