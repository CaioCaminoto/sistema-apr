'use strict';

let user = null;
let catalogoRiscos = [];
let historicoAprs = [];
let listaClientes = [];
let clienteSenaiId = null;
let alertaTimeout = null;
let redirecionando = false;

const exclusoesEmAndamento = new Set();

// Dados padrão do cliente SENAI Americana.

const CLIENTE_SENAI = {
    nome: 'SENAI Americana',
    email: 'secretaria507@sp.senai.br',
    endereco: 'Av. Brasil',
    numero: '2801',
    complemento: null,
    bairro: 'Parque Residencial Nardini',
    cidade: 'Americana',
    estado: 'SP',
    tel_residencial: '(19) 3471-2600',
    tel_celular: '(19) 3471-2600'
};


// ==========================================
// AUTENTICAÇÃO E SEGURANÇA
// ==========================================

function limparAutenticacaoAntiga() {

    try {
        localStorage.removeItem('apr_token');
        localStorage.removeItem('apr_user');
    } catch {
        // A autenticação não depende do localStorage.
    }

}

function redirecionarLogin(expirada = false) {

    if (redirecionando) return;

    redirecionando = true;
    user = null;

    limparAutenticacaoAntiga();

    document
        .getElementById('secao-lista-aprs')
        .classList.add('hidden');

    document
        .getElementById('secao-nova-apr')
        .classList.add('hidden');

    document.getElementById('nome-aluno').textContent = '';

    window.location.replace(
        expirada
            ? 'index.html?session=expired'
            : 'index.html'
    );

}

/**
 * Centraliza o tratamento das respostas de autenticação.
 */
async function requisitar(endpoint, options = {}) {

    if (redirecionando) {
        throw new Error('Sessão encerrada.');
    }

    const resp = await AprApi.request(endpoint, {
        ...options,
        redirectOnUnauthorized: false
    });

    if (resp.status === 401) {

        redirecionarLogin(true);

        throw new Error(
            'Sua sessão expirou. Entre novamente.'
        );

    }

    if (resp.status === 419) {

        // Renova o CSRF sem repetir automaticamente
        // operações de cadastro, atualização ou exclusão.

        try {
            await AprApi.initializeCsrf();
        } catch {
            // Uma nova tentativa poderá inicializar o CSRF.
        }

        throw new Error(
            'A validação de segurança expirou. Tente novamente.'
        );

    }

    if (resp.status === 429) {

        throw new Error(
            'Muitas requisições. Aguarde antes de tentar novamente.'
        );

    }

    if (resp.status >= 500) {

        throw new Error(
            'O servidor apresentou um erro. Tente novamente.'
        );

    }

    return resp;

}

/**
 * Obtém o usuário diretamente do servidor Laravel.
 */
async function verificarSessao() {

    limparAutenticacaoAntiga();

    const resp = await requisitar('/user', {
        method: 'GET',
        cache: 'no-store'
    });

    if (!resp.ok) {

        throw new Error(
            'Não foi possível verificar a sessão.'
        );

    }

    const dados = await resp.json();

    if (!dados.id || typeof dados.name !== 'string') {

        throw new Error(
            'O servidor retornou um usuário inválido.'
        );

    }

    user = dados;

    document.getElementById('nome-aluno').textContent =
        `Olá, ${user.name}`;

    document.getElementById('btn-sair').disabled = false;

}

/**
 * Encerra a sessão no servidor.
 */
async function sair() {

    const botao = document.getElementById('btn-sair');

    if (botao.disabled) return;

    botao.disabled = true;

    try {

        const resp = await requisitar('/logout', {
            method: 'POST'
        });

        if (!resp.ok) {

            throw new Error(
                'Não foi possível encerrar a sessão.'
            );

        }

        redirecionarLogin();

    } catch (e) {

        if (!redirecionando) {

            mostrarAlerta(
                e.message || 'Erro ao realizar logout.',
                'erro'
            );

            botao.disabled = false;

        }

    }

}


// ==========================================
// MENSAGENS E UTILITÁRIOS
// ==========================================

function mostrarAlerta(texto, tipo = 'sucesso') {

    if (redirecionando) return;

    const el = document.getElementById('alerta-geral');

    clearTimeout(alertaTimeout);

    el.textContent = texto;
    el.className = `alerta ${tipo}`;

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });

    alertaTimeout = setTimeout(() => {

        el.className = 'alerta';
        el.textContent = '';

    }, 5000);

}

function obterMensagemErro(dados, mensagemPadrao) {

    const primeiroErro = dados.errors
        ? Object.values(dados.errors)[0]?.[0]
        : null;

    return primeiroErro ||
        dados.message ||
        mensagemPadrao;

}

function definirDataAtual() {

    const hoje = new Date();

    const ano = hoje.getFullYear();

    const mes = String(
        hoje.getMonth() + 1
    ).padStart(2, '0');

    const dia = String(
        hoje.getDate()
    ).padStart(2, '0');

    document.getElementById('data_emissao').value =
        `${ano}-${mes}-${dia}`;

}

