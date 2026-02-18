<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    public function instrument(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
       return $this->belongsTo(Instrument::class);
    }
}
