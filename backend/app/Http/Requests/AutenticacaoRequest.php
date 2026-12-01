<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class AutenticacaoRequest extends FormRequest
{
    /**
     * Normaliza o e-mail antes da validacao, sem modificar a senha.
     */
    protected function prepareForValidation(): void
    {
        $email = $this->input('email');

        if (is_string($email)) {
            $this->merge([
                'email' => strtolower(trim($email, ' ')),
            ]);
        }
    }
}
