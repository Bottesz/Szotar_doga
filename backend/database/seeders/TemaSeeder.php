<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TemaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
            
{
    DB::table('temas')->insert([
        [
            'temaId' => 1,
            'tema_nev' => 'könnyű',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'temaId' => 2,
            'tema_nev' => 'nehéz',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
}
            
        
    }
}
