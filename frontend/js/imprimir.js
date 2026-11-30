'use strict';

const params = new URLSearchParams(
    window.location.search
);

const aprId = params.get('id');

const idNumerico = Number(aprId);

const aprIdValido =
    typeof aprId === 'string' &&
    /^[0-9]+$/.test(aprId) &&
    Number.isSafeInteger(idNumerico) &&
    idNumerico > 0;

let fichaCarregada = false;


// ==========================================
// NAVEGAÇÃO E IMPRESSÃO
// ==========================================

function voltarPainel() {

    if (window.opener) {

        window.close();

    } else {

        window.location.href = 'dashboard.html';

    }

}

function imprimirFicha() {

    if (!fichaCarregada) return;

    window.print();

}

function redirecionarLogin() {

    fichaCarregada = false;

    document.getElementById(
        'btn-imprimir'
    ).disabled = true;

    exibirStatus('Sua sessão expirou.');

    window.location.replace(
        'index.html?session=expired'
    );

}


// ==========================================
// SEGURANÇA E TRATAMENTO DE MENSAGENS
// ==========================================

/**
 * Exibe mensagens sem interpretar HTML.
 */
function exibirStatus(mensagem) {

    const container =
        document.getElementById('conteudo-apr');

    const aviso = document.createElement('div');

    aviso.className = 'aviso-status';

    aviso.setAttribute('role', 'status');

    aviso.textContent = mensagem;

    container.replaceChildren(aviso);

    fichaCarregada = false;

    document.getElementById(
        'btn-imprimir'
    ).disabled = true;

}



// ==========================================
// MONTAGEM SEGURA DO DOCUMENTO
// ==========================================

function preencherCampo(ficha, campo, valor) {
    ficha.querySelector(`[data-campo="${campo}"]`).textContent =
        String(valor ?? '');
}

function criarCelula(valor, classe = '') {
    const td = document.createElement('td');
    td.className = classe;
    td.textContent = String(valor ?? '');
    return td;
}

function montarFicha(apr) {
    const template = document.getElementById('template-ficha-apr');
    const ficha = template.content.cloneNode(true);
    const cli = apr.cliente || {};

    const camposCliente = [
        'nome', 'endereco', 'numero', 'complemento',
        'bairro', 'cidade', 'estado', 'tel_residencial',
        'tel_celular', 'email'
    ];

    camposCliente.forEach(campo => {
        preencherCampo(ficha, `cliente.${campo}`, cli[campo]);
    });

    ['local', 'atividade', 'responsavel_nome'].forEach(campo => {
        preencherCampo(ficha, `apr.${campo}`, apr[campo]);
    });

    // Espaços não separáveis preservam os campos de data em branco.
    let dia = '\u00a0'.repeat(4);
    let mes = '\u00a0'.repeat(4);
    let ano = '\u00a0'.repeat(6);

    if (apr.data_emissao) {
        const data = String(apr.data_emissao).split('T')[0];
        const partes = /^(\d{4})-(\d{2})-(\d{2})$/.exec(data);

        if (partes) {
            [, ano, mes, dia] = partes;
        }
    }

    preencherCampo(ficha, 'data.dia', dia);
    preencherCampo(ficha, 'data.mes', mes);
    preencherCampo(ficha, 'data.ano', ano);

    // Mantém pelo menos cinco linhas na tabela de etapas.
    const etapas = Array.isArray(apr.etapas) ? apr.etapas : [];
    const corpoEtapas = ficha.querySelector('#linhas-etapas');

    for (let i = 0; i < Math.max(5, etapas.length); i++) {
        const item = etapas[i];
        const numero = Number(item?.numero_etapa);
        const numeroEtapa = Number.isSafeInteger(numero) && numero > 0
            ? numero
            : i + 1;

        const linha = document.createElement('tr');
        linha.append(
            criarCelula(numeroEtapa, 'col-num'),
            criarCelula(item?.descricao, 'col-desc texto-quebra'),
            criarCelula(item?.riscos_envolvidos, 'col-riscos texto-quebra'),
            criarCelula(item?.medidas_controle, 'col-medidas texto-quebra')
        );
        corpoEtapas.appendChild(linha);
    }

    // Mantém as dimensões e cinco linhas mínimas de executantes.
    const executantes = Array.isArray(apr.executantes) ? apr.executantes : [];
    const corpoExecutantes = ficha.querySelector('#linhas-executantes');

    for (let i = 0; i < Math.max(5, executantes.length); i++) {
        const exec = executantes[i];
        const linha = document.createElement('tr');
        const nome = criarCelula(exec?.nome);
        const funcao = criarCelula(exec?.funcao);
        const matricula = criarCelula(exec?.matricula);

        nome.classList.add('apr-exec-nome');
        funcao.classList.add('apr-exec-funcao');
        matricula.classList.add('apr-exec-matricula');

        linha.append(criarCelula(i + 1, 'col-num'), nome, funcao, matricula);
        corpoExecutantes.appendChild(linha);
    }

    return ficha;
}


// ==========================================
// CARREGAMENTO DA FICHA
// ==========================================

async function carregarFicha() {

    const container =
        document.getElementById('conteudo-apr');

    const botaoImprimir =
        document.getElementById('btn-imprimir');

    fichaCarregada = false;

    botaoImprimir.disabled = true;

    if (!aprIdValido) {

        exibirStatus(
            'O identificador da APR é inválido.'
        );

        return;

    }

    try {

        // Consulta a APR utilizando a sessão autenticada.
        // Não utiliza Bearer Token ou localStorage.

        const resp = await AprApi.request(
            `/aprs/${encodeURIComponent(idNumerico)}`,
            {
                method: 'GET',
                cache: 'no-store',
                redirectOnUnauthorized: false
            }
        );


        // Usuário não autenticado.

        if (resp.status === 401) {

            redirecionarLogin();

            return;

        }


        // Falha na validação da sessão.

        if (resp.status === 419) {

            exibirStatus(
                'A validação de segurança expirou. Atualize a página ou entre novamente.'
            );

            return;

        }


        // APR inexistente ou acesso não autorizado.

        if (
            resp.status === 403 ||
            resp.status === 404
        ) {

            exibirStatus(
                'APR não encontrada ou acesso não autorizado.'
            );

            return;

        }


        // Limitação de requisições.

        if (resp.status === 429) {

            exibirStatus(
                'Muitas requisições. Aguarde antes de tentar novamente.'
            );

            return;

        }


        // Demais erros da API.

        if (!resp.ok) {

            exibirStatus(
                'Não foi possível carregar a APR. Tente novamente.'
            );

            return;

        }

        const apr = await resp.json();

        if (
            !apr ||
            Number(apr.id) !== idNumerico
        ) {

            exibirStatus(
                'O servidor retornou um documento inválido.'
            );

            return;

        }

        const ficha = montarFicha(apr);

        container.replaceChildren(ficha);

        // Libera a impressão somente após carregar a ficha.

        fichaCarregada = true;

        botaoImprimir.disabled = false;

    } catch (e) {

        exibirStatus(
            'Erro ao conectar com o servidor Laravel ou processar o documento.'
        );

    }

}


// ==========================================
// INICIALIZAÇÃO
// ==========================================

document.getElementById('btn-imprimir')
    .addEventListener('click', imprimirFicha);

document.getElementById('btn-voltar')
    .addEventListener('click', voltarPainel);

carregarFicha();