<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class SenhaCompativelComHash implements ValidationRule
{
    /**
     * Verifica a compatibilidade da senha com o driver de hashing.
     * Os limites de caracteres permanecem nos Form Requests.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('A senha deve ser um texto.');

            return;
        }

        if (str_contains($value, "\0")) {
            $fail('A senha possui caracteres invalidos.');

            return;
        }

        if (
            config('hashing.driver', 'bcrypt') === 'bcrypt'
            && strlen($value) > 72
        ) {
            $fail('A senha ultrapassa o limite de 72 bytes.');
        }
    }
}
