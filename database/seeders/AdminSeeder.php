<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (!User::where('role', 'admin')->exists()) {
            User::create([
                'firstName' => 'Lucianot',
                'lastName' => 'RASAMBAHITA',
                'email' => 'luloaime@gmail.com',
                'password' => Hash::make('Laamoko1'),
                'role' => 'admin',
            ]);
        }
    }
}
