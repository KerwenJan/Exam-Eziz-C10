<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RestourantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $restourants = [
            ['name' => 'Koz Doner', 'address' => 'Hitrovka', 'rating' => 4.5, 'phone_number' => 65121111],
            ['name' => 'Ayperi Kafe', 'address' => 'Nagina', 'rating' => 4.3, 'phone_number' => 61152322],
            ['name' => 'Kuoo kudo', 'address' => 'Gorogly Koce', 'rating' => 3.6, 'phone_number' => 6589626],
            ['name' => 'CZN Burak', 'address' => 'Arkac', 'rating' => 5.0, 'phone_number' => 65777755],
            ['name' => 'La Casa', 'address' => 'Arkac', 'rating' => 4.4, 'phone_number' => 6226266],
            ['name' => 'Durli Doner', 'address' => 'Arkac', 'rating' => 3.3, 'phone_number' => 63536380],
            ['name' => 'Ak Dag', 'address' => 'Arkac', 'rating' => 4.2, 'phone_number' => 63252466],
            ['name' => 'Kemine Doner', 'address' => 'Kim rayon', 'rating' => 2.3, 'phone_number' => 62525266],
            ['name' => 'Katmer', 'address' => 'Ashgabat', 'rating' => 4.3, 'phone_number' => 65855851],
            ['name' => 'Kemine bistro', 'address' => 'Kemine', 'rating' => 4.2, 'phone_number' => 62211111],
            ['name' => 'Melhem', 'address' => 'Ashgabat', 'rating' => 4.6, 'phone_number' => 65122211],
            ['name' => 'Nurana', 'address' => 'Juma Halmyradov St', 'rating' => 3.6, 'phone_number' => 64825851],
            ['name' => 'Hurma', 'address' => 'Berkarar', 'rating' => 4.3, 'phone_number' => 61114475],
            ['name' => 'Tagamcy', 'address' => 'Kemine', 'rating' => 4.3, 'phone_number' => 65775788],
            ['name' => 'Central Park', 'address' => '5 Ayak', 'rating' => 5.0, 'phone_number' => 65696696],
        ];

        foreach ($restourants as $restourant) {
            \App\Models\Restourant::create([
                'name'=> $restourant['name'],
                'address'=> $restourant['address'],
                'rating'=> $restourant['rating'],
                'phone_number'=> $restourant['phone_number'],
            ]);
        }
    }
}
