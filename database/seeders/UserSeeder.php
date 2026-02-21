<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        for ($i = 1; $i <= 20; $i++) {
            $namaLengkap = $faker->name;
            $username = Str::lower(Str::slug($namaLengkap, '')) . $i;

            User::create([
                'name'              => $namaLengkap,
                'username'          => $username,
                'email'             => "user$i@gmail.com",
                'password'          => Hash::make('1234'),
                'role'              => 'user',
                'email_verified_at' => now(),
                'remember_token'    => Str::random(10),
            ]);
        }
    }
}
