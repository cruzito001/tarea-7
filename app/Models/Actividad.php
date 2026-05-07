<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Actividad extends Model
{
    protected $table = 'actividades';

    protected $fillable = ['materia_id', 'tipo', 'calificacion', 'fecha', 'descripcion'];

    protected function casts(): array
    {
        return [
            'calificacion' => 'decimal:2',
            'fecha' => 'date',
        ];
    }

    public function materia(): BelongsTo
    {
        return $this->belongsTo(Materia::class);
    }
}