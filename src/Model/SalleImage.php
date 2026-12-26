<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalleImage extends Model
{
    protected $table = 'salle_images';

    protected $fillable = [
        'salle_id',
        'chemin',
        'position',
    ];

    protected $casts = [
        'salle_id' => 'integer',
        'position' => 'integer',
    ];

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }
}
