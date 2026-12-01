<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    // Perfis de acesso.
    public const ROLE_ALUNO = 'aluno';

    public const ROLE_ADMIN = 'admin';

    /**
     * Conversao dos tipos dos atributos.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Localiza e-mails equivalentes, preservando contas antigas.
     */
    #[Scope]
    protected function emailEquivalente(
        Builder $query,
        string $email
    ): Builder {
        return $query->whereRaw(
            'LOWER(TRIM(email)) = LOWER(TRIM(?))',
            [$email]
        );
    }

    /**
     * Verifica se o usuario e administrador.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Verifica se o usuario e aluno.
     */
    public function isAluno(): bool
    {
        return $this->role === self::ROLE_ALUNO;
    }

    /**
     * APRs pertencentes ao usuario.
     */
    public function aprs(): HasMany
    {
        return $this->hasMany(Apr::class);
    }

    /**
     * Clientes pertencentes ao usuario.
     */
    public function clientes(): HasMany
    {
        return $this->hasMany(Cliente::class);
    }
}
