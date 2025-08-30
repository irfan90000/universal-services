<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::firstOrCreate(['email' => 'irfaniqbal100000@gmail.com'], [
            'email' => 'irfaniqbal100000@gmail.com',
            'password' => Hash::make('password'),
            'name' => 'Irfan Iqbal',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        User::firstOrCreate(['email' => 'mohsin.shah@gmail.com'], [
            'email' => 'mohsin.shah@gmail.com',
            'password' => Hash::make(Str::random(8)),
            'name' => 'Mohsin Shah',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        User::firstOrCreate(['email' => 'saqib.agha@intelliscence.com'], [
            'email' => 'saqib.agha@intelliscence.com',
            'password' => Hash::make(Str::random(8)),
            'name' => 'Saqib Agha',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        User::firstOrCreate(['email' => 'universalservices@hotmail.co.uk'], [
            'email' => 'universalservices@hotmail.co.uk',
            'password' => Hash::make(Str::random(8)),
            'name' => 'Universal Services',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        User::firstOrCreate(['email' => 'zubair.hafeez@intelliscence.com'], [
            'email' => 'zubair.hafeez@intelliscence.com',
            'password' => Hash::make(Str::random(8)),
            'name' => 'Zubair Hafeez',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
