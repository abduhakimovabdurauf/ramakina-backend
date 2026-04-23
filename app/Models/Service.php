<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'description', 'images'];

    protected function casts(): array
    {
        return [
            'name'        => 'array',
            'description' => 'array',
            'images'      => 'array',
        ];
    }
}
