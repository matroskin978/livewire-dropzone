<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{

    protected $fillable = ['title', 'image', 'gallery'];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
        ];
    }

}
