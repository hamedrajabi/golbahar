<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteUser extends Model
{
    protected $table = 'tblsite_user';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'mobile_number',
        'register_code',
        'code_use',
        'validation_code',
        'validation_use',
        'ref_link',
        'google_id',
        'username',
        'firstname',
        'email',
        'avatar',
        'create_date',
        'like_str',
        'ip',
    ];

    protected $casts = [
        'code_use' => 'boolean',
        'validation_use' => 'boolean',
    ];
}
