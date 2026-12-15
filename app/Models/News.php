<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'text',
        'date',
        'image',
    ];

    /**
     * Accesseur pour formater la date
     * Utilisation dans un fichier blade: $article->formatted_date
     */
    public function getFormattedDateAttribute()
    {
        return Carbon::parse($this->date)->translatedFormat('d F Y');
    }
}
