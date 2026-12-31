<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MainpageHeader extends Model
{
    protected $table = 'mainpage_header';

    public $timestamps = false;

    protected $fillable = [
        'header_1',
        'p_1',
        'btn_1',
        'btn_2',
        'main_page_image',
    ];
}