function alternarFormularioApr() {

    if (!user || redirecionando) return;

    const formulario = document.getElementById('secao-nova-apr');
    const estavaFechado = formulario.classList.contains('hidden');

    if (estavaFechado) {
        formulario.classList.remove('hidden');
        document.getElementById('btn-fechar-apr').focus({ preventScroll: true });
        formulario.scrollIntoView({ behavior: 'auto', block: 'start' });
    } else {
        formulario.classList.add('hidden');
        document.getElementById('btn-nova-apr').focus({ preventScroll: true });
        document.getElementById('secao-lista-aprs')
            .scrollIntoView({ behavior: 'auto', block: 'start' });
    }

}

function toggleNovoCliente() {

    document
        .getElementById('box-novo-cliente')
        .classList.toggle('hidden');

}


// ==========================================
// CATÁLOGO DE SALAS E ESPAÇOS
// ==========================================

// Mantém uma cópia do catálogo completo para cada nova pesquisa.
const gruposSalasSenai = Array.from(
    document.querySelectorAll('#sala_senai optgroup'),
    grupo => grupo.cloneNode(true)
);

const totalSalasSenai = gruposSalasSenai.reduce(
    (total, grupo) => total + grupo.querySelectorAll('option').length,
    0
);

function normalizarBuscaSala(texto) {
    return texto.normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .replace(/[\s_-]+/g, '');
}

/**
 * Filtra o catálogo sem modificar o local já informado na APR.
 */
function filtrarSalasSenai() {
    const busca = document.getElementById('busca-sala-senai');
    const sala = document.getElementById('sala_senai');
    const local = document.getElementById('local');
    const resultado = document.getElementById('resultado-busca-salas');
    const termo = normalizarBuscaSala(busca.value);
    const grupos = [];
    let encontrados = 0;

    for (const original of gruposSalasSenai) {
        const grupo = original.cloneNode(false);
        const grupoCorresponde = normalizarBuscaSala(original.label).includes(termo);

        for (const opcao of original.querySelectorAll('option')) {
            if (grupoCorresponde || normalizarBuscaSala(opcao.value).includes(termo)) {
                grupo.appendChild(opcao.cloneNode(true));
                encontrados++;
            }
        }

        if (grupo.children.length > 0) {
            grupos.push(grupo);
        }
    }

    sala.replaceChildren(
        new Option(
            encontrados ? '-- Selecione uma sala ou informe outro local abaixo --'
                : 'Nenhuma sala encontrada',
            ''
        ),
        ...grupos
    );
    sala.disabled = encontrados === 0;
    sala.value = Array.from(sala.options).some(opcao =>
        opcao.value !== '' && opcao.value === local.value
    ) ? local.value : '';

    resultado.textContent = `${encontrados} de ${totalSalasSenai} espaços encontrados.`;
}

/**
 * Preenche o campo local com a sala selecionada.
 */
function aplicarSalaSenai() {
    const sala = document.getElementById('sala_senai');
    const local = document.getElementById('local');

    if (sala.value !== '') {
        local.value = sala.value;
        sincronizarSalaSenai();
    }
}

/**
 * Restaura o catálogo ao digitar um local, reutilizar ou salvar uma APR.
 */
function sincronizarSalaSenai() {
    document.getElementById('busca-sala-senai').value = '';
    filtrarSalasSenai();
    atualizarSugestoesPorAmbiente();
}

// ==========================================
// HISTÓRICO E DUPLICAÇÃO DE APRS
// ==========================================

function atualizarHistoricoAprs(aprs) {

    historicoAprs = Array.isArray(aprs) ? aprs : [];

    const select = document.getElementById('historico_apr');

    const selecaoAnterior = select.value;

    select.replaceChildren(
        new Option('Preencher manualmente', '')
    );

    historicoAprs.forEach(apr => {

        const id = Number(apr.id);

        if (!Number.isSafeInteger(id) || id <= 0) {
            return;
        }

        const atividade = String(
            apr.atividade ?? 'Sem descrição'
        );

        const nomeCliente = String(
            apr.cliente?.nome ?? 'Cliente não informado'
        );

        const textoOpcao =
            `${formatarCodigoApr(apr)} — ${atividade} — ${nomeCliente} — ${String(apr.local ?? "")}`;

        select.add(
            new Option(textoOpcao, String(id))
        );

    });

    select.disabled = select.options.length <= 1;

    if (
        Array.from(select.options).some(
            op => op.value === selecaoAnterior
        )
    ) {
        select.value = selecaoAnterior;
    }

}

