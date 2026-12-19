<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'title',
    'category',
    'author_name',
    'featured_image',
    'excerpt',
    'content',
    'meta_title',
    'meta_description',
    'meta_keywords',
    'is_published',
    'published_at',
])]
class BlogPost extends Model
{
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function imageUrl(): string
    {
        if (! $this->featured_image) {
            return asset('images/about-office.jpg');
        }

        if (str_starts_with($this->featured_image, 'http') || str_starts_with($this->featured_image, '/')) {
            return str_starts_with($this->featured_image, '/') ? asset(ltrim($this->featured_image, '/')) : $this->featured_image;
        }

        return url('/media/'.ltrim($this->featured_image, '/'));
    }
}
