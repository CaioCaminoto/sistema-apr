<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class InteiroSemCoercao implements ValidationRule
{
    /**
     * Impede a conversao implicita de booleanos,
     * floats e outros tipos em numeros inteiros.
     *
     * Deve ser utilizada em conjunto com a regra
     * integer do Laravel.
     */
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        if (! is_int($value) && ! is_string($value)) {

            $fail(
                'O campo :attribute deve ser um numero inteiro.'
            );
        }
    }
}
