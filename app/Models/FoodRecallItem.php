<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodRecallItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'gram_dimakan' => 'float',
        'urutan' => 'integer',
    ];

    public function foodRecall(): BelongsTo
    {
        return $this->belongsTo(FoodRecall::class);
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(Bahan::class);
    }

    public function waktuMakan(): BelongsTo
    {
        return $this->belongsTo(WaktuMakan::class);
    }
}
