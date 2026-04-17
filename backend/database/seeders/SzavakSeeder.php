<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SzavakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {   
        
        
            DB::table('szavaks')->insert([

            [   'id' => 1,
                'angol'=> 'beautiful',
                'magyar'=> 'gyönyörű',
                'temaId'=> 1,
            ],
        

        
            [   
                'id' => 2,
                'angol'=> 'diligent',
                'magyar'=> 'okos',
                'temaId'=> 1,
            ],
        

        
            [   'id' => 3,
                'angol'=> 'curious',
                'magyar'=> ' ',
                'temaId'=> 2,
            ],



            [   'id' => 4,
                'angol'=> 'sleepy',
                'magyar'=> 'álmos ',
                'temaId'=> 1,
            ],



            [   'id' => 5,
                'angol'=> 'hungry',
                'magyar'=> 'éhes',
                'temaId'=> 1,
            ],



            [   'id' => 6,
                'angol'=> 'headache',
                'magyar'=> 'fefájás ',
                'temaId'=> 2,
            ],



        ]);
    }
}
