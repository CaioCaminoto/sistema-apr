<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExecutanteApr extends Model
{
    /**
     * Nome da tabela utilizada pelo model.
     */
    protected $table = 'executante_a_p_r_s';

    /**
     * Atributos permitidos para atribuicao em massa.
     */
    protected $fillable = [
        'nome',
        'funcao',
        'matricula',
    ];

    /**
     * APR associada ao executante.
     */
    public function apr(): BelongsTo
    {
        return $this->belongsTo(Apr::class);
    }
}
