<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apr extends Model
{
    /**
     * Atributos permitidos para atribuicao em massa.
     */
    protected $fillable = [
        'user_id',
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
     * Usuario proprietario da APR.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cliente associado a APR.
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Etapas registradas na APR.
     */
    public function etapas()
    {
        return $this->hasMany(EtapaApr::class);
    }

    /**
     * Executantes registrados na APR.
     */
    public function executantes()
    {
        return $this->hasMany(ExecutanteApr::class);
    }
}