<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{

protected $table = 'eventos';

   protected $fillable = [
        'user_id',
        'fecha',
        'hora',
        'titulo',
        'descripcion',
    ];

protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
}
