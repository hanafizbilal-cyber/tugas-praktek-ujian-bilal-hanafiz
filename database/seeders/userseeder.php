<?php

namespace Database\Seeders;

use App\Models\User;
use GuzzleHttp\Promise\Create;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\support\Facades\Hash;

class userseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->createMany([
            [
                'name' => 'Bilal',
                'email' => 'hanafizbilal@gmail.com',
                'password' => Hash::make('admin1234'),
            ],
            [
                'name' => 'aurora',
                'email' => 'rorayoya@gmail.com',
                'password' => Hash::make('admin1234'),
            ],

        ]);
    }
}
