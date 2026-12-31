<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'title',
        'description',
        'image_name',
        'image_other',
        'banner_image',
        'state',
        'order_id',
    ];

    protected $casts = [
        'state' => 'boolean',
    ];

    public function banners()
    {
        return $this->hasMany(Banner::class, 'product_id');
    }
}
