<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class userseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin12@gmail.com',
            'alamat' => 'Jl. Admin No. 1, Jakarta',
            'password' => Hash::make('12345'),
        ]);

        User::create([
            'name' => 'fahri',
            'email' => 'fahri@gmail.com',
            'alamat' => 'sayati rt2/rw4',
            'password' => Hash::make('12345'),
        ]);

    }
}
