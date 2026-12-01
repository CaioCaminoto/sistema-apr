<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EtapaApr extends Model
{
    /**
     * Atributos permitidos para atribuicao em massa.
     */
    protected $fillable = [
        'numero_etapa',
        'descricao',
        'riscos_envolvidos',
        'medidas_controle',
    ];

    /**
     * APR associada a etapa.
     */
    public function apr(): BelongsTo
    {
        return $this->belongsTo(Apr::class);
    }
}
