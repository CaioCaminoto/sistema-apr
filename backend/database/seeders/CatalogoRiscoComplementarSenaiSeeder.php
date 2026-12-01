<?php

namespace Database\Seeders;

use App\Models\CatalogoRisco;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoRiscoComplementarSenaiSeeder extends Seeder
{
    public function run(): void
    {
        // Referências educacionais, não laudos nem autorização de atividade.
        // Não associar automaticamente a salas sem inventário validado.
        $modelos = [
            [
                'categoria' => 'Têxtil e Costura',
                'descricao_etapa' => 'Tricô manual',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Movimentos repetitivos, desconforto postural, fadiga visual e perfuração acidental.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Ergonomia, iluminação e adequação dos materiais. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Têxtil e Costura',
                'descricao_etapa' => 'Atividades com máquinas de tricô',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Contato acidental com partes móveis, perfuração, ruído e esforço repetitivo.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Proteções coletivas e avaliação ergonômica. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Têxtil e Costura',
                'descricao_etapa' => 'Atividades com máquinas de costura',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Perfuração, aprisionamento, esforço repetitivo, ruído e fadiga visual.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Proteções coletivas, ergonomia e condições do equipamento. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Têxtil e Costura',
                'descricao_etapa' => 'Corte e preparação de tecidos',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Cortes acidentais, esforço repetitivo, poeira de fibras e fadiga visual.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Organização do ambiente, ergonomia e avaliação da exposição. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Têxtil e Costura',
                'descricao_etapa' => 'Manuseio e inspeção de tecidos',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Poeira de fibras, irritação, desconforto postural e fadiga visual.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Conforto ambiental, ergonomia e avaliação da exposição. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Têxtil e Costura',
                'descricao_etapa' => 'Acabamento de peças têxteis',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Calor, desconforto postural, esforço repetitivo e exposição a fibras.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação térmica, ergonomia e ventilação. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Têxtil e Costura',
                'descricao_etapa' => 'Organização de materiais têxteis',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Queda de materiais, tropeços, esforço físico e poeira.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Organização, circulação e avaliação ergonômica. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Informática',
                'descricao_etapa' => 'Atividades em laboratório de informática',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Fadiga visual, desconforto postural, movimentos repetitivos e tropeços.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Ergonomia do posto, iluminação e circulação. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Informática',
                'descricao_etapa' => 'Atividades de programação e digitação',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Fadiga visual, desconforto muscular, repetitividade e demanda cognitiva.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Ergonomia e organização do trabalho. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Informática',
                'descricao_etapa' => 'Inspeção visual de equipamentos de informática',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Queda de objetos, cabos na circulação, contato elétrico acidental e desconforto postural.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Condições dos equipamentos e avaliação do ambiente. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Máquinas e Equipamentos',
                'descricao_etapa' => 'Ambiente de usinagem convencional',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Ruído, partículas, contato com partes móveis, calor e exposição a fluidos.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Proteções coletivas e avaliação de exposições. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Máquinas e Equipamentos',
                'descricao_etapa' => 'Ambiente de usinagem CNC',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Colisão, aprisionamento, ruído, partículas e contato acidental com superfícies quentes.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Proteções coletivas e avaliação técnica da máquina. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Máquinas e Equipamentos',
                'descricao_etapa' => 'Medição e inspeção dimensional de peças',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Cortes acidentais, queda de peças, desconforto postural e fadiga visual.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Organização, ergonomia e avaliação das peças. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Máquinas e Equipamentos',
                'descricao_etapa' => 'Acabamento e inspeção de superfícies metálicas',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Partículas, ruído, cortes acidentais e exposição a poeira.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Proteções coletivas e avaliação das exposições. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Mecânica e Manutenção',
                'descricao_etapa' => 'Atividades em bancada de ajuste mecânico',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Impactos, cortes, queda de peças e desconforto postural.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Ergonomia, organização e avaliação dos materiais. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Mecânica e Manutenção',
                'descricao_etapa' => 'Ambiente de manutenção de componentes mecânicos',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Esmagamento, aprisionamento, esforço físico e contato com superfícies ou fluidos.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação técnica das energias e proteções coletivas. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Mecânica e Manutenção',
                'descricao_etapa' => 'Ambiente de bombas e redutores',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Partes móveis, ruído, vazamentos, calor e esforço físico.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação técnica do equipamento e exposição ambiental. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Mecânica e Manutenção',
                'descricao_etapa' => 'Atividades de inspeção e manutenção preditiva',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Ruído, calor, contato acidental com equipamentos e desconforto postural.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação técnica do ambiente e das condições de exposição. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Elétrica',
                'descricao_etapa' => 'Ambiente de painéis e comandos elétricos',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Choque elétrico, arco elétrico, calor e incêndio.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação elétrica por profissional habilitado e proteções coletivas. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Elétrica',
                'descricao_etapa' => 'Ambiente de motores e acionamentos elétricos',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Choque elétrico, partes móveis, ruído e calor.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação elétrica e mecânica por profissional habilitado. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Eletrônica',
                'descricao_etapa' => 'Atividades em bancada de componentes eletrônicos',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Fadiga visual, desconforto postural, perfuração acidental e contato elétrico.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Ergonomia, organização e avaliação elétrica. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Eletrônica',
                'descricao_etapa' => 'Ambiente de testes de circuitos eletrônicos',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Choque elétrico, calor, incêndio e fadiga visual.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação elétrica por profissional habilitado e condições da bancada. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Automação',
                'descricao_etapa' => 'Ambiente de células robotizadas',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Movimentos inesperados, colisões, aprisionamento e contato elétrico.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação técnica das proteções coletivas e da área. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Automação',
                'descricao_etapa' => 'Ambiente de sensores e controladores industriais',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Contato elétrico, movimentos inesperados e desconforto postural.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação técnica dos equipamentos e ergonomia. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Automação',
                'descricao_etapa' => 'Ambiente de sistemas transportadores automatizados',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Aprisionamento, colisões, queda de materiais e ruído.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Proteções coletivas e avaliação da circulação. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Hidráulica',
                'descricao_etapa' => 'Ambiente de componentes hidráulicos',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Pressão, vazamentos, esmagamento, calor e escorregamento.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação técnica das fontes de energia e da exposição. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Pneumática',
                'descricao_etapa' => 'Ambiente de componentes pneumáticos',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Pressão, movimentos inesperados, projeção acidental e ruído.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação técnica das fontes de energia e proteções coletivas. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Pneumática',
                'descricao_etapa' => 'Ambiente de sistemas de ar comprimido',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Ruído, pressão, movimentos inesperados e projeção acidental.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação técnica da instalação e exposição ao ruído. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Logística e Armazenagem',
                'descricao_etapa' => 'Organização e armazenamento de materiais',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Queda de objetos, tropeços, esforço físico e circulação obstruída.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Organização, circulação e ergonomia. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Logística e Armazenagem',
                'descricao_etapa' => 'Movimentação manual de materiais',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Esforço físico, desconforto postural, impactos e queda de materiais.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação ergonômica e organização do espaço. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Logística e Armazenagem',
                'descricao_etapa' => 'Área de circulação de empilhadeiras a gás',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Colisão, atropelamento, queda de carga, ruído e exposição a emissões.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação técnica de circulação e exposição ambiental. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Logística e Armazenagem',
                'descricao_etapa' => 'Área de circulação de empilhadeiras retráteis',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Colisão, atropelamento, queda de carga e aprisionamento.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação técnica da circulação e armazenagem. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Soldagem',
                'descricao_etapa' => 'Ambiente de atividades de soldagem',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Calor, radiação, fumos, incêndio e choque elétrico.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação técnica de exposições, ventilação e proteções coletivas. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Soldagem',
                'descricao_etapa' => 'Inspeção visual de peças soldadas',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Calor residual, cortes acidentais, queda de peças e fadiga visual.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação das condições das peças e ergonomia. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Laboratórios',
                'descricao_etapa' => 'Atividades didáticas em laboratório',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Exposição a materiais, contaminação, quebra acidental de objetos e tropeços.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação dos materiais e condições do laboratório. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Laboratórios',
                'descricao_etapa' => 'Ambiente de materiais e produtos químicos',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Irritação, sensibilização, exposição química e reações indesejadas.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação técnica dos materiais e das exposições. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Laboratórios',
                'descricao_etapa' => 'Organização de bancadas e instrumentos didáticos',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Queda de objetos, cortes acidentais, contaminação e desconforto postural.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Organização e avaliação dos materiais. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Ambientes de Estudo',
                'descricao_etapa' => 'Atividades na biblioteca',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Fadiga visual, postura prolongada, poeira e queda de materiais.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Iluminação, ergonomia e organização. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Ambientes de Estudo',
                'descricao_etapa' => 'Atividades no auditório',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Tropeços, circulação de pessoas, desconforto térmico e ruído.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Circulação, conforto ambiental e avaliação do espaço. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Riscos Gerais',
                'descricao_etapa' => 'Circulação em corredores e áreas comuns',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Tropeços, escorregamento, colisões e obstáculos.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação da circulação e das condições do piso. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Riscos Gerais',
                'descricao_etapa' => 'Atividades em sala de aula',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Fadiga visual, postura prolongada, desconforto térmico e tropeços.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Ergonomia, iluminação e conforto ambiental. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Riscos Gerais',
                'descricao_etapa' => 'Condições de ruído e conforto ambiental',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Exposição a ruído, calor, frio e desconforto ambiental.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação das exposições físicas e conforto ambiental. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Riscos Gerais',
                'descricao_etapa' => 'Organização e limpeza de ambientes',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Escorregamento, tropeços, contato com materiais e esforço repetitivo.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação dos materiais, circulação e ergonomia. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Riscos Gerais',
                'descricao_etapa' => 'Condições de circulação e acessibilidade',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Obstáculos, quedas, dificuldade de deslocamento e aglomeração.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação de acessibilidade e circulação. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
            [
                'categoria' => 'Riscos Gerais',
                'descricao_etapa' => 'Organização do trabalho e fatores psicossociais',
                'riscos_envolvidos' => 'Perigos potenciais a confirmar: Demandas excessivas, conflitos, comunicação insuficiente e sobrecarga.',
                'epis_medidas_controle' => 'PENDENTE DE VALIDAÇÃO TÉCNICA. Pontos para avaliação: Avaliação da organização do trabalho e apoio institucional. O responsável técnico deve definir as medidas de controle e os EPIs aplicáveis após avaliar a atividade real. Modelo educacional; não autoriza a execução da atividade.',
            ],
        ];

        DB::transaction(function () use ($modelos): void {
            foreach ($modelos as $modelo) {
                CatalogoRisco::firstOrCreate(
                    ['descricao_etapa' => $modelo['descricao_etapa']],
                    $modelo
                );
            }
        });
    }
}
