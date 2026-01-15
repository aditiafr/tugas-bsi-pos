<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'userid' => '1',
            'username' => 'admin',
            'fullname' => 'Administrator',
            'level' => '1',
            'nohp' => '081234567890',
            'address' => 'Jalan Baru',
            'password' => bcrypt('admin123'),
        ]);
        User::create([
            'userid' => '2',
            'username' => 'kasir',
            'fullname' => 'Aditi FR',
            'level' => '0',
            'nohp' => '081234567890',
            'address' => 'Jalan Lama',
            'password' => bcrypt('kasir123'),
        ]);
    }
}
