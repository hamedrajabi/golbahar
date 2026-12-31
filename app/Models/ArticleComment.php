<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleComment extends Model
{
    protected $table = 'article_comment';

    public $timestamps = false;

    protected $fillable = [
        'article_id',
        'name',
        'body',
        'fa_date',
        'active',
        'deleted',
    ];

    protected $casts = [
        'active' => 'boolean',
        'deleted' => 'boolean',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}
