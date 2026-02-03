<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UsersSeeder extends Seeder
{
    public function run()
    {
        // Create master user
        DB::table('users')->insert([
            'name' => 'Master User',
            'email' => 'master@example.com',
            'password' => bcrypt('password123'),
            'role' => 'master',
            'remember_token' => Str::random(10),
        ]);

        // Create follower users
        for ($i = 1; $i <= 5; $i++) {
            DB::table('users')->insert([
                'name' => 'Follower User ' . $i,
                'email' => 'follower' . $i . '@example.com',
                'password' => bcrypt('password123'),
                'role' => 'follower',
                'remember_token' => Str::random(10),
            ]);
        }
    }
}