function reutilizarDadosApr() {

    const select = document.getElementById('historico_apr');

    const id = Number(select.value);

    if (!Number.isSafeInteger(id) || id <= 0) return;

    const apr = historicoAprs.find(
        item => Number(item.id) === id
    );

    if (!apr) {

        mostrarAlerta(
            'APR anterior não encontrada. Atualize a página.',
            'erro'
        );

        select.value = '';

        return;

    }

    const campos = [
        'local',
        'atividade',
        'responsavel_nome',
        'responsavel_crea'
    ];

    const clienteAtual =
        document.getElementById('cliente_id').value;

    const etapaDigitada = Array.from(
        document.querySelectorAll(
            '.etapa-descricao, .etapa-riscos, .etapa-medidas'
        )
    ).some(el => el.value.trim() !== '');

    const executanteDigitado = Array.from(
        document.querySelectorAll('.executante-item')
    ).some((el, indice) => {

        const nome = el.querySelector('.exec-nome').value.trim();

        const funcao = el.querySelector('.exec-funcao').value.trim();

        const matricula = el.querySelector('.exec-matricula').value.trim();

        const nomePadrao =
            indice === 0 ? String(user?.name ?? '').trim() : '';

        return nome !== nomePadrao ||
            funcao !== '' ||
            matricula !== '';

    });

    const jaPreenchidos = campos.some(campo =>

        document.getElementById(campo).value.trim() !== ''

    ) || etapaDigitada ||
        executanteDigitado ||
        (clienteAtual !== '' && clienteAtual !== clienteSenaiId);

    if (
        jaPreenchidos &&
        !window.confirm(
            'Substituir o que já foi preenchido pelos dados da APR selecionada?'
        )
    ) {

        select.value = '';

        return;

    }

    const selectCliente =
        document.getElementById('cliente_id');

    const clienteId = String(apr.cliente_id ?? '');

    const clienteDisponivel = Array.from(
        selectCliente.options
    ).some(opcao =>
        opcao.value === clienteId && clienteId !== ''
    );

    selectCliente.value =
        clienteDisponivel ? clienteId : '';

    document.getElementById('local').value =
        String(apr.local ?? '');

    sincronizarSalaSenai();

    document.getElementById('atividade').value =
        String(apr.atividade ?? '');

    document.getElementById('responsavel_nome').value =
        String(apr.responsavel_nome ?? '');

    document.getElementById('responsavel_crea').value =
        String(apr.responsavel_crea ?? '');


    // Recupera as etapas da APR anterior.

    const etapas = Array.isArray(apr.etapas)
        ? [...apr.etapas]
        : [];

    etapas.sort((a, b) =>
        Number(a.numero_etapa ?? 0) -
        Number(b.numero_etapa ?? 0)
    );

    document
        .getElementById('container-etapas')
        .replaceChildren();

    if (etapas.length) {

        etapas.forEach(etapa => {

            adicionarEtapa();

            const bloco = document.querySelector(
                '#container-etapas .etapa-item:last-child'
            );

            bloco.querySelector('.etapa-descricao').value =
                String(etapa.descricao ?? '');

            bloco.querySelector('.etapa-riscos').value =
                String(etapa.riscos_envolvidos ?? '');

            bloco.querySelector('.etapa-medidas').value =
                String(etapa.medidas_controle ?? '');

        });

    } else {

        adicionarEtapa();

    }


    // Recupera os executantes da APR anterior.

    const executantes = Array.isArray(apr.executantes)
        ? apr.executantes
        : [];

    document
        .getElementById('container-executantes')
        .replaceChildren();

    if (executantes.length) {

        executantes.forEach(exec => {

            adicionarExecutante(
                String(exec.nome ?? '')
            );

            const bloco = document.querySelector(
                '#container-executantes .executante-item:last-child'
            );

            bloco.querySelector('.exec-funcao').value =
                String(exec.funcao ?? '');

            bloco.querySelector('.exec-matricula').value =
                String(exec.matricula ?? '');

        });

    } else {

        adicionarExecutante(user.name);

    }

    definirDataAtual();

    if (!clienteDisponivel) {

        mostrarAlerta(
            'Dados recuperados. O cliente anterior não está disponível: selecione um cliente.',
            'erro'
        );

        return;

    }

    mostrarAlerta(
        'Dados recuperados. Confira as informações antes de salvar a nova APR.'
    );

}


// ==========================================
// GERENCIAMENTO DE CLIENTES
// ==========================================

async function carregarClientes() {

    try {

        const resp = await requisitar('/clientes');

        if (!resp.ok) {

            throw new Error(
                'Não foi possível carregar os clientes.'
            );

        }

        const clientes = await resp.json();

        if (!Array.isArray(clientes)) {

            throw new Error(
                'Formato inválido na listagem de clientes.'
            );

        }

        listaClientes = clientes;

        const select =
            document.getElementById('cliente_id');

        const selecaoAnterior = select.value;

        select.replaceChildren(
            new Option('Selecione um cliente...', '')
        );

        clientes.forEach(c => {

            const id = Number(c.id);

            if (!Number.isSafeInteger(id) || id <= 0) {
                return;
            }

            const opt = document.createElement('option');

            opt.value = String(id);

            opt.textContent =
                `${c.nome} (${c.cidade}/${c.estado})`;

            select.appendChild(opt);

        });

        if (
            Array.from(select.options).some(
                op => op.value === selecaoAnterior
            )
        ) {
            select.value = selecaoAnterior;
        }

        return true;

    } catch (e) {

        mostrarAlerta(
            e.message || 'Erro ao carregar clientes.',
            'erro'
        );

        return false;

    }

}

