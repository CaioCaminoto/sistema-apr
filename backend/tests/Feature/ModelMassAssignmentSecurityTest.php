<?php

namespace Tests\Feature;

use App\Models\Apr;
use App\Models\CatalogoRisco;
use App\Models\Cliente;
use App\Models\EtapaApr;
use App\Models\ExecutanteApr;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ModelMassAssignmentSecurityTest extends TestCase
{
    /**
     * Define os atributos internos que nao devem
     * permitir atribuicao em massa.
     */
    public static function atributosProtegidos(): array
    {
        return [
            'proprietario da APR' => [
                Apr::class,
                'user_id',
                999,
            ],

            'versao da APR' => [
                Apr::class,
                'versao',
                999,
            ],

            'proprietario do cliente' => [
                Cliente::class,
                'user_id',
                999,
            ],

            'vinculo da etapa' => [
                EtapaApr::class,
                'apr_id',
                999,
            ],

            'vinculo do executante' => [
                ExecutanteApr::class,
                'apr_id',
                999,
            ],

            'perfil de acesso do usuario' => [
                User::class,
                'role',
                User::ROLE_ADMIN,
            ],

            'identificador do usuario' => [
                User::class,
                'id',
                999,
            ],

            'identificador da APR' => [
                Apr::class,
                'id',
                999,
            ],

            'identificador do cliente' => [
                Cliente::class,
                'id',
                999,
            ],

            'identificador da etapa' => [
                EtapaApr::class,
                'id',
                999,
            ],

            'identificador do executante' => [
                ExecutanteApr::class,
                'id',
                999,
            ],

            'identificador do risco' => [
                CatalogoRisco::class,
                'id',
                999,
            ],
        ];
    }

    /**
     * Impede a manipulacao de atributos internos
     * por meio da atribuicao em massa.
     */
    #[DataProvider('atributosProtegidos')]
    public function test_protege_atributos_internos(
        string $classeModel,
        string $atributo,
        mixed $valor
    ): void {

        /** @var Model $model */
        $model = new $classeModel();

        // Preserva os atributos originais.
        $atributosOriginais = $model->getAttributes();

        // O atributo nao deve permitir Mass Assignment.
        $this->assertFalse(
            $model->isFillable($atributo),
            "O atributo {$atributo} nao deveria ser fillable."
        );

        // Tenta modificar o atributo protegido.
        $model->fill([
            $atributo => $valor,
        ]);

        // Nenhum atributo interno deve ser alterado.
        $this->assertSame(
            $atributosOriginais,
            $model->getAttributes()
        );
    }
}