'use strict';

let autenticando = false;

/**
 * Remove as informações da antiga autenticação.
 */
function limparAutenticacaoAntiga() {

    try {
        localStorage.removeItem('apr_token');
        localStorage.removeItem('apr_user');
    } catch {
        // A nova autenticação não depende do localStorage.
    }

}

/**
 * Alterna entre as abas de login e cadastro.
 */
function alternarAba(aba) {

    limparMensagem();

    document
        .getElementById('tab-login')
        .classList.toggle('active', aba === 'login');

    document
        .getElementById('tab-register')
        .classList.toggle('active', aba === 'register');

    document
        .getElementById('form-login')
        .classList.toggle('hidden', aba !== 'login');

    document
        .getElementById('form-register')
        .classList.toggle('hidden', aba !== 'register');

}

/**
 * Limpa as mensagens anteriores.
 */
function limparMensagem() {

    const msg = document.getElementById('mensagem');

    msg.className = 'alerta';
    msg.textContent = '';

}

/**
 * Exibe mensagens sem interpretar HTML.
 */
function exibirErro(texto) {

    const msg = document.getElementById('mensagem');

    msg.className = 'alerta erro';
    msg.textContent = texto;

}

/**
 * Habilita ou desabilita os botões dos formulários.
 */
function bloquearFormularios(bloqueado) {

    document.querySelectorAll(
        '#form-login button[type="submit"], ' +
        '#form-register button[type="submit"]'
    ).forEach(botao => {
        botao.disabled = bloqueado;
    });

}

/**
 * Verifica se o navegador possui uma sessão autenticada.
 */
async function verificarSessao() {

    limparAutenticacaoAntiga();

    const parametros = new URLSearchParams(
        window.location.search
    );

    try {

        const resp = await AprApi.request('/user', {
            method: 'GET',
            redirectOnUnauthorized: false
        });

        if (resp.ok) {

            window.location.replace('dashboard.html');

            return;

        }

        if (resp.status !== 401 && resp.status !== 419) {

            exibirErro(
                'Não foi possível verificar a sessão.'
            );

            return;

        }

        if (parametros.get('session') === 'expired') {

            exibirErro(
                'Sua sessão expirou. Entre novamente.'
            );

        }

    } catch {

        exibirErro(
            'Não foi possível conectar ao servidor Laravel. ' +
            'Verifique se o servidor está em execução.'
        );

    } finally {

        bloquearFormularios(false);

    }

}

/**
 * Processa as mensagens de erro da API.
 */
function tratarErroAutenticacao(resp, dados, mensagemPadrao) {

    if (resp.status === 419) {

        exibirErro(
            'A sessão de segurança expirou. Tente novamente.'
        );

        return;

    }

    if (resp.status === 429) {

        exibirErro(
            'Muitas tentativas. Aguarde antes de tentar novamente.'
        );

        return;

    }

    if (resp.status >= 500) {

        exibirErro(
            'O servidor apresentou um erro. Tente novamente.'
        );

        return;

    }

    const primeiroErro = dados.errors
        ? Object.values(dados.errors)[0]?.[0]
        : null;

    exibirErro(
        primeiroErro || dados.message || mensagemPadrao
    );

}

/**
 * Centraliza o login e o cadastro por sessão.
 */
async function autenticar(endpoint, payload, mensagemPadrao) {

    if (autenticando) {
        return;
    }

    autenticando = true;

    bloquearFormularios(true);
    limparMensagem();

    try {

        const resp = await AprApi.request(endpoint, {
            method: 'POST',
            redirectOnUnauthorized: false,
            body: JSON.stringify(payload)
        });

        const dados = await resp.json().catch(() => ({}));

        if (!resp.ok) {

            tratarErroAutenticacao(
                resp,
                dados,
                mensagemPadrao
            );

            return;

        }

        // Garante que o Back-End utilizou autenticação por sessão.
        if (dados.tipo_autenticacao !== 'session') {

            exibirErro(
                'Não foi possível estabelecer uma sessão segura.'
            );

            return;

        }

        // Confirma que a sessão realmente funciona.
        const sessao = await AprApi.request('/user', {
            method: 'GET',
            redirectOnUnauthorized: false
        });

        if (!sessao.ok) {

            exibirErro(
                'Não foi possível validar a sessão autenticada.'
            );

            return;

        }

        // Nenhum token é armazenado pelo JavaScript.
        window.location.replace('dashboard.html');

    } catch {

        exibirErro(
            'Não foi possível concluir a autenticação. ' +
            'Verifique se o servidor Laravel está em execução.'
        );

    } finally {

        autenticando = false;

        bloquearFormularios(false);

    }

}

/**
 * Realiza o login do usuário.
 */
async function fazerLogin(event) {

    event.preventDefault();

    const email = document
        .getElementById('login-email').value;

    const password = document
        .getElementById('login-password').value;

    await autenticar(
        '/login',
        {
            email,
            password
        },
        'E-mail ou senha inválidos.'
    );

}

/**
 * Realiza o cadastro de um novo usuário.
 */
async function fazerCadastro(event) {

    event.preventDefault();

    const name = document
        .getElementById('reg-name').value;

    const email = document
        .getElementById('reg-email').value;

    const password = document
        .getElementById('reg-password').value;

    // Validação complementar da política de senhas.
    const quantidadeCaracteres = Array.from(password).length;

    if (quantidadeCaracteres < 15) {

        exibirErro(
            'A senha deve possuir pelo menos 15 caracteres.'
        );

        return;

    }

    if (quantidadeCaracteres > 64) {

        exibirErro(
            'A senha deve possuir no máximo 64 caracteres.'
        );

        return;

    }

    await autenticar(
        '/register',
        {
            name,
            email,
            password
        },
        'Erro ao cadastrar.'
    );

}

// ==========================================
// REGISTRO DOS EVENTOS DA INTERFACE
// ==========================================

function registrarEventos() {

    document.getElementById('tab-login')
        .addEventListener('click', () => alternarAba('login'));

    document.getElementById('tab-register')
        .addEventListener('click', () => alternarAba('register'));

    document.getElementById('form-login')
        .addEventListener('submit', fazerLogin);

    document.getElementById('form-register')
        .addEventListener('submit', fazerCadastro);

}

// Registra os eventos antes de verificar a sessão.
registrarEventos();
verificarSessao();