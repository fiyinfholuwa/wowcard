<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['label', 'delivery_fee', 'status', 'slug'])]
class Location extends Model
{
    protected static function booted(): void
    {
        static::creating(function (Location $location) {
            if (empty($location->slug)) {
                $location->slug = static::uniqueSlug($location->label);
            }
        });
    }

    protected static function uniqueSlug(string $label): string
    {
        $slug = Str::slug($label);
        $original = $slug;
        $i = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$original}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