async function garantirClienteSenai() {

    try {

        let senai = listaClientes.find(c =>

            String(c.nome ?? '')
                .trim()
                .toLowerCase() ===
            CLIENTE_SENAI.nome.toLowerCase()

        );

        if (!senai) {

            const resp = await requisitar('/clientes', {
                method: 'POST',
                body: JSON.stringify(CLIENTE_SENAI)
            });

            const dados = await resp.json().catch(() => ({}));

            if (!resp.ok) {

                throw new Error(
                    obterMensagemErro(
                        dados,
                        'Não foi possível cadastrar o cliente SENAI.'
                    )
                );

            }

            senai = dados;

            if (!senai.id) {

                throw new Error(
                    'O servidor não retornou o cliente SENAI.'
                );

            }

            const carregados = await carregarClientes();

            if (!carregados) return;

        }

        clienteSenaiId = String(senai.id);

        selecionarClienteSenai();

    } catch (e) {

        mostrarAlerta(
            e.message || 'Erro ao configurar o cliente SENAI.',
            'erro'
        );

    }

}

function selecionarClienteSenai() {

    const select = document.getElementById('cliente_id');

    if (
        clienteSenaiId &&
        Array.from(select.options).some(
            op => op.value === clienteSenaiId
        )
    ) {

        select.value = clienteSenaiId;

    }

}

async function cadastrarCliente() {

    const botao =
        document.getElementById('btn-salvar-cliente');

    if (botao.disabled) return;

    botao.disabled = true;

    const payload = {

        nome: document.getElementById('cli-nome').value,

        email: document.getElementById('cli-email').value,

        endereco: document.getElementById('cli-endereco').value,

        numero: document.getElementById('cli-numero').value,

        complemento:
            document.getElementById('cli-complemento').value || null,

        bairro: document.getElementById('cli-bairro').value,

        cidade: document.getElementById('cli-cidade').value,

        estado: document.getElementById('cli-estado').value,

        tel_residencial:
            document.getElementById('cli-tel-res').value || null,

        tel_celular:
            document.getElementById('cli-tel-cel').value

    };

    try {

        const resp = await requisitar('/clientes', {
            method: 'POST',
            body: JSON.stringify(payload)
        });

        const dados = await resp.json().catch(() => ({}));

        if (!resp.ok) {

            mostrarAlerta(
                obterMensagemErro(
                    dados,
                    'Preencha todos os campos obrigatórios do cliente.'
                ),
                'erro'
            );

            return;

        }

        if (!dados.id) {

            mostrarAlerta(
                'O servidor não retornou o cliente salvo.',
                'erro'
            );

            return;

        }

        const carregados = await carregarClientes();

        if (!carregados) {

            mostrarAlerta(
                'Cliente salvo, mas não foi possível atualizar a lista. Atualize a página.',
                'erro'
            );

            return;

        }

        document.getElementById('cliente_id').value =
            String(dados.id);

        toggleNovoCliente();

        mostrarAlerta(
            'Cliente cadastrado e selecionado!'
        );

    } catch (e) {

        mostrarAlerta(
            e.message || 'Erro ao salvar o cliente.',
            'erro'
        );

    } finally {

        botao.disabled = false;

    }

}


// ==========================================
// CATÁLOGO DE RISCOS
// ==========================================

async function carregarCatalogoRiscos() {

    try {

        const resp = await requisitar('/catalogo-riscos');

        if (!resp.ok) {

            throw new Error(
                'Não foi possível carregar o catálogo de riscos.'
            );

        }

        const dados = await resp.json();

        catalogoRiscos = Array.isArray(dados)
            ? dados
            : [];

    } catch (e) {

        mostrarAlerta(
            e.message || 'Erro ao carregar o catálogo.',
            'erro'
        );

    }

}

/**
 * Normaliza a busca por texto sem alterar os dados do catálogo.
 */
function normalizarBuscaRisco(texto) {
    return normalizarBuscaSala(String(texto ?? ''));
}

function obterModelosCatalogo() {
    return catalogoRiscos.filter(item => {
        const id = Number(item?.id);
        return Number.isSafeInteger(id) && id > 0;
    });
}

// Associacoes de referencia por nome conhecido, nao inventario de riscos.
const categoriasSugeridasPorAmbiente = new Map([
    ['textil', ['Têxtil e Costura']],
    ['costura1', ['Têxtil e Costura']],
    ['costura2', ['Têxtil e Costura']],
    ['cnc', ['Máquinas e Equipamentos']],
    ['biblioteca', ['Ambientes de Estudo']],
    ['auditorio', ['Ambientes de Estudo']]
]);

function obterCategoriasSugeridas(local) {
    return categoriasSugeridasPorAmbiente.get(normalizarBuscaRisco(local)) ?? [];
}

