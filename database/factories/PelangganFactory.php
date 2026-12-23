<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PelangganFactory extends Factory
{
    protected $model = Pelanggan::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'email_diberikan_pada' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4Koyhh518U2ZiE/uTN.Fh7q7Vq/IRXs',
            'remember_token' => Str::random(10),
        ];
    }
}