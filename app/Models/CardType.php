<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['name', 'max_deposit', 'min_deposit', 'card_cost', 'message', 'icon', 'status', 'slug'])]
class CardType extends Model
{
    protected static function booted(): void
    {
        static::creating(function (CardType $type) {
            if (empty($type->slug)) {
                $type->slug = static::uniqueSlug($type->name);
            }
        });
    }

    protected static function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $i = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$original}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function designs()
    {
        return $this->hasMany(CardDesign::class, 'card_type_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
