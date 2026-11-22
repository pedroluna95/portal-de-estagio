<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutorialProgresso extends Model
{
    protected $table = 'tutorial_progresso';

    protected $fillable = [
        'usuario_id',
        'etapa',
        'concluida',
    ];

    protected $casts = [
        'etapa'     => 'integer',
        'concluida' => 'boolean',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id', 'user_ID');
    }
}
