<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    public function run()
{
    for ($i = 1; $i <= 200; $i++) {

        Movie::create([
            'title' => 'Película ' . $i,
            'overview' => 'Descripción ' . $i,
            'poster' => 'https://via.placeholder.com/300x450?text=' . $i,
            'rating' => rand(1,10),
            'category_id' => rand(1,3)
        ]);

    }
}
}