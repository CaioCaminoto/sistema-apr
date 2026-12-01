<?php

namespace Database\Seeders;

use App\Models\CatalogoRisco;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoRiscoAmbientesSenaiSeeder extends Seeder
{
    public function run(): void
    {
        // Modelos de referência por ambiente, conforme o PDF fornecido.
        // Não substituem a avaliação específica da atividade pelo responsável técnico.
        $orientacao = 'Modelo de referência: confirmar os EPIs adequados, a vestimenta e as medidas de controle com o instrutor responsável antes da atividade. Não constitui autorização para operar equipamentos.';

        $ambientes = [
            [
                'categoria' => 'Hidráulica',
                'descricao_etapa' => 'Laboratório de Hidráulica',
                'riscos_envolvidos' => 'Esmagamento, escorregamento, exposição química, explosão, choque elétrico e incêndio.',
                'epis_medidas_controle' => 'O material de referência indica proteção ocular, touca, camisa ajustada dentro da calça, luvas e botinas. '.$orientacao,
            ],
            [
                'categoria' => 'Automação',
                'descricao_etapa' => 'Sala de Automação',
                'riscos_envolvidos' => 'Choque elétrico, incêndio e cortes.',
                'epis_medidas_controle' => 'O material indica proteção ocular, touca, camisa ajustada dentro da calça, luvas e botinas de PVC. Confirmar a adequação da proteção elétrica; PVC por si só não garante isolamento. '.$orientacao,
            ],
            [
                'categoria' => 'Pneumática',
                'descricao_etapa' => 'Laboratório de Pneumática',
                'riscos_envolvidos' => 'Chicoteamento, esmagamento, escorregamento, explosão, choque elétrico e incêndio.',
                'epis_medidas_controle' => 'O material indica proteção ocular, touca, camisa ajustada dentro da calça, luvas e botinas. '.$orientacao,
            ],
            [
                'categoria' => 'Elétrica',
                'descricao_etapa' => 'Laboratório de Máquinas Elétricas',
                'riscos_envolvidos' => 'Choque elétrico, esmagamento, cortes, perfurações e incêndio.',
                'epis_medidas_controle' => 'O material indica proteção ocular, touca, camisa ajustada dentro da calça, luvas e botinas de PVC. Confirmar proteção elétrica e compatibilidade com partes móveis. '.$orientacao,
            ],
            [
                'categoria' => 'Automação',
                'descricao_etapa' => 'Laboratório de Automação Industrial',
                'riscos_envolvidos' => 'Choque elétrico, esmagamento, cortes, perfurações e incêndio.',
                'epis_medidas_controle' => 'O material indica proteção ocular, touca, camisa ajustada dentro da calça, luvas e botinas de PVC. Confirmar proteção elétrica e compatibilidade com partes móveis. '.$orientacao,
            ],
            [
                'categoria' => 'Eletrônica',
                'descricao_etapa' => 'Laboratório de Eletrônica',
                'riscos_envolvidos' => 'Queimaduras, choque elétrico, explosão e incêndio.',
                'epis_medidas_controle' => 'O material indica proteção ocular, touca, camisa ajustada dentro da calça, luvas e botinas de PVC. Confirmar a adequação da proteção elétrica. '.$orientacao,
            ],
            [
                'categoria' => 'Elétrica',
                'descricao_etapa' => 'Laboratório de Instalações Elétricas',
                'riscos_envolvidos' => 'Esmagamento, queimaduras, choque elétrico, perfurações, quedas, cortes e incêndio.',
                'epis_medidas_controle' => 'O material indica proteção ocular, touca, camisa ajustada dentro da calça, luvas, capacete e botinas de PVC. Confirmar a adequação da proteção elétrica. '.$orientacao,
            ],
            [
                'categoria' => 'Oficinas',
                'descricao_etapa' => 'Oficina Conectada',
                'riscos_envolvidos' => 'Choque elétrico, quedas, esmagamento, cortes e incêndio.',
                'epis_medidas_controle' => 'O material indica proteção ocular, touca, camisa ajustada dentro da calça, luvas, capacete e botinas de PVC. '.$orientacao,
            ],
            [
                'categoria' => 'Máquinas e Equipamentos',
                'descricao_etapa' => 'Oficina de Usinagem / Metalmecânica',
                'riscos_envolvidos' => 'Esmagamento, cortes, perfurações, queimaduras, ruído, alergia a óleo, aprisionamento, projeção de partículas, ruptura, colisão interna, ejeção de peças, falhas por burla de sensores e incêndio.',
                'epis_medidas_controle' => 'O material cita proteção ocular, touca, camisa ajustada dentro da calça, botinas de PVC e luvas. A indicação de luvas precisa ser revista: há risco de aprisionamento junto a partes rotativas. Confirmar também a proteção auditiva necessária. '.$orientacao,
            ],
        ];

        DB::transaction(function () use ($ambientes): void {
            foreach ($ambientes as $ambiente) {
                CatalogoRisco::firstOrCreate(
                    ['descricao_etapa' => $ambiente['descricao_etapa']],
                    $ambiente
                );
            }
        });
    }
}
