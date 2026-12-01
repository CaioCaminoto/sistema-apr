<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    /**
     * Atributos permitidos para atribuicao em massa.
     */
    protected $fillable = [
        'nome',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'tel_residencial',
        'tel_celular',
        'email',
    ];

    /**
     * APRs vinculadas ao cliente.
     */
    public function aprs(): HasMany
    {
        return $this->hasMany(Apr::class);
    }

    /**
     * Usuario proprietario do cliente.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
