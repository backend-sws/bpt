<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'title',
    'headline',
    'category',
    'image_path',
    'short_desc',
    'overview',
    'highlights',
    'cases',
    'meta_title',
    'meta_description',
    'meta_keywords',
    'is_published',
    'sort_order',
])]
class Service extends Model
{
    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'cases' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function imageUrl(): string
    {
        if (! $this->image_path) {
            return asset('images/about-office.jpg');
        }

        if (str_starts_with($this->image_path, 'http') || str_starts_with($this->image_path, '/')) {
            return str_starts_with($this->image_path, '/') ? asset(ltrim($this->image_path, '/')) : $this->image_path;
        }

        return url('/media/'.ltrim($this->image_path, '/'));
    }
}