function separarModelosPorAmbiente(modelos, local) {
    const categorias = new Set(obterCategoriasSugeridas(local));
    const sugeridos = [];
    const outros = [];

    for (const modelo of modelos) {
        const categoria = String(modelo.categoria ?? '').trim();
        (categorias.has(categoria) ? sugeridos : outros).push(modelo);
    }

    return { sugeridos, outros };
}

function atualizarSugestoesPorAmbiente() {
    document.querySelectorAll('#container-etapas .select-catalogo')
        .forEach(preencherOpcoesCatalogo);
}

function preencherCategoriasCatalogo(bloco) {
    const select = bloco.querySelector('.categoria-catalogo');
    const categorias = [...new Set(
        obterModelosCatalogo()
            .map(item => String(item.categoria ?? '').trim())
            .filter(Boolean)
    )].sort((a, b) => a.localeCompare(b, 'pt-BR'));

    select.replaceChildren(new Option('Todas as categorias', ''));

    categorias.forEach(categoria => {
        select.add(new Option(categoria, categoria));
    });
}

/**
 * Filtra somente o seletor da etapa atual, sem apagar campos preenchidos.
 */
function preencherOpcoesCatalogo(select) {
    const bloco = select.closest('.etapa-item');
    const termo = normalizarBuscaRisco(bloco.querySelector('.busca-catalogo').value);
    const categoria = bloco.querySelector('.categoria-catalogo').value;
    const resultado = bloco.querySelector('.resultado-catalogo');
    const anterior = select.value;
    const modelos = obterModelosCatalogo();

    const encontrados = modelos.filter(item => {
        const categoriaItem = String(item.categoria ?? '').trim();
        if (categoria && categoria !== categoriaItem) return false;

        return [item.categoria, item.descricao_etapa, item.riscos_envolvidos,
            item.epis_medidas_controle].some(campo =>
            normalizarBuscaRisco(campo).includes(termo)
        );
    });

    select.replaceChildren(new Option(
        encontrados.length ? '-- Selecione um modelo de risco --' : 'Nenhum modelo encontrado',
        ''
    ));

    const local = document.getElementById('local').value;
    const { sugeridos, outros } = separarModelosPorAmbiente(encontrados, local);

    const criarOpcao = item => new Option(
        `[${item.categoria ?? ''}] ${item.descricao_etapa ?? ''}`,
        String(Number(item.id))
    );

    if (sugeridos.length > 0) {
        const grupo = document.createElement('optgroup');
        grupo.label = 'Sugestões por ambiente (a validar)';
        sugeridos.forEach(item => grupo.appendChild(criarOpcao(item)));
        select.appendChild(grupo);

        if (outros.length > 0) {
            const grupoOutros = document.createElement('optgroup');
            grupoOutros.label = 'Outros modelos disponíveis';
            outros.forEach(item => grupoOutros.appendChild(criarOpcao(item)));
            select.appendChild(grupoOutros);
        }
    } else {
        outros.forEach(item => select.add(criarOpcao(item)));
    }

    select.disabled = encontrados.length === 0;
    select.value = encontrados.some(item => String(Number(item.id)) === anterior)
        ? anterior : '';
    resultado.textContent = `${encontrados.length} de ${modelos.length} modelos encontrados.`;

    if (sugeridos.length > 0) {
        resultado.textContent += ` ${sugeridos.length} sugeridos para o ambiente. `
            + 'Confirme com o responsável técnico.';
    }
}

function aplicarModeloRisco(selectEl) {

    const idSelecionado = Number(selectEl.value);

    if (!idSelecionado) return;

    const modelo = catalogoRiscos.find(
        r => Number(r.id) === idSelecionado
    );

    if (!modelo) return;

    const bloco = selectEl.closest('.etapa-item');

    bloco.querySelector('.etapa-descricao').value =
        String(modelo.descricao_etapa ?? '');

    bloco.querySelector('.etapa-riscos').value =
        String(modelo.riscos_envolvidos ?? '');

    bloco.querySelector('.etapa-medidas').value =
        String(modelo.epis_medidas_controle ?? '');

}


// ==========================================
// ETAPAS E EXECUTANTES
// ==========================================

function adicionarEtapa() {
    const container = document.getElementById('container-etapas');
    const template = document.getElementById('template-etapa');
    const num = container.children.length + 1;

    const div = template.content.firstElementChild.cloneNode(true);

    div.querySelector('.titulo-etapa').textContent = `Etapa ${num}`;

    const botaoRemover = div.querySelector('.btn-remover-etapa');
    botaoRemover.addEventListener('click', () => {
        removerBloco(botaoRemover, 'etapa');
    });

    const selectCatalogo = div.querySelector('.select-catalogo');
    selectCatalogo.addEventListener('change', () => {
        aplicarModeloRisco(selectCatalogo);
    });

    const buscaCatalogo = div.querySelector('.busca-catalogo');
    const categoriaCatalogo = div.querySelector('.categoria-catalogo');

    buscaCatalogo.addEventListener('input', () => {
        preencherOpcoesCatalogo(selectCatalogo);
    });
    buscaCatalogo.addEventListener('keydown', event => {
        if (event.key === 'Enter') event.preventDefault();
    });
    categoriaCatalogo.addEventListener('change', () => {
        preencherOpcoesCatalogo(selectCatalogo);
    });

    preencherCategoriasCatalogo(div);
    preencherOpcoesCatalogo(selectCatalogo);
    container.appendChild(div);
}

