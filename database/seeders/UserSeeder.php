<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
        'npm' => 5520123126,
        'username' => 'FufuFafa',
        'first_name' => ' Gibran Alystair ',
        'last_name' => 'Hayes Widodo',
        'email' => 'galistairhayes@gmail.com',
        'password' => bcrypt ('1234'),

        ]);
    }
}
