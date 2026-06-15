<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class AlerteRupture extends Model
{
    protected $fillable = [
        'modele_predictif_id',
        'article_id',
        'date_generation',
        'niveau_risque',
        'jours_avant_rupture',
        'probabilite',
    ];

    protected $casts = [
        'date_generation' => 'datetime',
        'jours_avant_rupture' => 'integer',
        'probabilite' => 'float',
    ];

    public function modelePredictif(): BelongsTo
    {
        return $this->belongsTo(ModelePredictif::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function notifier(): bool
    {
        return true;
    }

    public function genererBonCmd(): string
    {
        return 'CMD-' . Str::upper(Str::random(8));
    }
}