function adicionarExecutante(nomePadrao = '') {
    const container = document.getElementById('container-executantes');
    const template = document.getElementById('template-executante');

    const div = template.content.firstElementChild.cloneNode(true);

    const botaoRemover = div.querySelector('.btn-remover-executante');
    botaoRemover.addEventListener('click', () => {
        removerBloco(botaoRemover, 'executante');
    });

    div.querySelector('.exec-nome').value = String(nomePadrao ?? '');
    container.appendChild(div);
}

function removerBloco(btn, tipo) {

    const selector = tipo === 'etapa'
        ? '.etapa-item'
        : '.executante-item';

    if (document.querySelectorAll(selector).length <= 1) {

        mostrarAlerta(
            `A APR precisa ter pelo menos 1 ${tipo}.`,
            'erro'
        );

        return;

    }

    btn.closest('.bloco-item').remove();

    if (tipo === 'etapa') {

        document.querySelectorAll('.titulo-etapa')
            .forEach((el, idx) => {

                el.textContent = `Etapa ${idx + 1}`;

            });

    }

}


// ==========================================
// CRIAÇÃO DE APR
// ==========================================

async function salvarApr(event) {

    event.preventDefault();

    if (!user || redirecionando) return;

    const botao =
        document.getElementById('btn-salvar-apr');

    if (botao.disabled) return;

    botao.disabled = true;

    const etapas = Array.from(

        document.querySelectorAll('.etapa-item')

    ).map((el, idx) => ({

        numero_etapa: idx + 1,

        descricao:
            el.querySelector('.etapa-descricao').value,

        riscos_envolvidos:
            el.querySelector('.etapa-riscos').value,

        medidas_controle:
            el.querySelector('.etapa-medidas').value

    }));

    const executantes = Array.from(

        document.querySelectorAll('.executante-item')

    ).map(el => ({

        nome: el.querySelector('.exec-nome').value,

        funcao: el.querySelector('.exec-funcao').value,

        matricula:
            el.querySelector('.exec-matricula').value.trim() || null

    }));

    const payload = {

        cliente_id:
            document.getElementById('cliente_id').value,

        local:
            document.getElementById('local').value,

        atividade:
            document.getElementById('atividade').value,

        responsavel_nome:
            document.getElementById('responsavel_nome').value,

        responsavel_crea:
            document.getElementById('responsavel_crea').value.trim() || null,

        data_emissao:
            document.getElementById('data_emissao').value,

        etapas,

        executantes

    };

    try {

        const resp = await requisitar('/aprs', {
            method: 'POST',
            body: JSON.stringify(payload)
        });

        const dados = await resp.json().catch(() => ({}));

        if (!resp.ok) {

            mostrarAlerta(
                obterMensagemErro(
                    dados,
                    'Erro ao salvar APR.'
                ),
                'erro'
            );

            return;

        }

        mostrarAlerta('APR salva com sucesso!');

        document.getElementById('form-apr').reset();

        sincronizarSalaSenai();

        selecionarClienteSenai();

        document.getElementById('historico_apr').value = '';

        definirDataAtual();

        document
            .getElementById('container-etapas')
            .replaceChildren();

        document
            .getElementById('container-executantes')
            .replaceChildren();

        adicionarEtapa();

        adicionarExecutante(user.name);

        document
            .getElementById('secao-nova-apr')
            .classList.add('hidden');

        await carregarAprs();

    } catch (e) {

        mostrarAlerta(
            e.message || 'Erro ao salvar a APR.',
            'erro'
        );

    } finally {

        botao.disabled = false;

    }

}


// ==========================================
// LISTAGEM DE APRS
// ==========================================

/** Exibe somente o código público persistido pelo servidor. */
function formatarCodigoApr(apr) {
    const codigo = apr?.codigo_publico;

    return typeof codigo === 'string' && codigo.length === 13 &&
        /^APR-[A-HJ-NP-Z2-9]{4}-[A-HJ-NP-Z2-9]{4}$/.test(codigo)
        ? codigo
        : 'Código indisponível';
}

function obterAprsValidas(aprs) {
    return aprs.filter(apr => {
        const id = Number(apr?.id);
        return Number.isSafeInteger(id) && id > 0;
    });
}

function habilitarFiltrosAprs(habilitado) {
    document.getElementById('busca-aprs').disabled = !habilitado;
    document.getElementById('filtro-local-aprs').disabled = !habilitado;
    document.getElementById('btn-limpar-filtros-aprs').disabled = !habilitado;
}

