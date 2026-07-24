<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['name', 'category_url'])]
class Category extends Model
{
    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            if (empty($category->category_url)) {
                $category->category_url = static::uniqueSlug($category->name);
            }
        });
    }

    protected static function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $i = 1;

        while (static::where('category_url', $slug)->exists()) {
            $slug = "{$original}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function blogs()
    {
        return $this->hasMany(BlogPost::class, 'category_id');
    }
}
