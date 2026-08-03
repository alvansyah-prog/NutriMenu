<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodRecallItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'gram_dimakan' => 'float',
        'urt_dimakan' => 'float',
        'urutan' => 'integer',
        'energi_manual' => 'float',
        'protein_manual' => 'float',
        'lemak_manual' => 'float',
        'karbo_manual' => 'float',
    ];

    public function foodRecall(): BelongsTo
    {
        return $this->belongsTo(FoodRecall::class);
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(Bahan::class);
    }

    public function tkpiMakanan(): BelongsTo
    {
        return $this->belongsTo(TkpiMakanan::class);
    }

    public function waktuMakan(): BelongsTo
    {
        return $this->belongsTo(WaktuMakan::class);
    }
}
