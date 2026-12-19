<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'name',
    'state',
    'region',
    'localities',
    'headline',
    'note',
    'content',
    'meta_title',
    'meta_description',
    'meta_keywords',
    'is_published',
    'sort_order',
])]
class Location extends Model
{
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }
}
