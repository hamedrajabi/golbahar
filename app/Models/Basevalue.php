<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Basevalue extends Model
{
    protected $table = 'basevalues';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'image_name',
        'address',
        'tel',
        'email',
    ];
}
