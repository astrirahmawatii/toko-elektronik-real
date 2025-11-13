<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
        'nama_user'=>'astriiiii',
        'username'=>'astri',
        'email'=>'astri@gmail.com',
        'password'=> bcrypt('27'),
       ]);
    }
}
