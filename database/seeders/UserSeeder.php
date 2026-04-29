<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'User One',
                'email' => 'user1@gmail.com',
                'password' => Hash::make('123456'),
            ],
            [
                'id' => 2,
                'name' => 'User Two',
                'email' => 'user2@gmail.com',
                'password' => Hash::make('123456'),
            ],
            [
                'id' => 3,
                'name' => 'User Three',
                'email' => 'user3@gmail.com',
                'password' => Hash::make('123456'),
            ],
        ]);
    }
}