function atualizarLocaisAprs(aprs) {
    const select = document.getElementById('filtro-local-aprs');
    const anterior = select.value;
    const locais = [...new Set(aprs.map(apr => String(apr.local ?? '').trim())
        .filter(Boolean))].sort((a, b) => a.localeCompare(b, 'pt-BR'));

    select.replaceChildren(new Option('Todos os locais', ''));
    locais.forEach(local => select.add(new Option(local, local)));
    select.value = locais.includes(anterior) ? anterior : '';
}

function filtrarAprs() {
    if (!user || redirecionando || document.getElementById('busca-aprs').disabled) return;

    const termo = normalizarBuscaRisco(document.getElementById('busca-aprs').value);
    const local = document.getElementById('filtro-local-aprs').value;
    const aprs = obterAprsValidas(historicoAprs);

    const encontrados = aprs.filter(apr => {
        if (local && String(apr.local ?? '').trim() !== local) return false;

        return [formatarCodigoApr(apr), apr.cliente?.nome, apr.atividade,
            apr.local, apr.responsavel_nome, apr.data_emissao].some(campo =>
            normalizarBuscaRisco(campo).includes(termo)
        );
    });

    document.getElementById('resultado-busca-aprs').textContent =
        `${encontrados.length} de ${aprs.length} APRs encontradas.`;
    renderizarListaAprs(encontrados, aprs.length);
}

function limparFiltrosAprs() {
    document.getElementById('busca-aprs').value = '';
    document.getElementById('filtro-local-aprs').value = '';
    filtrarAprs();
}

function renderizarListaAprs(aprs, total) {
    const lista = document.getElementById('lista-aprs');

    if (!aprs.length) {
        const mensagem = document.createElement('p');
        mensagem.classList.add('apr-lista-vazia');
        mensagem.textContent = total
            ? 'Nenhuma APR corresponde aos filtros selecionados.'
            : 'Você ainda não possui APRs cadastradas. Clique em + Nova APR para começar.';
        lista.replaceChildren(mensagem);
        return;
    }

    const tabela = document.createElement('table');

    const cabecalho = document.createElement('thead');

    const linhaCabecalho = document.createElement('tr');

    const colunas = ['Código APR', 'Data', 'Cliente', 'Atividade', 'Local', 'Ações'];

    colunas.forEach(coluna => {
        const th = document.createElement('th');
        th.scope = 'col';
        th.textContent = coluna;
        linhaCabecalho.appendChild(th);
    });

    cabecalho.appendChild(linhaCabecalho);

    const corpo = document.createElement('tbody');

    aprs.forEach(apr => {

        const id = Number(apr.id);

        if (!Number.isSafeInteger(id) || id <= 0) {
            return;
        }

        const data = String(
            apr.data_emissao ?? ''
        ).split('T')[0];

        const dataFormatada =
            /^\d{4}-\d{2}-\d{2}$/.test(data)

                ? data.split('-').reverse().join('/')

                : '-';

        const linha = document.createElement('tr');

        const valores = [

            formatarCodigoApr(apr),

            dataFormatada,

            apr.cliente?.nome ?? '-',

            apr.atividade ?? '',

            apr.local ?? ''

        ];

        valores.forEach(valor => {

            const celula =
                document.createElement('td');

            // Impede interpretação de HTML externo.

            celula.textContent = String(valor);

            linha.appendChild(celula);

        });

        const acoes = document.createElement('td');

        acoes.className = 'acoes-tabela';


        // Botão de impressão.

        const imprimir = document.createElement('a');

        imprimir.href =
            `imprimir.html?id=${encodeURIComponent(id)}`;

        imprimir.target = '_blank';

        imprimir.rel = 'noopener noreferrer';

        imprimir.className = 'btn btn-primary btn-sm';

        imprimir.textContent = 'Gerar PDF';


        // Botão de exclusão.

        const excluir = document.createElement('button');

        excluir.type = 'button';

        excluir.className = 'btn btn-danger btn-sm';

        excluir.textContent = 'Excluir';
        excluir.dataset.aprId = String(id);
        excluir.disabled = exclusoesEmAndamento.has(id);

        excluir.addEventListener('click', () => {

            excluirApr(id, excluir);

        });

        acoes.append(imprimir, excluir);

        linha.appendChild(acoes);

        corpo.appendChild(linha);

    });

    tabela.append(cabecalho, corpo);

    lista.replaceChildren(tabela);
}

