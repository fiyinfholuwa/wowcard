<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'title', 'content', 'image', 'status'])]
class Testimonial extends Model
{
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
