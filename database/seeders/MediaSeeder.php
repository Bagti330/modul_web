<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Media;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        $media = [
            [
                'title' => 'Cowboy Bebop',
                'genre' => 'Action, Sci-Fi',
                'rating' => 8.75,
                'aura' => 'High Energy',
                'episodes' => 26,
                'synopsis' => 'Pemburu hadiah menjelajahi luar angkasa.',
            ],
            [
                'title' => 'Your Lie in April',
                'genre' => 'Drama, Romance',
                'rating' => 8.65,
                'aura' => 'Melancholy',
                'episodes' => 22,
                'synopsis' => 'Kisah pianis muda berbakat dan pemain biola.',
            ],
            [
                'title' => 'Attack on Titan',
                'genre' => 'Action, Fantasy',
                'rating' => 8.55,
                'aura' => 'Binge Mode',
                'episodes' => 25,
                'synopsis' => 'Umat manusia bertahan hidup dari Titan.',
            ],
        ];

        foreach ($media as $item) {
            Media::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