async function carregarAprs() {
    const lista = document.getElementById('lista-aprs');
    habilitarFiltrosAprs(false);
    document.getElementById('resultado-busca-aprs').textContent = 'Carregando APRs...';

    try {
        const resp = await requisitar('/aprs', {
            method: 'GET',
            cache: 'no-store'
        });

        if (!resp.ok) {
            throw new Error(`Erro HTTP ${resp.status} ao carregar APRs.`);
        }

        const aprs = await resp.json();
        if (!Array.isArray(aprs)) {
            throw new Error('Formato de resposta inválido.');
        }
        if (redirecionando) return;

        // O histórico conserva a lista completa; os filtros só afetam a tabela.
        const validas = obterAprsValidas(aprs);
        atualizarHistoricoAprs(validas);
        atualizarLocaisAprs(validas);
        habilitarFiltrosAprs(true);
        filtrarAprs();
    } catch (e) {
        if (redirecionando) return;

        atualizarHistoricoAprs([]);
        atualizarLocaisAprs([]);
        habilitarFiltrosAprs(false);
        document.getElementById('resultado-busca-aprs').textContent = '';

        const mensagem = document.createElement('p');
        mensagem.classList.add('apr-lista-erro');
        mensagem.textContent = e.message || 'Erro ao carregar APRs.';
        lista.replaceChildren(mensagem);
    }
}


// ==========================================
// EXCLUSÃO DE APR
// ==========================================

async function excluirApr(id, botao = null) {

    if (!Number.isSafeInteger(id) || id <= 0) return;

    if (exclusoesEmAndamento.has(id)) return;

    if (!confirm('Deseja realmente excluir esta APR?')) {

        return;

    }

    exclusoesEmAndamento.add(id);

    if (botao) botao.disabled = true;

    try {

        const resp = await requisitar(`/aprs/${id}`, {

            method: 'DELETE'

        });

        if (!resp.ok) {

            const dados = await resp.json().catch(() => ({}));

            mostrarAlerta(
                obterMensagemErro(
                    dados,
                    'Não foi possível excluir a APR.'
                ),
                'erro'
            );

            return;

        }

        mostrarAlerta('APR excluída.');

        await carregarAprs();

    } catch (e) {

        mostrarAlerta(
            e.message || 'Erro ao excluir a APR.',
            'erro'
        );

    } finally {

        exclusoesEmAndamento.delete(id);

        if (botao) botao.disabled = false;
        // A pesquisa pode ter recriado a linha enquanto a exclusão estava pendente.
        const atual = document.querySelector(`#lista-aprs button[data-apr-id="${id}"]`);
        if (atual) atual.disabled = false;

    }

}


// ==========================================
// INICIALIZAÇÃO DO DASHBOARD
// ==========================================

async function inicializar() {

    try {

        // Verifica a sessão antes de carregar dados privados.

        await verificarSessao();

        if (redirecionando) return;

        definirDataAtual();

        const resultados = await Promise.all([

            carregarCatalogoRiscos(),

            carregarClientes(),

            carregarAprs()

        ]);

        if (redirecionando) return;

        const clientesCarregados = resultados[1];

        // Evita criar outro cliente SENAI caso a
        // listagem de clientes tenha falhado.

        if (clientesCarregados) {

            await garantirClienteSenai();

        }

        if (redirecionando) return;

        adicionarEtapa();

        adicionarExecutante(user.name);

        document
            .getElementById('secao-lista-aprs')
            .classList.remove('hidden');

    } catch (e) {

        if (!redirecionando) {

            mostrarAlerta(
                e.message ||
                'Não foi possível inicializar o painel.',
                'erro'
            );

        }

    }

}

// ==========================================
// REGISTRO DOS EVENTOS DA INTERFACE
// ==========================================

function registrarEventos() {

    document
        .getElementById('btn-sair')
        .addEventListener('click', sair);

    document
        .getElementById('btn-nova-apr')
        .addEventListener('click', alternarFormularioApr);

    document
        .getElementById('btn-fechar-apr')
        .addEventListener('click', alternarFormularioApr);

    document
        .getElementById('form-apr')
        .addEventListener('submit', salvarApr);

    document
        .getElementById('historico_apr')
        .addEventListener('change', reutilizarDadosApr);

    document.getElementById('busca-aprs')
        .addEventListener('input', filtrarAprs);

    document.getElementById('filtro-local-aprs')
        .addEventListener('change', filtrarAprs);

    document.getElementById('btn-limpar-filtros-aprs')
        .addEventListener('click', limparFiltrosAprs);

    const buscaSala = document.getElementById('busca-sala-senai');
    buscaSala.addEventListener('input', filtrarSalasSenai);
    buscaSala.addEventListener('keydown', event => {
        if (event.key === 'Enter' && !event.isComposing) {
            event.preventDefault();
        }
    });

    document
        .getElementById('sala_senai')
        .addEventListener('change', aplicarSalaSenai);

    document
        .getElementById('local')
        .addEventListener('input', sincronizarSalaSenai);

    document
        .getElementById('btn-novo-cliente')
        .addEventListener('click', toggleNovoCliente);

    document
        .getElementById('btn-salvar-cliente')
        .addEventListener('click', cadastrarCliente);

    document
        .getElementById('btn-adicionar-etapa')
        .addEventListener('click', () => {
            adicionarEtapa();
        });

    document
        .getElementById('btn-adicionar-executante')
        .addEventListener('click', () => {
            adicionarExecutante();
        });
}

registrarEventos();
filtrarSalasSenai();

inicializar();