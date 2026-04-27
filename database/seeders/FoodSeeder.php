<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Food::create([
           'restourant_id' => 1,
           'category_id' => 1,
           'name' => "copon salat",
           'price' => 45,
           'code' => 'FOOD-251',
           'like_count' => 100,
        ]);
        \App\Models\Food::create([
           'restourant_id' => 2,
           'category_id' => 2,
           'name' => "pivo",
           'price' => 50,
           'code' => 'FOOD-551',
           'like_count' => 500,
        ]);
        \App\Models\Food::create([
           'restourant_id' => 3,
           'category_id' => 3,
           'name' => "cay",
           'price' => 25,
           'code' => 'FOOD-851',
           'like_count' => 150,
        ]);
        \App\Models\Food::create([
           'restourant_id' => 4,
           'category_id' => 4,
           'name' => "Lule",
           'price' => 30,
           'code' => 'FOOD-281',
           'like_count' => 250,
        ]);  
        \App\Models\Food::create([
           'restourant_id' => 5,
           'category_id' => 5,
           'name' => "ot",
           'price' => 15,
           'code' => 'FOOD-991',
           'like_count' => 110,
        ]);   
        \App\Models\Food::create([   
           'restourant_id' => 6,
           'category_id' => 6,
           'name' => "Yumurtga",
           'price' => 25,
           'code' => 'FOOD-221',
           'like_count' => 130,
        ]);   
        \App\Models\Food::create([
           'restourant_id' => 7,
           'category_id' => 7,
           'name' => "Burger",
           'price' => 55,
           'code' => 'FOOD-111',
           'like_count' => 260,
        ]);   
        \App\Models\Food::create([
           'restourant_id' => 8,
           'category_id' => 7,
           'name' => "Nagilty",
           'price' => 60,
           'code' => 'FOOD-252',
           'like_count' => 300,
        ]);   
        \App\Models\Food::create([
           'restourant_id' => 9,
           'category_id' => 4,
           'name' => "Saslik",
           'price' => 30,
           'code' => 'FOOD-248',
           'like_count' => 270,
        ]);   
        \App\Models\Food::create([
           'restourant_id' => 10,
           'category_id' => 3,
           'name' => "pepsi",
           'price' => 10,
           'code' => 'FOOD-501',
           'like_count' => 400,
        ]);   
        \App\Models\Food::create([
           'restourant_id' => 11,
           'category_id' => 3,
           'name' => "Lipton",
           'price' => 15,
           'code' => 'FOOD-751',
           'like_count' => 200,
        ]);   
        \App\Models\Food::create([
           'restourant_id' => 12,
           'category_id' => 2,
           'name' => "Arak",
           'price' => 35,
           'code' => 'FOOD-771',
           'like_count' => 500,
        ]);
        \App\Models\Food::create([
           'restourant_id' => 13,
           'category_id' => 1,
           'name' => "sezer ",
           'price' => 47,
           'code' => 'FOOD-299',
           'like_count' => 105,
        ]); 
        \App\Models\Food::create([
           'restourant_id' => 14,
           'category_id' => 8,
           'name' => "Dograma",
           'price' => 45,
           'code' => 'FOOD-321',
           'like_count' => 120,
        ]); 
        \App\Models\Food::create([
           'restourant_id' => 15,
           'category_id' => 8,
           'name' => "corba",
           'price' => 15,
           'code' => 'FOOD-289',
           'like_count' => 450,
        ]);   
        \App\Models\Food::create([
           'restourant_id' => 1,
           'category_id' => 8,
           'name' => "palaw",
           'price' => 45,
           'code' => 'FOOD-771',
           'like_count' => 990,
           
        ]);
    }
}
