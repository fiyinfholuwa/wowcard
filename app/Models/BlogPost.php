<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['subject', 'content', 'image', 'category_id', 'status', 'slug'])]
class BlogPost extends Model
{
    protected static function booted(): void
    {
        static::creating(function (BlogPost $post) {
            if (empty($post->slug)) {
                $post->slug = static::uniqueSlug($post->subject);
            }
        });
    }

    protected static function uniqueSlug(string $subject): string
    {
        $slug = Str::slug($subject);
        $original = $slug;
        $i = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$original}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function cat()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'blog_post_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
