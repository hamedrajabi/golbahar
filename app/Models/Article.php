<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'articles';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'teacher_id',
        'image',
        'category_id',
        'body',
        'key_word',
        'seen',
        'fa_date',
    ];

    public function comments()
    {
        return $this->hasMany(ArticleComment::class, 'article_id')
            ->where('active', 1)
            ->where('deleted', 0);
    }
}
