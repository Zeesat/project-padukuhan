<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $table = 'articles';

    protected $primaryKey = 'id_article';

    protected $fillable = [
        'title',
        'author',
        'content',
        'date_published',
        'jumlah_dibaca',
    ];

    protected function casts(): array
    {
        return ['date_published' => 'datetime', 'jumlah_dibaca' => 'integer'];
    }
}
