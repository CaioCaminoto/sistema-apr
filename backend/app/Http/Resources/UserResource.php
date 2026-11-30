<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Define exclusivamente os atributos
     * autorizados nas respostas da API.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'name' => $this->name,

            'email' => $this->email,

            'role' => $this->role,

            'email_verified_at' =>
                $this->email_verified_at?->toJSON(),

            'created_at' =>
                $this->created_at?->toJSON(),

            'updated_at' =>
                $this->updated_at?->toJSON(),
        ];
    }
}