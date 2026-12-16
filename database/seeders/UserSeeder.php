<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = ['role_id' => 1, 'name' => 'teste', 'email' => 'teste@gmail.com', 'password' => 'teste123'];

        User::updateOrCreate(
            ['name' => $user['name']],
            $user
        );
    }
}
