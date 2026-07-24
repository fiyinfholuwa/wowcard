<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['fu_user_id', 'rc_user_id', 'gifting_type', 'paid'])]
class CardAccounting extends Model
{
    protected function casts(): array
    {
        return [
            'paid' => 'boolean',
        ];
    }

    public function userFu()
    {
        return $this->belongsTo(User::class, 'fu_user_id');
    }

    public function userRc()
    {
        return $this->belongsTo(User::class, 'rc_user_id');
    }
}
