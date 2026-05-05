<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Movie;

class ImportMoviesFromTMDB extends Command
{
    protected $signature = 'import:movies-from-tmdb';
    protected $description = 'Import movies from TMDB API';

    public function handle()
    {
        $response = Http::get('https://api.themoviedb.org/3/movie/popular', [
            'api_key' => '003f91f58e4374aa78a8f476e9bec9bb',
            'language' => 'es-ES'
        ]);

        $movies = $response->json()['results'];

        foreach ($movies as $movie) {
            Movie::create([
                'title' => $movie['title'],
                'overview' => $movie['overview'],
                'poster' => 'https://image.tmdb.org/t/p/w500'.$movie['poster_path'],
                'rating' => $movie['vote_average'],
                'category_id' => 1
            ]);
        }

        $this->info('Películas importadas correctamente');
    }
}