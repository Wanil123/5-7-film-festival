<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $json = File::get(database_path('data/news.json'));
        $data = json_decode($json, true);

        foreach ($data['news'] as $obj) {
            News::create([
                'title' => $obj['title'],
                'text' => $obj['text'],
                'date' => $obj['date'],
                'image' => $obj['image'],
            ]);
        }
    }
}
