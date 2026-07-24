<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['blog_post_id', 'name', 'message'])]
class Comment extends Model
{
    public function post()
    {
        return $this->belongsTo(BlogPost::class, 'blog_post_id');
    }
}
