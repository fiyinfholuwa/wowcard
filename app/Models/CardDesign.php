<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['label', 'design', 'card_type_id', 'status', 'slug'])]
class CardDesign extends Model
{
    protected static function booted(): void
    {
        static::creating(function (CardDesign $design) {
            if (empty($design->slug)) {
                $design->slug = static::uniqueSlug($design->label);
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

    public function type()
    {
        return $this->belongsTo(CardType::class, 'card_type_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
