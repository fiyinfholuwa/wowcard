<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['card_accounting_id', 'label', 'design', 'amount', 'status'])]
class Transaction extends Model
{
    public function cardAccounting()
    {
        return $this->belongsTo(CardAccounting::class);
    }
}
