<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Rules\SenhaCompativelComHash;

class RegisterRequest extends AutenticacaoRequest
{
    /**
     * Permite o cadastro publico de usuarios.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Define as regras de validacao do cadastro.
     */
    public function rules(): array
    {
        return [

            'name' => [
                'bail',
                'required',
                'string',
                'max:255',
                'not_regex:/\x00/',
            ],

            'email' => [
                'bail',
                'required',
                'string',
                'email',
                'max:255',

                function ($attribute, $value, $fail) {

                    $emailExistente = User::query()
                        ->emailEquivalente($value)
                        ->exists();

                    if ($emailExistente) {
                        $fail('Este e-mail ja esta cadastrado.');
                    }
                },
            ],

            'password' => [
                'bail',
                'required',
                'string',
                'min:15',
                'max:64',

                new SenhaCompativelComHash,
            ],

            // Impede a escolha de privilegios.
            'role' => [
                'missing',
            ],
        ];
    }

    /**
     * Personaliza as mensagens de validacao.
     */
    public function messages(): array
    {
        return [

            'name.required' => 'Informe seu nome completo.',

            'name.string' => 'O nome deve ser um texto.',

            'name.max' => 'O nome deve possuir no maximo 255 caracteres.',

            'name.not_regex' => 'O nome possui caracteres invalidos.',

            'email.required' => 'Informe seu e-mail.',

            'email.string' => 'O e-mail deve ser um texto.',

            'email.email' => 'Informe um e-mail valido.',

            'email.max' => 'O e-mail deve possuir no maximo 255 caracteres.',

            'password.required' => 'Informe uma senha.',

            'password.string' => 'A senha deve ser um texto.',

            'password.min' => 'A senha deve possuir pelo menos 15 caracteres.',

            'password.max' => 'A senha deve possuir no maximo 64 caracteres.',

            'role.missing' => 'Nao e permitido definir o perfil de acesso.',
        ];
    }
}
