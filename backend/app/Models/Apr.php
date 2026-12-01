<?php

namespace App\Models;

use App\Support\CodigoPublicoApr;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Apr extends Model
{
    /**
     * Atributos permitidos para atribuicao em massa.
     */
    protected $fillable = [
        'cliente_id',
        'local',
        'atividade',
        'responsavel_nome',
        'responsavel_crea',
        'data_emissao',
    ];

    /**
     * Valores iniciais dos atributos do model.
     */
    protected $attributes = [
        'versao' => 1,
    ];

    /**
     * Conversao dos tipos dos atributos.
     */
    protected $casts = [
        'versao' => 'integer',
    ];

    /**
     * Gera o identificador no servidor em toda nova APR.
     */
    protected static function booted(): void
    {
        static::creating(function (Apr $apr): void {
            $apr->codigo_publico = CodigoPublicoApr::gerar();
        });
    }

    /**
     * Usuario proprietario da APR.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cliente associado a APR.
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Etapas registradas na APR.
     */
    public function etapas(): HasMany
    {
        return $this->hasMany(EtapaApr::class);
    }

    /**
     * Executantes registrados na APR.
     */
    public function executantes(): HasMany
    {
        return $this->hasMany(ExecutanteApr::class);
    }
}
