<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $json = File::get("database/data/news.json");
        $data = json_decode($json, true);

        foreach ($data["news"] as $obj) {

            News::create([
                'id' => $obj['id'],
                'title' => $obj['title'],
                'text' => $obj['text'],
                'date' => $obj['date'],
                'image' => $obj['image'],
            ]);

        }
    }
}
