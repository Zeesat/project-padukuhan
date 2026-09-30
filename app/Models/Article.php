<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'articles';
    protected $primaryKey = 'id_article';

    protected $fillable = [
        'title',
        'author',
        'content',
        'date_published',
        'jumlah_dibaca',
    ];
}
