<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'stock', 'image_url'];

    protected function casts(): array
    {
        return ['price' => 'integer', 'stock' => 'integer'];
    }
}
