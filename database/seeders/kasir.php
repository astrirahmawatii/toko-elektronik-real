<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class kasir extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kasirs')->insert([
            'nama_kasir' => 'astrimarhas@gmail.com',
            'no_telp' => '089506028293',
            'username' => 'astri',
            'password' => bcrypt('27')
        ]);
    }
}
