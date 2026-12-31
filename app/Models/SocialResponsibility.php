<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialResponsibility extends Model
{
    protected $table = 'social_responsibility';

    public $timestamps = false;

    protected $fillable = [
        'h2',
        'p',
        'img',
    ];
}
