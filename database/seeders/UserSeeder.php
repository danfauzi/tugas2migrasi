<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'npm' => 5520123126,
            'username' => 'FufuFafa',
            'first_name' => 'Gibran Alystair',
            'last_name' => 'Hayes Widodo',
            'email' => 'galistairhayes@gmail.com',
            'password' => bcrypt('1234'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            User::create([
                'npm' => fake()->numberBetween(1000000000, 9999999999),
                'username' => fake()->userName(),
                'first_name' => fake()->firstName(),
                'last_name' => fake()->lastName(),
                'email' => fake()->unique()->safeEmail(),
                'password' => bcrypt('1234'),
            ]);
        }
    }
}